<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Request Pekerjaan Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 p-6">
                
                <form action="{{ route('tasks.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700">Judul Pekerjaan / Project</label>
                        <input type="text" name="title" id="title" required value="{{ old('title') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi Lengkap Kebutuhan</label>
                        <textarea name="description" id="description" rows="5" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('description') }}</textarea>
                        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="priority" class="block text-sm font-medium text-gray-700">Tingkat Prioritas</label>
                            <select name="priority" id="priority" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="Low">Low (Biasa)</option>
                                <option value="Medium" selected>Medium (Sedang)</option>
                                <option value="High">High (Penting)</option>
                                <option value="Urgent">Urgent (Sangat Darurat)</option>
                            </select>
                        </div>

                        <div>
                            <label for="deadline" class="block text-sm font-medium text-gray-700">Batas Tenggat Waktu (Deadline)</label>
                            <input type="date" name="deadline" id="deadline" required value="{{ old('deadline') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            @error('deadline') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-md border border-dashed border-gray-300">
                        <label for="attachment" class="block text-sm font-bold text-gray-700 mb-1">Dokumen Lampiran / Brief (Opsional)</label>
                        <p class="text-xs text-gray-500 mb-2">Format dokumen yang diizinkan: PDF, Word, ZIP, JPG, PNG (Maksimal 5MB)</p>
                        <input type="file" name="attachment" id="attachment" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        @error('attachment') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end space-x-3 pt-4 border-t">
                        <a href="{{ route('tasks.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-xs font-bold uppercase tracking-widest hover:bg-gray-300 transition">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-xs font-bold uppercase tracking-widest hover:bg-indigo-700 shadow-sm transition">Kirim Request</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>