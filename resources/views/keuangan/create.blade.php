<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Transaksi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('keuangan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal</label>
                                <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200" required>
                                @error('tanggal') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Jenis</label>
                                <select name="jenis" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200" required>
                                    <option value="">Pilih...</option>
                                    <option value="masuk" {{ old('jenis') == 'masuk' ? 'selected' : '' }}>Kas Masuk</option>
                                    <option value="keluar" {{ old('jenis') == 'keluar' ? 'selected' : '' }}>Kas Keluar</option>
                                </select>
                                @error('jenis') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Kategori</label>
                                <select name="kategori" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200" required>
                                    <option value="">Pilih...</option>
                                    <option value="Persembahan" {{ old('kategori') == 'Persembahan' ? 'selected' : '' }}>Persembahan</option>
                                    <option value="Kolekte" {{ old('kategori') == 'Kolekte' ? 'selected' : '' }}>Kolekte</option>
                                    <option value="Perpuluhan" {{ old('kategori') == 'Perpuluhan' ? 'selected' : '' }}>Perpuluhan</option>
                                    <option value="Biaya Listrik" {{ old('kategori') == 'Biaya Listrik' ? 'selected' : '' }}>Biaya Listrik</option>
                                    <option value="Biaya Air" {{ old('kategori') == 'Biaya Air' ? 'selected' : '' }}>Biaya Air</option>
                                    <option value="Biaya Operasional" {{ old('kategori') == 'Biaya Operasional' ? 'selected' : '' }}>Biaya Operasional</option>
                                    <option value="Donasi" {{ old('kategori') == 'Donasi' ? 'selected' : '' }}>Donasi</option>
                                    <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                                @error('kategori') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Jumlah (Rp)</label>
                                <input type="number" name="jumlah" value="{{ old('jumlah') }}" min="1" step="0.01" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200" required>
                                @error('jumlah') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Keterangan</label>
                                <textarea name="keterangan" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200">{{ old('keterangan') }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Bukti (opsional)</label>
                                <input type="file" name="bukti" class="mt-1 block w-full" accept="image/*,.pdf">
                                @error('bukti') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        <div class="flex justify-end mt-6">
                            <a href="{{ route('keuangan.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 mr-2">Batal</a>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>