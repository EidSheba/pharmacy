@extends('layouts.app')
@section('title', 'Contact Us — PharmaCare')

@section('content')

{{-- Hero --}}
<div class="relative overflow-hidden rounded-3xl mb-10" style="background:linear-gradient(135deg,#0f172a 0%,#1e3a8a 60%,#1d4ed8 100%)">
    <div class="absolute inset-0 opacity-10" style="background-image:radial-gradient(circle at 20% 50%,#60a5fa 0%,transparent 50%),radial-gradient(circle at 80% 20%,#a78bfa 0%,transparent 40%)"></div>
    <div class="relative z-10 px-5 sm:px-10 py-10 sm:py-16 text-center">
        <span class="inline-flex items-center gap-2 bg-blue-500/20 border border-blue-400/30 text-blue-300 text-xs font-bold px-4 py-1.5 rounded-full uppercase tracking-wider mb-5">
            <span class="w-1.5 h-1.5 bg-blue-400 rounded-full animate-pulse"></span> 24/7 Support Available
        </span>
        <h1 class="text-white font-black text-3xl sm:text-5xl leading-tight mb-4">We're Here to <span class="text-blue-400">Help You</span></h1>
        <p class="text-blue-200 text-base sm:text-lg max-w-xl mx-auto leading-relaxed">Our licensed pharmacists and support team are always ready to answer your questions and assist with your health needs.</p>
        <div class="flex items-center justify-center gap-6 mt-8 flex-wrap">
            <div class="flex items-center gap-2 text-blue-300 text-sm">
                <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Reply within 2 hours
            </div>
            <div class="flex items-center gap-2 text-blue-300 text-sm">
                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                100% Confidential
            </div>
            <div class="flex items-center gap-2 text-blue-300 text-sm">
                <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                Expert Pharmacists
            </div>
        </div>
    </div>
</div>

{{-- Contact Cards --}}
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-10">
    @foreach([
        ['icon' => '📞', 'label' => 'Call Us', 'value' => '+1 (800) 234-5678', 'sub' => 'Mon–Sun · 9am–11pm', 'color' => 'from-blue-500 to-blue-700', 'bg' => 'bg-blue-50', 'border' => 'border-blue-100', 'id' => 'contact-phone'],
        ['icon' => '📧', 'label' => 'Email Us', 'value' => 'hello@pharmacare.com', 'sub' => 'Reply within 2 hours', 'color' => 'from-teal-500 to-teal-700', 'bg' => 'bg-teal-50', 'border' => 'border-teal-100', 'id' => 'contact-email'],
        ['icon' => '📍', 'label' => 'Visit Us', 'value' => '123 Health St, Cairo', 'sub' => 'Open 7 days a week', 'color' => 'from-violet-500 to-violet-700', 'bg' => 'bg-violet-50', 'border' => 'border-violet-100', 'id' => 'contact-address'],
        ['icon' => '💬', 'label' => 'Live Chat', 'value' => 'Start a Chat', 'sub' => 'Average wait: 2 min', 'color' => 'from-amber-500 to-orange-600', 'bg' => 'bg-amber-50', 'border' => 'border-amber-100', 'id' => ''],
    ] as $card)
    <div class="group bg-white border {{ $card['border'] }} rounded-2xl p-5 hover:shadow-xl hover:shadow-slate-100 hover:-translate-y-1 transition-all">
        <div class="w-12 h-12 bg-gradient-to-br {{ $card['color'] }} rounded-xl flex items-center justify-center text-2xl mb-4 shadow-lg">{{ $card['icon'] }}</div>
        <p class="text-slate-500 text-[10px] font-bold uppercase tracking-wider mb-1">{{ $card['label'] }}</p>
        <p class="text-slate-800 font-bold text-sm {{ $card['id'] ? '' : '' }}" @if($card['id']) id="{{ $card['id'] }}" @endif>{{ $card['value'] }}</p>
        <p class="text-slate-400 text-xs mt-0.5">{{ $card['sub'] }}</p>
    </div>
    @endforeach
</div>

{{-- Main Grid --}}
<div class="grid grid-cols-1 lg:grid-cols-5 gap-6 mb-10">

    {{-- Left column --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- Hours Card --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-slate-800 font-bold text-base">Working Hours</h3>
            </div>
            <div class="space-y-3">
                @foreach([
                    ['Monday – Friday', '9:00 AM – 11:00 PM', 'emerald'],
                    ['Saturday', '10:00 AM – 10:00 PM', 'emerald'],
                    ['Sunday', '11:00 AM – 8:00 PM', 'amber'],
                    ['Pharmacist Hotline', '24 / 7 Available', 'blue'],
                ] as [$day, $hours, $color])
                <div class="flex items-center justify-between py-2 border-b border-slate-50 last:border-0">
                    <span class="text-slate-500 text-sm font-medium">{{ $day }}</span>
                    <span class="text-{{ $color }}-600 font-bold text-xs bg-{{ $color }}-50 px-2.5 py-1 rounded-lg">{{ $hours }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Social Card --}}
        <div class="bg-gradient-to-br from-slate-900 to-[#1e3a8a] rounded-2xl p-6 shadow-xl">
            <h3 class="text-white font-bold text-base mb-1">Follow PharmaCare</h3>
            <p class="text-slate-400 text-xs mb-5">Stay updated with health tips & exclusive deals</p>
            <div class="grid grid-cols-2 gap-2.5">
                @foreach([
                    ['Facebook', '#1877F2', 'M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z', 'social-fb'],
                    ['Instagram', '#e1306c', 'M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z', 'social-ig'],
                    ['WhatsApp', '#25D366', 'M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z', 'social-wa'],
                    ['TikTok', '#010101', 'M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z', ''],
                ] as [$name, $color, $path, $id])
                <a href="#" @if($id) id="{{ $id }}" @endif target="_blank"
                   class="flex items-center gap-2.5 bg-white/5 hover:bg-white/10 border border-white/10 rounded-xl px-3 py-2.5 transition-all group">
                    <div class="w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0" style="background:{{ $color }}25">
                        <svg class="w-4 h-4" fill="{{ $color }}" viewBox="0 0 24 24"><path d="{{ $path }}"/></svg>
                    </div>
                    <span class="text-slate-300 text-xs font-semibold group-hover:text-white transition-colors">{{ $name }}</span>
                </a>
                @endforeach
            </div>
        </div>

        {{-- Map placeholder --}}
        <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-sm">
            <div class="h-48 bg-gradient-to-br from-blue-50 to-slate-100 flex items-center justify-center relative">
                <div class="text-center">
                    <div class="text-5xl mb-2">📍</div>
                    <p class="text-slate-600 font-semibold text-sm">123 Health Street</p>
                    <p class="text-slate-400 text-xs">Cairo, Egypt</p>
                </div>
                <div class="absolute inset-0 bg-[url('https://api.mapbox.com/styles/v1/mapbox/light-v11/static/30.0626,31.2497,13,0/600x200?access_token=pk.demo')] bg-cover bg-center opacity-0"></div>
            </div>
            <div class="px-5 py-4 flex items-center justify-between">
                <div>
                    <p class="text-slate-700 font-semibold text-sm" id="map-address">123 Health Street, Cairo, Egypt</p>
                    <p class="text-slate-400 text-xs mt-0.5">Open 7 days · 9 AM – 11 PM</p>
                </div>
                <a href="https://maps.google.com" target="_blank" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition-colors whitespace-nowrap">Get Directions</a>
            </div>
        </div>
    </div>

    {{-- Right: Contact Form --}}
    <div class="lg:col-span-3">
        <div class="bg-white rounded-2xl border border-slate-100 p-6 sm:p-8 shadow-sm h-full">
            <div class="flex items-start justify-between mb-7">
                <div>
                    <h2 class="text-slate-800 font-black text-xl sm:text-2xl mb-1">Send Us a Message</h2>
                    <p class="text-slate-400 text-sm">We'll get back to you within 2 hours on business days.</p>
                </div>
                <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
            </div>

            <form id="contact-form" onsubmit="submitContactForm(event)" class="space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Full Name *</label>
                        <input type="text" name="name" required placeholder="John Smith"
                               class="w-full bg-slate-50 border border-slate-200 focus:border-blue-400 focus:bg-white text-slate-800 text-sm px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all placeholder-slate-400"/>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Phone Number</label>
                        <input type="tel" name="phone" placeholder="+20 100 000 0000"
                               class="w-full bg-slate-50 border border-slate-200 focus:border-blue-400 focus:bg-white text-slate-800 text-sm px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all placeholder-slate-400"/>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Email Address *</label>
                    <div class="relative">
                        <input type="email" name="email" required placeholder="john@example.com"
                               class="w-full bg-slate-50 border border-slate-200 focus:border-blue-400 focus:bg-white text-slate-800 text-sm pl-11 pr-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all placeholder-slate-400"/>
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Subject</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        @foreach(['Product Inquiry', 'Order & Delivery', 'Prescription', 'Return & Refund', 'Partnership', 'Other'] as $subj)
                        <label class="relative">
                            <input type="radio" name="subject" value="{{ $subj }}" class="sr-only peer" {{ $loop->first ? 'checked' : '' }}>
                            <div class="text-center text-xs font-semibold px-2 py-2.5 rounded-xl border border-slate-200 text-slate-500 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-700 hover:border-slate-300 transition-all">{{ $subj }}</div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Your Message *</label>
                    <textarea name="message" required rows="5" placeholder="Describe your question or concern in detail…"
                              class="w-full bg-slate-50 border border-slate-200 focus:border-blue-400 focus:bg-white text-slate-800 text-sm px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all resize-none placeholder-slate-400"></textarea>
                </div>

                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pt-1">
                    <label class="flex items-center gap-2.5">
                        <input type="checkbox" required class="w-4 h-4 rounded accent-blue-600">
                        <span class="text-slate-500 text-xs">I agree to the <a href="#" class="text-blue-600 hover:underline">Privacy Policy</a></span>
                    </label>
                    <button type="submit" id="contact-submit"
                            class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 active:scale-95 text-white font-bold text-sm px-8 py-3.5 rounded-xl transition-all hover:shadow-xl hover:shadow-blue-200 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        Send Message
                    </button>
                </div>

                <div id="form-success" class="hidden bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-semibold px-4 py-3 rounded-xl flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Message sent successfully! We'll get back to you soon.
                </div>
            </form>
        </div>
    </div>
</div>

{{-- WhatsApp CTA --}}
<div class="bg-gradient-to-r from-[#25D366] to-[#128C7E] rounded-2xl p-7 sm:p-10 text-center relative overflow-hidden">
    <div class="absolute inset-0 opacity-10" style="background-image:repeating-linear-gradient(45deg,white 0,white 1px,transparent 0,transparent 50%);background-size:12px 12px;"></div>
    <div class="relative z-10">
        <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-9 h-9 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
        </div>
        <h3 class="text-white font-black text-2xl sm:text-3xl mb-2">Chat With Us on WhatsApp</h3>
        <p class="text-white/80 text-sm sm:text-base mb-7 max-w-md mx-auto">Get instant answers from our pharmacists. We're available 24/7 to help with your health questions.</p>
        <a href="https://wa.me/201281249719" target="_blank" rel="noopener"
           class="inline-flex items-center gap-3 bg-white text-[#25D366] hover:bg-green-50 font-black px-8 py-4 rounded-2xl transition-all shadow-xl hover:shadow-2xl hover:-translate-y-0.5 text-base">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
            Start WhatsApp Chat →
        </a>
        <p class="text-white/60 text-xs mt-4">+20 128 124 9719 · Average response: &lt; 2 minutes</p>
    </div>
</div>

@push('scripts')
<script>
async function loadContactInfo() {
    try {
        const res = await App.get('/settings/contact/get');
        if (!res.success) return;
        const s = res.data;
        if (s.phone_1) {
            const el = document.getElementById('contact-phone');
            if (el) el.textContent = s.phone_1 + (s.phone_2 ? ' / ' + s.phone_2 : '');
        }
        if (s.email) { const el = document.getElementById('contact-email'); if (el) el.textContent = s.email; }
        if (s.address) {
            ['contact-address','map-address'].forEach(id => { const el = document.getElementById(id); if(el) el.textContent = s.address; });
        }
        if (s.facebook) { const el = document.getElementById('social-fb'); if(el) el.href = s.facebook; }
        if (s.instagram) { const el = document.getElementById('social-ig'); if(el) el.href = s.instagram; }
        if (s.whatsapp) { const el = document.getElementById('social-wa'); if(el) el.href = 'https://wa.me/' + s.whatsapp.replace(/\D/g,''); }
    } catch(e) {}
}

function submitContactForm(e) {
    e.preventDefault();
    const btn = document.getElementById('contact-submit');
    btn.disabled = true;
    btn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg> Sending…';
    setTimeout(() => {
        document.getElementById('contact-form').reset();
        document.getElementById('form-success').classList.remove('hidden');
        document.getElementById('form-success').classList.add('flex');
        btn.disabled = false;
        btn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg> Send Message';
        setTimeout(() => {
            document.getElementById('form-success').classList.add('hidden');
            document.getElementById('form-success').classList.remove('flex');
        }, 5000);
    }, 1200);
}

document.addEventListener('DOMContentLoaded', loadContactInfo);
</script>
@endpush

@endsection
