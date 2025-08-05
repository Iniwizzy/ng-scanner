<?php
namespace App\Jobs;

use App\Models\AuditUpload;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use DOMDocument;

class ProcessAuditXml implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $upload;

    public function __construct(AuditUpload $upload)
    {
        $this->upload = $upload;
    }

    public function handle(): void
    {
        try {
            DB::transaction(function () {
                $path = Storage::path($this->upload->storage_path);
                $doc = new DOMDocument();
                // Menonaktifkan error external libxml agar tidak mengganggu log
                libxml_use_internal_errors(true);
                $doc->load($path);

                $programName = optional($doc->getElementsByTagName("mainProgramName")->item(0))->nodeValue;
                $eventRecords = $doc->getElementsByTagName("ttAuditEventRecord");

                foreach ($eventRecords as $record) {
                    $event = $this->upload->events()->create([
                        'program_name' => $programName,
                        'event_datetime' => date("Y-m-d H:i:s", strtotime(optional($record->getElementsByTagName("eventDateTime")->item(0))->nodeValue)),
                        'user_name' => optional($record->getElementsByTagName("userName")->item(0))->nodeValue,
                        'table_name' => optional($record->getElementsByTagName("tableName")->item(0))->nodeValue,
                    ]);

                    for ($i = 1; $i <= 10; $i++) {
                        $keyNode = $record->getElementsByTagName("appKeyName{$i}")->item(0);
                        if ($keyNode && !empty($keyNode->nodeValue)) {
                            $event->criteria()->create([
                                'key_name' => $keyNode->nodeValue,
                                'key_value' => optional($record->getElementsByTagName("appKeyValue{$i}")->item(0))->nodeValue,
                            ]);
                        }
                    }
                    
                    $updatedFields = $record->getElementsByTagName("ttUpdatedField");
                    foreach($updatedFields as $field) {
                        $fieldName = optional($field->getElementsByTagName("fieldName")->item(0))->nodeValue;
                        if (!empty($fieldName)) {
                            $event->changes()->create([
                                'field_name' => $fieldName,
                                'old_value' => optional($field->getElementsByTagName("oldFieldValue")->item(0))->nodeValue,
                                'new_value' => optional($field->getElementsByTagName("newFieldValue")->item(0))->nodeValue,
                            ]);
                        }
                    }
                }
                $this->upload->update(['status' => 'completed']);
            });
        } catch (\Exception $e) {
            $this->upload->update(['status' => 'failed']);
            Log::error("Failed to process XML for upload ID {$this->upload->id}: " . $e->getMessage());
        }
    }
}