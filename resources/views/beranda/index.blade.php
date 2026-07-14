<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Welcome -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800">Selamat Datang, {{ Auth::user()->name }}</h1>
                <p class="text-gray-500 mt-1">Sistem Informasi Gereja Kristen Efrata Dema</p>
            </div>

            <!-- Stat Cards Row 1 -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Total Jemaat -->
                <div class="bg-white rounded-2xl shadow-lg p-6 transform hover:scale-105 transition duration-300 border-l-4 border-yellow-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Jemaat</p>
                            <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalJemaat }}</p>
                            <p class="text-xs text-gray-400 mt-1">Jemaat terdaftar</p>
                        </div>
                        <div class="p-4 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-2xl shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <a href="{{ route('jemaat.index') }}" class="mt-4 inline-flex items-center text-sm text-yellow-600 hover:text-yellow-700 font-medium">
                        Lihat detail
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <!-- Kas Masuk & Keluar Gabungan -->
                <div class="bg-white rounded-2xl shadow-lg p-6 transform hover:scale-105 transition duration-300 border-l-4 border-red-500">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Kas Gereja</p>
                            <p class="text-2xl font-bold {{ $saldo >= 0 ? 'text-green-600' : 'text-red-600' }} mt-1">
                                Rp {{ number_format($saldo, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="p-4 bg-gradient-to-br from-red-400 to-red-600 rounded-2xl shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="flex justify-between items-center bg-gray-50 rounded-xl p-3">
                        <div class="text-center">
                            <p class="text-xs text-gray-500">Masuk</p>
                            <p class="text-sm font-bold text-green-600">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</p>
                        </div>
                        <div class="h-8 w-px bg-gray-300"></div>
                        <div class="text-center">
                            <p class="text-xs text-gray-500">Keluar</p>
                            <p class="text-sm font-bold text-red-600">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <a href="{{ route('keuangan.index') }}" class="mt-4 inline-flex items-center text-sm text-red-600 hover:text-red-700 font-medium">
                        Lihat detail
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <!-- Total Inventaris -->
                <div class="bg-white rounded-2xl shadow-lg p-6 transform hover:scale-105 transition duration-300 border-l-4 border-yellow-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Inventaris</p>
                            <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalInventaris }}</p>
                            <p class="text-xs text-gray-400 mt-1">Barang inventaris</p>
                        </div>
                        <div class="p-4 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-2xl shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                    </div>
                    <a href="{{ route('inventaris.index') }}" class="mt-4 inline-flex items-center text-sm text-yellow-600 hover:text-yellow-700 font-medium">
                        Lihat detail
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Row 2: Jadwal Ibadah -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-8">
                <div class="bg-gradient-to-r from-yellow-500 to-red-600 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="p-2 bg-white/20 rounded-xl">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-lg font-semibold text-white">Jadwal Ibadah Terdekat</h3>
                                <p class="text-sm text-white/80">Agenda ibadah yang akan datang</p>
                            </div>
                        </div>
                        <a href="{{ route('jadwal-ibadah.index') }}" class="px-4 py-2 bg-white/20 hover:bg-white/30 text-white text-sm font-medium rounded-lg transition duration-200">
                            Kelola Jadwal
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    @if($jadwalTerdekat->count() > 0)
                    <div class="space-y-4">
                        @foreach($jadwalTerdekat as $jadwal)
                        <div class="flex items-center bg-gradient-to-r from-yellow-50 to-red-50 rounded-xl p-4 hover:shadow-md transition duration-200">
                            <div class="flex-shrink-0 w-16 h-16 bg-gradient-to-br from-yellow-400 to-red-500 rounded-xl flex flex-col items-center justify-center text-white shadow-lg">
                                <span class="text-xs font-bold uppercase">{{ $jadwal->tanggal->format('M') }}</span>
                                <span class="text-xl font-bold leading-tight">{{ $jadwal->tanggal->format('d') }}</span>
                            </div>
                            <div class="ml-4 flex-1">
                                <div class="flex items-center gap-2">
                                    <h4 class="font-semibold text-gray-800">{{ $jadwal->judul }}</h4>
                                    <span class="px-2 py-0.5 bg-gradient-to-r from-yellow-400 to-red-500 text-white text-xs rounded-full">{{ $jadwal->jenis_ibadah }}</span>
                                </div>
                                <div class="flex flex-wrap gap-3 mt-2 text-sm text-gray-500">
                                    <span class="inline-flex items-center">
                                        <svg class="w-4 h-4 mr-1 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        {{ $jadwal->waktu->format('H:i') }} WIB
                                    </span>
                                    <span class="inline-flex items-center">
                                        <svg class="w-4 h-4 mr-1 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        {{ $jadwal->tempat }}
                                    </span>
                                    @if($jadwal->pengkhotbah)
                                    <span class="inline-flex items-center">
                                        <svg class="w-4 h-4 mr-1 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                        {{ $jadwal->pengkhotbah }}
                                    </span>
                                    @endif
                                </div>
                            </div>
                            <div class="flex-shrink-0 ml-2">
                                <span class="inline-flex px-3 py-1 bg-gradient-to-r from-yellow-400 to-red-500 text-white text-xs font-semibold rounded-full">
                                    {{ $jadwal->tanggal->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-8">
                        <div class="p-4 bg-gray-100 rounded-full inline-flex mb-3">
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <p class="text-gray-500 font-medium">Belum ada jadwal ibadah.</p>
                        <p class="text-gray-400 text-sm mt-1">Tambahkan jadwal ibadah baru untuk menampilkannya di sini.</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Info Footer -->
            <div class="text-center text-gray-400 text-sm">
                <p>&copy; {{ date('Y') }} GKEdema - Gereja Kristen Edema. All rights reserved.</p>
            </div>
        </div>
    </div>
</x-app-layout>