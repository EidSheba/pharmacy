<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — PharmaCare</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700,800&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen flex antialiased">

{{-- Left — Form --}}
<div class="w-[480px] flex-shrink-0 flex flex-col justify-between px-12 py-10 bg-white border-r border-slate-100">

    {{-- Logo --}}
    <div>
        <a href="/" class="flex items-center gap-2.5 mb-14">
            <div class="w-9 h-9 bg-gradient-to-br from-teal-400 to-blue-600 rounded-xl flex items-center justify-center font-black text-white text-lg">✚</div>
            <span class="text-slate-900 font-bold text-lg">PharmaCare</span>
        </a>

        <p class="text-blue-600 text-xs font-bold uppercase tracking-widest mb-2">Welcome Back</p>
        <h1 class="text-slate-900 font-black text-3xl leading-tight mb-2">Sign in to your<br>account</h1>
        <p class="text-slate-400 text-sm mb-10">Don't have an account? <a href="/register" class="text-blue-600 font-semibold hover:underline">Create one free</a></p>

        {{-- Social Login --}}
        <div class="grid grid-cols-2 gap-3 mb-7">
            <button class="flex items-center justify-center gap-2.5 border-2 border-slate-200 hover:border-slate-300 hover:bg-slate-50 rounded-xl py-3 transition-all text-sm font-semibold text-slate-600">
                <svg class="w-5 h-5" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                Google
            </button>
            <button class="flex items-center justify-center gap-2.5 border-2 border-slate-200 hover:border-blue-200 hover:bg-blue-50 rounded-xl py-3 transition-all text-sm font-semibold text-slate-600">
                <svg class="w-5 h-5" fill="#1877F2" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                Facebook
            </button>
        </div>

        <div class="relative flex items-center gap-3 mb-7">
            <div class="flex-1 h-px bg-slate-200"></div>
            <span class="text-slate-400 text-xs font-medium">or sign in with email</span>
            <div class="flex-1 h-px bg-slate-200"></div>
        </div>

        {{-- Form --}}
        <form class="space-y-4" onsubmit="handleLogin(event)">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Email Address</label>
                <div class="relative">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <input id="login-email" type="email" placeholder="you@example.com" autofocus
                           class="w-full bg-slate-50 border-2 border-slate-200 focus:border-blue-500 focus:bg-white text-slate-800 text-sm pl-11 pr-4 py-3.5 rounded-xl focus:outline-none transition-all placeholder-slate-400"/>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="text-xs font-bold text-slate-700 uppercase tracking-wider">Password</label>
                    <a href="#" class="text-xs text-blue-600 hover:underline font-medium">Forgot password?</a>
                </div>
                <div class="relative">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <input id="login-password" type="password" placeholder="Enter your password"
                           class="w-full bg-slate-50 border-2 border-slate-200 focus:border-blue-500 focus:bg-white text-slate-800 text-sm pl-11 pr-12 py-3.5 rounded-xl focus:outline-none transition-all placeholder-slate-400"/>
                    <button type="button" onclick="togglePwd('login-password','eyePwd')" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 transition-colors">
                        <svg id="eyePwd" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </button>
                </div>
            </div>

            <p id="login-error" class="hidden text-red-500 text-xs font-medium bg-red-50 border border-red-100 rounded-lg px-3 py-2"></p>

            <div class="flex items-center gap-2.5">
                <input type="checkbox" id="remember" class="w-4 h-4 accent-blue-600 rounded">
                <label for="remember" class="text-sm text-slate-600 cursor-pointer select-none">Keep me signed in</label>
            </div>

            <button type="submit" id="login-btn"
                    class="w-full bg-blue-600 hover:bg-blue-700 active:scale-[0.98] text-white font-black py-4 rounded-xl transition-all hover:shadow-xl hover:shadow-blue-200 text-base mt-2">
                Sign In →
            </button>
        </form>
    </div>

    <p class="text-slate-400 text-[11px] text-center mt-8">
        Protected by <span class="font-semibold">PharmaCare Security</span> · <a href="#" class="hover:text-slate-600">Privacy</a> · <a href="#" class="hover:text-slate-600">Terms</a>
    </p>
</div>

{{-- Right — Hero --}}
<div class="flex-1 relative overflow-hidden">
    <img src="https://images.unsplash.com/photo-1576671081837-49000212a370?w=1200&h=900&fit=crop&q=85"
         alt="Pharmacy" class="absolute inset-0 w-full h-full object-cover"/>
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/80 to-slate-900/60"></div>

    <div class="relative z-10 flex flex-col justify-end h-full p-14">
        <div class="max-w-sm">
            <div class="flex gap-1.5 mb-5">
                @for($i=0;$i<5;$i++)<svg class="w-5 h-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor
            </div>
            <blockquote class="text-white text-lg font-semibold leading-relaxed mb-5">
                "PharmaCare has been my go-to pharmacy for over 3 years. The quality is unmatched and delivery is always on time."
            </blockquote>
            <div class="flex items-center gap-3">
                <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=80&h=80&fit=crop" class="w-10 h-10 rounded-full object-cover border-2 border-white/30">
                <div>
                    <p class="text-white font-semibold text-sm">Sarah Johnson</p>
                    <p class="text-blue-200 text-xs">Verified Customer</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePwd(id, eyeId) {
    const input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
}

async function handleLogin(e) {
    e.preventDefault();
    const email    = document.getElementById('login-email').value.trim();
    const password = document.getElementById('login-password').value;
    const errEl    = document.getElementById('login-error');
    const btn      = document.getElementById('login-btn');

    errEl.classList.add('hidden');
    if (!email || !password) {
        errEl.textContent = 'Please enter your email and password.';
        errEl.classList.remove('hidden');
        return;
    }

    btn.disabled = true;
    btn.textContent = 'Signing in…';

    try {
        const res = await fetch('/api/auth/login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ email, password }),
        });
        const data = await res.json();

        if (data.success) {
            localStorage.setItem('pharma_token', data.token);
            localStorage.setItem('pharma_user', JSON.stringify(data.data));
            window.location.href = data.data?.role === 'admin' ? '/admin' : '/';
        } else if (data.code === 'EMAIL_NOT_FOUND') {
            errEl.textContent = 'No account found with this email.';
            errEl.classList.remove('hidden');
        } else if (data.code === 'WRONG_PASSWORD') {
            errEl.textContent = 'Incorrect password. Please try again.';
            errEl.classList.remove('hidden');
        } else {
            errEl.textContent = data.message || 'Login failed. Please try again.';
            errEl.classList.remove('hidden');
        }
    } catch (err) {
        errEl.textContent = 'Connection error. Please try again.';
        errEl.classList.remove('hidden');
    }

    btn.disabled = false;
    btn.textContent = 'Sign In →';
}
</script>
</body>
</html>
