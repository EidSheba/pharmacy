<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PharmaCare — Your Trusted Online Pharmacy')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700,800,900&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen text-slate-900 antialiased">

{{-- ── Custom Alert Modal ─────────────────────────────── --}}
<div id="app-alert" class="fixed inset-0 z-[500] hidden items-center justify-center p-4"
     onclick="if(event.target===this)_closeAlert()">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm"></div>
    <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-xs p-7 text-center animate-[fadeIn_.15s_ease]">
        <div id="app-alert-icon" class="text-4xl mb-3"></div>
        <p id="app-alert-msg" class="text-slate-700 font-medium text-sm leading-relaxed mb-6"></p>
        <button onclick="_closeAlert()"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-2xl transition-all text-sm">
            حسناً
        </button>
    </div>
</div>

{{-- ── Custom Confirm Modal ────────────────────────────── --}}
<div id="app-confirm" class="fixed inset-0 z-[500] hidden items-center justify-center p-4"
     onclick="if(event.target===this)_closeConfirm(false)">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm"></div>
    <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-xs p-7 text-center">
        <div id="app-confirm-icon" class="text-4xl mb-3">❓</div>
        <p id="app-confirm-msg" class="text-slate-700 font-medium text-sm leading-relaxed mb-6"></p>
        <div class="flex gap-3">
            <button onclick="_closeConfirm(false)"
                    class="flex-1 py-2.5 rounded-2xl border-2 border-slate-200 text-slate-600 hover:bg-slate-50 font-bold text-sm transition-all">
                إلغاء
            </button>
            <button id="app-confirm-ok"
                    class="flex-1 py-2.5 rounded-2xl bg-red-500 hover:bg-red-600 text-white font-bold text-sm transition-all">
                تأكيد
            </button>
        </div>
    </div>
</div>

{{-- Toast Notification --}}
<div id="toast" class="fixed top-5 right-5 z-[999] hidden">
    <div id="toast-inner" class="flex items-center gap-3 px-5 py-3.5 rounded-2xl shadow-2xl text-sm font-semibold text-white min-w-[280px]">
        <span id="toast-icon" class="text-lg"></span>
        <span id="toast-msg"></span>
    </div>
</div>

{{-- Auth Modal --}}
<div id="auth-modal" class="fixed inset-0 z-[100] hidden items-center justify-center">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeAuthModal()"></div>
    <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md mx-4 p-8 z-10">
        <button onclick="closeAuthModal()" class="absolute top-5 right-5 text-slate-400 hover:text-slate-600 text-2xl leading-none">&times;</button>

        {{-- Login Form --}}
        {{-- Login Form --}}
        <div id="modal-login">
            <div class="text-center mb-5">
                <div class="w-14 h-14 bg-gradient-to-br from-teal-400 to-blue-600 rounded-2xl flex items-center justify-center font-black text-white text-2xl mx-auto mb-3">✚</div>
                <h2 class="text-slate-900 font-black text-2xl">Sign In</h2>
                <p class="text-slate-400 text-sm mt-1">Welcome back to PharmaCare</p>
            </div>

            {{-- Google Button --}}
            <button onclick="signInWithGoogle()"
                    class="w-full flex items-center justify-center gap-3 border-2 border-slate-200 hover:border-blue-300 hover:bg-blue-50 rounded-xl py-2.5 px-4 transition-all mb-4 group">
                <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
                <span class="text-slate-700 font-semibold text-sm group-hover:text-blue-700 transition-colors">Continue with Google</span>
            </button>

            <div class="flex items-center gap-3 mb-4">
                <div class="flex-1 h-px bg-slate-200"></div>
                <span class="text-slate-400 text-xs font-medium">or sign in with email</span>
                <div class="flex-1 h-px bg-slate-200"></div>
            </div>

            <div class="space-y-3">
                <div>
                    <label class="text-slate-600 text-sm font-semibold mb-1 block">Email</label>
                    <input id="login-email" type="email" placeholder="your@email.com"
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>
                <div>
                    <label class="text-slate-600 text-sm font-semibold mb-1 block">Password</label>
                    <input id="login-password" type="password" placeholder="••••••••"
                           onkeydown="if(event.key==='Enter') doLogin()"
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>
                <p id="login-error" class="hidden text-red-500 text-xs font-medium bg-red-50 border border-red-100 rounded-lg px-3 py-2"></p>
                <button onclick="doLogin()"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl transition-all">
                    Sign In
                </button>
            </div>
            <p class="text-center text-sm text-slate-400 mt-4">
                Don't have an account?
                <button onclick="switchModal('register')" class="text-blue-600 font-semibold hover:underline">Create one</button>
            </p>
        </div>

        {{-- Register Form --}}
        <div id="modal-register" class="hidden">
            <div class="text-center mb-5">
                <div class="w-14 h-14 bg-gradient-to-br from-teal-400 to-blue-600 rounded-2xl flex items-center justify-center font-black text-white text-2xl mx-auto mb-3">✚</div>
                <h2 class="text-slate-900 font-black text-2xl">Create Account</h2>
                <p class="text-slate-400 text-sm mt-1">Join PharmaCare today</p>
            </div>

            {{-- Google Button --}}
            <button onclick="signInWithGoogle()"
                    class="w-full flex items-center justify-center gap-3 border-2 border-slate-200 hover:border-blue-300 hover:bg-blue-50 rounded-xl py-2.5 px-4 transition-all mb-4 group">
                <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
                <span class="text-slate-700 font-semibold text-sm group-hover:text-blue-700 transition-colors">Sign up with Google</span>
            </button>

            <div class="flex items-center gap-3 mb-4">
                <div class="flex-1 h-px bg-slate-200"></div>
                <span class="text-slate-400 text-xs font-medium">or create with email</span>
                <div class="flex-1 h-px bg-slate-200"></div>
            </div>

            <div class="space-y-3">
                <div>
                    <label class="text-slate-600 text-sm font-semibold mb-1 block">Full Name</label>
                    <input id="reg-name" type="text" placeholder="Your full name"
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>
                <div>
                    <label class="text-slate-600 text-sm font-semibold mb-1 block">Email</label>
                    <input id="reg-email" type="email" placeholder="your@email.com"
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>
                <div>
                    <label class="text-slate-600 text-sm font-semibold mb-1 block">Phone</label>
                    <input id="reg-phone" type="tel" placeholder="+20-100-000-0000"
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>
                <div>
                    <label class="text-slate-600 text-sm font-semibold mb-1 block">Password</label>
                    <input id="reg-password" type="password" placeholder="Min. 6 characters"
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>
                <div>
                    <label class="text-slate-600 text-sm font-semibold mb-1 block">Confirm Password</label>
                    <input id="reg-confirm" type="password" placeholder="Re-enter password"
                           onkeydown="if(event.key==='Enter') doRegister()"
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>
                <p id="reg-error" class="hidden text-red-500 text-xs font-medium bg-red-50 border border-red-100 rounded-lg px-3 py-2"></p>
                <button onclick="doRegister()"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl transition-all">
                    Create Account
                </button>
            </div>
            <p class="text-center text-sm text-slate-400 mt-4">
                Already have an account?
                <button onclick="switchModal('login')" class="text-blue-600 font-semibold hover:underline">Sign in</button>
            </p>
        </div>
    </div>
</div>

{{-- Search Dropdown --}}
<div id="search-results" class="hidden fixed bg-white border border-slate-200 rounded-2xl shadow-2xl z-50 w-full max-w-xl overflow-hidden"></div>

{{-- Mobile Menu --}}
<div id="mobile-menu" class="hidden fixed inset-0 z-[60] bg-[#0f172a] overflow-y-auto">
    <div class="flex items-center justify-between px-5 py-4 border-b border-white/10">
        <a href="/" class="flex items-center gap-2.5">
            <div class="w-8 h-8 bg-gradient-to-br from-teal-400 to-blue-600 rounded-xl flex items-center justify-center font-black text-white">✚</div>
            <span class="text-white font-bold text-lg">PharmaCare</span>
        </a>
        <button onclick="toggleMobile()" class="text-slate-400 hover:text-white text-3xl leading-none">&times;</button>
    </div>
    <div class="px-5 py-4 border-b border-white/10">
        <div class="flex items-center bg-white/10 border border-white/15 rounded-xl overflow-hidden">
            <input type="text" id="mobile-search" placeholder="Search…" class="flex-1 bg-transparent text-white placeholder-slate-400 text-sm px-4 py-3 focus:outline-none" onkeydown="if(event.key==='Enter'){doSearchMobile()}">
            <button onclick="doSearchMobile()" class="bg-blue-600 text-white px-4 py-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </button>
        </div>
    </div>
    <nav class="px-5 py-4 space-y-1">
        @foreach(['/' => 'Home', '/about' => 'About Us', '/products' => 'Products', '/contact' => 'Contact', '/wishlist' => 'Wishlist', '/cart' => 'Cart', '/orders' => 'My Orders', '/account' => 'My Account'] as $href => $label)
        <a href="{{ $href }}" onclick="toggleMobile()" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-white/5 font-semibold text-sm transition-all {{ request()->is(ltrim($href,'/') ?: '/') ? 'bg-blue-600/20 text-blue-400' : '' }}">{{ $label }}</a>
        @endforeach
    </nav>
    <div class="px-5 py-4 border-t border-white/10">
        <div id="mob-guest" class="flex gap-3">
            <button onclick="toggleMobile(); openAuthModal('login')" class="flex-1 bg-white text-slate-900 font-bold py-3 rounded-xl text-sm">Sign In</button>
            <button onclick="toggleMobile(); openAuthModal('register')" class="flex-1 border border-white/20 text-white font-bold py-3 rounded-xl text-sm">Register</button>
        </div>
        <div id="mob-user" class="hidden">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white font-black" id="mob-avatar">U</div>
                <div><p id="mob-name" class="text-white font-bold text-sm"></p><p class="text-slate-400 text-xs">Logged in</p></div>
            </div>
            <button onclick="doLogout()" class="w-full border border-red-500/40 text-red-400 font-bold py-2.5 rounded-xl text-sm">Sign Out</button>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════
     TOP NAVBAR
═══════════════════════════════════════ --}}
<header class="bg-[#0f172a] sticky top-0 z-50 border-b border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex items-center gap-3 sm:gap-5 h-[62px] sm:h-[68px]">

            {{-- Hamburger (mobile) --}}
            <button onclick="toggleMobile()" class="lg:hidden p-2 text-slate-400 hover:text-white flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>

            {{-- Logo --}}
            <a href="/" class="flex items-center gap-2.5 flex-shrink-0 group">
                <div class="w-8 h-8 sm:w-9 sm:h-9 bg-gradient-to-br from-teal-400 to-blue-600 rounded-xl flex items-center justify-center font-black text-white text-base sm:text-lg shadow-lg shadow-blue-900/40 transition-shadow">
                    ✚
                </div>
                <div class="leading-none hidden sm:block">
                    <div class="text-white font-bold text-[16px] tracking-tight">PharmaCare</div>
                    <div class="text-slate-500 text-[10px] font-medium tracking-wide uppercase">Trusted Since 2010</div>
                </div>
            </a>

            {{-- Search --}}
            <div class="flex-1 relative hidden md:block" id="search-container">
                <div class="flex items-center bg-white/[0.07] border border-white/10 rounded-xl overflow-hidden hover:border-white/20 transition-colors focus-within:border-blue-500/60 focus-within:bg-white/10">
                    <select id="search-category" class="hidden lg:block bg-transparent text-slate-300 text-xs font-medium px-3 py-3 border-r border-white/10 focus:outline-none cursor-pointer hover:text-white transition-colors">
                        <option value="" class="bg-slate-800">All Categories</option>
                    </select>
                    <input type="text" id="search-input"
                           placeholder="Search medicines, vitamins…"
                           class="flex-1 bg-transparent text-white placeholder-slate-500 text-sm px-4 py-3 focus:outline-none"
                           autocomplete="off"/>
                    <button onclick="doSearch()" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-3 transition-colors flex items-center text-sm font-semibold">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </div>
            </div>

            {{-- Right Actions --}}
            <div class="flex items-center gap-0.5 flex-shrink-0 ml-auto lg:ml-0">
                <a href="/contact" class="hidden xl:flex items-center gap-2 text-slate-300 hover:text-white text-sm font-medium px-3 py-2 rounded-lg hover:bg-white/5 transition-all">
                    <svg class="w-4 h-4 text-teal-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    Contact
                </a>

                <a href="/wishlist" class="relative p-2.5 text-slate-400 hover:text-rose-400 hover:bg-white/5 rounded-xl transition-all" title="Wishlist">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    <span id="wishlist-count" class="absolute -top-0.5 -right-0.5 bg-rose-500 text-white text-[9px] font-bold w-4 h-4 rounded-full flex items-center justify-center leading-none">0</span>
                </a>

                <a href="/cart" class="relative p-2.5 text-slate-400 hover:text-blue-400 hover:bg-white/5 rounded-xl transition-all" title="Cart">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    <span id="cart-count" class="absolute -top-0.5 -right-0.5 bg-blue-500 text-white text-[9px] font-bold w-4 h-4 rounded-full flex items-center justify-center leading-none">0</span>
                </a>

                {{-- Auth buttons --}}
                <div id="auth-guest" class="flex items-center gap-2 ml-1">
                    <button onclick="openAuthModal('login')" class="bg-white text-slate-900 hover:bg-slate-100 font-semibold text-sm px-3 sm:px-4 py-2 rounded-xl transition-all shadow-sm whitespace-nowrap">Sign In</button>
                </div>
                <div id="auth-user" class="hidden items-center gap-2 ml-1 relative">
                    <div class="flex items-center gap-1.5 bg-white/5 rounded-xl px-2 sm:px-3 py-1.5 hover:bg-white/10 transition-all" onclick="toggleUserMenu()">
                        <div class="w-7 h-7 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-xs" id="user-avatar">U</div>
                        <span id="user-name" class="text-white text-sm font-medium max-w-[80px] truncate hidden sm:block"></span>
                        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                    <div id="user-menu" class="hidden absolute top-12 right-0 bg-white border border-slate-200 rounded-2xl shadow-2xl z-50 py-2 min-w-[180px]">
                        <a href="/account" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>My Profile
                        </a>
                        <a href="/orders" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>My Orders
                        </a>
                        <div id="admin-menu-item" class="hidden">
                            <hr class="my-1 border-slate-100">
                            <a href="/admin" class="flex items-center gap-3 px-4 py-2.5 text-sm text-blue-600 hover:bg-blue-50 transition-colors font-semibold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>Admin Panel
                            </a>
                        </div>
                        <hr class="my-1 border-slate-100">
                        <button onclick="doLogout()" class="flex items-center gap-3 px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 transition-colors w-full text-left">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>Sign Out
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

{{-- ═══════════════════════════════════════
     BOTTOM NAVBAR (desktop only)
═══════════════════════════════════════ --}}
<nav class="bg-[#1e293b] hidden lg:block sticky top-[68px] z-40 border-b border-white/5">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between h-12">

            {{-- Nav Links --}}
            <div class="flex items-center gap-0.5">
                <a href="/"
                   class="px-4 py-2 rounded-lg text-sm font-semibold transition-all {{ request()->is('/') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    Home
                </a>
                <a href="/about"
                   class="px-4 py-2 rounded-lg text-sm font-semibold transition-all {{ request()->is('about') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    About Us
                </a>
                <a href="/products"
                   class="px-4 py-2 rounded-lg text-sm font-semibold transition-all {{ request()->is('products') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    Products
                </a>
                <a href="/contact"
                   class="px-4 py-2 rounded-lg text-sm font-semibold transition-all {{ request()->is('contact') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    Contact
                </a>
            </div>

            {{-- Social Icons --}}
            <div class="flex items-center gap-2">
                <span class="text-slate-400 text-xs font-semibold mr-1">Follow us</span>
                <a id="footer-fb" href="#" target="_blank" title="Facebook" class="w-9 h-9 rounded-xl bg-white/5 hover:bg-[#1877F2] flex items-center justify-center text-slate-400 hover:text-white transition-all">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </a>
                <a id="footer-ig" href="#" target="_blank" title="Instagram" class="w-9 h-9 rounded-xl bg-white/5 hover:bg-pink-600 flex items-center justify-center text-slate-400 hover:text-white transition-all">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                </a>
                <a id="footer-wa" href="#" target="_blank" title="WhatsApp" class="w-9 h-9 rounded-xl bg-white/5 hover:bg-[#25D366] flex items-center justify-center text-slate-400 hover:text-white transition-all">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                </a>
            </div>
        </div>
    </div>
</nav>

{{-- ═══════════════════════════════════════
     PAGE CONTENT
═══════════════════════════════════════ --}}
<main class="max-w-7xl mx-auto px-4 sm:px-6 @yield('main_padding', 'py-5 sm:py-7')">
    @yield('content')
</main>

{{-- ═══════════════════════════════════════
     FOOTER
═══════════════════════════════════════ --}}
<footer class="bg-[#0f172a] text-slate-400 mt-12 sm:mt-16 border-t border-white/5">
    {{-- Newsletter strip --}}
    <div class="border-b border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-7 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5">
            <div>
                <h4 class="text-white font-bold text-base sm:text-lg mb-1">Stay Healthy. Stay Informed.</h4>
                <p class="text-slate-500 text-sm">Get weekly health tips & exclusive deals straight to your inbox.</p>
            </div>
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <input type="email" placeholder="Your email address"
                       class="bg-white/5 border border-white/10 text-white placeholder-slate-500 text-sm px-4 py-2.5 rounded-xl focus:outline-none focus:border-blue-500/60 flex-1 sm:w-60"/>
                <button class="bg-blue-600 hover:bg-blue-500 text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors whitespace-nowrap flex-shrink-0">
                    Subscribe
                </button>
            </div>
        </div>
    </div>

    {{-- Main footer --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        {{-- Brand --}}
        <div>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-9 h-9 bg-gradient-to-br from-teal-400 to-blue-600 rounded-xl flex items-center justify-center font-black text-white text-lg">✚</div>
                <span class="text-white font-bold text-lg">PharmaCare</span>
            </div>
            <p class="text-slate-500 text-sm leading-relaxed mb-5">Your trusted online pharmacy since 2010. Genuine medicines, expert advice, and fast delivery to your door.</p>
            <div class="flex items-center gap-2">
                <a id="brand-fb" href="#" target="_blank" class="w-8 h-8 bg-white/5 hover:bg-[#1877F2] rounded-lg flex items-center justify-center text-slate-400 hover:text-white transition-all">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </a>
                <a id="brand-ig" href="#" target="_blank" class="w-8 h-8 bg-white/5 hover:bg-pink-600 rounded-lg flex items-center justify-center text-slate-400 hover:text-white transition-all">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                </a>
                <a id="brand-wa" href="#" target="_blank" class="w-8 h-8 bg-white/5 hover:bg-[#25D366] rounded-lg flex items-center justify-center text-slate-400 hover:text-white transition-all">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                </a>
            </div>
        </div>

        {{-- Quick Links --}}
        <div>
            <h5 class="text-white font-semibold mb-5 text-sm uppercase tracking-wider">Quick Links</h5>
            <ul class="space-y-3 text-sm">
                @foreach(['Home' => '/','About Us' => '/about','Products' => '/products','Contact' => '/contact'] as $label => $href)
                <li><a href="{{ $href }}" class="text-slate-500 hover:text-white transition-colors flex items-center gap-2">
                    <span class="w-1 h-1 bg-blue-500 rounded-full"></span>{{ $label }}
                </a></li>
                @endforeach
            </ul>
        </div>

        {{-- Categories --}}
        <div>
            <h5 class="text-white font-semibold mb-5 text-sm uppercase tracking-wider">Categories</h5>
            <ul id="footer-cats" class="space-y-3 text-sm">
                <li><a href="/products" class="text-slate-500 hover:text-white transition-colors flex items-center gap-2"><span class="w-1 h-1 bg-teal-500 rounded-full"></span>Prescription Drugs</a></li>
                <li><a href="/products" class="text-slate-500 hover:text-white transition-colors flex items-center gap-2"><span class="w-1 h-1 bg-teal-500 rounded-full"></span>Vitamins & Supplements</a></li>
                <li><a href="/products" class="text-slate-500 hover:text-white transition-colors flex items-center gap-2"><span class="w-1 h-1 bg-teal-500 rounded-full"></span>Skin & Beauty</a></li>
                <li><a href="/products" class="text-slate-500 hover:text-white transition-colors flex items-center gap-2"><span class="w-1 h-1 bg-teal-500 rounded-full"></span>Medical Equipment</a></li>
            </ul>
        </div>

        {{-- Contact --}}
        <div>
            <h5 class="text-white font-semibold mb-5 text-sm uppercase tracking-wider">Get In Touch</h5>
            <ul class="space-y-4 text-sm">
                <li class="flex items-start gap-3">
                    <div class="w-8 h-8 bg-blue-500/10 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-3.5 h-3.5 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <div><p class="text-slate-500 text-[11px] uppercase tracking-wider mb-0.5">Phone</p><p id="footer-phone" class="text-slate-300">Loading...</p></div>
                </li>
                <li class="flex items-start gap-3">
                    <div class="w-8 h-8 bg-teal-500/10 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-3.5 h-3.5 text-teal-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div><p class="text-slate-500 text-[11px] uppercase tracking-wider mb-0.5">Email</p><p id="footer-email" class="text-slate-300">Loading...</p></div>
                </li>
                <li class="flex items-start gap-3">
                    <div class="w-8 h-8 bg-rose-500/10 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-3.5 h-3.5 text-rose-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div><p class="text-slate-500 text-[11px] uppercase tracking-wider mb-0.5">Address</p><p id="footer-address" class="text-slate-300">Loading...</p></div>
                </li>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/5 py-5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-[12px] text-slate-600">
            <h3> Eid Sheba © 20266. All rights reserved.</h3>
            <div class="flex items-center gap-4 flex-wrap justify-center">
                <a href="#" class="hover:text-slate-400 transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-slate-400 transition-colors">Terms of Service</a>
                <a href="#" class="hover:text-slate-400 transition-colors">Cookie Policy</a>
            </div>
        </div>
    </div>
</footer>

<script>
// ══════════════════════════════════════════════════════════
// GLOBAL PHARMACY APP
// ══════════════════════════════════════════════════════════
const API = '/api';
const App = {
    token: localStorage.getItem('pharma_token'),
    user: JSON.parse(localStorage.getItem('pharma_user') || 'null'),

    async request(method, path, data = null) {
        const opts = {
            method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            }
        };
        if (this.token) opts.headers['Authorization'] = 'Bearer ' + this.token;
        if (data) opts.body = JSON.stringify(data);
        try {
            const res = await fetch(API + path, opts);
            if (res.status === 401) {
                // Token expired or invalid — clear session silently
                localStorage.removeItem('pharma_token');
                localStorage.removeItem('pharma_user');
                this.token = null;
                this.user = null;
                if (typeof updateAuthUI === 'function') updateAuthUI();
                if (typeof updateCounts === 'function') updateCounts();
                return { success: false, _unauthenticated: true, message: 'Session expired. Please sign in again.' };
            }
            return res.json();
        } catch (e) {
            return { success: false, message: 'Network error' };
        }
    },

    get(path) { return this.request('GET', path); },
    post(path, data) { return this.request('POST', path, data); },
    put(path, data) { return this.request('PUT', path, data); },
    delete(path) { return this.request('DELETE', path); },
};

// ── Toast ──────────────────────────────────────────────
function showToast(msg, type = 'success') {
    const t = document.getElementById('toast');
    const inner = document.getElementById('toast-inner');
    const icon = document.getElementById('toast-icon');
    const msgEl = document.getElementById('toast-msg');
    const colors = { success: 'bg-emerald-600', error: 'bg-red-500', warning: 'bg-amber-500', info: 'bg-blue-600' };
    const icons = { success: '✓', error: '✗', warning: '⚠', info: 'ℹ' };
    inner.className = `flex items-center gap-3 px-5 py-3.5 rounded-2xl shadow-2xl text-sm font-semibold text-white min-w-[280px] ${colors[type]}`;
    icon.textContent = icons[type];
    msgEl.textContent = msg;
    t.classList.remove('hidden');
    t.classList.add('flex');
    clearTimeout(window._toastTimer);
    window._toastTimer = setTimeout(() => { t.classList.add('hidden'); t.classList.remove('flex'); }, 3000);
}

// ── Custom Alert / Confirm ─────────────────────────────
let _confirmCallback = null;

function showAlert(msg, type = 'info') {
    const icons = { success: '✅', error: '❌', warning: '⚠️', info: 'ℹ️' };
    document.getElementById('app-alert-icon').textContent = icons[type] ?? icons.info;
    document.getElementById('app-alert-msg').textContent  = msg;
    const m = document.getElementById('app-alert');
    m.classList.remove('hidden'); m.classList.add('flex');
}
function _closeAlert() {
    const m = document.getElementById('app-alert');
    m.classList.add('hidden'); m.classList.remove('flex');
}

function showConfirm(msg, onConfirm, { icon = '🗑️', confirmText = 'تأكيد', confirmClass = 'bg-red-500 hover:bg-red-600' } = {}) {
    document.getElementById('app-confirm-icon').textContent = icon;
    document.getElementById('app-confirm-msg').textContent  = msg;
    const btn = document.getElementById('app-confirm-ok');
    btn.textContent  = confirmText;
    btn.className    = `flex-1 py-2.5 rounded-2xl ${confirmClass} text-white font-bold text-sm transition-all`;
    _confirmCallback = onConfirm;
    const m = document.getElementById('app-confirm');
    m.classList.remove('hidden'); m.classList.add('flex');
}
function _closeConfirm(confirmed) {
    const m = document.getElementById('app-confirm');
    m.classList.add('hidden'); m.classList.remove('flex');
    if (confirmed && _confirmCallback) _confirmCallback();
    _confirmCallback = null;
}
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('app-confirm-ok')?.addEventListener('click', () => _closeConfirm(true));
});

// ── Auth ───────────────────────────────────────────────
function openAuthModal(tab = 'login') {
    document.getElementById('auth-modal').classList.remove('hidden');
    document.getElementById('auth-modal').classList.add('flex');
    switchModal(tab);
}
function closeAuthModal() {
    document.getElementById('auth-modal').classList.add('hidden');
    document.getElementById('auth-modal').classList.remove('flex');
}
function switchModal(tab) {
    document.getElementById('modal-login').classList.toggle('hidden', tab !== 'login');
    document.getElementById('modal-register').classList.toggle('hidden', tab !== 'register');
}

function _setAuthError(elId, msg) {
    const el = document.getElementById(elId);
    if (!el) return;
    el.textContent = msg;
    el.classList.remove('hidden');
}
function _clearAuthErrors() {
    ['login-error','reg-error'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.classList.add('hidden');
    });
}

function _storeAuth(res) {
    localStorage.setItem('pharma_token', res.token);
    localStorage.setItem('pharma_user', JSON.stringify(res.user ?? res.data));
    App.token = res.token;
    App.user  = res.user ?? res.data;
    updateAuthUI();
    updateCounts();
}

async function doLogin() {
    _clearAuthErrors();
    const email    = document.getElementById('login-email').value.trim();
    const password = document.getElementById('login-password').value;
    if (!email || !password) { _setAuthError('login-error', 'Please enter your email and password.'); return; }
    try {
        const res = await App.post('/auth/login', { email, password });
        if (res.success) {
            _storeAuth(res);
            closeAuthModal();
            showToast('Welcome back, ' + (res.data?.name ?? 'there') + '! 👋', 'success');
        } else if (res.code === 'EMAIL_NOT_FOUND') {
            _setAuthError('login-error', '❌ No account found with this email. Create one?');
        } else if (res.code === 'WRONG_PASSWORD') {
            _setAuthError('login-error', '❌ Incorrect password. Please try again.');
        } else {
            _setAuthError('login-error', res.message || 'Login failed. Please try again.');
        }
    } catch (e) { _setAuthError('login-error', 'Connection error. Please try again.'); }
}

async function doRegister() {
    _clearAuthErrors();
    const name     = document.getElementById('reg-name').value.trim();
    const email    = document.getElementById('reg-email').value.trim();
    const phone    = document.getElementById('reg-phone').value.trim();
    const password = document.getElementById('reg-password').value;
    const confirm  = document.getElementById('reg-confirm').value;
    if (!name || !email || !password) { _setAuthError('reg-error', 'Please fill in all required fields.'); return; }
    if (password.length < 6)          { _setAuthError('reg-error', 'Password must be at least 6 characters.'); return; }
    if (password !== confirm)          { _setAuthError('reg-error', '❌ Passwords do not match.'); return; }
    try {
        const res = await App.post('/auth/register', { name, email, phone, password, password_confirmation: confirm });
        if (res.success) {
            _storeAuth(res);
            closeAuthModal();
            showToast('Welcome to PharmaCare, ' + name + '! 🎉', 'success');
        } else if (res.code === 'EMAIL_EXISTS') {
            _setAuthError('reg-error', '⚠️ This email is already registered. <span class="underline cursor-pointer text-blue-600" onclick="switchModal(\'login\')">Sign in instead?</span>');
            document.getElementById('reg-error').innerHTML = document.getElementById('reg-error').textContent.replace('textContent', '');
            // Use innerHTML for the link
            document.getElementById('reg-error').innerHTML =
                '⚠️ This email is already registered. <button onclick="switchModal(\'login\')" class="underline text-blue-600 font-semibold">Sign in instead?</button>';
            document.getElementById('reg-error').classList.remove('hidden');
        } else {
            _setAuthError('reg-error', res.message || 'Registration failed.');
        }
    } catch (e) { _setAuthError('reg-error', 'Connection error. Please try again.'); }
}

// ── Google OAuth ───────────────────────────────────────
let _googlePopup = null;

function signInWithGoogle() {
    const w = 500, h = 620;
    const left = Math.round((screen.width - w) / 2);
    const top  = Math.round((screen.height - h) / 2);
    _googlePopup = window.open(
        '/auth/google',
        'PharmaCare — Sign in with Google',
        `width=${w},height=${h},left=${left},top=${top},scrollbars=yes`
    );
}

window.addEventListener('message', (event) => {
    if (event.data?.type !== 'PHARMA_GOOGLE_AUTH') return;
    const payload = event.data.payload;
    if (payload.success) {
        _storeAuth(payload);
        closeAuthModal();
        showToast('Welcome, ' + payload.user.name + '! 🎉', 'success');
        if (_googlePopup) { _googlePopup.close(); _googlePopup = null; }
    } else {
        showToast(payload.message || 'Google sign-in failed', 'error');
    }
});

// Handle fallback (no popup support)
document.addEventListener('DOMContentLoaded', () => {
    const raw = sessionStorage.getItem('pharma_google_payload');
    if (raw) {
        sessionStorage.removeItem('pharma_google_payload');
        try {
            const payload = JSON.parse(raw);
            if (payload.success) { _storeAuth(payload); updateAuthUI(); updateCounts(); }
        } catch(e) {}
    }
});

async function doLogout() {
    try { await App.post('/auth/logout'); } catch (e) {}
    localStorage.removeItem('pharma_token');
    localStorage.removeItem('pharma_user');
    App.token = null;
    App.user = null;
    updateAuthUI();
    updateCounts();
    showToast('Signed out successfully', 'info');
    setTimeout(() => location.href = '/', 1000);
}

function toggleUserMenu() {
    const m = document.getElementById('user-menu');
    m.classList.toggle('hidden');
}
document.addEventListener('click', (e) => {
    const menu = document.getElementById('user-menu');
    if (menu && !menu.closest('#auth-user')?.contains(e.target)) {
        menu.classList.add('hidden');
    }
});

function updateAuthUI() {
    const guest = document.getElementById('auth-guest');
    const user = document.getElementById('auth-user');
    const nameEl = document.getElementById('user-name');
    const avatar = document.getElementById('user-avatar');
    const adminItem = document.getElementById('admin-menu-item');
    const mobGuest = document.getElementById('mob-guest');
    const mobUser = document.getElementById('mob-user');
    const mobName = document.getElementById('mob-name');
    const mobAvatar = document.getElementById('mob-avatar');

    if (App.user && App.token) {
        guest?.classList.add('hidden');
        user?.classList.remove('hidden');
        user?.classList.add('flex');
        if (nameEl) nameEl.textContent = App.user.name;
        if (avatar) avatar.textContent = App.user.name.charAt(0).toUpperCase();
        if (App.user.role === 'admin') adminItem?.classList.remove('hidden');
        mobGuest?.classList.add('hidden');
        mobUser?.classList.remove('hidden');
        if (mobName) mobName.textContent = App.user.name;
        if (mobAvatar) mobAvatar.textContent = App.user.name.charAt(0).toUpperCase();
    } else {
        guest?.classList.remove('hidden');
        user?.classList.add('hidden');
        user?.classList.remove('flex');
        mobGuest?.classList.remove('hidden');
        mobUser?.classList.add('hidden');
    }
}

// ── Cart & Wishlist Counts ────────────────────────────
async function updateCounts() {
    const cartEl  = document.getElementById('cart-count');
    const wishEl  = document.getElementById('wishlist-count');
    if (!App.token) {
        if (cartEl) cartEl.textContent  = '0';
        if (wishEl) wishEl.textContent  = '0';
        return;
    }
    try {
        const [cart, wish] = await Promise.all([App.get('/cart/count'), App.get('/wishlist/count')]);
        // If token invalid, counts were already zeroed by the 401 handler
        if (cart.success && cartEl) cartEl.textContent  = cart.count  || 0;
        if (wish.success && wishEl) wishEl.textContent  = wish.count  || 0;
    } catch(e) {}
}

// ── Add to Cart ────────────────────────────────────────
async function addToCart(productId, qty = 1) {
    if (!App.token) { openAuthModal('login'); showToast('Please sign in to add items to cart', 'warning'); return; }
    try {
        const res = await App.post('/cart/add', { product_id: productId, quantity: qty });
        if (res._unauthenticated) { openAuthModal('login'); showToast('Session expired. Please sign in again.', 'warning'); return; }
        if (res.success) {
            showToast('Added to cart! 🛒', 'success');
            updateCounts();
        } else {
            showToast(res.message || 'Failed to add to cart', 'error');
        }
    } catch(e) { showToast('Connection error', 'error'); }
}

// ── Add to Wishlist ────────────────────────────────────
async function addToWishlist(productId) {
    if (!App.token) { openAuthModal('login'); showToast('Please sign in to use wishlist', 'warning'); return; }
    try {
        const res = await App.post('/wishlist/add', { product_id: productId });
        if (res._unauthenticated) { openAuthModal('login'); showToast('Session expired. Please sign in again.', 'warning'); return; }
        if (res.success) {
            showToast('Added to wishlist! ❤️', 'success');
            updateCounts();
        } else {
            showToast(res.message || 'Already in wishlist', 'info');
        }
    } catch(e) { showToast('Connection error', 'error'); }
}

// ── Search ─────────────────────────────────────────────
let searchTimer;
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('search-input');
    if (!input) return;
    input.addEventListener('input', () => {
        clearTimeout(searchTimer);
        const q = input.value.trim();
        if (q.length < 2) { document.getElementById('search-results').classList.add('hidden'); return; }
        searchTimer = setTimeout(() => liveSearch(q), 300);
    });
    input.addEventListener('keydown', (e) => { if (e.key === 'Enter') doSearch(); });
});

async function liveSearch(q) {
    try {
        const res = await App.get('/products?search=' + encodeURIComponent(q) + '&per_page=5');
        const box = document.getElementById('search-results');
        const searchEl = document.getElementById('search-container');
        if (!res.success || !res.data.data.length) { box.classList.add('hidden'); return; }

        const rect = searchEl.getBoundingClientRect();
        box.style.top = (rect.bottom + 8) + 'px';
        box.style.left = rect.left + 'px';
        box.style.width = rect.width + 'px';

        box.innerHTML = res.data.data.map(p => `
            <a href="/products/${p.id}" class="flex items-center gap-3 p-3 hover:bg-slate-50 transition-colors">
                <div class="w-12 h-12 bg-blue-50 rounded-lg flex-shrink-0 overflow-hidden">
                    <img src="${p.image_url || 'https://via.placeholder.com/48'}" class="w-full h-full object-cover" onerror="this.src='https://via.placeholder.com/48'">
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-slate-800 font-semibold text-sm truncate">${p.name}</p>
                    <p class="text-blue-600 font-bold text-sm">${p.price} EGP</p>
                </div>
            </a>
        `).join('') + `<a href="/products?search=${encodeURIComponent(q)}" class="block text-center text-blue-600 text-sm font-semibold py-2 hover:bg-blue-50 transition-colors border-t border-slate-100">View all results →</a>`;
        box.classList.remove('hidden');
    } catch(e) {}
}

function doSearch() {
    const q = document.getElementById('search-input')?.value.trim();
    const cat = document.getElementById('search-category')?.value;
    if (!q) { window.location.href = '/products'; return; }
    let url = '/products?search=' + encodeURIComponent(q);
    if (cat) url += '&category_id=' + cat;
    window.location.href = url;
}

document.addEventListener('click', (e) => {
    if (!document.getElementById('search-container')?.contains(e.target)) {
        document.getElementById('search-results')?.classList.add('hidden');
    }
});

// ── Load Settings (contact, social media) ────────────
async function loadSettings() {
    try {
        const res = await App.get('/settings/contact/get');
        if (res.success) {
            const s = res.data;
            if (s.phone_1) document.getElementById('footer-phone').textContent = s.phone_1 + (s.phone_2 ? ' / ' + s.phone_2 : '');
            if (s.email) document.getElementById('footer-email').textContent = s.email;
            if (s.address) document.getElementById('footer-address').textContent = s.address;
            if (s.facebook) ['footer-fb', 'brand-fb'].forEach(id => { const el = document.getElementById(id); if (el) el.href = s.facebook; });
            if (s.instagram) ['footer-ig', 'brand-ig'].forEach(id => { const el = document.getElementById(id); if (el) el.href = s.instagram; });
            if (s.whatsapp) ['footer-wa', 'brand-wa'].forEach(id => { const el = document.getElementById(id); if (el) el.href = 'https://wa.me/' + s.whatsapp.replace(/\D/g,''); });
        }
    } catch(e) {}
}

// ── Load Categories for search ──────────────────────
async function loadCategories() {
    try {
        const res = await App.get('/categories');
        if (res.success) {
            const sel = document.getElementById('search-category');
            if (!sel) return;
            res.data.forEach(cat => {
                const opt = document.createElement('option');
                opt.value = cat.id;
                opt.className = 'bg-slate-800';
                opt.textContent = cat.name;
                sel.appendChild(opt);
            });
        }
    } catch(e) {}
}

// ── Mobile Menu ───────────────────────────────────────
function toggleMobile() {
    const m = document.getElementById('mobile-menu');
    m.classList.toggle('hidden');
    document.body.classList.toggle('overflow-hidden', !m.classList.contains('hidden'));
}
function doSearchMobile() {
    const q = document.getElementById('mobile-search')?.value.trim();
    if (!q) window.location.href = '/products';
    else window.location.href = '/products?search=' + encodeURIComponent(q);
}

// ── Init ──────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    updateAuthUI();
    updateCounts();
    loadSettings();
    loadCategories();
});
</script>

@stack('scripts')
</body>
</html>
