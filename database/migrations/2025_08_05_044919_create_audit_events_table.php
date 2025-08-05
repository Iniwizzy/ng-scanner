<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('audit_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('audit_upload_id')->constrained('audit_uploads')->onDelete('cascade');
            $table->string('program_name')->nullable();
            $table->timestamp('event_datetime')->nullable();
            $table->string('user_name')->nullable();
            $table->string('table_name')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('audit_events');
    }
};