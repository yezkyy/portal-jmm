@extends('layouts.portal')

@section('title', $company['portal_name'])

@section('content')
@php
    $accentStyles = [
        'jmm' => [
            'iconWrap' => 'bg-jmm-50 text-jmm-700 border-jmm-200/80 group-hover:bg-jmm-600 group-hover:text-white group-hover:border-jmm-600',
            'dot' => 'bg-jmm-600',
        ],
        'amber' => [
            'iconWrap' => 'bg-amber-50/90 text-amber-700 border-amber-200/80 group-hover:bg-amber-600 group-hover:text-white group-hover:border-amber-600',
            'dot' => 'bg-amber-500',
        ],
        'emerald' => [
            'iconWrap' => 'bg-emerald-50/90 text-emerald-700 border-emerald-200/80 group-hover:bg-emerald-600 group-hover:text-white group-hover:border-emerald-600',
            'dot' => 'bg-emerald-600',
        ],
        'sky' => [
            'iconWrap' => 'bg-sky-50/90 text-sky-700 border-sky-200/80 group-hover:bg-sky-600 group-hover:text-white group-hover:border-sky-600',
            'dot' => 'bg-sky-600',
        ],
    ];
@endphp

<main class="flex-1 relative overflow-hidden bg-gradient-to-br from-slate-950 via-jmm-950 to-slate-900 text-white">
    {{-- Subtle Corporate Pattern & Glow --}}
    <div
        class="absolute inset-0 opacity-[0.14] pointer-events-none"
        style="background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.28) 1px, transparent 0); background-size: 24px 24px;"
        aria-hidden="true"
    ></div>
    <div
        class="absolute -top-28 right-0 w-96 h-96 rounded-full bg-jmm-600/20 blur-3xl pointer-events-none"
        aria-hidden="true"
    ></div>
    <div
        class="absolute bottom-0 -left-24 w-80 h-80 rounded-full bg-jmm-500/10 blur-3xl pointer-events-none"
        aria-hidden="true"
    ></div>

    {{-- Unified Centered Welcome & Applications Section --}}
    <section class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 sm:pt-12 lg:pt-14 pb-12 sm:pb-16">
        {{-- Centered Welcome Block --}}
        <div class="max-w-2xl mx-auto text-center animate-fade-up mb-9 sm:mb-10">
            <img
                src="{{ asset($company['logo']) }}"
                alt="Logo {{ $company['name'] }}"
                class="w-14 h-14 sm:w-16 sm:h-16 mx-auto rounded-full object-contain bg-white ring-2 ring-white/20 shadow-md"
            >

            <div class="mt-4 inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/[0.08] border border-white/15 text-xs font-semibold text-slate-200">
                <span class="text-white">{{ $company['portal_name'] }}</span>
                <span class="text-white/30" aria-hidden="true">&bull;</span>
                <span class="text-slate-300">{{ $company['name'] }}</span>
            </div>

            <h1 class="mt-4 text-2xl sm:text-3xl lg:text-[2.25rem] font-extrabold tracking-tight text-white leading-[1.2]">
                Selamat Datang di Ruang Kerja Digital JMM
            </h1>

            <p class="mt-2.5 text-sm sm:text-[15px] text-slate-300 leading-relaxed">
                Akses seluruh aplikasi digital {{ $company['name'] }} dari satu platform terpusat. Pilih aplikasi di bawah untuk memulai.
            </p>
        </div>

        {{-- Grid Kartu Responsif --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">
            @foreach ($applications as $index => $app)
                @php
                    $style = $accentStyles[$app['accent']] ?? $accentStyles['jmm'];
                @endphp
                <a
                    href="{{ $app['url'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    style="animation-delay: {{ $index * 60 }}ms;"
                    class="animate-fade-up group h-full flex flex-col overflow-hidden bg-white rounded-2xl border border-slate-200/90 shadow-card transition-all duration-200 hover:-translate-y-1 hover:shadow-card-hover hover:border-jmm-300 focus:outline-none focus:ring-2 focus:ring-jmm-600 focus:ring-offset-2"
                >
                    {{-- Thumbnail Gambar Aplikasi --}}
                    <div class="relative aspect-[16/9] w-full overflow-hidden bg-slate-100 border-b border-slate-200/70">
                        <img
                            src="{{ asset($app['image']) }}"
                            alt="{{ $app['name'] }}"
                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                            loading="lazy"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/25 via-transparent to-transparent pointer-events-none"></div>

                        <span class="absolute top-3 right-3 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/95 backdrop-blur-sm border border-slate-200/80 text-[11px] font-semibold text-slate-700 shadow-xs">
                            <span class="w-1.5 h-1.5 rounded-full {{ $style['dot'] }}"></span>
                            <span>{{ $app['category'] }}</span>
                        </span>
                    </div>

                    {{-- Konten Kartu --}}
                    <div class="flex-1 flex flex-col justify-between p-5">
                        <div>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl border flex items-center justify-center shrink-0 transition-all duration-200 group-hover:scale-105 {{ $style['iconWrap'] }}">
                                    <i data-lucide="{{ $app['icon'] }}" class="w-5 h-5"></i>
                                </div>

                                <div class="min-w-0">
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                        Aplikasi {{ $app['code'] }}
                                    </span>
                                    <h3 class="text-base font-bold tracking-tight text-slate-900 group-hover:text-jmm-700 transition-colors truncate">
                                        {{ $app['name'] }}
                                    </h3>
                                </div>
                            </div>

                            <p class="mt-3 text-sm text-slate-600 leading-relaxed min-h-[2.75rem]">
                                {{ $app['description'] }}
                            </p>
                        </div>

                        {{-- Footer Kartu: Domain & Tombol Buka --}}
                        <div class="mt-5 pt-3.5 border-t border-slate-100 flex items-center justify-between gap-3">
                            <span class="text-xs font-medium text-slate-400 truncate">
                                {{ $app['host'] }}
                            </span>

                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-50 group-hover:bg-jmm-600 text-xs font-semibold text-jmm-700 group-hover:text-white border border-slate-200/80 group-hover:border-jmm-600 shrink-0 transition-colors duration-200">
                                <span>Buka</span>
                                <i data-lucide="external-link" class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5"></i>
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
</main>

{{-- Footer --}}
<footer class="bg-slate-950 border-t border-white/10 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
        <div class="flex items-center gap-2.5">
            <img
                src="{{ asset($company['logo']) }}"
                alt="{{ $company['name'] }}"
                class="w-6 h-6 rounded-full object-contain bg-white ring-1 ring-white/20"
            >
            <span class="font-semibold text-slate-200">{{ $company['name'] }}</span>
            <span class="text-white/25" aria-hidden="true">&bull;</span>
            <span>{{ $company['portal_name'] }}</span>
        </div>

        <p class="text-center sm:text-right">
            &copy; {{ date('Y') }} {{ $company['name'] }}. Seluruh hak cipta dilindungi.
        </p>
    </div>
</footer>
@endsection
