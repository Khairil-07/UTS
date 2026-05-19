@extends('app')

@section('title', 'Home')

@section('content')

<div class="bg-gradient-to-r from-indigo-100 to-purple-100 rounded-2xl shadow-lg p-10 mt-10 text-center">

    <h1 class="text-5xl font-extrabold text-indigo-700 mb-6">
        Selamat Datang di Berbagi Kebaikan
    </h1>

    <p class="text-gray-700 max-w-3xl mx-auto leading-relaxed text-lg mb-8">
        Mari berbagi kebaikan dan membantu sesama melalui platform sosial kami.
        Bersama-sama, kita bisa membuat dunia menjadi tempat yang lebih baik
        dengan memberikan bantuan kepada mereka yang membutuhkan.
    </p>

    <div class="flex justify-center gap-4">

        <a href="/jelajah"
           class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-500 transition duration-300 shadow-md">
            Jelajah Tempat
        </a>

    </div>

</div>

@endsection