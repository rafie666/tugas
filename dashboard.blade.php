<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Welcome Card -->
            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-lg shadow-lg p-6 mb-6">
                <h3 class="text-xl font-semibold mb-2">Selamat Datang, {{ Auth::user()->name }}!</h3>
                <p class="text-sm">Dashboard ini menampilkan ringkasan aktivitas akun dan statistik penting.</p>
            </div>

            <!-- Grid Card Statistik -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Card 1 -->
                <div class="bg-white rounded-lg shadow p-5 hover:shadow-xl transition duration-300">
                    <div class="flex items-center space-x-4">
                        <div class="bg-blue-100 p-3 rounded-full">
                            <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h4l3 10 4-16 3 10h4"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Total Posts</p>
                            <p class="text-xl font-bold text-gray-800">128</p>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="bg-white rounded-lg shadow p-5 hover:shadow-xl transition duration-300">
                    <div class="flex items-center space-x-4">
                        <div class="bg-green-100 p-3 rounded-full">
                            <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Aktifitas Hari Ini</p>
                            <p class="text-xl font-bold text-gray-800">12</p>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="bg-white rounded-lg shadow p-5 hover:shadow-xl transition duration-300">
                    <div class="flex items-center space-x-4">
                        <div class="bg-yellow-100 p-3 rounded-full">
                            <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Tugas Selesai</p>
                            <p class="text-xl font-bold text-gray-800">76</p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Additional Section -->
            <div class="mt-8">
                <div class="bg-white rounded-lg shadow p-6 hover:shadow-xl transition duration-300">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Notifikasi Terbaru</h3>
                    <ul class="divide-y divide-gray-200">
                        <li class="py-2 flex justify-between">
                            <span>Pengguna baru mendaftar</span>
                            <span class="text-gray-400 text-sm">2 menit lalu</span>
                        </li>
                        <li class="py-2 flex justify-between">
                            <span>Server backup berhasil</span>
                            <span class="text-gray-400 text-sm">1 jam lalu</span>
                        </li>
                        <li class="py-2 flex justify-between">
                            <span>Update sistem tersedia</span>
                            <span class="text-gray-400 text-sm">3 jam lalu</span>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
