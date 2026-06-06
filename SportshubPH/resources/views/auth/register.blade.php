<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — SportsHubPH</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased min-h-screen flex">

    {{-- LEFT PANEL --}}
    <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden">
        <img src="https://images.unsplash.com/photo-1574629810360-7efbbe195018?w=800&q=80"
             alt="Sports" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-br from-black/80 via-black/60 to-orange-950/80"></div>

        <div class="absolute inset-0 flex flex-col justify-between p-12 z-10">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-orange-400 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-orange-500/40">
                    <i class="fa-solid fa-bolt text-white"></i>
                </div>
                <span class="text-2xl font-black">SportsHub<span class="text-orange-400">PH</span></span>
            </a>

            <div>
                <div class="w-12 h-1 bg-orange-400 rounded-full mb-6"></div>
                <h2 class="text-4xl font-black leading-tight mb-4">
                    Join the Game.<br>
                    <span class="text-orange-400">For Free.</span>
                </h2>
                <p class="text-gray-300 text-lg leading-relaxed max-w-sm">
                    Create your profile, find your teammates, and start competing in the biggest sports community in the Philippines.
                </p>

                {{-- Feature list --}}
                <div class="mt-10 space-y-4">
                    @foreach([
                        ['fa-users-viewfinder', 'Get matched with players near you'],
                        ['fa-calendar-check', 'Schedule and join games instantly'],
                        ['fa-chart-line', 'Track your stats and progress'],
                        ['fa-map-location-dot', 'Discover venues around you'],
                    ] as [$icon, $text])
                    <div class="flex items-center gap-3 text-gray-300">
                        <div class="w-8 h-8 bg-orange-500/20 border border-orange-500/30 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid {{ $icon }} text-orange-400 text-xs"></i>
                        </div>
                        <span class="text-sm">{{ $text }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- RIGHT PANEL --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center px-6 py-12 relative overflow-y-auto">
        <div class="absolute top-0 right-0 w-96 h-96 bg-orange-500/5 rounded-full blur-3xl pointer-events-none"></div>

        <div class="w-full max-w-md relative z-10">

            {{-- Mobile Logo --}}
            <a href="{{ url('/') }}" class="flex items-center gap-3 mb-10 lg:hidden">
                <div class="w-9 h-9 bg-gradient-to-br from-orange-400 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-orange-500/40">
                    <i class="fa-solid fa-bolt text-white text-sm"></i>
                </div>
                <span class="text-xl font-black">SportsHub<span class="text-orange-400">PH</span></span>
            </a>

            {{-- Header --}}
            <div class="mb-10">
                <h1 class="text-3xl font-black mb-2">Create Account</h1>
                <p class="text-gray-500">Already have an account?
                    <a href="{{ route('login') }}" class="text-orange-400 hover:text-orange-300 font-semibold transition-colors">Sign in here</a>
                </p>
            </div>

            {{-- Form --}}
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                {{-- Name --}}
<div>
    <label class="block text-sm font-semibold text-gray-300 mb-2">
        <i class="fa-solid fa-user mr-2 text-orange-400"></i>Full Name
    </label>
    <input type="text" name="name" value="{{ old('name') }}" required autofocus
        placeholder="Juan dela Cruz"
        class="w-full bg-[#111111] border border-white/10 rounded-2xl px-5 py-4 text-white placeholder-gray-600 focus:outline-none focus:border-orange-500/50 focus:ring-2 focus:ring-orange-500/10 transition-all duration-200">
    @error('name')
        <p class="mt-2 text-red-400 text-xs flex items-center gap-1">
            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
        </p>
    @enderror
</div>

{{-- Email --}}
<div>
    <label class="block text-sm font-semibold text-gray-300 mb-2">
        <i class="fa-regular fa-envelope mr-2 text-orange-400"></i>Email Address
    </label>
    <input type="email" name="email" value="{{ old('email') }}" required
        placeholder="juan@example.com"
        class="w-full bg-[#111111] border border-white/10 rounded-2xl px-5 py-4 text-white placeholder-gray-600 focus:outline-none focus:border-orange-500/50 focus:ring-2 focus:ring-orange-500/10 transition-all duration-200">
    @error('email')
        <p class="mt-2 text-red-400 text-xs flex items-center gap-1">
            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
        </p>
    @enderror
</div>

                {{-- Password --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-2">
                        <i class="fa-solid fa-lock mr-2 text-orange-400"></i>Password
                    </label>
                    <div class="relative">
                        <input type="password" name="password" id="password" required
                            placeholder="Min. 8 characters"
                            class="w-full bg-[#111111] border border-white/10 rounded-2xl ...px-4 py-3.5 text-white placeholder-gray-600 focus:outline-none focus:border-orange-500/50 focus:ring-2 focus:ring-orange-500/10 transition-all duration-200 pr-12">
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-orange-400 transition-colors">
                            <i class="fa-regular fa-eye" id="eyeIcon1"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-2 text-red-400 text-xs flex items-center gap-1">
                            <i class="fa-solid fa-circle-exclamation"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-2">
                        <i class="fa-solid fa-lock mr-2 text-orange-400"></i>Confirm Password
                    </label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                            placeholder="Re-enter your password"
                            class="w-full bg-[#111111] border border-white/10 rounded-2xl px-4 py-3.5 text-white placeholder-gray-600 focus:outline-none focus:border-orange-500/50 focus:ring-2 focus:ring-orange-500/10 transition-all duration-200 pr-12">
                        <button type="button" onclick="togglePassword('password_confirmation', 'eyeIcon2')"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-orange-400 transition-colors">
                            <i class="fa-regular fa-eye" id="eyeIcon2"></i>
                        </button>
                    </div>
                </div>

                {{-- Sport Preference --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-2">
                        <i class="fa-solid fa-trophy mr-2 text-orange-400"></i>Favorite Sport
                    </label>
                    <select name="sport" class="w-full bg-[#111111] border border-white/10 rounded-2xl px-4 py-3.5 text-gray-400 focus:outline-none focus:border-orange-500/50 focus:ring-2 focus:ring-orange-500/10 transition-all duration-200 cursor-pointer">
                        <option value="">Select your sport</option>
                        <option value="basketball">🏀 Basketball</option>
                        <option value="football">⚽ Football</option>
                        <option value="volleyball">🏐 Volleyball</option>
                        <option value="soccer">🏈 Soccer</option>
                        <option value="badminton">🏸 Badminton</option>
                    </select>
                </div>

                {{-- Terms --}}
                <div class="flex items-start gap-3">
                    <input type="checkbox" name="terms" id="terms" required
                        class="w-4 h-4 mt-0.5 rounded border-white/20 bg-[#111111] text-orange-500 focus:ring-orange-500/30 focus:ring-2 cursor-pointer flex-shrink-0">
                    <label for="terms" class="text-sm text-gray-400 cursor-pointer leading-relaxed">
                        I agree to the
                        <a href="#" class="text-orange-400 hover:text-orange-300 transition-colors">Terms of Service</a>
                        and
                        <a href="#" class="text-orange-400 hover:text-orange-300 transition-colors">Privacy Policy</a>
                    </label>
                </div>

                {{-- Submit --}}
                <button type="submit"
                    class="w-full bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-400 hover:to-orange-500 text-white py-4 rounded-2xl font-bold text-lg transition-all duration-300 shadow-2xl shadow-orange-500/30 hover:shadow-orange-500/50 hover:-translate-y-0.5 mt-2">
                    <i class="fa-solid fa-user-plus mr-2"></i>
                    Create My Account
                </button>
            </form>

            {{-- Divider --}}
            <div class="flex items-center gap-4 my-8">
                <div class="flex-1 h-px bg-white/10"></div>
                <span class="text-gray-600 text-sm">or sign up with</span>
                <div class="flex-1 h-px bg-white/10"></div>
            </div>

            {{-- Social --}}
            <div class="grid grid-cols-2 gap-3">
                <button class="flex items-center justify-center gap-2 bg-[#111111] border border-white/10 hover:border-orange-500/30 hover:bg-orange-500/5 rounded-2xl py-3 text-sm text-gray-400 hover:text-white transition-all duration-200">
                    <i class="fa-brands fa-google text-red-400"></i>
                    Google
                </button>
                <button class="flex items-center justify-center gap-2 bg-[#111111] border border-white/10 hover:border-orange-500/30 hover:bg-orange-500/5 rounded-2xl py-3 text-sm text-gray-400 hover:text-white transition-all duration-200">
                    <i class="fa-brands fa-facebook text-blue-400"></i>
                    Facebook
                </button>
            </div>

            <p class="text-center text-gray-600 text-xs mt-10">
                © 2025 SportsHubPH. Made with <i class="fa-solid fa-heart text-orange-500 text-xs"></i> in the Philippines.
            </p>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>
</html>