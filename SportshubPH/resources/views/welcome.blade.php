<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportsHubPH — Connect. Play. Dominate.</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .hero-bg { background: radial-gradient(ellipse at top, #f97316 -40%, #0a0a0a 60%); }
        .card-hover { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover { transform: translateY(-8px); }
        .glow-orange { box-shadow: 0 0 40px rgba(249, 115, 22, 0.15); }
        .sport-img { transition: transform 0.5s ease; }
        .sport-card:hover .sport-img { transform: scale(1.08); }
    </style>
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased">

    {{-- NAVBAR --}}
    <nav class="fixed top-0 w-full z-50 bg-[#0a0a0a]/90 backdrop-blur-xl border-b border-white/5">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-gradient-to-br from-orange-400 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-orange-500/40">
                    <i class="fa-solid fa-bolt text-white text-sm"></i>
                </div>
                <span class="text-xl font-black tracking-tight">SportsHub<span class="text-orange-400">PH</span></span>
            </div>
            <div class="hidden md:flex items-center gap-8 text-sm text-gray-400">
                <a href="#features" class="hover:text-white transition-colors duration-200">Features</a>
                <a href="#sports" class="hover:text-white transition-colors duration-200">Sports</a>
                <a href="#stats" class="hover:text-white transition-colors duration-200">Community</a>
                <a href="#howitworks" class="hover:text-white transition-colors duration-200">How It Works</a>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="text-sm text-gray-300 hover:text-white transition px-4 py-2 rounded-lg hover:bg-white/5">
                    <i class="fa-regular fa-user mr-2"></i>Log in
                </a>
                <a href="{{ route('register') }}" class="text-sm bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-400 hover:to-orange-500 text-white px-5 py-2.5 rounded-xl transition font-semibold shadow-lg shadow-orange-500/30">
                    Get Started <i class="fa-solid fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>
    </nav>

    {{-- HERO --}}
    <section class="hero-bg min-h-screen flex items-center justify-center relative overflow-hidden pt-20">
        <div class="absolute inset-0">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[900px] h-[500px] bg-orange-500/10 rounded-full blur-[150px]"></div>
            <div class="absolute bottom-0 right-0 w-[400px] h-[400px] bg-orange-600/5 rounded-full blur-[100px]"></div>
        </div>
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxwYXRoIGQ9Ik0wIDBoNjB2NjBIMHoiLz48cGF0aCBkPSJNNjAgMEgwdjYwaDYwVjB6TTEgMXY1OGg1OFYxSDF6IiBmaWxsPSJyZ2JhKDI1NSwyNTUsMjU1LDAuMDIpIi8+PC9nPjwvc3ZnPg==')] opacity-30"></div>

        <div class="relative z-10 text-center max-w-5xl mx-auto px-6">
            <div class="inline-flex items-center gap-2 bg-orange-500/10 border border-orange-500/30 rounded-full px-5 py-2.5 text-orange-400 text-sm mb-10 backdrop-blur-sm">
                <span class="w-2 h-2 bg-orange-400 rounded-full animate-pulse"></span>
                <i class="fa-solid fa-location-dot text-xs"></i>
                The #1 Sports Community Platform in the Philippines
            </div>

            <h1 class="text-6xl md:text-8xl font-black mb-8 leading-[1.05] tracking-tight">
                Connect.
                <span class="bg-gradient-to-r from-orange-400 via-orange-300 to-yellow-400 bg-clip-text text-transparent">Play.</span>
                <br>Dominate.
            </h1>

            <p class="text-xl text-gray-400 mb-12 max-w-2xl mx-auto leading-relaxed">
                Find teammates, schedule games, track your stats, and join the biggest sports community in the Philippines — all in one platform.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-20">
                <a href="{{ route('register') }}" class="bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-400 hover:to-orange-500 text-white px-10 py-4 rounded-2xl font-bold text-lg transition-all duration-300 shadow-2xl shadow-orange-500/40 hover:shadow-orange-500/60 hover:-translate-y-0.5">
                    <i class="fa-solid fa-user-plus mr-2"></i>
                    Join for Free
                </a>
                <a href="#features" class="border border-white/10 hover:border-orange-500/30 bg-white/5 hover:bg-orange-500/5 text-gray-300 hover:text-white px-10 py-4 rounded-2xl font-bold text-lg transition-all duration-300 backdrop-blur-sm">
                    <i class="fa-solid fa-play mr-2 text-orange-400"></i>
                    See How It Works
                </a>
            </div>

            <div class="grid grid-cols-3 gap-6 max-w-lg mx-auto">
                <div class="bg-white/5 border border-white/8 rounded-2xl p-5 backdrop-blur-sm glow-orange">
                    <div class="text-3xl font-black text-white mb-1">10K+</div>
                    <div class="text-gray-500 text-xs uppercase tracking-widest">Active Players</div>
                </div>
                <div class="bg-white/5 border border-white/8 rounded-2xl p-5 backdrop-blur-sm">
                    <div class="text-3xl font-black text-white mb-1">500+</div>
                    <div class="text-gray-500 text-xs uppercase tracking-widest">Teams</div>
                </div>
                <div class="bg-white/5 border border-white/8 rounded-2xl p-5 backdrop-blur-sm">
                    <div class="text-3xl font-black text-white mb-1">5</div>
                    <div class="text-gray-500 text-xs uppercase tracking-widest">Sports</div>
                </div>
            </div>
        </div>

        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-gray-600 animate-bounce">
            <span class="text-xs uppercase tracking-widest">Scroll</span>
            <i class="fa-solid fa-chevron-down text-xs"></i>
        </div>
    </section>

    {{-- SPORTS --}}
    <section id="sports" class="py-32 px-6 relative">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-20">
                <span class="text-orange-400 text-sm font-semibold uppercase tracking-widest mb-4 block">
                    <i class="fa-solid fa-trophy mr-2"></i>Supported Sports
                </span>
                <h2 class="text-4xl md:text-5xl font-black mb-6">Your Game. <span class="text-orange-400">Your Community.</span></h2>
                <p class="text-gray-400 text-lg max-w-xl mx-auto">Whether you hoop, kick, spike, or smash — there's a place for you here.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-5 gap-5">
                @foreach([
                    ['fa-basketball', 'Basketball', 'https://images.unsplash.com/photo-1546519638-68e109498ffc?w=400&q=80', 'border-orange-500/30 hover:border-orange-400', 'text-orange-400', 'bg-orange-500/20'],
                    ['fa-futbol', 'Football', 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?w=400&q=80', 'border-green-500/30 hover:border-green-400', 'text-green-400', 'bg-green-500/20'],
                    ['fa-volleyball', 'Volleyball', 'https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?w=400&q=80', 'border-blue-500/30 hover:border-blue-400', 'text-blue-400', 'bg-blue-500/20'],
                    ['fa-football', 'Soccer', 'https://images.unsplash.com/photo-1431324155629-1a6deb1dec8d?w=400&q=80', 'border-yellow-500/30 hover:border-yellow-400', 'text-yellow-400', 'bg-yellow-500/20'],
                    ['fa-shuttlecock', 'Badminton', 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=400&q=80', 'border-purple-500/30 hover:border-purple-400', 'text-purple-400', 'bg-purple-500/20'],
                ] as [$icon, $sport, $image, $border, $color, $iconBg])
                <div class="sport-card group relative rounded-3xl overflow-hidden border {{ $border }} transition-all duration-300 cursor-pointer hover:shadow-2xl hover:shadow-black/50 card-hover">
                    <div class="relative h-56 overflow-hidden">
                        <img src="{{ $image }}" alt="{{ $sport }}" class="sport-img w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"></div>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 p-5">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 {{ $iconBg }} rounded-xl flex items-center justify-center">
                                <i class="fa-solid {{ $icon }} {{ $color }} text-lg"></i>
                            </div>
                            <div>
                                <div class="font-bold text-white text-lg leading-tight">{{ $sport }}</div>
                                <div class="text-gray-400 text-xs">Join community <i class="fa-solid fa-arrow-right ml-1 text-[10px]"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FEATURES --}}
    <section id="features" class="py-32 px-6 relative">
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-orange-950/5 to-transparent"></div>
        <div class="max-w-7xl mx-auto relative z-10">
            <div class="text-center mb-20">
                <span class="text-orange-400 text-sm font-semibold uppercase tracking-widest mb-4 block">
                    <i class="fa-solid fa-star mr-2"></i>Features
                </span>
                <h2 class="text-4xl md:text-5xl font-black mb-6">Everything You <span class="text-orange-400">Need</span></h2>
                <p class="text-gray-400 text-lg max-w-xl mx-auto">Built from the ground up for Filipino athletes and sports enthusiasts.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-5">
                @foreach([
                    ['fa-users-viewfinder', 'Player Matching', 'Get matched with players based on skill level, location, and sport. No more looking for "pang-5" sa Facebook groups.', 'border-orange-500/20 hover:border-orange-500/40', 'text-orange-400', 'bg-orange-500/10'],
                    ['fa-calendar-check', 'Game Scheduling', 'Schedule matches, coordinate with your team, and manage your sports calendar all in one place.', 'border-blue-500/20 hover:border-blue-500/40', 'text-blue-400', 'bg-blue-500/10'],
                    ['fa-chart-line', 'Player Statistics', 'Track your performance over time. View your stats, improvement graphs, and flex your achievements.', 'border-purple-500/20 hover:border-purple-500/40', 'text-purple-400', 'bg-purple-500/10'],
                    ['fa-shield-halved', 'Teams & Clubs', 'Create or join official teams and clubs. Manage rosters, track records, and compete in leagues.', 'border-yellow-500/20 hover:border-yellow-500/40', 'text-yellow-400', 'bg-yellow-500/10'],
                    ['fa-comments', 'Group Chat & Forums', 'Real-time messaging for your team. Plus community forums to discuss anything sports-related.', 'border-pink-500/20 hover:border-pink-500/40', 'text-pink-400', 'bg-pink-500/10'],
                    ['fa-map-location-dot', 'Map Integration', 'Discover courts, fields, and sports venues near you. Find the closest spot for your next game.', 'border-teal-500/20 hover:border-teal-500/40', 'text-teal-400', 'bg-teal-500/10'],
                    ['fa-credit-card', 'Payment System', 'Pay for venue bookings, team registrations, and league fees — safely and conveniently.', 'border-green-500/20 hover:border-green-500/40', 'text-green-400', 'bg-green-500/10'],
                    ['fa-user-group', 'Friend List & DMs', 'Add your sports friends, send direct messages, and stay connected with your circle.', 'border-indigo-500/20 hover:border-indigo-500/40', 'text-indigo-400', 'bg-indigo-500/10'],
                    ['fa-gauge-high', 'Role Dashboards', 'Custom dashboards for Players, Coaches, Admins, and Venue Owners. Everyone gets their own view.', 'border-rose-500/20 hover:border-rose-500/40', 'text-rose-400', 'bg-rose-500/10'],
                ] as [$icon, $title, $desc, $border, $color, $iconBg])
                <div class="group bg-[#111111] border {{ $border }} rounded-3xl p-8 hover:-translate-y-1 transition-all duration-300 card-hover">
                    <div class="w-12 h-12 {{ $iconBg }} rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="fa-solid {{ $icon }} {{ $color }} text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-white">{{ $title }}</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">{{ $desc }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- COMMUNITY STATS --}}
    <section id="stats" class="py-32 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="bg-[#111111] border border-orange-500/20 rounded-3xl p-16 relative overflow-hidden glow-orange">
                <div class="absolute top-0 right-0 w-96 h-96 bg-orange-500/8 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-orange-600/5 rounded-full blur-3xl"></div>
                <div class="absolute top-0 left-1/2 -translate-x-1/2 w-64 h-1 bg-gradient-to-r from-transparent via-orange-400 to-transparent"></div>
                <div class="relative z-10">
                    <div class="text-center mb-16">
                        <span class="text-orange-400 text-sm font-semibold uppercase tracking-widest mb-4 block">
                            <i class="fa-solid fa-chart-bar mr-2"></i>Community
                        </span>
                        <h2 class="text-4xl md:text-5xl font-black">Growing <span class="text-orange-400">Every Day</span></h2>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                        @foreach([
                            ['fa-users', '10,000+', 'Registered Players', 'text-orange-400', 'bg-orange-500/10'],
                            ['fa-shield-halved', '500+', 'Active Teams', 'text-blue-400', 'bg-blue-500/10'],
                            ['fa-calendar', '2,000+', 'Games Scheduled', 'text-purple-400', 'bg-purple-500/10'],
                            ['fa-map-pin', '100+', 'Venues Listed', 'text-green-400', 'bg-green-500/10'],
                        ] as [$icon, $number, $label, $color, $iconBg])
                        <div class="group">
                            <div class="w-14 h-14 {{ $iconBg }} rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                                <i class="fa-solid {{ $icon }} {{ $color }} text-xl"></i>
                            </div>
                            <div class="text-4xl font-black text-white mb-2">{{ $number }}</div>
                            <div class="text-gray-500 text-sm uppercase tracking-widest">{{ $label }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- HOW IT WORKS --}}
    <section id="howitworks" class="py-32 px-6">
        <div class="max-w-5xl mx-auto">
            <div class="text-center mb-20">
                <span class="text-orange-400 text-sm font-semibold uppercase tracking-widest mb-4 block">
                    <i class="fa-solid fa-circle-play mr-2"></i>How It Works
                </span>
                <h2 class="text-4xl md:text-5xl font-black">Get Started in <span class="text-orange-400">3 Steps</span></h2>
            </div>
            <div class="grid md:grid-cols-3 gap-8 relative">
                @foreach([
                    ['01', 'fa-user-plus', 'Create Your Profile', 'Sign up for free and build your sports profile. Add your skills, preferred sports, and location.', 'text-orange-400', 'bg-orange-500/10 border-orange-500/20'],
                    ['02', 'fa-magnifying-glass', 'Find Your Match', 'Browse players, teams, and upcoming games near you. Filter by sport, skill level, and schedule.', 'text-blue-400', 'bg-blue-500/10 border-blue-500/20'],
                    ['03', 'fa-bolt', 'Play & Compete', 'Join games, track your stats, and rise through the community rankings. Level up your game!', 'text-purple-400', 'bg-purple-500/10 border-purple-500/20'],
                ] as [$step, $icon, $title, $desc, $color, $cardStyle])
                <div class="relative text-center">
                    <div class="w-20 h-20 {{ $cardStyle }} border rounded-3xl flex items-center justify-center mx-auto mb-6 relative z-10">
                        <i class="fa-solid {{ $icon }} {{ $color }} text-2xl"></i>
                    </div>
                    <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-2 text-8xl font-black text-white/[0.03] select-none">{{ $step }}</div>
                    <h3 class="text-xl font-bold mb-3">{{ $title }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $desc }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-32 px-6">
        <div class="max-w-4xl mx-auto text-center">
            <div class="relative bg-[#111111] border border-orange-500/20 rounded-3xl p-20 overflow-hidden glow-orange">
                <div class="absolute inset-0 bg-gradient-to-br from-orange-500/5 to-transparent"></div>
                <div class="absolute top-0 left-1/2 -translate-x-1/2 w-64 h-1 bg-gradient-to-r from-transparent via-orange-400 to-transparent"></div>
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-orange-500/20 border border-orange-500/30 rounded-2xl flex items-center justify-center mx-auto mb-8">
                        <i class="fa-solid fa-bolt text-orange-400 text-2xl"></i>
                    </div>
                    <h2 class="text-4xl md:text-6xl font-black mb-6 leading-tight">
                        Ready to <span class="bg-gradient-to-r from-orange-400 to-yellow-400 bg-clip-text text-transparent">Level Up</span>?
                    </h2>
                    <p class="text-gray-400 text-lg mb-10 max-w-xl mx-auto">
                        Join thousands of Filipino athletes already connecting, playing, and dominating on SportsHubPH.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-400 hover:to-orange-500 text-white px-10 py-4 rounded-2xl font-bold text-lg transition-all duration-300 shadow-2xl shadow-orange-500/30 hover:-translate-y-0.5">
                            <i class="fa-solid fa-user-plus mr-2"></i>
                            Create Free Account
                        </a>
                        <a href="{{ route('login') }}" class="border border-white/10 hover:border-orange-500/30 bg-white/5 hover:bg-orange-500/5 text-gray-300 hover:text-white px-10 py-4 rounded-2xl font-bold text-lg transition-all duration-300">
                            <i class="fa-solid fa-right-to-bracket mr-2"></i>
                            Sign In
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="border-t border-white/5 py-12 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-4 gap-10 mb-10">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-9 h-9 bg-gradient-to-br from-orange-400 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-orange-500/30">
                            <i class="fa-solid fa-bolt text-white text-sm"></i>
                        </div>
                        <span class="text-xl font-black">SportsHub<span class="text-orange-400">PH</span></span>
                    </div>
                    <p class="text-gray-500 text-sm leading-relaxed max-w-xs">
                        The premier sports community platform connecting Filipino athletes across the nation.
                    </p>
                    <div class="flex gap-3 mt-6">
                        @foreach(['fa-facebook-f', 'fa-twitter', 'fa-instagram', 'fa-tiktok'] as $social)
                        <a href="#" class="w-9 h-9 bg-white/5 hover:bg-orange-500/20 border border-white/10 hover:border-orange-500/30 rounded-xl flex items-center justify-center transition-all duration-300 group">
                            <i class="fa-brands {{ $social }} text-gray-400 group-hover:text-orange-400 text-sm transition-colors"></i>
                        </a>
                        @endforeach
                    </div>
                </div>
                <div>
                    <h4 class="font-bold text-white mb-4 text-sm uppercase tracking-widest">Platform</h4>
                    <ul class="space-y-3 text-gray-500 text-sm">
                        @foreach(['Features', 'Sports', 'Teams', 'Venues', 'Tournaments'] as $link)
                        <li><a href="#" class="hover:text-orange-400 transition-colors duration-200">{{ $link }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-white mb-4 text-sm uppercase tracking-widest">Company</h4>
                    <ul class="space-y-3 text-gray-500 text-sm">
                        @foreach(['About Us', 'Contact', 'Privacy Policy', 'Terms of Service', 'FAQ'] as $link)
                        <li><a href="#" class="hover:text-orange-400 transition-colors duration-200">{{ $link }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="border-t border-white/5 pt-8 flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-gray-600 text-sm">© 2025 SportsHubPH. All rights reserved. Made with <i class="fa-solid fa-heart text-orange-500 text-xs"></i> in the Philippines.</p>
                <div class="flex items-center gap-2 text-gray-600 text-sm">
                    <i class="fa-solid fa-circle text-orange-400 text-xs animate-pulse"></i>
                    All systems operational
                </div>
            </div>
        </div>
    </footer>

</body>
</html>