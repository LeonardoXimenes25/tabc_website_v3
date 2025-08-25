<x-filament-panels::page>
    <!-- Stats Cards - 2x2 Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
    <!-- Jemaat Card -->
    <x-filament::card class="bg-white shadow-lg border-0 rounded-xl h-full">
        <div class="p-5 flex items-center gap-4">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <div>
                <div class="text-sm text-gray-500 font-medium">Sarani</div>
                <div class="text-2xl font-bold text-gray-800">{{ \App\Models\Profile::count() }}</div>
            </div>
        </div>
    </x-filament::card>

    <!-- Artikel Card -->
    <x-filament::card class="bg-white shadow-lg border-0 rounded-xl h-full">
        <div class="p-5 flex items-center gap-4">
            <div class="p-3 rounded-full bg-green-100 text-green-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                </svg>
            </div>
            <div>
                <div class="text-sm text-gray-500 font-medium">Total Artigu Espiritual</div>
                <div class="text-2xl font-bold text-gray-800">{{ \App\Models\Article::count() }}</div>
            </div>
        </div>
    </x-filament::card>

     <!-- Artikel Card -->
    <x-filament::card class="bg-white shadow-lg border-0 rounded-xl h-full">
        <div class="p-5 flex items-center gap-4">
            <div class="p-3 rounded-full bg-green-100 text-green-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                </svg>
            </div>
            <div>
                <div class="text-sm text-gray-500 font-medium">Total Letra Musika</div>
                <div class="text-2xl font-bold text-gray-800">{{ \App\Models\Song::count() }}</div>
            </div>
        </div>
    </x-filament::card>

    <!-- Jadwal Ibadah Card -->
    <x-filament::card class="bg-white shadow-lg border-0 rounded-xl h-full">
        <div class="p-5 flex items-center gap-4">
            <div class="p-3 rounded-full bg-indigo-100 text-indigo-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <div>
                <div class="text-sm text-gray-500 font-medium">Total Misa</div>
                <div class="text-2xl font-bold text-gray-800">{{ \App\Models\Worship::count() }}</div>
            </div>
        </div>
    </x-filament::card>

    <!-- Doa Rabu Card -->
    <x-filament::card class="bg-white shadow-lg border-0 rounded-xl h-full">
        <div class="p-5 flex items-center gap-4">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                </svg>
            </div>
            <div>
                <div class="text-sm text-gray-500 font-medium">Total Kultu</div>
                <div class="text-2xl font-bold text-gray-800">{{ \App\Models\Fellowship::count() }}</div>
            </div>
        </div>
    </x-filament::card>
</div>


    <!-- Rest of your content remains the same -->
    <!-- Content Section -->
    
</x-filament-panels::page>