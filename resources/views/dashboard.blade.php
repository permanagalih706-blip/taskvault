<x-app-layout>
    <!-- CSS Animasi Kustom & Glassmorphism -->
    <style>
        .hover-lift {
            transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .hover-lift:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 20px -8px rgba(99, 102, 241, 0.15);
        }
    </style>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @guest
                <!-- ==================== 1. TAMPILAN DASHBOARD GUEST / LANDING PAGE ==================== -->
                <div class="text-center py-16 px-6 bg-gradient-to-br from-indigo-600 via-indigo-700 to-violet-800 rounded-3xl text-white shadow-xl relative overflow-hidden mb-12">
                    <!-- Ornamen Latar Belakang -->
                    <div class="absolute -top-12 -right-12 h-64 w-64 rounded-full bg-white/10 blur-2xl"></div>
                    <div class="absolute -bottom-16 -left-16 h-80 w-80 rounded-full bg-indigo-500/20 blur-3xl"></div>

                    <span class="px-3 py-1 bg-white/10 rounded-full text-xs font-bold uppercase tracking-wider">🚀 Selamat Datang di TaskVault</span>
                    <h1 class="text-4xl sm:text-5xl font-black tracking-tight mt-6 leading-tight max-w-3xl mx-auto">
                        Kelola Tugas & Kolaborasi Tim Dengan Lebih Terarah
                    </h1>
                    <p class="text-indigo-100 text-base sm:text-lg max-w-2xl mx-auto mt-4 leading-relaxed font-medium">
                        Platform manajemen tugas aman yang menghubungkan Client, Pekerja (Worker), dan Admin secara terintegrasi untuk mempercepat penyelesaian proyek Anda.
                    </p>

                    <div class="mt-8 flex flex-wrap justify-center gap-4">
                        <a href="{{ route('login') }}" class="px-7 py-3 bg-white text-indigo-700 hover:bg-indigo-50 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition btn-interactive">
                            <i class="fa-solid fa-right-to-bracket mr-2"></i> Mulai Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-7 py-3 bg-indigo-500 hover:bg-indigo-400 text-white rounded-xl text-sm font-bold shadow hover:shadow-md transition btn-interactive">
                            <i class="fa-solid fa-user-plus mr-2"></i> Daftar Akun Baru
                        </a>
                    </div>
                </div>

                <!-- Keunggulan TaskVault -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
                    <div class="bg-white p-8 rounded-2xl border border-slate-150 shadow-sm text-center hover-lift">
                        <div class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-teal-50 text-teal-600 text-2xl mb-6 shadow-inner">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800">Peran Client</h3>
                        <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                            Membuat permintaan pekerjaan (request) baru, mengunggah brief lampiran proyek, serta memantau progress secara langsung (real-time).
                        </p>
                    </div>

                    <div class="bg-white p-8 rounded-2xl border border-slate-150 shadow-sm text-center hover-lift">
                        <div class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 text-2xl mb-6 shadow-inner">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800">Peran Worker</h3>
                        <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                            Melihat penugasan pekerjaan dari Admin, memperbarui persentase progress kerja, dan mengirim berkas hasil pengerjaan.
                        </p>
                    </div>

                    <div class="bg-white p-8 rounded-2xl border border-slate-150 shadow-sm text-center hover-lift">
                        <div class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 text-2xl mb-6 shadow-inner">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800">Peran Administrator</h3>
                        <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                            Memiliki kendali penuh untuk menugaskan pekerja (worker PIC), mengubah deskripsi, mengubah prioritas tugas, dan memantau timeline.
                        </p>
                    </div>
                </div>

                <!-- Mock Layout Preview (Agar keren di mata guest) -->
                <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-xl overflow-hidden relative">
                    <div class="absolute top-4 left-4 flex gap-1.5">
                        <div class="h-3 w-3 rounded-full bg-red-400"></div>
                        <div class="h-3 w-3 rounded-full bg-yellow-400"></div>
                        <div class="h-3 w-3 rounded-full bg-green-400"></div>
                    </div>
                    <div class="text-center mb-6">
                        <span class="text-xs font-bold text-indigo-600 uppercase tracking-widest">Pratinjau Dashboard</span>
                        <h2 class="text-2xl font-black text-slate-800 mt-1">Antarmuka Pengguna TaskVault</h2>
                    </div>
                    
                    <!-- Dummy Stats Card -->
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8 opacity-60">
                        <div class="bg-amber-50 p-4 rounded-xl border border-amber-100 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-bold text-amber-600 uppercase tracking-wider">Pending</span>
                                <p class="text-2xl font-black text-slate-800 mt-0.5">3</p>
                            </div>
                            <i class="fa-regular fa-clock text-amber-500 text-xl"></i>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-xl border border-blue-100 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-bold text-blue-600 uppercase tracking-wider">On Progress</span>
                                <p class="text-2xl font-black text-slate-800 mt-0.5">5</p>
                            </div>
                            <i class="fa-solid fa-spinner text-blue-500 text-xl"></i>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-xl border border-purple-100 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-bold text-purple-600 uppercase tracking-wider">In Review</span>
                                <p class="text-2xl font-black text-slate-800 mt-0.5">2</p>
                            </div>
                            <i class="fa-solid fa-magnifying-glass text-purple-500 text-xl"></i>
                        </div>
                        <div class="bg-green-50 p-4 rounded-xl border border-green-100 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-bold text-green-600 uppercase tracking-wider">Completed</span>
                                <p class="text-2xl font-black text-slate-800 mt-0.5">12</p>
                            </div>
                            <i class="fa-solid fa-check-double text-green-500 text-xl"></i>
                        </div>
                    </div>

                    <!-- Dummy Table -->
                    <div class="rounded-xl border border-slate-100 bg-slate-50/50 p-4 opacity-50 text-slate-400 text-xs">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-2 mb-2 font-bold text-slate-500">
                            <span>No. Tugas</span>
                            <span>Judul</span>
                            <span>Prioritas</span>
                            <span>Status</span>
                            <span>Progress</span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-slate-50">
                            <span>TV-000021</span>
                            <span>Desain Landing Page Client Baru</span>
                            <span class="px-2 py-0.5 rounded bg-red-100 text-red-800 text-[10px] font-bold">Urgent</span>
                            <span class="px-2 py-0.5 rounded bg-blue-100 text-blue-800 text-[10px] font-bold">On Progress</span>
                            <span>45%</span>
                        </div>
                        <div class="flex items-center justify-between py-2">
                            <span>TV-000022</span>
                            <span>Integrasi API Gateway Payment</span>
                            <span class="px-2 py-0.5 rounded bg-orange-100 text-orange-800 text-[10px] font-bold">High</span>
                            <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-bold">Pending</span>
                            <span>0%</span>
                        </div>
                    </div>
                </div>
            @endguest

            @auth
                <!-- ==================== 2. TAMPILAN DASHBOARD PENGGUNA TERAUTENTIKASI ==================== -->
                <!-- Banner Selamat Datang Pengguna -->
                <div class="bg-white p-6 rounded-2xl border border-slate-150 shadow-sm mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <img src="{{ Auth::user()->profile_picture_url }}" alt="{{ Auth::user()->name }}" class="h-14 w-14 rounded-full object-cover ring-2 ring-indigo-500/20">
                        <div>
                            <h2 class="text-xl font-bold text-slate-800">Selamat datang kembali, <span class="text-indigo-600">{{ Auth::user()->name }}</span>!</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Berikut adalah ringkasan pekerjaan Anda hari ini.</p>
                        </div>
                    </div>
                    <div>
                        <span class="px-3.5 py-1.5 text-xs font-black rounded-lg uppercase tracking-wider
                            {{ $roleName === 'Admin' ? 'bg-red-50 text-red-700 border border-red-100' : '' }}
                            {{ $roleName === 'Client' ? 'bg-teal-50 text-teal-700 border border-teal-100' : '' }}
                            {{ $roleName === 'Worker' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : '' }}
                        ">
                            <i class="fa-solid fa-shield-halved mr-1.5"></i> Peran: {{ $roleName }}
                        </span>
                    </div>
                </div>

                <!-- Grid Kartu Statistik -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                    <!-- Kartu Pending -->
                    <div class="bg-white p-5 rounded-2xl border border-slate-150 shadow-sm flex items-center justify-between hover-lift">
                        <div>
                            <span class="text-[10px] font-black text-amber-600 uppercase tracking-widest">Pending</span>
                            <p class="text-3xl font-black text-slate-800 mt-1">{{ $stats['pending'] }}</p>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-500">
                            <i class="fa-regular fa-clock text-xl"></i>
                        </div>
                    </div>

                    <!-- Kartu On Progress -->
                    <div class="bg-white p-5 rounded-2xl border border-slate-150 shadow-sm flex items-center justify-between hover-lift">
                        <div>
                            <span class="text-[10px] font-black text-blue-600 uppercase tracking-widest">On Progress</span>
                            <p class="text-3xl font-black text-slate-800 mt-1">{{ $stats['progress'] }}</p>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-500">
                            <i class="fa-solid fa-spinner text-xl"></i>
                        </div>
                    </div>

                    <!-- Kartu In Review -->
                    <div class="bg-white p-5 rounded-2xl border border-slate-150 shadow-sm flex items-center justify-between hover-lift">
                        <div>
                            <span class="text-[10px] font-black text-purple-600 uppercase tracking-widest">In Review</span>
                            <p class="text-3xl font-black text-slate-800 mt-1">{{ $stats['review'] }}</p>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50 text-purple-500">
                            <i class="fa-solid fa-magnifying-glass text-xl"></i>
                        </div>
                    </div>

                    <!-- Kartu Completed -->
                    <div class="bg-white p-5 rounded-2xl border border-slate-150 shadow-sm flex items-center justify-between hover-lift">
                        <div>
                            <span class="text-[10px] font-black text-green-600 uppercase tracking-widest">Completed</span>
                            <p class="text-3xl font-black text-slate-800 mt-1">{{ $stats['completed'] }}</p>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-500">
                            <i class="fa-solid fa-check-double text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Baris Detail & Tugas Utama Berdasarkan Peran -->
                @if($roleName === 'Admin')
                    <!-- ==================== A. DASHBOARD DETIL ADMINISTRATOR ==================== -->
                    <div class="bg-white rounded-2xl border border-slate-150 shadow-sm overflow-hidden mb-8">
                        <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                            <div>
                                <h3 class="text-base font-bold text-slate-800">Workspace Manajemen Tugas Global (Lengkap)</h3>
                                <p class="text-xs text-slate-400">Kelola prioritas, penugasan worker, deskripsi, dan perbarui status tugas.</p>
                            </div>
                            <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 text-[10px] font-bold rounded-lg uppercase tracking-wide">
                                Total Tugas: {{ $tasks->count() }}
                            </span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead>
                                    <tr class="bg-slate-50 text-slate-500 font-bold border-b border-slate-100">
                                        <th class="px-6 py-3.5">No. Request</th>
                                        <th class="px-6 py-3.5">Tugas & Client</th>
                                        <th class="px-6 py-3.5">Prioritas</th>
                                        <th class="px-6 py-3.5">Penugasan Worker PIC</th>
                                        <th class="px-6 py-3.5">Status & Progress</th>
                                        <th class="px-6 py-3.5 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($tasks as $task)
                                        <tr class="hover:bg-slate-50/50 transition">
                                            <!-- Nomor Tugas -->
                                            <td class="px-6 py-4 font-bold text-slate-800 whitespace-nowrap">
                                                {{ $task->task_number }}
                                            </td>
                                            <!-- Judul & Client -->
                                            <td class="px-6 py-4">
                                                <div class="font-bold text-slate-700">{{ $task->title }}</div>
                                                <div class="text-[10px] text-slate-400 mt-0.5">Oleh: {{ $task->client->name }}</div>
                                            </td>
                                            <!-- Prioritas -->
                                            <td class="px-6 py-4">
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                                    {{ $task->priority == 'Urgent' ? 'bg-red-150 text-red-800 pulse-urgent' : '' }}
                                                    {{ $task->priority == 'High' ? 'bg-orange-100 text-orange-800 pulse-high' : '' }}
                                                    {{ $task->priority == 'Medium' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                    {{ $task->priority == 'Low' ? 'bg-green-100 text-green-800' : '' }}
                                                ">
                                                    {{ $task->priority }}
                                                </span>
                                            </td>
                                            <!-- Penugasan Worker -->
                                            <td class="px-6 py-4">
                                                <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="flex items-center gap-1.5">
                                                    @csrf
                                                    @method('PATCH')
                                                    <!-- Sediakan data wajib lainnya untuk controller laravel -->
                                                    <input type="hidden" name="title" value="{{ $task->title }}">
                                                    <input type="hidden" name="description" value="{{ $task->description }}">
                                                    <input type="hidden" name="priority" value="{{ $task->priority }}">
                                                    <input type="hidden" name="deadline" value="{{ $task->deadline }}">
                                                    <input type="hidden" name="status" value="{{ $task->status }}">

                                                    <select name="worker_id" onchange="this.form.submit()" class="text-xs rounded-lg border-slate-200 py-1.5 focus:border-indigo-500 focus:ring-indigo-500 bg-white">
                                                        <option value="" {{ is_null($task->worker_id) ? 'selected' : '' }}>-- Belum Ditunjuk --</option>
                                                        @foreach($workers as $worker)
                                                            <option value="{{ $worker->id }}" {{ $task->worker_id == $worker->id ? 'selected' : '' }}>
                                                                {{ $worker->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </form>
                                            </td>
                                            <!-- Status & Progress -->
                                            <td class="px-6 py-4">
                                                <div class="flex items-center gap-2 mb-1.5">
                                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                                        {{ $task->status == 'Pending' ? 'bg-amber-100 text-amber-800' : '' }}
                                                        {{ $task->status == 'On Progress' ? 'bg-blue-100 text-blue-800' : '' }}
                                                        {{ $task->status == 'Review' ? 'bg-purple-100 text-purple-800' : '' }}
                                                        {{ $task->status == 'Completed' ? 'bg-green-100 text-green-800' : '' }}
                                                    ">
                                                        {{ $task->status }}
                                                    </span>
                                                    <span class="font-bold text-slate-500">{{ $task->progress }}%</span>
                                                </div>
                                                <div class="w-28 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                                    <div class="bg-indigo-600 h-1.5 rounded-full" style="width: {{ $task->progress }}%"></div>
                                                </div>
                                            </td>
                                            <!-- Aksi Lengkap Admin -->
                                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                                <div class="flex justify-center items-center gap-2">
                                                    <a href="{{ route('tasks.show', $task->id) }}" class="p-1.5 bg-blue-50 text-blue-600 hover:bg-blue-100 rounded-md transition" title="Lihat Detail">
                                                        <i class="fa-solid fa-eye text-sm"></i>
                                                    </a>
                                                    <a href="{{ route('tasks.edit', $task->id) }}" class="p-1.5 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 rounded-md transition" title="Kelola Lengkap">
                                                        <i class="fa-solid fa-pen-to-square text-sm"></i>
                                                    </a>
                                                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tugas ini secara permanen?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="p-1.5 bg-red-50 text-red-600 hover:bg-red-100 rounded-md transition" title="Hapus Tugas">
                                                            <i class="fa-solid fa-trash-can text-sm"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                                <i class="fa-regular fa-folder-open text-3xl mb-2.5 block text-slate-300"></i>
                                                Belum ada request pekerjaan di dalam sistem.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                @elseif($roleName === 'Client')
                    <!-- ==================== B. DASHBOARD SIMPEL CLIENT ==================== -->
                    <div class="bg-white rounded-2xl border border-slate-150 shadow-sm overflow-hidden mb-8">
                        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                            <div>
                                <h3 class="text-base font-bold text-slate-800">Daftar Permintaan Pekerjaan (Requests) Anda</h3>
                                <p class="text-xs text-slate-400">Kelola dan pantau seluruh request pekerjaan yang sudah Anda kirimkan.</p>
                            </div>
                            <a href="{{ route('tasks.create') }}" class="px-4 py-2 bg-indigo-600 text-white hover:bg-indigo-700 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                                <i class="fa-solid fa-plus text-xs"></i> Buat Request Baru
                            </a>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead>
                                    <tr class="bg-slate-50 text-slate-500 font-bold border-b border-slate-100">
                                        <th class="px-6 py-3.5">No. Request</th>
                                        <th class="px-6 py-3.5">Judul Pekerjaan</th>
                                        <th class="px-6 py-3.5">Tingkat Prioritas</th>
                                        <th class="px-6 py-3.5">PIC Worker</th>
                                        <th class="px-6 py-3.5">Status & Progress</th>
                                        <th class="px-6 py-3.5 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($tasks as $task)
                                        <tr class="hover:bg-slate-50/50 transition">
                                            <td class="px-6 py-4 font-bold text-slate-800 whitespace-nowrap">{{ $task->task_number }}</td>
                                            <td class="px-6 py-4 font-semibold text-slate-700">{{ $task->title }}</td>
                                            <td class="px-6 py-4">
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                                    {{ $task->priority == 'Urgent' ? 'bg-red-100 text-red-800' : '' }}
                                                    {{ $task->priority == 'High' ? 'bg-orange-100 text-orange-800' : '' }}
                                                    {{ $task->priority == 'Medium' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                    {{ $task->priority == 'Low' ? 'bg-green-100 text-green-800' : '' }}
                                                ">
                                                    {{ $task->priority }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-slate-500">
                                                {{ $task->worker ? $task->worker->name : 'Belum Ditunjuk' }}
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center gap-2 mb-1">
                                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                                        {{ $task->status == 'Pending' ? 'bg-amber-100 text-amber-800' : '' }}
                                                        {{ $task->status == 'On Progress' ? 'bg-blue-100 text-blue-800' : '' }}
                                                        {{ $task->status == 'Review' ? 'bg-purple-100 text-purple-800' : '' }}
                                                        {{ $task->status == 'Completed' ? 'bg-green-100 text-green-800' : '' }}
                                                    ">
                                                        {{ $task->status }}
                                                    </span>
                                                    <span class="font-bold text-slate-500">{{ $task->progress }}%</span>
                                                </div>
                                                <div class="w-24 bg-slate-100 rounded-full h-1 overflow-hidden">
                                                    <div class="bg-indigo-600 h-1 rounded-full" style="width: {{ $task->progress }}%"></div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                                <div class="flex justify-center items-center gap-2">
                                                    <a href="{{ route('tasks.show', $task->id) }}" class="p-1.5 bg-blue-50 text-blue-600 hover:bg-blue-100 rounded-md transition" title="Lihat Detail">
                                                        <i class="fa-solid fa-eye text-sm"></i>
                                                    </a>
                                                    @if($task->status == 'Pending')
                                                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan/menghapus tugas ini?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="p-1.5 bg-red-50 text-red-600 hover:bg-red-100 rounded-md transition" title="Batalkan Request">
                                                                <i class="fa-solid fa-xmark text-sm"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                                <i class="fa-regular fa-paper-plane text-3xl mb-2.5 block text-slate-350"></i>
                                                Anda belum mengirim request pekerjaan apapun.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                @elseif($roleName === 'Worker')
                    <!-- ==================== C. DASHBOARD UTAMA WORKER (PEKERJAAN) ==================== -->
                    <div class="bg-white rounded-2xl border border-slate-150 shadow-sm overflow-hidden mb-8">
                        <div class="px-6 py-4 border-b border-slate-100">
                            <h3 class="text-base font-bold text-slate-800">Papan Tugas & Pekerjaan Saya</h3>
                            <p class="text-xs text-slate-400">Kelola progress pekerjaan Anda atau lihat tugas pending yang siap diambil.</p>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead>
                                    <tr class="bg-slate-50 text-slate-500 font-bold border-b border-slate-100">
                                        <th class="px-6 py-3.5">No. Tugas</th>
                                        <th class="px-6 py-3.5">Judul Pekerjaan & Client</th>
                                        <th class="px-6 py-3.5">Prioritas</th>
                                        <th class="px-6 py-3.5">Batas Deadline</th>
                                        <th class="px-6 py-3.5">Update Status & Progress</th>
                                        <th class="px-6 py-3.5 text-center font-semibold">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($tasks as $task)
                                        @php
                                            $isAssigned = ($task->worker_id === Auth::id());
                                        @endphp
                                        <tr class="hover:bg-slate-50/50 transition">
                                            <!-- No. Tugas -->
                                            <td class="px-6 py-4 font-bold text-slate-800 whitespace-nowrap">{{ $task->task_number }}</td>
                                            <!-- Judul & Client -->
                                            <td class="px-6 py-4">
                                                <div class="font-bold text-slate-700">{{ $task->title }}</div>
                                                <div class="text-[10px] text-slate-400 mt-0.5">Client: {{ $task->client->name }}</div>
                                            </td>
                                            <!-- Prioritas -->
                                            <td class="px-6 py-4">
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                                    {{ $task->priority == 'Urgent' ? 'bg-red-100 text-red-800' : '' }}
                                                    {{ $task->priority == 'High' ? 'bg-orange-100 text-orange-800' : '' }}
                                                    {{ $task->priority == 'Medium' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                    {{ $task->priority == 'Low' ? 'bg-green-100 text-green-800' : '' }}
                                                ">
                                                    {{ $task->priority }}
                                                </span>
                                            </td>
                                            <!-- Deadline -->
                                            <td class="px-6 py-4 text-slate-500 whitespace-nowrap">
                                                <i class="fa-regular fa-calendar-days mr-1 text-slate-400"></i>
                                                {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}
                                            </td>
                                            <!-- Status & Progress Slider (Bisa langsung diubah jika di-assign) -->
                                            <td class="px-6 py-4 min-w-[200px]">
                                                @if($isAssigned)
                                                    <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="space-y-2">
                                                        @csrf
                                                        @method('PATCH')
                                                        
                                                        <div class="flex items-center gap-2">
                                                            <!-- Select Status -->
                                                            <select name="status" onchange="this.form.submit()" class="text-[10px] font-bold rounded-lg border-slate-200 py-1.5 focus:border-indigo-500 focus:ring-indigo-500 bg-white">
                                                                <option value="On Progress" {{ $task->status == 'On Progress' ? 'selected' : '' }}>On Progress</option>
                                                                <option value="Review" {{ $task->status == 'Review' ? 'selected' : '' }}>Review</option>
                                                                <option value="Completed" {{ $task->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                                                            </select>
                                                            
                                                            <!-- Input Progress Persen -->
                                                            <div class="flex items-center gap-1.5">
                                                                <input type="number" name="progress" min="0" max="100" value="{{ $task->progress }}" onchange="this.form.submit()" class="w-14 rounded-lg border-slate-200 py-1 text-xs text-center font-bold text-indigo-600 focus:border-indigo-500 focus:ring-indigo-500">
                                                                <span class="font-bold text-slate-500">%</span>
                                                            </div>
                                                        </div>
                                                    </form>
                                                @else
                                                    <!-- Jika bukan di-assign ke dirinya, cuman tampilkan status -->
                                                    <span class="px-2.5 py-1 rounded bg-amber-50 text-amber-700 text-[10px] font-black uppercase tracking-wider">
                                                        <i class="fa-solid fa-triangle-exclamation mr-1"></i> Tersedia (Pending)
                                                    </span>
                                                @endif
                                            </td>
                                            <!-- Aksi Worker -->
                                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                                <div class="flex justify-center items-center gap-2">
                                                    <a href="{{ route('tasks.show', $task->id) }}" class="p-1.5 bg-blue-50 text-blue-600 hover:bg-blue-100 rounded-md transition" title="Lihat Detail">
                                                        <i class="fa-solid fa-eye text-sm"></i>
                                                    </a>
                                                    @if($isAssigned)
                                                        <a href="{{ route('tasks.edit', $task->id) }}" class="p-1.5 bg-emerald-50 text-emerald-600 hover:bg-emerald-100 rounded-md transition" title="Update Form Progress">
                                                            <i class="fa-solid fa-sliders text-sm"></i>
                                                        </a>
                                                    @else
                                                        <!-- Tombol Ambil Tugas Jika Masih Pending -->
                                                        @if(Auth::user()->hasRole('Admin') == false)
                                                            <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                                                                @csrf
                                                                @method('PATCH')
                                                                <!-- Menyediakan data default -->
                                                                <input type="hidden" name="title" value="{{ $task->title }}">
                                                                <input type="hidden" name="description" value="{{ $task->description }}">
                                                                <input type="hidden" name="priority" value="{{ $task->priority }}">
                                                                <input type="hidden" name="deadline" value="{{ $task->deadline }}">
                                                                <input type="hidden" name="status" value="On Progress">
                                                                <input type="hidden" name="worker_id" value="{{ Auth::id() }}">

                                                                <button type="submit" class="px-2.5 py-1.5 bg-indigo-600 text-white hover:bg-indigo-700 rounded-lg font-bold text-[10px] uppercase transition shadow-sm">
                                                                    Ambil Tugas
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                                <i class="fa-solid fa-clipboard-list text-3xl mb-2.5 block text-slate-300"></i>
                                                Belum ada penugasan atau tugas baru yang tersedia untuk dikerjakan.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            @endauth

        </div>
    </div>
</x-app-layout>