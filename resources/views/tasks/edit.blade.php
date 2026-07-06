<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-slate-800 leading-tight">
                <i class="fa-solid fa-pen-to-square text-indigo-600 mr-1.5"></i> {{ __('Edit Tugas') }} - <span class="text-slate-500">{{ $task->task_number }}</span>
            </h2>
            <a href="{{ route('tasks.index') }}" class="inline-flex items-center px-4 py-2 bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-700 rounded-xl text-xs font-bold uppercase transition">
                <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <!-- Detail Singkat Tugas Sebagai Referensi (Read-Only Card) -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm mb-6">
                <div class="flex items-center justify-between border-b pb-4 mb-4">
                    <div>
                        <span class="text-[10px] font-black text-indigo-600 uppercase tracking-widest">{{ $task->task_number }}</span>
                        <h3 class="text-lg font-extrabold text-slate-850 mt-0.5">{{ $task->title }}</h3>
                    </div>
                    <span class="px-2.5 py-1 rounded text-[10px] font-bold uppercase tracking-wider
                        {{ $task->status == 'Pending' ? 'bg-amber-100 text-amber-800' : '' }}
                        {{ $task->status == 'On Progress' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $task->status == 'Review' ? 'bg-purple-100 text-purple-800' : '' }}
                        {{ $task->status == 'Completed' ? 'bg-green-100 text-green-800' : '' }}
                    ">
                        {{ $task->status }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 leading-relaxed whitespace-pre-line mb-4">{{ $task->description }}</p>
                <div class="grid grid-cols-2 gap-4 text-[10px] text-slate-400 font-bold border-t pt-4">
                    <p><i class="fa-solid fa-user-tie mr-1 text-slate-350"></i> Client Pembuat: <span class="text-slate-600">{{ $task->client->name }}</span></p>
                    <p><i class="fa-regular fa-calendar-days mr-1 text-slate-350"></i> Batas Deadline: <span class="text-red-500">{{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}</span></p>
                </div>
            </div>

            <!-- Form Edit -->
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-slate-200">
                <div class="p-6 sm:p-8">
                    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <!-- ==================== FORM UNTUK ADMINISTRATOR (FULL EDIT) ==================== -->
                        @if(Auth::user()->hasRole('Admin'))
                            <div class="space-y-6 mb-6">
                                <!-- Judul Tugas -->
                                <div>
                                    <label for="title" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Judul Pekerjaan / Project</label>
                                    <input type="text" name="title" id="title" required value="{{ old('title', $task->title) }}" class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <!-- Deskripsi Tugas -->
                                <div>
                                    <label for="description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Deskripsi Lengkap Kebutuhan</label>
                                    <textarea name="description" id="description" rows="5" required class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $task->description) }}</textarea>
                                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                    <!-- Prioritas -->
                                    <div>
                                        <label for="priority" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tingkat Prioritas</label>
                                        <select name="priority" id="priority" required class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="Low" {{ $task->priority === 'Low' ? 'selected' : '' }}>Low (Biasa)</option>
                                            <option value="Medium" {{ $task->priority === 'Medium' ? 'selected' : '' }}>Medium (Sedang)</option>
                                            <option value="High" {{ $task->priority === 'High' ? 'selected' : '' }}>High (Penting)</option>
                                            <option value="Urgent" {{ $task->priority === 'Urgent' ? 'selected' : '' }}>Urgent (Sangat Darurat)</option>
                                        </select>
                                    </div>

                                    <!-- Deadline -->
                                    <div>
                                        <label for="deadline" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Batas Tenggat Waktu (Deadline)</label>
                                        <input type="date" name="deadline" id="deadline" required value="{{ old('deadline', $task->deadline) }}" class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        @error('deadline') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                    <!-- Worker PIC -->
                                    <div>
                                        <label for="worker_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tugaskan Kepada (Worker PIC)</label>
                                        <select name="worker_id" id="worker_id" class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="">-- Pilih Personel Worker --</option>
                                            @foreach($workers as $worker)
                                                <option value="{{ $worker->id }}" {{ $task->worker_id == $worker->id ? 'selected' : '' }}>
                                                    {{ $worker->name }} ({{ $worker->email }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Status -->
                                    <div>
                                        <label for="status" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Status Pengerjaan</label>
                                        <select name="status" id="status" required class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="Pending" {{ $task->status === 'Pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                                            <option value="On Progress" {{ $task->status === 'On Progress' ? 'selected' : '' }}>On Progress (Dikerjakan)</option>
                                            <option value="Review" {{ $task->status === 'Review' ? 'selected' : '' }}>Review (Siap Diperiksa)</option>
                                            <option value="Completed" {{ $task->status === 'Completed' ? 'selected' : '' }}>Completed (Selesai)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- ==================== FORM UNTUK WORKER (UPDATE PROGRESS) ==================== -->
                        @if(Auth::user()->hasRole('Worker'))
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label for="progress" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Persentase Progress (%)</label>
                                    <div class="flex items-center gap-2">
                                        <input type="range" min="0" max="100" value="{{ old('progress', $task->progress) }}" oninput="document.getElementById('progress_num').value = this.value" class="w-full accent-indigo-600">
                                        <input type="number" name="progress" id="progress_num" min="0" max="100" value="{{ old('progress', $task->progress) }}" oninput="this.previousElementSibling.value = this.value" class="w-20 text-center font-bold text-indigo-600 rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm" required>
                                    </div>
                                </div>

                                <div>
                                    <label for="status" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Status Pekerjaan</label>
                                    <select name="status" id="status" class="block w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                        <option value="On Progress" {{ $task->status == 'On Progress' ? 'selected' : '' }}>On Progress (Sedang Dikerjakan)</option>
                                        <option value="Review" {{ $task->status == 'Review' ? 'selected' : '' }}>Review (Siap Diperiksa)</option>
                                        <option value="Completed" {{ $task->status == 'Completed' ? 'selected' : '' }}>Completed (Selesai)</option>
                                    </select>
                                </div>
                            </div>
                        @endif

                        <div class="flex justify-end items-center gap-3 pt-6 border-t border-slate-100">
                            <a href="{{ route('tasks.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-650 rounded-xl text-xs font-bold uppercase transition">
                                Batal
                            </a>
                            <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold uppercase transition shadow-md shadow-indigo-100">
                                <i class="fa-solid fa-floppy-disk mr-1.5"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>