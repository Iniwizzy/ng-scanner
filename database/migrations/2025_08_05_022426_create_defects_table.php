<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('defects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_plan_id')
                ->constrained('production_plans')
                ->onDelete('cascade');
            $table->foreignId('machine_id')
                ->constrained('machines');
            $table->foreignId('pic_user_id')
                ->constrained('users');
            $table->foreignId('defect_type_id')
                ->constrained('defect_types');
            $table->integer('quantity');
            $table->text('notes')->nullable();
            $table->string('scanned_image')->nullable();
            $table->timestamp('reported_at')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('defects');
    }
};
