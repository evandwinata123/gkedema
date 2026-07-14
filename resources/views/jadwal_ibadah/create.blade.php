<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Jadwal Ibadah') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('jadwal-ibadah.store') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Judul</label>
                                <input type="text" name="judul" value="{{ old('judul') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200" required>
                                @error('judul') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Jenis Ibadah</label>
                                <select name="jenis_ibadah" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200" required>
                                    <option value="">Pilih...</option>
                                    <option value="Ibadah Minggu" {{ old('jenis_ibadah') == 'Ibadah Minggu' ? 'selected' : '' }}>Ibadah Minggu</option>
                                    <option value="Ibadah Natal" {{ old('jenis_ibadah') == 'Ibadah Natal' ? 'selected' : '' }}>Ibadah Natal</option>
                                    <option value="Ibadah Paskah" {{ old('jenis_ibadah') == 'Ibadah Paskah' ? 'selected' : '' }}>Ibadah Paskah</option>
                                    <option value="Kebaktian Khusus" {{ old('jenis_ibadah') == 'Kebaktian Khusus' ? 'selected' : '' }}>Kebaktian Khusus</option>
                                    <option value="Ibadah Pemuda" {{ old('jenis_ibadah') == 'Ibadah Pemuda' ? 'selected' : '' }}>Ibadah Pemuda</option>
                                    <option value="Ibadah Wanita" {{ old('jenis_ibadah') == 'Ibadah Wanita' ? 'selected' : '' }}>Ibadah Wanita</option>
                                    <option value="Lainnya" {{ old('jenis_ibadah') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                                @error('jenis_ibadah') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal</label>
                                <input type="date" name="tanggal" value="{{ old('tanggal') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200" required>
                                @error('tanggal') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Waktu</label>
                                <input type="time" name="waktu" value="{{ old('waktu') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200" required>
                                @error('waktu') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tempat</label>
                                <input type="text" name="tempat" value="{{ old('tempat') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200" required>
                                @error('tempat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Pengkhotbah</label>
                                <input type="text" name="pengkhotbah" value="{{ old('pengkhotbah') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Keterangan</label>
                                <textarea name="keterangan" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200">{{ old('keterangan') }}</textarea>
                            </div>
                        </div>
                        <div class="flex justify-end mt-6">
                            <a href="{{ route('jadwal-ibadah.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 mr-2">Batal</a>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>