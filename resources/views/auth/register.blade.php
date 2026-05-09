<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — PharmaCare</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700,800&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen flex antialiased">

{{-- Left — Hero --}}
<div class="w-96 flex-shrink-0 relative overflow-hidden">
    <img src="https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=800&h=1000&fit=crop&q=85"
         alt="Pharmacy" class="absolute inset-0 w-full h-full object-cover"/>
    <div class="absolute inset-0 bg-gradient-to-b from-slate-900/70 to-blue-900/80"></div>

    <div class="relative z-10 flex flex-col justify-between h-full p-10">
        <a href="/" class="flex items-center gap-2.5">
            <div class="w-9 h-9 bg-gradient-to-br from-teal-400 to-blue-600 rounded-xl flex items-center justify-center font-black text-white text-lg">✚</div>
            <span class="text-white font-bold text-lg">PharmaCare</span>
        </a>

        <div>
            <h2 class="text-white font-black text-2xl leading-tight mb-4">Join 50,000+<br>happy customers</h2>
            <div class="space-y-3">
                @foreach(['Free delivery on first order','Access to 5,000+ products','24/7 pharmacist support','Exclusive member discounts'] as $benefit)
                <div class="flex items-center gap-3">
                    <div class="w-5 h-5 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-3 h-3 text-teal-300" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <span class="text-blue-100 text-sm">{{ $benefit }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Right — Form --}}
<div class="flex-1 flex items-center justify-center px-12 py-10 overflow-y-auto bg-white">
    <div class="w-full max-w-lg">

        <p class="text-blue-600 text-xs font-bold uppercase tracking-widest mb-2">Get Started</p>
        <h1 class="text-slate-900 font-black text-3xl leading-tight mb-2">Create your account</h1>
        <p class="text-slate-400 text-sm mb-8">Already have an account? <a href="/login" class="text-blue-600 font-semibold hover:underline">Sign in here</a></p>

        {{-- Social --}}
        <div class="grid grid-cols-2 gap-3 mb-6">
            <button class="flex items-center justify-center gap-2.5 border-2 border-slate-200 hover:border-slate-300 hover:bg-slate-50 rounded-xl py-3 transition-all text-sm font-semibold text-slate-600">
                <svg class="w-5 h-5" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                Continue with Google
            </button>
            <button class="flex items-center justify-center gap-2.5 border-2 border-slate-200 hover:border-blue-200 hover:bg-blue-50 rounded-xl py-3 transition-all text-sm font-semibold text-slate-600">
                <svg class="w-5 h-5" fill="#1877F2" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                Continue with Facebook
            </button>
        </div>

        <div class="relative flex items-center gap-3 mb-6">
            <div class="flex-1 h-px bg-slate-200"></div>
            <span class="text-slate-400 text-xs font-medium">or fill in the form</span>
            <div class="flex-1 h-px bg-slate-200"></div>
        </div>

        <form class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">First Name</label>
                    <input type="text" placeholder="John"
                           class="w-full bg-slate-50 border-2 border-slate-200 focus:border-blue-500 focus:bg-white text-slate-800 text-sm px-4 py-3.5 rounded-xl focus:outline-none transition-all placeholder-slate-400"/>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Last Name</label>
                    <input type="text" placeholder="Smith"
                           class="w-full bg-slate-50 border-2 border-slate-200 focus:border-blue-500 focus:bg-white text-slate-800 text-sm px-4 py-3.5 rounded-xl focus:outline-none transition-all placeholder-slate-400"/>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Email Address</label>
                <div class="relative">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <input type="email" placeholder="you@example.com"
                           class="w-full bg-slate-50 border-2 border-slate-200 focus:border-blue-500 focus:bg-white text-slate-800 text-sm pl-11 pr-4 py-3.5 rounded-xl focus:outline-none transition-all placeholder-slate-400"/>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Phone Number <span class="text-slate-400 normal-case font-normal">(optional)</span></label>
                <input type="tel" placeholder="+1 (xxx) xxx-xxxx"
                       class="w-full bg-slate-50 border-2 border-slate-200 focus:border-blue-500 focus:bg-white text-slate-800 text-sm px-4 py-3.5 rounded-xl focus:outline-none transition-all placeholder-slate-400"/>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Password</label>
                <div class="relative">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <input id="pwd1" type="password" placeholder="At least 8 characters"
                           class="w-full bg-slate-50 border-2 border-slate-200 focus:border-blue-500 focus:bg-white text-slate-800 text-sm pl-11 pr-12 py-3.5 rounded-xl focus:outline-none transition-all placeholder-slate-400" oninput="checkStrength(this.value)"/>
                    <button type="button" onclick="togglePwd('pwd1')" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </button>
                </div>
                {{-- Strength --}}
                <div class="flex gap-1 mt-2" id="strengthBars">
                    <div class="h-1 flex-1 rounded-full bg-slate-200" id="s1"></div>
                    <div class="h-1 flex-1 rounded-full bg-slate-200" id="s2"></div>
                    <div class="h-1 flex-1 rounded-full bg-slate-200" id="s3"></div>
                    <div class="h-1 flex-1 rounded-full bg-slate-200" id="s4"></div>
                </div>
                <p id="strengthText" class="text-[10px] text-slate-400 mt-1"></p>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Confirm Password</label>
                <div class="relative">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <input id="pwd2" type="password" placeholder="Re-enter your password"
                           class="w-full bg-slate-50 border-2 border-slate-200 focus:border-blue-500 focus:bg-white text-slate-800 text-sm pl-11 pr-4 py-3.5 rounded-xl focus:outline-none transition-all placeholder-slate-400"/>
                </div>
            </div>

            <label class="flex items-start gap-3 cursor-pointer">
                <input type="checkbox" class="mt-0.5 w-4 h-4 accent-blue-600 rounded flex-shrink-0">
                <span class="text-sm text-slate-600 leading-relaxed">
                    I agree to PharmaCare's <a href="#" class="text-blue-600 hover:underline font-medium">Terms of Service</a> and <a href="#" class="text-blue-600 hover:underline font-medium">Privacy Policy</a>. I confirm I am 18 years or older.
                </span>
            </label>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 active:scale-[0.98] text-white font-black py-4 rounded-xl transition-all hover:shadow-xl hover:shadow-blue-200 text-base">
                Create Account →
            </button>
        </form>

        <p class="text-slate-400 text-[11px] text-center mt-6">
            By creating an account, you agree to receive health tips & offers. <a href="#" class="hover:text-slate-600 underline">Unsubscribe anytime.</a>
        </p>
    </div>
</div>

<script>
function togglePwd(id) {
    const el = document.getElementById(id);
    el.type = el.type === 'password' ? 'text' : 'password';
}
function checkStrength(v) {
    const bars = [document.getElementById('s1'),document.getElementById('s2'),document.getElementById('s3'),document.getElementById('s4')];
    const txt = document.getElementById('strengthText');
    bars.forEach(b => { b.className = 'h-1 flex-1 rounded-full bg-slate-200'; });
    if (!v) { txt.textContent = ''; return; }
    let score = 0;
    if (v.length >= 8) score++;
    if (/[A-Z]/.test(v)) score++;
    if (/[0-9]/.test(v)) score++;
    if (/[^A-Za-z0-9]/.test(v)) score++;
    const colors = ['bg-red-400','bg-orange-400','bg-yellow-400','bg-emerald-500'];
    const labels = ['Weak','Fair','Good','Strong'];
    for (let i=0;i<score;i++) { bars[i].classList.add(colors[score-1]); bars[i].classList.remove('bg-slate-200'); }
    txt.textContent = 'Password strength: ' + labels[score-1];
    txt.className = 'text-[10px] mt-1 ' + (['text-red-500','text-orange-500','text-yellow-600','text-emerald-600'][score-1]);
}
</script>
</body>
</html>
