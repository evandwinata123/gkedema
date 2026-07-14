<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Barang Inventaris') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('inventaris.update', $inventaris) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Barang</label>
                                <input type="text" name="nama_barang" value="{{ old('nama_barang', $inventaris->nama_barang) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Kategori</label>
                                <select name="kategori" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200" required>
                                    <option value="Kursi" {{ old('kategori', $inventaris->kategori) == 'Kursi' ? 'selected' : '' }}>Kursi</option>
                                    <option value="Kipas Angin" {{ old('kategori', $inventaris->kategori) == 'Kipas Angin' ? 'selected' : '' }}>Kipas Angin</option>
                                    <option value="Alat Musik" {{ old('kategori', $inventaris->kategori) == 'Alat Musik' ? 'selected' : '' }}>Alat Musik</option>
                                    <option value="Sound System" {{ old('kategori', $inventaris->kategori) == 'Sound System' ? 'selected' : '' }}>Sound System</option>
                                    <option value="Proyektor" {{ old('kategori', $inventaris->kategori) == 'Proyektor' ? 'selected' : '' }}>Proyektor</option>
                                    <option value="Meja" {{ old('kategori', $inventaris->kategori) == 'Meja' ? 'selected' : '' }}>Meja</option>
                                    <option value="Lainnya" {{ old('kategori', $inventaris->kategori) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Jumlah</label>
                                <input type="number" name="jumlah" value="{{ old('jumlah', $inventaris->jumlah) }}" min="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Kondisi</label>
                                <select name="kondisi" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200" required>
                                    <option value="baik" {{ old('kondisi', $inventaris->kondisi) == 'baik' ? 'selected' : '' }}>Baik</option>
                                    <option value="rusak_ringan" {{ old('kondisi', $inventaris->kondisi) == 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                                    <option value="rusak_berat" {{ old('kondisi', $inventaris->kondisi) == 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Lokasi</label>
                                <input type="text" name="lokasi" value="{{ old('lokasi', $inventaris->lokasi) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Keterangan</label>
                                <textarea name="keterangan" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200">{{ old('keterangan', $inventaris->keterangan) }}</textarea>
                            </div>
                        </div>
                        <div class="flex justify-end mt-6">
                            <a href="{{ route('inventaris.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 mr-2">Batal</a>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>