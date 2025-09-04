<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes float { 0%,100% { transform: translateY(0);} 50% { transform: translateY(-20px);} }
        @keyframes gradientBG { 0% {background-position:0% 50%;} 50% {background-position:100% 50%;} 100% {background-position:0% 50%;} }
        .bg-animated-gradient { background: linear-gradient(-45deg,#ee7752,#e73c7e,#23a6d5,#23d5ab); background-size:400% 400%; animation: gradientBG 15s ease infinite; }
    </style>
</head>
<body class="min-h-screen bg-animated-gradient flex items-center justify-center p-4">
    <div class="relative w-full max-w-md">
        <div class="bg-white/20 backdrop-blur-lg rounded-2xl shadow-2xl overflow-hidden transition-all duration-300 hover:shadow-3xl">
            <div class="p-8">
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-white mb-2">Welcome Back</h1>
                    <p class="text-white/80">Authenticate with your account</p>
                </div>

                <!-- FORM LOGIN -->
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="space-y-4">
                        <input type="email" name="email" placeholder="Email" class="w-full bg-white/20 text-white placeholder-white/50 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-white/50 focus:bg-white/30 transition" required>
                        <input type="password" name="password" placeholder="Password" class="w-full bg-white/20 text-white placeholder-white/50 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-white/50 focus:bg-white/30 transition" required>
                    </div>
                    <button type="submit" class="w-full mt-6 bg-white text-indigo-600 py-3 px-4 rounded-lg font-semibold hover:bg-white/90">Authenticate</button>
                </form>

                <div class="mt-4 text-center">
                    <a href="{{ route('password.request') }}" class="text-white/70 hover:text-white text-sm transition">Forgot your password?</a>
                </div>
            </div>
        </div>

        <div class="absolute -bottom-10 left-0 right-0 text-center">
            <p class="text-white/50 text-sm">Don't have an account? 
                <a href="{{ route('register') }}" class="text-white hover:underline">{{ __('Login') }} </a>
            </p>
        </div>
    </div>
</body>
</html>
