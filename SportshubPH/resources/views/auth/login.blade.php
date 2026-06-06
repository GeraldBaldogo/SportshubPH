<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SportsHubPH</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .slide-img { transition: opacity 1s ease-in-out; }
    </style>
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased min-h-screen flex">

    {{-- LEFT PANEL --}}
    <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden">

        {{-- Slideshow Images --}}
        <div id="slide-basketball" class="slide-img absolute inset-0">
            <img src="https://images.unsplash.com/photo-1546519638-68e109498ffc?w=800&q=80" class="w-full h-full object-cover">
        </div>
        <div id="slide-football" class="slide-img absolute inset-0 opacity-0">
            <img src="https://images.unsplash.com/photo-1574629810360-7efbbe195018?w=800&q=80" class="w-full h-full object-cover">
        </div>
        <div id="slide-volleyball" class="slide-img absolute inset-0 opacity-0">
            <img src="https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?w=800&q=80" class="w-full h-full object-cover">
        </div>
        <div id="slide-soccer" class="slide-img absolute inset-0 opacity-0">
            <img src="https://images.unsplash.com/photo-1431324155629-1a6deb1dec8d?w=800&q=80" class="w-full h-full object-cover">
        </div>
        <div id="slide-badminton" class="slide-img absolute inset-0 opacity-0">
            <img src="https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=800&q=80" class="w-full h-full object-cover">
        </div>

        <div class="absolute inset-0 bg-gradient-to-br from-black/80 via-black/60 to-orange-950/80 z-10"></div>

        <div class="absolute inset-0 flex flex-col justify-between p-12 z-20">
            {{-- Logo --}}
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-orange-400 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-orange-500/40">
                    <i class="fa-solid fa-bolt text-white"></i>
                </div>
                <span class="text-2xl font-black">SportsHub<span class="text-orange-400">PH</span></span>
            </a>

            <div>
                <div class="w-12 h-1 bg-orange-400 rounded-full mb-6"></div>

                {{-- Dynamic sport label --}}
                <div id="sport-label" class="inline-flex items-center gap-2 bg-orange-500/10 border border-orange-500/30 rounded-full px-4 py-2 text-orange-400 text-sm mb-5 transition-all duration-500">
                    <i class="fa-solid fa-basketball"></i>
                    <span>Basketball</span>
                </div>

                <h2 class="text-4xl font-black leading-tight mb-4">
                    Welcome back,<br>
                    <span class="text-orange-400">Champion.</span>
                </h2>
                <p class="text-gray-300 text-lg leading-relaxed max-w-sm">
                    Your teammates are waiting. Your next game is scheduled. Let's get back on the court.
                </p>

                {{-- Stats --}}
                <div class="flex gap-4 mt-10">
                    <div class="bg-white/10 backdrop-blur-sm border border-white/10 rounded-2xl px-5 py-4">
                        <div class="text-2xl font-black text-white">10K+</div>
                        <div class="text-gray-400 text-xs uppercase tracking-widest mt-1">Players</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm border border-white/10 rounded-2xl px-5 py-4">
                        <div class="text-2xl font-black text-white">500+</div>
                        <div class="text-gray-400 text-xs uppercase tracking-widest mt-1">Teams</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm border border-white/10 rounded-2xl px-5 py-4">
                        <div class="text-2xl font-black text-white">5</div>
                        <div class="text-gray-400 text-xs uppercase tracking-widest mt-1">Sports</div>
                    </div>
                </div>

                {{-- Slide indicators --}}
                <div class="flex gap-2 mt-8" id="indicators">
                    <div class="indicator w-8 h-1 bg-orange-400 rounded-full transition-all duration-500"></div>
                    <div class="indicator w-4 h-1 bg-white/30 rounded-full transition-all duration-500"></div>
                    <div class="indicator w-4 h-1 bg-white/30 rounded-full transition-all duration-500"></div>
                    <div class="indicator w-4 h-1 bg-white/30 rounded-full transition-all duration-500"></div>
                    <div class="indicator w-4 h-1 bg-white/30 rounded-full transition-all duration-500"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- RIGHT PANEL --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center px-8 py-12 relative">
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
                <h1 class="text-3xl font-black mb-2">Sign In</h1>
                <p class="text-gray-500">Don't have an account?
                    <a href="{{ route('register') }}" class="text-orange-400 hover:text-orange-300 font-semibold transition-colors">Create one for free</a>
                </p>
            </div>

            {{-- Session Status --}}
            @if (session('status'))
                <div class="mb-6 bg-green-500/10 border border-green-500/20 text-green-400 rounded-2xl px-5 py-3 text-sm flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('status') }}
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-2">
                        <i class="fa-regular fa-envelope mr-2 text-orange-400"></i>Email Address
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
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
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-sm font-semibold text-gray-300">
                            <i class="fa-solid fa-lock mr-2 text-orange-400"></i>Password
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs text-orange-400 hover:text-orange-300 transition-colors">
                                Forgot password?
                            </a>
                        @endif
                    </div>
                    <div class="relative">
                        <input type="password" name="password" id="password" required
                            placeholder="••••••••"
                            class="w-full bg-[#111111] border border-white/10 rounded-2xl px-5 py-4 text-white placeholder-gray-600 focus:outline-none focus:border-orange-500/50 focus:ring-2 focus:ring-orange-500/10 transition-all duration-200 pr-14">
                        <button type="button" onclick="togglePassword('password', 'eyeIcon')"
                            class="absolute right-5 top-1/2 -translate-y-1/2 text-gray-500 hover:text-orange-400 transition-colors">
                            <i class="fa-regular fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-2 text-red-400 text-xs flex items-center gap-1">
                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center gap-3">
                    <input type="checkbox" name="remember" id="remember"
                        class="w-4 h-4 rounded border-white/20 bg-[#111111] text-orange-500 focus:ring-orange-500/30 cursor-pointer">
                    <label for="remember" class="text-sm text-gray-400 cursor-pointer">Remember me for 30 days</label>
                </div>

                {{-- Submit --}}
                <button type="submit"
                    class="w-full bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-400 hover:to-orange-500 text-white py-4 rounded-2xl font-bold text-lg transition-all duration-300 shadow-2xl shadow-orange-500/30 hover:shadow-orange-500/50 hover:-translate-y-0.5 mt-2">
                    <i class="fa-solid fa-right-to-bracket mr-2"></i>
                    Sign In to SportsHubPH
                </button>
            </form>

            {{-- Divider --}}
            <div class="flex items-center gap-4 my-8">
                <div class="flex-1 h-px bg-white/10"></div>
                <span class="text-gray-600 text-sm">or continue with</span>
                <div class="flex-1 h-px bg-white/10"></div>
            </div>

            {{-- Social --}}
            <div class="grid grid-cols-2 gap-3">
                <button class="flex items-center justify-center gap-2 bg-[#111111] border border-white/10 hover:border-orange-500/30 hover:bg-orange-500/5 rounded-2xl py-3.5 text-sm text-gray-400 hover:text-white transition-all duration-200">
                    <i class="fa-brands fa-google text-red-400"></i>
                    Google
                </button>
                <button class="flex items-center justify-center gap-2 bg-[#111111] border border-white/10 hover:border-orange-500/30 hover:bg-orange-500/5 rounded-2xl py-3.5 text-sm text-gray-400 hover:text-white transition-all duration-200">
                    <i class="fa-brands fa-facebook text-blue-400"></i>
                    Facebook
                </button>
            </div>

            <p class="text-center text-gray-600 text-xs mt-10">
                By signing in, you agree to our
                <a href="#" class="text-orange-400 hover:text-orange-300 transition-colors">Terms of Service</a>
                and
                <a href="#" class="text-orange-400 hover:text-orange-300 transition-colors">Privacy Policy</a>
            </p>
        </div>
    </div>

    <script>
        // Toggle password visibility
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

        // Slideshow
        const slides = [
            { id: 'slide-basketball', icon: 'fa-basketball', label: 'Basketball' },
            { id: 'slide-football',   icon: 'fa-futbol',     label: 'Football'   },
            { id: 'slide-volleyball', icon: 'fa-volleyball', label: 'Volleyball' },
            { id: 'slide-soccer',     icon: 'fa-football',   label: 'Soccer'     },
            { id: 'slide-badminton',  icon: 'fa-shuttlecock',label: 'Badminton'  },
        ];

        let current = 0;
        const indicators = document.querySelectorAll('.indicator');
        const sportLabel = document.getElementById('sport-label');

        function nextSlide() {
            // Fade out current
            document.getElementById(slides[current].id).style.opacity = '0';
            indicators[current].style.width = '1rem';
            indicators[current].style.backgroundColor = 'rgba(255,255,255,0.3)';

            current = (current + 1) % slides.length;

            // Fade in next
            document.getElementById(slides[current].id).style.opacity = '1';
            indicators[current].style.width = '2rem';
            indicators[current].style.backgroundColor = 'rgb(251 146 60)';

            // Update sport label
            sportLabel.innerHTML = `<i class="fa-solid ${slides[current].icon}"></i><span>${slides[current].label}</span>`;
        }

        setInterval(nextSlide, 3000);
    </script>
</body>
</html>