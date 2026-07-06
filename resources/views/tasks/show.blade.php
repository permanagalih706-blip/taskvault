<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-extrabold text-xl text-slate-800 leading-tight">
                <i class="fa-solid fa-circle-info text-indigo-600 mr-2"></i>{{ __('Detail Permintaan Pekerjaan') }}
            </h2>
            <a href="{{ route('tasks.index') }}" class="inline-flex items-center px-4 py-2 bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-700 rounded-xl text-xs font-bold uppercase transition">
                <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-slate-200 p-6 sm:p-8">
                
                <!-- Header Detail Tugas -->
                <div class="flex flex-col md:flex-row md:items-center md:justify-between border-b border-slate-100 pb-6 mb-6 gap-4">
                    <div>
                        <span class="text-xs font-black uppercase tracking-widest text-indigo-600">{{ $task->task_number }}</span>
                        <h1 class="text-2xl font-black text-slate-850 mt-1 leading-tight">{{ $task->title }}</h1>
                    </div>
                    <div class="flex flex-wrap gap-2.5">
                        <span class="px-3.5 py-1.5 text-xs font-black rounded-full uppercase tracking-wider
                            {{ $task->priority == 'Urgent' ? 'bg-red-100 text-red-800 ring-2 ring-red-50' : '' }}
                            {{ $task->priority == 'High' ? 'bg-orange-100 text-orange-800' : '' }}
                            {{ $task->priority == 'Medium' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $task->priority == 'Low' ? 'bg-green-100 text-green-800' : '' }}
                        ">
                            Prioritas: {{ $task->priority }}
                        </span>
                        <span class="px-3.5 py-1.5 text-xs font-black rounded-lg uppercase tracking-wider
                            {{ $task->status == 'Pending' ? 'bg-amber-100 text-amber-800' : '' }}
                            {{ $task->status == 'On Progress' ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $task->status == 'Review' ? 'bg-purple-100 text-purple-800' : '' }}
                            {{ $task->status == 'Completed' ? 'bg-green-100 text-green-800' : '' }}
                        ">
                            Status: {{ $task->status }}
                        </span>
                    </div>
                </div>

                <!-- Deskripsi Pekerjaan -->
                <div class="mb-8">
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-3">
                        <i class="fa-solid fa-align-left mr-1.5"></i> Deskripsi Kebutuhan / Brief Pekerjaan
                    </h3>
                    <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 text-slate-700 text-sm whitespace-pre-line leading-relaxed">
                        {{ $task->description }}
                    </div>
                </div>

                <!-- Lampiran Dokumen -->
                <div class="mb-8 p-5 bg-indigo-50/50 rounded-2xl border border-indigo-100/50">
                    <h3 class="text-xs font-black text-indigo-900 uppercase tracking-widest mb-3">
                        <i class="fa-solid fa-paperclip mr-1.5"></i> Berkas Lampiran / Brief Dokumen
                    </h3>
                    @if($task->attachment)
                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between bg-white p-4 rounded-xl border border-indigo-100 shadow-sm gap-3">
                            <div class="flex items-center space-x-3 min-w-0">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 text-lg">
                                    <i class="fa-regular fa-file-pdf"></i>
                                </div>
                                <div class="min-w-0">
                                    <span class="text-sm font-bold text-slate-700 block truncate max-w-xs md:max-w-lg">
                                        {{ basename($task->attachment) }}
                                    </span>
                                    <span class="text-[10px] text-slate-400">Lampiran Pekerjaan</span>
                                </div>
                            </div>
                            <a href="{{ asset('storage/' . $task->attachment) }}" target="_blank" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold uppercase transition btn-interactive">
                                <i class="fa-solid fa-download mr-1.5"></i> Unduh Berkas
                            </a>
                        </div>
                    @else
                        <p class="text-xs text-slate-450 italic">
                            <i class="fa-solid fa-circle-info mr-1"></i> Tidak ada berkas/dokumen lampiran yang diunggah.
                        </p>
                    @endif
                </div>

                <!-- Progress Pengerjaan -->
                <div class="mb-8 border-b border-slate-100 pb-8">
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-3">
                        <i class="fa-solid fa-chart-line mr-1.5"></i> Progress Penyelesaian Kerja
                    </h3>
                    <div class="flex items-center space-x-4">
                        <div class="flex-1 bg-slate-100 rounded-full h-3.5 relative overflow-hidden">
                            <div class="bg-indigo-600 h-3.5 rounded-full transition-all duration-500" style="width: {{ $task->progress }}%"></div>
                        </div>
                        <span class="text-xl font-black text-indigo-600">{{ $task->progress }}%</span>
                    </div>
                </div>

                <!-- Detil Metadata / Informasi Tambahan -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs text-slate-500 font-medium">
                    <div class="space-y-3.5">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-user-tie text-slate-400 text-sm w-5"></i>
                            <div>
                                <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Client Pemilik</span>
                                <span class="text-slate-700 font-bold text-sm">{{ $task->client->name }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-user-gear text-slate-400 text-sm w-5"></i>
                            <div>
                                <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">PIC Worker (Pekerja)</span>
                                @if($task->worker)
                                    <div class="flex items-center gap-1.5 mt-0.5">
                                        <img src="{{ $task->worker->profile_picture_url }}" class="h-5 w-5 rounded-full object-cover">
                                        <span class="text-slate-700 font-bold text-sm">{{ $task->worker->name }}</span>
                                    </div>
                                @else
                                    <span class="text-slate-450 italic font-bold">Belum Ada Personel</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="space-y-3.5 md:text-right flex flex-col md:items-end justify-start">
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Tanggal Masuk Request</span>
                            <span class="text-slate-700 font-bold text-sm">{{ $task->created_at->format('d F Y (H:i)') }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Batas Waktu (Deadline)</span>
                            <span class="text-red-500 font-black text-sm"><i class="fa-regular fa-calendar-xmark mr-1"></i> {{ \Carbon\Carbon::parse($task->deadline)->format('d F Y') }}</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>