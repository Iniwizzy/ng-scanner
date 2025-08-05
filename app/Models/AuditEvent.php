<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditEvent extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function upload() {
        return $this->belongsTo(AuditUpload::class, 'audit_upload_id');
    }

    public function criteria() {
        return $this->hasMany(AuditEventCriteria::class);
    }

    public function changes() {
        return $this->hasMany(AuditEventChange::class);
    }
}