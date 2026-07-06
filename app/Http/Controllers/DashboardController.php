<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Services\DeadlineNotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard utama (untuk guest dan role terautentikasi).
     */
    public function index()
    {
        // 1. Jika pengguna belum login (Guest), tampilkan dashboard welcome
        if (!Auth::check()) {
            return view('dashboard');
        }

        $user = Auth::user();
        $roleName = $user->roles->first()->name ?? 'User';

        // 2. Jalankan pemindaian deadline untuk mengirimkan notifikasi terbaru ke database
        DeadlineNotificationService::checkAndGenerate($user);

        // 3. Ambil notifikasi belum terbaca milik pengguna
        $notifications = $user->unreadNotifications()->latest()->get();

        // 4. Hitung statistik dan ambil data tugas berdasarkan role masing-masing
        $stats = [
            'pending' => 0,
            'progress' => 0,
            'review' => 0,
            'completed' => 0,
        ];
        $tasks = collect();
        $workers = collect();

        if ($user->hasRole('Admin')) {
            // Admin: Tampilkan statistik global dan semua tugas
            $stats = [
                'pending'   => Task::where('status', 'Pending')->count(),
                'progress'  => Task::where('status', 'On Progress')->count(),
                'review'    => Task::where('status', 'Review')->count(),
                'completed' => Task::where('status', 'Completed')->count(),
            ];
            
            // Ambal semua tugas terbaru
            $tasks = Task::with(['client', 'worker'])->latest()->get();
            
            // Ambil daftar worker untuk form penugasan cepat admin
            $workers = User::whereHas('roles', function ($q) {
                $q->where('name', 'Worker');
            })->get();

        } elseif ($user->hasRole('Client')) {
            // Client: Tampilkan statistik tugas miliknya sendiri
            $stats = [
                'pending'   => Task::where('client_id', $user->id)->where('status', 'Pending')->count(),
                'progress'  => Task::where('client_id', $user->id)->where('status', 'On Progress')->count(),
                'review'    => Task::where('client_id', $user->id)->where('status', 'Review')->count(),
                'completed' => Task::where('client_id', $user->id)->where('status', 'Completed')->count(),
            ];
            
            $tasks = Task::with(['worker'])->where('client_id', $user->id)->latest()->get();

        } elseif ($user->hasRole('Worker')) {
            // Worker: Tampilkan tugas yang dia kerjakan dan tugas pending yang siap dikerjakan
            $stats = [
                'pending'   => Task::where('status', 'Pending')->count(),
                'progress'  => Task::where('worker_id', $user->id)->where('status', 'On Progress')->count(),
                'review'    => Task::where('worker_id', $user->id)->where('status', 'Review')->count(),
                'completed' => Task::where('worker_id', $user->id)->where('status', 'Completed')->count(),
            ];
            
            // Tugas yang ditugaskan ke worker ini, atau tugas pending yang belum ada worker-nya
            $tasks = Task::with(['client'])
                ->where('worker_id', $user->id)
                ->orWhere(function ($query) {
                    $query->whereNull('worker_id')->where('status', 'Pending');
                })
                ->latest()
                ->get();
        }

        return view('dashboard', compact('stats', 'tasks', 'roleName', 'workers', 'notifications'));
    }

    /**
     * Tandai notifikasi tertentu sebagai sudah dibaca.
     */
    public function markAsRead($id)
    {
        if (!Auth::check()) {
            return redirect()->back();
        }

        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return redirect()->back()->with('success', 'Notifikasi berhasil dibaca.');
    }

    /**
     * Tandai semua notifikasi sebagai sudah dibaca.
     */
    public function markAllAsRead()
    {
        if (!Auth::check()) {
            return redirect()->back();
        }

        Auth::user()->unreadNotifications->markAsRead();

        return redirect()->back()->with('success', 'Semua notifikasi berhasil ditandai sebagai dibaca.');
    }
}
