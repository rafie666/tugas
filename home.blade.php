<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Class Website</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-purple-100 min-h-screen flex flex-col">
  <!-- Navbar -->
  <nav class="flex items-center justify-between px-8 py-4 bg-white shadow-md">
    <div class="flex items-center space-x-2">
      <span class="text-2xl font-bold text-purple-700">MyClass</span>
    </div>
    <div class="space-x-6">
      <a href="#" class="text-gray-700 hover:text-purple-700 font-medium">Home</a>
      <a href="#" class="text-gray-700 hover:text-purple-700 font-medium">Features</a>
      <a href="#" class="text-gray-700 hover:text-purple-700 font-medium">About</a>
      <a href="#" class="text-gray-700 hover:text-purple-700 font-medium">Contact</a>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="flex-1 flex flex-col items-center justify-center text-center px-4">
    <h1 class="text-5xl md:text-6xl font-extrabold text-purple-800 mb-4 drop-shadow-lg">
      Welcome to <span class="text-blue-600">My Class Website</span>
    </h1>
    <p class="text-lg md:text-xl text-gray-700 mb-8 max-w-2xl">
      Platform sederhana berbasis Laravel & Inertia.js untuk mendukung pembelajaran dan kolaborasi kelas. Jelajahi fitur-fitur menarik yang kami sediakan!
    </p>
    <div class="flex flex-col md:flex-row gap-4 justify-center">
      <a href="#" class="px-8 py-3 bg-purple-700 text-white rounded-full font-semibold shadow-lg hover:bg-purple-800 transition">Get Started</a>
      <a href="#" class="px-8 py-3 bg-white border border-purple-700 text-purple-700 rounded-full font-semibold hover:bg-purple-50 transition">Learn More</a>
    </div>
  </section>

  <!-- Features Section -->
  <section class="py-16 bg-white">
    <div class="max-w-5xl mx-auto px-4">
      <h2 class="text-3xl font-bold text-center text-purple-800 mb-10">Fitur Unggulan</h2>
      <div class="grid md:grid-cols-3 gap-8">
        <div class="bg-purple-50 rounded-xl p-6 shadow hover:shadow-lg transition">
          <div class="text-4xl mb-4 text-purple-700">📚</div>
          <h3 class="font-semibold text-xl mb-2">Materi Interaktif</h3>
          <p class="text-gray-600">Akses materi pembelajaran yang mudah dan interaktif untuk menunjang proses belajar.</p>
        </div>
        <div class="bg-blue-50 rounded-xl p-6 shadow hover:shadow-lg transition">
          <div class="text-4xl mb-4 text-blue-700">🤝</div>
          <h3 class="font-semibold text-xl mb-2">Kolaborasi Siswa</h3>
          <p class="text-gray-600">Fitur diskusi dan kolaborasi antar siswa untuk meningkatkan pemahaman bersama.</p>
        </div>
        <div class="bg-green-50 rounded-xl p-6 shadow hover:shadow-lg transition">
          <div class="text-4xl mb-4 text-green-700">⚡</div>
          <h3 class="font-semibold text-xl mb-2">Akses Cepat</h3>
          <p class="text-gray-600">Dibangun dengan teknologi modern untuk akses yang cepat dan responsif di berbagai perangkat.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-white border-t mt-8 py-6 text-center text-gray-500">
    &copy; {{ date('Y') }} My Class Website. All rights reserved.
  </footer>
</body>
</html>