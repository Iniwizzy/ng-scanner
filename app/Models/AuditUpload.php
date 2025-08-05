<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditUpload extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function events() {
        return $this->hasMany(AuditEvent::class);
    }

    public function uploader() {
        return $this->belongsTo(User::class, 'user_id');
    }
}