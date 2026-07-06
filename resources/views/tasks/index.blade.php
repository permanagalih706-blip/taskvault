<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-extrabold text-xl text-slate-800 leading-tight">
                    <i class="fa-solid fa-list-check text-indigo-600 mr-2"></i>{{ __('Semua Daftar Tugas') }}
                </h2>
                <p class="text-xs text-slate-400 mt-1">Grup dan lacak seluruh request pekerjaan di satu antarmuka.</p>
            </div>
            @if(Auth::user()->hasRole('Client'))
                <a href="{{ route('tasks.create') }}" class="inline-flex items-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold uppercase transition shadow-sm hover:shadow">
                    <i class="fa-solid fa-plus mr-1.5 text-xs"></i> Buat Request Baru
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 sm:p-8">
                    @if($tasks->isEmpty())
                        <div class="text-center py-16 text-slate-400">
                            <i class="fa-regular fa-clipboard text-5xl mb-4 text-slate-200"></i>
                            <p class="font-semibold text-sm">Belum ada request pekerjaan saat ini.</p>
                            <p class="text-xs text-slate-400 mt-1">Daftar tugas akan muncul di sini setelah dibuat.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead>
                                    <tr class="bg-slate-50 text-slate-500 font-bold border-b border-slate-100">
                                        <th class="px-6 py-4">No. Request</th>
                                        <th class="px-6 py-4">Judul Pekerjaan</th>
                                        <th class="px-6 py-4">Tingkat Prioritas</th>
                                        <th class="px-6 py-4">Status</th>
                                        <th class="px-6 py-4">PIC Worker</th>
                                        <th class="px-6 py-4">Penyelesaian</th>
                                        <th class="px-6 py-4 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($tasks as $task)
                                        <tr class="hover:bg-slate-50/50 transition">
                                            <!-- Nomor Request -->
                                            <td class="px-6 py-4 font-bold text-slate-800 whitespace-nowrap">
                                                {{ $task->task_number }}
                                            </td>
                                            
                                            <!-- Judul Tugas -->
                                            <td class="px-6 py-4 font-semibold text-slate-700">
                                                {{ $task->title }}
                                            </td>
                                            
                                            <!-- Prioritas -->
                                            <td class="px-6 py-4">
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                                    {{ $task->priority == 'Urgent' ? 'bg-red-100 text-red-800' : '' }}
                                                    {{ $task->priority == 'High' ? 'bg-orange-100 text-orange-800' : '' }}
                                                    {{ $task->priority == 'Medium' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                    {{ $task->priority == 'Low' ? 'bg-green-100 text-green-800' : '' }}
                                                ">
                                                    <i class="fa-solid fa-circle text-[6px] mr-1.5
                                                        {{ $task->priority == 'Urgent' ? 'text-red-500' : '' }}
                                                        {{ $task->priority == 'High' ? 'text-orange-500' : '' }}
                                                        {{ $task->priority == 'Medium' ? 'text-yellow-500' : '' }}
                                                        {{ $task->priority == 'Low' ? 'text-green-500' : '' }}
                                                    "></i>{{ $task->priority }}
                                                </span>
                                            </td>
                                            
                                            <!-- Status -->
                                            <td class="px-6 py-4">
                                                <span class="px-2.5 py-1 rounded text-[10px] font-bold uppercase
                                                    {{ $task->status == 'Pending' ? 'bg-amber-100 text-amber-800' : '' }}
                                                    {{ $task->status == 'On Progress' ? 'bg-blue-100 text-blue-800' : '' }}
                                                    {{ $task->status == 'Review' ? 'bg-purple-100 text-purple-800' : '' }}
                                                    {{ $task->status == 'Completed' ? 'bg-green-100 text-green-800' : '' }}
                                                ">
                                                    {{ $task->status }}
                                                </span>
                                            </td>
                                            
                                            <!-- PIC Worker -->
                                            <td class="px-6 py-4 text-slate-500 font-medium">
                                                @if($task->worker)
                                                    <div class="flex items-center gap-1.5">
                                                        <img src="{{ $task->worker->profile_picture_url }}" class="h-5 w-5 rounded-full object-cover">
                                                        <span>{{ $task->worker->name }}</span>
                                                    </div>
                                                @else
                                                    <span class="text-slate-400 italic">Belum Ditunjuk</span>
                                                @endif
                                            </td>
                                            
                                            <!-- Progress -->
                                            <td class="px-6 py-4">
                                                <div class="flex items-center gap-2 mb-1">
                                                    <span class="font-bold text-slate-600">{{ $task->progress }}%</span>
                                                </div>
                                                <div class="w-24 bg-slate-100 rounded-full h-1 overflow-hidden">
                                                    <div class="bg-indigo-600 h-1 rounded-full" style="width: {{ $task->progress }}%"></div>
                                                </div>
                                            </td>
                                            
                                            <!-- Aksi -->
                                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                                <div class="flex justify-center items-center gap-2">
                                                    <!-- Detail -->
                                                    <a href="{{ route('tasks.show', $task->id) }}" class="p-1.5 bg-blue-50 text-blue-600 hover:bg-blue-100 rounded-md transition" title="Detail Lengkap">
                                                        <i class="fa-solid fa-eye text-sm"></i>
                                                    </a>
                                                    
                                                    <!-- Kelola / Update -->
                                                    @if(Auth::user()->hasRole('Admin'))
                                                        <a href="{{ route('tasks.edit', $task->id) }}" class="p-1.5 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 rounded-md transition" title="Kelola">
                                                            <i class="fa-solid fa-pen-to-square text-sm"></i>
                                                        </a>
                                                    @elseif(Auth::user()->hasRole('Worker') && $task->worker_id === Auth::id())
                                                        <a href="{{ route('tasks.edit', $task->id) }}" class="p-1.5 bg-emerald-50 text-emerald-600 hover:bg-emerald-100 rounded-md transition" title="Update Progress">
                                                            <i class="fa-solid fa-sliders text-sm"></i>
                                                        </a>
                                                    @endif

                                                    <!-- Hapus / Batalkan -->
                                                    @if(Auth::user()->hasRole('Admin') || (Auth::user()->hasRole('Client') && $task->client_id === Auth::id() && $task->status == 'Pending'))
                                                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus/membatalkan tugas ini?');" class="inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="p-1.5 bg-red-50 text-red-600 hover:bg-red-100 rounded-md transition" title="Hapus">
                                                                <i class="fa-solid fa-trash-can text-sm"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-6 border-t pt-4">
                            {{ $tasks->links() }}
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>