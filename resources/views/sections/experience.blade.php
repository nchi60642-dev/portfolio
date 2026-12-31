
@php
    $experiences = [
        [
            'period' => '2025 — Present',
            'year' => '2025',
            'status' => 'ONGOING',
            'title' => 'Full-Stack Developer',
            'company' => 'Freelance / Personal Projects',
            'description' => 'Building modern web applications and practical digital products with a focus on clean architecture, responsive interfaces and reliable backend systems.',
            'icon' => 'fa-laptop-code',
            'tags' => ['PHP', 'Laravel', 'C#', 'MySQL'],
            'number' => '01',
            'current' => true,
        ],
        [
            'period' => '2024 — 2025',
            'year' => '2024',
            'status' => 'COMPLETED',
            'title' => 'Web Development Journey',
            'company' => 'Independent Learning & Development',
            'description' => 'Developed practical programming skills through self-learning, technical exploration and building personal web development projects.',
            'icon' => 'fa-code',
            'tags' => ['HTML', 'CSS', 'JavaScript', 'Git'],
            'number' => '02',
            'current' => false,
        ],
    ];

    $education = [
        [
            'period' => '2022 — 2027',
            'title' => 'Bachelor of Computer Science (B.C.Sc.)',
            'organization' => 'University Of Computer Studies (Magway)',
            'description' => 'Studying computer science with a focus on programming, software development, database systems, web technologies, and problem-solving. Building practical technical skills through academic learning and hands-on software development projects.',
            'icon' => 'fa-graduation-cap',
            'number' => '01',
        ],
        [
            'period' => '2025',
            'title' => 'Englis Basic',
            'organization' => 'AELC English Language Center',
            'description' => 'Completed an English language course at AELC, developing English communication, reading, writing, listening, and speaking skills.',
            'icon' => 'fa-certificate',
            'number' => '02',
        ],
    ];
@endphp

<section id="experience" class="relative overflow-hidden bg-[#080811] px-6 py-18 sm:px-10 lg:px-16">

    {{-- Ambient Background --}}
    <div class="pointer-events-none absolute -left-52 top-40 h-[500px] w-[500px] rounded-full bg-violet-700/[0.09] blur-[150px]"></div>
    <div class="pointer-events-none absolute -right-52 top-[45%] h-[500px] w-[500px] rounded-full bg-indigo-600/[0.09] blur-[150px]"></div>

    <div class="relative mx-auto max-w-7xl">

        {{-- Section Header --}}
        <div class="mb-10 text-center">

            <div class="mb-7 inline-flex items-center gap-3 rounded-full border border-violet-400/20 bg-violet-500/[0.07] px-5 py-2.5">
                <span class="relative flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-violet-400 opacity-60"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-violet-400"></span>
                </span>
                <span class="text-[10px] font-bold uppercase tracking-[0.3em] text-violet-300">
                    Career & Education
                </span>
            </div>

            <h2 class="text-3xl font-black leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl">
                The Journey
                <span class="block bg-gradient-to-r from-violet-400 via-purple-400 to-indigo-400 bg-clip-text text-transparent">
                    Behind My Work.
                </span>
            </h2>

            <p class="mx-auto mt-5 max-w-2xl text-sm leading-8 text-gray-400 sm:text-base">
                Every experience shapes a better developer. Explore the milestones,
                learning experiences and achievements that define my journey.
            </p>

            <div class="mx-auto mt-7 flex items-center justify-center gap-3">
                <div class="h-px w-12 bg-gradient-to-r from-transparent to-violet-500"></div>
                <div class="h-2 w-2 rotate-45 border border-violet-400"></div>
                <div class="h-px w-12 bg-gradient-to-l from-transparent to-violet-500"></div>
            </div>

        </div>

        {{-- ================= EXPERIENCE ================= --}}

        <div class="mb-18">

            <div class="mb-12 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">

                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.3em] text-violet-400">
                        01 / Professional Background
                    </span>

                    <h3 class="mt-3 text-2xl font-black text-white sm:text-3xl">
                        Work Experience<span class="text-violet-400">.</span>
                    </h3>
                </div>

                <p class="max-w-sm text-sm leading-7 text-gray-500">
                    My professional development, practical work and hands-on
                    experience in building digital products.
                </p>

            </div>

            <div class="relative">

                {{-- Timeline Track --}}
                <div class="experience-track absolute bottom-10 left-[25px] top-10 hidden w-px sm:block"></div>

                <div class="space-y-8">

                    @foreach($experiences as $item)

                        <article class="experience-card group relative grid gap-6 sm:grid-cols-[150px_1fr] sm:gap-10">

                            {{-- Timeline Year --}}
                            <div class="relative hidden flex-col items-center pt-8 sm:flex">

                                <span class="relative z-10 flex h-[52px] w-[52px] items-center justify-center rounded-2xl border border-violet-400/30 bg-[#11111f] text-sm font-black text-violet-300 shadow-[0_0_30px_rgba(139,92,246,0.12)] transition duration-500 group-hover:scale-110 group-hover:border-violet-400 group-hover:shadow-[0_0_35px_rgba(139,92,246,0.35)]">
                                    {{ $item['number'] }}
                                </span>

                                <span class="mt-5 text-2xl font-black tracking-tighter text-white/20 transition duration-500 group-hover:text-violet-300">
                                    {{ $item['year'] }}
                                </span>

                                <span class="mt-2 h-1 w-7 rounded-full bg-violet-500/30 transition duration-500 group-hover:w-12 group-hover:bg-violet-400"></span>

                            </div>

                            {{-- Experience Card --}}
                            <div class="relative overflow-hidden rounded-[2rem] border border-white/[0.07] bg-gradient-to-br from-[#151525] via-[#11111d] to-[#0d0d18] p-7 transition duration-500 hover:-translate-y-1 hover:border-violet-400/30 hover:shadow-[0_25px_80px_rgba(91,33,182,0.12)] sm:p-10">

                                {{-- Decorative Number --}}
                                <span class="pointer-events-none absolute -right-2 -top-10 select-none text-[150px] font-black leading-none tracking-tighter text-white/[0.025] transition duration-700 group-hover:text-violet-400/[0.06]">
                                    {{ $item['number'] }}
                                </span>

                                <div class="pointer-events-none absolute -right-24 -top-24 h-64 w-64 rounded-full bg-violet-600/[0.08] blur-[90px] transition duration-700 group-hover:bg-violet-500/[0.17]"></div>

                                <div class="relative">

                                    {{-- Top Metadata --}}
                                    <div class="flex flex-wrap items-center justify-between gap-4">

                                        <span class="inline-flex items-center gap-2 rounded-lg border border-violet-400/15 bg-violet-500/[0.08] px-3.5 py-2 text-[11px] font-bold tracking-wider text-violet-300">
                                            <i class="fa-regular fa-calendar"></i>
                                            {{ $item['period'] }}
                                        </span>

                                        @if($item['current'])
                                            <span class="inline-flex items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-400/[0.07] px-3 py-1.5 text-[10px] font-bold tracking-[0.15em] text-emerald-400">
                                                <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-400"></span>
                                                {{ $item['status'] }}
                                            </span>
                                        @else
                                            <span class="rounded-full border border-white/[0.07] bg-white/[0.03] px-3 py-1.5 text-[10px] font-bold tracking-[0.15em] text-gray-500">
                                                {{ $item['status'] }}
                                            </span>
                                        @endif

                                    </div>

                                    {{-- Role --}}
                                    <div class="mt-8 flex items-start gap-5">

                                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-violet-400/20 bg-gradient-to-br from-violet-500/20 to-indigo-500/10 text-2xl text-violet-300 transition duration-500 group-hover:rotate-6 group-hover:scale-110">
                                            <i class="fa-solid {{ $item['icon'] }}"></i>
                                        </div>

                                        <div class="min-w-0">
                                            <h4 class="text-xl font-black leading-snug text-white transition group-hover:text-violet-200 sm:text-2xl lg:text-3xl">
                                                {{ $item['title'] }}
                                            </h4>

                                            <div class="mt-3 flex flex-wrap items-center gap-2 text-sm">
                                                <i class="fa-solid fa-building text-xs text-violet-400"></i>
                                                <span class="font-semibold text-gray-300">
                                                    {{ $item['company'] }}
                                                </span>
                                            </div>
                                        </div>

                                    </div>

                                    {{-- Description --}}
                                    <p class="mt-7 max-w-3xl text-sm leading-8 text-gray-400">
                                        {{ $item['description'] }}
                                    </p>

                                    {{-- Technology Tags --}}
                                    <div class="mt-8 flex flex-wrap gap-2.5">

                                        @foreach($item['tags'] as $tag)
                                            <span class="rounded-lg border border-white/[0.07] bg-white/[0.035] px-3.5 py-2 text-[11px] font-semibold text-gray-300 transition duration-300 hover:border-violet-400/30 hover:bg-violet-500/10 hover:text-violet-200">
                                                {{ $tag }}
                                            </span>
                                        @endforeach

                                    </div>

                                    {{-- Bottom Decoration --}}
                                    <div class="mt-9 flex items-center justify-between border-t border-white/[0.07] pt-5">

                                        <span class="text-[10px] font-bold uppercase tracking-[0.25em] text-gray-600">
                                            Career Milestone
                                        </span>

                                        <div class="flex items-center gap-2 text-xs font-bold text-violet-300 transition group-hover:gap-4">
                                            <span>Journey Continues</span>
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

            </div>

        </div>

        {{-- ================= EDUCATION ================= --}}

        <div>

            <div class="mb-12 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">

                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.3em] text-indigo-400">
                        02 / Academic Background
                    </span>

                    <h3 class="mt-3 text-2xl font-black text-white sm:text-3xl">
                        Education & Learning<span class="text-indigo-400">.</span>
                    </h3>
                </div>

                <p class="max-w-sm text-sm leading-7 text-gray-500">
                    Knowledge, continuous learning and technical development
                    that support my professional growth.
                </p>

            </div>

            <div class="grid gap-6 md:grid-cols-2">

                @foreach($education as $item)

                    <article class="education-card group relative overflow-hidden rounded-[2rem] border border-white/[0.07] bg-[#11111e] p-7 transition duration-500 hover:-translate-y-2 hover:border-indigo-400/30 hover:shadow-[0_25px_70px_rgba(67,56,202,0.12)] sm:p-9">

                        <div class="pointer-events-none absolute -right-20 -top-20 h-52 w-52 rounded-full bg-indigo-500/[0.08] blur-[80px] transition duration-700 group-hover:bg-indigo-500/[0.18]"></div>

                        <div class="relative">

                            <div class="flex items-center justify-between">

                                <div class="flex h-14 w-14 items-center justify-center rounded-2xl border border-indigo-400/20 bg-indigo-500/10 text-2xl text-indigo-300 transition duration-500 group-hover:rotate-6 group-hover:scale-110">
                                    <i class="fa-solid {{ $item['icon'] }}"></i>
                                </div>

                                <span class="text-5xl font-black tracking-tighter text-white/[0.05] transition group-hover:text-indigo-400/20">
                                    {{ $item['number'] }}
                                </span>

                            </div>

                            <span class="mt-8 inline-flex items-center gap-2 text-[11px] font-bold tracking-wider text-indigo-300">
                                <i class="fa-regular fa-calendar"></i>
                                {{ $item['period'] }}
                            </span>

                            <h4 class="mt-4 text-xl font-black leading-snug text-white sm:text-2xl">
                                {{ $item['title'] }}
                            </h4>

                            <p class="mt-3 text-sm font-semibold text-indigo-300">
                                {{ $item['organization'] }}
                            </p>

                            <p class="mt-5 text-sm leading-8 text-gray-400">
                                {{ $item['description'] }}
                            </p>

                            <div class="mt-8 h-px w-full bg-gradient-to-r from-indigo-500/40 via-violet-500/20 to-transparent"></div>

                            <div class="mt-5 flex items-center gap-2 text-xs font-bold uppercase tracking-[0.2em] text-gray-500">
                                <i class="fa-solid fa-book-open text-indigo-400"></i>
                                Knowledge & Growth
                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

        </div>

        {{-- Closing Statement --}}
        <div class="relative mt-24 overflow-hidden rounded-[2rem] border border-violet-400/15 bg-gradient-to-br from-[#171329] via-[#11111e] to-[#101025] px-7 py-14 text-center sm:px-12">

            <div class="pointer-events-none absolute left-1/2 top-0 h-40 w-80 -translate-x-1/2 rounded-full bg-violet-500/15 blur-[90px]"></div>

            <div class="relative">
                <span class="text-4xl text-violet-400">
                    <i class="fa-solid fa-quote-left"></i>
                </span>

                <h3 class="mx-auto mt-5 max-w-3xl text-2xl font-black leading-relaxed text-white sm:text-4xl">
                    Growth is a journey,
                    <span class="bg-gradient-to-r from-violet-400 to-indigo-400 bg-clip-text text-transparent">
                        not a destination.
                    </span>
                </h3>

                <p class="mt-5 text-sm text-gray-500">
                    Always learning. Always improving. Always building.
                </p>
            </div>

        </div>

    </div>

</section>

@push('styles')
<style>
    .experience-track {
        background: linear-gradient(
            to bottom,
            rgba(167, 139, 250, 0.7),
            rgba(99, 102, 241, 0.35),
            transparent
        );
    }

    .experience-card,
    .education-card {
        animation: careerAppear .8s cubic-bezier(.22, 1, .36, 1) both;
    }

    .experience-card:nth-child(2) {
        animation-delay: .15s;
    }

    .education-card:nth-child(2) {
        animation-delay: .15s;
    }

    @keyframes careerAppear {
        from {
            opacity: 0;
            transform: translateY(28px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .experience-card,
        .education-card {
            animation: none;
        }
    }
</style>
@endpush
