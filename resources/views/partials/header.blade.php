<header class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 shadow-lg">
    
    <div class="container mx-auto flex justify-between items-center p-5">

        <!-- Logo -->
        <div class="text-2xl font-extrabold text-white tracking-wide">
            ✨ Berbagi Kebaikan
        </div>

        <!-- Navigation -->
        <nav class="space-x-8 hidden md:flex">

            <a href="/" 
               class="text-white hover:text-yellow-300 transition duration-300 font-medium">
                Home
            </a>

            <a href="/profil" 
               class="text-white hover:text-yellow-300 transition duration-300 font-medium">
                Profil
            </a>
            
            <a href="{{ route('jelajah') }}" 
               class="text-white hover:text-yellow-300 transition duration-300 font-medium">
                Jelajah Tempat
            </a>


        </nav>

        <!-- Button -->
        <a href="{{ route('campaigns.create') }}"
           class="bg-yellow-400 text-gray-900 px-5 py-2 rounded-full font-semibold shadow-md hover:bg-yellow-300 hover:scale-105 transition duration-300">
            + Daftarkan Tempat
        </a>

    </div>

</header>