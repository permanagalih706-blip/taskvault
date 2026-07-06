<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_number',
        'client_id',
        'worker_id',
        'title',
        'description',
        'priority',
        'status',
        'progress',
        'deadline',
        'attachment',
    ];

    /**
     * Booted method untuk menggenerate task_number secara otomatis & anti-bentrok.
     */
    protected static function booted()
    {
        static::creating(function ($task) {
            $counter = 1;
            
            // Looping cerdas: cari nomor yang benar-benar murni belum terpakai di database
            do {
                $generatedNumber = 'TV-' . str_pad($counter, 6, '0', STR_PAD_LEFT);
                
                // Cek langsung ke tabel database global (mengantisipasi hard/soft deletes)
                $exists = DB::table('tasks')->where('task_number', $generatedNumber)->exists();
                
                $counter++;
            } while ($exists); // Jika nomor sudah ada, loop terus ke angka berikutnya

            // Set nomor unik yang berhasil ditemukan dan aman dari bentrok
            $task->task_number = $generatedNumber;
        });
    }

    /**
     * Relasi ke User (Sebagai Client yang membuat request)
     */
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    /**
     * Relasi ke User (Sebagai Worker yang ditunjuk)
     */
    public function worker()
    {
        return $this->belongsTo(User::class, 'worker_id');
    }
}