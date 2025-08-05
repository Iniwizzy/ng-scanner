<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessAuditXml;
use App\Mail\AuditApprovalRequest;
use App\Models\AuditUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // <-- Tambahkan ini

class AuditController extends Controller
{
    use AuthorizesRequests; // <-- Tambahkan ini agar $this->authorize() tersedia

    public function index()
    {
        $uploads = AuditUpload::where('user_id', Auth::id())
            ->latest()
            ->paginate(15);
        return view('audit.index', compact('uploads'));
    }

    public function create()
    {
        return view('audit.upload');
    }

    public function store(Request $request)
    {
        $request->validate([
            'year' => 'required|digits:4',
            'period' => 'required|in:1,2',
            'audit_file' => 'required|mimes:xml,text/xml|max:20480',
        ]);

        $path = $request->file('audit_file')->store('private_uploads/xml');

        $upload = AuditUpload::create([
            'original_filename' => $request->file('audit_file')->getClientOriginalName(),
            'storage_path'      => $path,
            'year'              => $request->year,
            'period'            => $request->period,
            'user_id'           => Auth::id(),
        ]);

        ProcessAuditXml::dispatch($upload);

        return redirect()->route('audit.index')->with('success', 'File berhasil diunggah dan sedang diproses.');
    }

    public function summary(AuditUpload $upload)
    {
        $this->authorize('view', $upload);
        
        $summary = $upload->events()
            ->select('table_name', DB::raw('count(*) as count'))
            ->groupBy('table_name')
            ->pluck('count', 'table_name');
            
        return view('audit.summary', compact('upload', 'summary'));
    }

    public function details(AuditUpload $upload, $tableName)
    {
        $this->authorize('view', $upload);
        
        $events = $upload->events()
            ->where('table_name', $tableName)
            ->with(['criteria', 'changes'])
            ->paginate(20);

        return view('audit.details', compact('upload', 'tableName', 'events'));
    }

    public function requestApproval(Request $request, AuditUpload $upload)
    {
        $this->authorize('view', $upload);
        $request->validate(['approver_email' => 'required|email']);
        
        $approvalUrl = URL::temporarySignedRoute(
            'audit.approve.view',
            now()->addHours(48),
            ['upload' => $upload->id]
        );

        Mail::to($request->approver_email)->send(new AuditApprovalRequest($approvalUrl, $upload));

        return back()->with('approval_success', 'Email persetujuan berhasil dikirim ke ' . $request->approver_email);
    }
    
    public function viewForApprover(AuditUpload $upload)
    {
        $summary = $upload->events()
            ->select('table_name', DB::raw('count(*) as count'))
            ->groupBy('table_name')
            ->pluck('count', 'table_name');
            
        return view('audit.summary_public', compact('upload', 'summary'));
    }
}
