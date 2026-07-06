<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TaskController extends Controller
{
    /**
     * Menampilkan daftar request pekerjaan.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('Admin')) {
            $tasks = Task::latest()->paginate(10);
        } elseif ($user->hasRole('Client')) {
            $tasks = Task::where('client_id', $user->id)->latest()->paginate(10);
        } else {
            $tasks = Task::where('worker_id', $user->id)->latest()->paginate(10);
        }

        return view('tasks.index', compact('tasks'));
    }

    /**
     * Menampilkan formulir pembuatan request.
     */
    public function create()
    {
        if (!Auth::user()->hasRole('Client')) {
            abort(403, 'Hanya Client yang dapat membuat request pekerjaan.');
        }

        return view('tasks.create');
    }

    /**
     * Menyimpan data request baru beserta file lampiran ke storage.
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasRole('Client')) {
            abort(403, 'Aksi ditolak.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:Low,Medium,High,Urgent',
            'deadline' => 'required|date|after_or_equal:today',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png,zip,docx|max:5120', // Maksimal file 5MB
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            // Menyimpan file ke folder 'attachments' di dalam disk public
            $attachmentPath = $request->file('attachment')->store('attachments', 'public');
        }

        Task::create([
            'client_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'deadline' => $request->deadline,
            'attachment' => $attachmentPath,
        ]);

        return redirect()->route('tasks.index')->with('success', 'Request pekerjaan beserta lampiran berhasil dibuat!');
    }

    /**
     * Menampilkan detail lengkap beserta link unduh berkas.
     */
    public function show(Task $task)
    {
        $user = Auth::user();

        if ($user->hasRole('Admin') || 
           ($user->hasRole('Client') && $task->client_id === $user->id) || 
           ($user->hasRole('Worker') && $task->worker_id === $user->id)) {
            return view('tasks.show', compact('task'));
        }

        abort(403, 'Anda tidak memiliki hak akses untuk melihat detail tugas ini.');
    }

    /**
     * Menampilkan formulir edit.
     */
    public function edit(Task $task)
    {
        $user = Auth::user();

        if ($user->hasRole('Admin')) {
            $workers = User::whereHas('roles', function($q) {
                $q->where('name', 'Worker');
            })->get();
            return view('tasks.edit', compact('task', 'workers'));
        }

        if ($user->hasRole('Worker')) {
            if ($task->worker_id !== $user->id) {
                abort(403, 'Anda tidak ditugaskan untuk mengerjakan tugas ini.');
            }
            return view('tasks.edit', compact('task'));
        }

        abort(403, 'Aksi ditolak.');
    }

    /**
     * Mengubah progress atau menugaskan worker.
     */
    public function update(Request $request, Task $task)
    {
        $user = Auth::user();

        if ($user->hasRole('Admin')) {
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'priority' => 'required|in:Low,Medium,High,Urgent',
                'deadline' => 'required|date|after_or_equal:today',
                'worker_id' => 'nullable|exists:users,id',
                'status' => 'required|in:Pending,On Progress,Review,Completed',
            ]);

            $data = $request->only(['title', 'description', 'priority', 'deadline', 'worker_id', 'status']);

            if ($request->worker_id && $request->status === 'Pending') {
                $data['status'] = 'On Progress';
            }

            $task->update($data);
            return redirect()->route('tasks.index')->with('success', 'Task berhasil diperbarui!');
        }

        if ($user->hasRole('Worker')) {
            if ($task->worker_id !== $user->id) abort(403, 'Aksi ditolak.');

            $request->validate([
                'progress' => 'required|integer|min:0|max:100',
                'status' => 'required|in:On Progress,Review,Completed',
            ]);

            $task->update(['progress' => $request->progress, 'status' => $request->status]);
            return redirect()->route('tasks.index')->with('success', 'Progress berhasil diperbarui!');
        }

        abort(403, 'Aksi ditolak.');
    }

    /**
     * Menghapus tugas dan membersihkan file fisiknya dari storage agar hemat ruang.
     */
    public function destroy(Task $task)
    {
        $user = Auth::user();

        if ($user->hasRole('Admin') || ($user->hasRole('Client') && $task->client_id === $user->id && $task->status === 'Pending')) {
            
            // Hapus file fisik dari storage jika ada sebelum record database dihapus
            if ($task->attachment) {
                Storage::disk('public')->delete($task->attachment);
            }

            $task->delete();
            return redirect()->route('tasks.index')->with('success', 'Tugas dan berkas lampiran berhasil dihapus.');
        }

        abort(403, 'Aksi ditolak.');
    }
}