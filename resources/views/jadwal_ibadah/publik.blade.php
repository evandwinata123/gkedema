<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jadwal Ibadah - GK Edema</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">
    <div class="min-h-screen">
        <div class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <h1 class="text-2xl font-bold text-gray-800">Jadwal Ibadah GK Edema</h1>
                <p class="text-gray-500">Jadwal ibadah yang akan datang</p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($jadwal->count() > 0)
                    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        @foreach($jadwal as $j)
                        <div class="border rounded-lg p-6 hover:shadow-lg transition">
                            <div class="text-sm text-blue-600 font-semibold mb-2">{{ $j->jenis_ibadah }}</div>
                            <h3 class="text-lg font-bold text-gray-800 mb-2">{{ $j->judul }}</h3>
                            <div class="space-y-2 text-sm text-gray-600">
                                <p>📅 {{ $j->tanggal->format('l, d F Y') }}</p>
                                <p>⏰ {{ $j->waktu->format('H:i') }} WIB</p>
                                <p>📍 {{ $j->tempat }}</p>
                                @if($j->pengkhotbah)
                                <p>🙏 Pengkhotbah: {{ $j->pengkhotbah }}</p>
                                @endif
                                @if($j->keterangan)
                                <p class="text-gray-500 italic">{{ $j->keterangan }}</p>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-center text-gray-500 py-8">Belum ada jadwal ibadah yang akan datang.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>
</html>