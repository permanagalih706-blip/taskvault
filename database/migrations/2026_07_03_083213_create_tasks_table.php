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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('task_number')->unique(); // Contoh: TV-000001
            $table->string('attachment')->nullable();
            
            // Relasi ke tabel users (Client yang membuat request)
            $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
            
            // Relasi ke tabel users (Worker yang ditugaskan, boleh kosong/nullable di awal)
            $table->foreignId('worker_id')->nullable()->constrained('users')->onDelete('set null');
            
            $table->string('title');
            $table->text('description');
            
            // Status Request (Pending, Assigned, In Progress, Review, Completed, Cancelled)
            $table->string('status')->default('Pending');
            
            // Prioritas (Low, Medium, High, Urgent)
            $table->string('priority')->default('Medium');
            
            $table->integer('progress')->default(0); // Angka persen 0 - 100
            $table->date('deadline');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};