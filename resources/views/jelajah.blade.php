@extends('app')

@section('title', 'Jelajah')

@section('content')

<div class="text-center mb-10">
    <h1 class="text-3xl font-bold text-green-600 mb-4">
        Menghubungkan Hati, Berbagi Kepedulian
    </h1>
    <p class="text-gray-600 max-w-2xl mx-auto">
        Temukan panti asuhan, rumah tahfidz, dan komunitas sosial di sekitarmu yang membutuhkan bantuan mendesak. Siapa pun bisa menginformasikan, siapa pun bisa mengulurkan tangan tanpa sekat.
    </p>
</div>

@if(session('success'))
    <div class="mb-6 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded">
        {{ session('success') }}
    </div>
@endif

@if($campaigns->isEmpty())
    <div class="bg-white shadow rounded p-6 text-center">
        <p class="text-gray-700">Belum ada tempat yang terdaftar. Silakan daftarkan tempat baru melalui tombol <strong>Daftarkan Tempat</strong>.</p>
    </div>
@else
    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @foreach($campaigns as $campaign)
            <div class="bg-white rounded-lg shadow p-6 flex flex-col justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 mb-2">{{ $campaign->title }}</h2>
                    <p class="text-gray-600 mb-4">{{ $campaign->description ? \Illuminate\Support\Str::limit($campaign->description, 120, '...') : '-' }}</p>
                    <div class="text-sm text-gray-500 mb-2">Deadline: {{ \Carbon\Carbon::parse($campaign->deadline)->format('d M Y') }}</div>
                    <div class="text-sm text-gray-500">Terkumpul: Rp {{ number_format($campaign->collected_donation ?? 0, 0, ',', '.') }} / Rp {{ number_format($campaign->target_donation, 0, ',', '.') }}</div>
                </div>
                <a href="{{ route('campaigns.show', $campaign) }}" class="mt-6 inline-block text-sm font-semibold text-indigo-600 hover:text-indigo-800">Lihat detail &rarr;</a>
            </div>
        @endforeach
    </div>
@endif

@endsection