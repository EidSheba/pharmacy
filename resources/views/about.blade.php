@extends('layouts.app')
@section('title', 'About Us — PharmaCare')

@section('content')

{{-- Hero --}}
<div class="relative overflow-hidden rounded-2xl mb-10"
     style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 60%, #1d4ed8 100%);">
    <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 20% 80%, #3b82f6 0%, transparent 50%), radial-gradient(circle at 80% 20%, #6366f1 0%, transparent 50%);"></div>
    <div class="relative z-10 flex flex-col lg:flex-row items-start lg:items-center justify-between px-6 sm:px-10 py-10 sm:py-16 gap-8">
        <div class="max-w-xl">
            <p class="text-blue-300 text-xs font-bold uppercase tracking-[0.25em] mb-3">Our Story</p>
            <h1 class="text-white font-black text-3xl sm:text-4xl lg:text-5xl leading-[1.05] mb-5">
                Redefining<br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-300 to-teal-300">
                    Healthcare
                </span><br>
                Since 2010
            </h1>
            <p class="text-slate-400 leading-relaxed text-base mb-8">
                PharmaCare started with a single mission — make quality healthcare accessible to everyone, everywhere. Today we serve over 50,000 customers with genuine medicines, expert pharmacists, and a seamless digital experience.
            </p>
            <div class="flex items-center gap-4">
                <a href="/products" class="bg-blue-600 hover:bg-blue-500 text-white font-bold px-6 py-3 rounded-xl text-sm transition-all hover:shadow-xl hover:shadow-blue-900/50">
                    Browse Products
                </a>
                <a href="/contact" class="text-white/70 hover:text-white text-sm font-medium transition-colors flex items-center gap-2">
                    Get in Touch
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
        <div class="flex-shrink-0 grid grid-cols-2 gap-3 w-full lg:w-auto">
            @foreach([
                ['50K+','Happy Customers','text-blue-400'],
                ['5K+','Products Listed','text-teal-400'],
                ['10+','Years of Trust','text-violet-400'],
                ['4.9★','Average Rating','text-amber-400'],
            ] as [$num,$label,$color])
            <div class="bg-white/5 border border-white/10 backdrop-blur-sm rounded-2xl px-6 py-5 text-center">
                <div class="font-black text-2xl {{ $color }} mb-1">{{ $num }}</div>
                <div class="text-slate-400 text-xs font-medium">{{ $label }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Mission & Values --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-10">
    @foreach([
        ['🎯','Our Mission','bg-blue-50','text-blue-600','border-blue-100',
         'To make genuine, high-quality medications and healthcare products accessible to every individual and family — with transparency, trust, and care at every step.'],
        ['🌍','Our Vision','bg-teal-50','text-teal-600','border-teal-100',
         'To become the leading digital pharmacy in the region — a platform where healthcare meets technology, and every customer feels genuinely looked after.'],
        ['❤️','Our Values','bg-rose-50','text-rose-600','border-rose-100',
         'Integrity, transparency, patient-first thinking, and relentless commitment to quality. These aren\'t just words — they\'re the foundation of every decision we make.'],
    ] as [$icon,$title,$bg,$tc,$border,$desc])
    <div class="bg-white rounded-2xl border {{ $border }} p-7 hover:shadow-lg hover:shadow-slate-100 transition-all">
        <div class="w-12 h-12 {{ $bg }} rounded-2xl flex items-center justify-center text-2xl mb-5">{{ $icon }}</div>
        <h3 class="text-slate-800 font-bold text-lg mb-3">{{ $title }}</h3>
        <p class="text-slate-500 text-sm leading-relaxed">{{ $desc }}</p>
    </div>
    @endforeach
</div>

{{-- Team --}}
<section class="mb-12">
    <div class="text-center mb-8">
        <p class="text-blue-600 text-xs font-bold uppercase tracking-wider mb-2">The People Behind PharmaCare</p>
        <h2 class="text-slate-800 font-black text-3xl">Meet Our Expert Team</h2>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach([
            ['https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=400&h=400&fit=crop&q=80','Dr. Adam Mitchell','Chief Pharmacist','15 years · Clinical Pharmacy','bg-blue-50','text-blue-600'],
            ['https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=400&h=400&fit=crop&q=80','Dr. Sarah Bennett','Nutrition Specialist','10 years · Dietetics & Wellness','bg-rose-50','text-rose-600'],
            ['https://images.unsplash.com/photo-1622253692010-333f2da6031d?w=400&h=400&fit=crop&q=80','Dr. James Holt','Clinical Advisor','12 years · Internal Medicine','bg-teal-50','text-teal-600'],
        ] as [$img,$name,$role,$exp,$bg,$tc])
        <div class="bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl hover:shadow-slate-100 hover:-translate-y-1 transition-all">
            <div class="relative">
                <img src="{{ $img }}" alt="{{ $name }}" class="w-full h-56 object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                <div class="absolute bottom-4 left-4">
                    <span class="bg-white/90 backdrop-blur-sm {{ $tc }} text-[10px] font-black px-3 py-1 rounded-full">{{ $exp }}</span>
                </div>
            </div>
            <div class="p-5">
                <h4 class="text-slate-800 font-bold text-base">{{ $name }}</h4>
                <p class="{{ $tc }} text-sm font-semibold mt-0.5">{{ $role }}</p>
                <div class="flex items-center gap-2 mt-3">
                    <a href="#" class="w-7 h-7 bg-slate-100 hover:bg-blue-100 rounded-lg flex items-center justify-center text-slate-500 hover:text-blue-600 transition-all">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                    <a href="#" class="w-7 h-7 bg-slate-100 hover:bg-blue-100 rounded-lg flex items-center justify-center text-slate-500 hover:text-blue-600 transition-all">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- CTA --}}
<div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl p-7 sm:p-10 text-center relative overflow-hidden">
    <div class="absolute inset-0 opacity-10" style="background-image: repeating-linear-gradient(45deg, white 0, white 1px, transparent 0, transparent 50%); background-size: 12px 12px;"></div>
    <div class="relative z-10">
        <h3 class="text-white font-black text-2xl mb-3">Need a Pharmacist's Advice?</h3>
        <p class="text-blue-100 text-sm mb-7 max-w-md mx-auto">Our licensed pharmacists are available 24/7 to answer your health questions and guide you to the right products.</p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="/contact" class="bg-white text-blue-700 hover:bg-blue-50 font-black px-8 py-3.5 rounded-xl transition-all shadow-lg hover:shadow-xl text-sm">
                Contact Us Now →
            </a>
            <a href="/products" class="text-white/80 hover:text-white font-semibold text-sm border border-white/20 hover:border-white/40 px-6 py-3.5 rounded-xl transition-all">
                Browse Products
            </a>
        </div>
    </div>
</div>

@endsection
