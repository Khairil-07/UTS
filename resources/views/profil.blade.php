@extends('app')

@section('title', 'Profil')

@section('content')

<div class="max-w-4xl mx-auto mt-10">

    <!-- Judul -->
    <div class="text-center mb-10">

        <h1 class="text-4xl font-bold text-indigo-600 mb-4">
            Visi & Misi Berbagi Kebaikan
        </h1>

        <p class="text-gray-600 leading-relaxed">
            Platform sosial yang membantu masyarakat untuk berbagi
            dan menyalurkan donasi kepada tempat yang membutuhkan.
        </p>

    </div>

    <!-- Visi -->
    <div class="bg-white shadow-md rounded-xl p-6 mb-8 border-l-4 border-indigo-600">

        <h2 class="text-2xl font-bold text-indigo-600 mb-3">
            🌍 Visi
        </h2>

        <p class="text-gray-700 leading-relaxed text-justify">
            Menjadi platform donasi sosial terpercaya yang mampu
            menghubungkan masyarakat dengan tempat-tempat yang membutuhkan bantuan,
            serta menciptakan budaya berbagi kebaikan demi kehidupan sosial
            yang lebih peduli dan sejahtera.
        </p>

    </div>

    <!-- Misi -->
    <div class="bg-white shadow-md rounded-xl p-6 border-l-4 border-pink-500">

        <h2 class="text-2xl font-bold text-pink-500 mb-3">
            🎯 Misi
        </h2>

        <ul class="list-disc pl-6 text-gray-700 leading-relaxed space-y-2">

            <li>
                Menyediakan platform donasi yang mudah, aman, dan transparan.
            </li>

            <li>
                Membantu masyarakat menyalurkan bantuan dengan cepat dan tepat sasaran.
            </li>

            <li>
                Meningkatkan rasa kepedulian sosial dan semangat berbagi kebaikan.
            </li>

            <li>
                Mendukung tempat-tempat yang membutuhkan bantuan agar mendapatkan perhatian masyarakat luas.
            </li>

        </ul>

    </div>

</div>

@endsection