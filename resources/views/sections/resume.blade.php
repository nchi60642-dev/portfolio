
@php
    $achievements = [
        [
            'number' => '01',
            'title' => 'First Place Winner (2025)',
            'subtitle' => 'Project Competition (E-commerce System)',
            'description' => 'Achieved first place recognition in a project competition.',
            'icon' => 'fa-trophy',
            'color' => 'from-amber-400 to-orange-500',
        ],
        [
            'number' => '02',
            'title' => 'First Place Winner (2026)',
            'subtitle' => 'Project Competition (Social Media Platform)',
            'description' => 'Earned another first place award for project development.',
            'icon' => 'fa-medal',
            'color' => 'from-violet-400 to-indigo-500',
        ],
        [
            'number' => '03',
            'title' => 'First Place Winner (2027)',
            'subtitle' => 'Project Competition (AI-Powered Learning Platform)',
            'description' => 'Secured a third first place achievement in a project competition.',
            'icon' => 'fa-award',
            'color' => 'from-cyan-400 to-blue-500',
        ],
    ];

    $resumeHighlights = [
        [
            'title' => 'Full-Stack Development',
            'description' => 'Building frontend and backend applications.',
            'icon' => 'fa-code',
        ],
        [
            'title' => 'AI Integration',
            'description' => 'Integrating AI into practical applications.',
            'icon' => 'fa-brain',
        ],
        [
            'title' => 'Problem Solving',
            'description' => 'Turning real-world problems into digital solutions.',
            'icon' => 'fa-lightbulb',
        ],
        [
            'title' => 'Continuous Learning',
            'description' => 'Exploring modern technologies and development practices.',
            'icon' => 'fa-rocket',
        ],
    ];
@endphp

<section id="resume" class="relative overflow-hidden bg-[#0a0913] py-14 sm:py-20">

    <div class="pointer-events-none absolute -left-40 top-20 h-96 w-96 rounded-full bg-amber-500/[0.07] blur-[130px]"></div>
    <div class="pointer-events-none absolute -right-40 bottom-0 h-96 w-96 rounded-full bg-violet-600/[0.10] blur-[130px]"></div>

    <div class="relative mx-auto max-w-7xl px-6 lg:px-8">

        {{-- Heading --}}
        <div class="mx-auto mb-16 max-w-3xl text-center">

            <span class="inline-flex items-center gap-2 rounded-full border border-amber-500/20 bg-amber-500/[0.08] px-4 py-2 text-xs font-bold uppercase tracking-[0.2em] text-amber-300">
                <i class="fa-solid fa-file-lines"></i>
                Resume & Recognition
            </span>

            <h2 class="mt-6 text-3xl font-black tracking-tight text-white sm:text-4xl lg:text-5xl">
                Experience.
                <span class="bg-gradient-to-r from-amber-300 via-orange-400 to-violet-400 bg-clip-text text-transparent">
                    Achievement.
                </span>
            </h2>

            <p class="mt-6 text-base leading-8 text-gray-400">
                A snapshot of my technical journey, professional strengths,
                and achievements through project development.
            </p>

        </div>


        {{-- Winner Highlight --}}
        <div class="relative mb-12 overflow-hidden rounded-[2rem] border border-amber-400/20 bg-gradient-to-br from-[#211a12] via-[#171323] to-[#11101b] p-8 sm:p-12">

            <div class="pointer-events-none absolute -right-20 -top-24 h-80 w-80 rounded-full bg-amber-500/15 blur-[100px]"></div>

            <div class="relative grid items-center gap-10 lg:grid-cols-12">

                <div class="lg:col-span-7">

                    <span class="inline-flex items-center gap-2 rounded-full border border-amber-400/20 bg-amber-400/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.2em] text-amber-300">
                        <i class="fa-solid fa-crown"></i>
                        Major Achievement
                    </span>

                    <h3 class="mt-7 text-2xl font-black leading-tight text-white sm:text-3xl lg:text-5xl">
                        3×
                        <span class="block bg-gradient-to-r from-amber-300 to-orange-400 bg-clip-text text-transparent">
                            First Place
                        </span>
                        Winner
                    </h3>

                    <p class="mt-6 max-w-xl text-sm leading-7 text-gray-300 sm:text-base">
                        Recognized as a first place winner three times
                        in project competitions through creativity,
                        technical execution, and problem-solving.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">

                        <span class="rounded-lg border border-amber-400/20 bg-amber-400/[0.08] px-3 py-2 text-xs font-semibold text-amber-200">
                            3 Competition Wins
                        </span>

                        <span class="rounded-lg border border-white/10 bg-white/[0.04] px-3 py-2 text-xs font-semibold text-gray-300">
                            Project Development
                        </span>

                    </div>

                </div>


                {{-- Trophy Visual --}}
                <div class="relative flex items-center justify-center lg:col-span-5">

                    <div class="absolute h-64 w-64 rounded-full border border-amber-400/10"></div>
                    <div class="absolute h-48 w-48 rounded-full border border-amber-400/15"></div>

                    <div class="relative flex h-48 w-48 items-center justify-center rounded-full border border-amber-300/20 bg-gradient-to-br from-amber-400/20 to-orange-600/10 shadow-[0_0_100px_rgba(245,158,11,0.12)]">

                        <div class="flex h-36 w-36 items-center justify-center rounded-full border border-amber-300/20 bg-[#1c1720]">

                            <i class="fa-solid fa-trophy bg-gradient-to-b from-amber-200 to-orange-500 bg-clip-text text-7xl text-transparent drop-shadow-[0_10px_25px_rgba(245,158,11,0.3)]"></i>

                        </div>

                    </div>

                    <div class="absolute right-4 top-5 flex h-12 w-12 items-center justify-center rounded-xl border border-amber-400/20 bg-[#211a12] text-xl text-amber-300">
                        <i class="fa-solid fa-star"></i>
                    </div>

                    <div class="absolute bottom-3 left-4 flex h-10 w-10 items-center justify-center rounded-xl border border-amber-400/20 bg-[#211a12] text-amber-300">
                        <i class="fa-solid fa-medal"></i>
                    </div>

                </div>

            </div>

        </div>


        {{-- Three Awards --}}
        <div class="mb-20 grid gap-5 md:grid-cols-3">

            @foreach ($achievements as $achievement)

                <div class="group relative overflow-hidden rounded-2xl border border-white/[0.08] bg-[#11101b] p-7 transition duration-300 hover:-translate-y-2 hover:border-amber-400/30">

                    <div class="absolute -right-10 -top-10 h-32 w-32 rounded-full bg-amber-500/[0.06] blur-3xl transition group-hover:bg-amber-500/[0.12]"></div>

                    <div class="relative">

                        <div class="flex items-center justify-between">

                            <span class="text-xs font-bold tracking-[0.2em] text-gray-600">
                                AWARD / {{ $achievement['number'] }}
                            </span>

                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br {{ $achievement['color'] }} text-lg text-white shadow-lg">
                                <i class="fa-solid {{ $achievement['icon'] }}"></i>
                            </div>

                        </div>

                        <h4 class="mt-8 text-xl font-black text-white">
                            {{ $achievement['title'] }}
                        </h4>

                        <p class="mt-2 text-sm font-semibold text-amber-300">
                            {{ $achievement['subtitle'] }}
                        </p>

                        <p class="mt-4 text-sm leading-7 text-gray-400">
                            {{ $achievement['description'] }}
                        </p>

                    </div>

                </div>

            @endforeach

        </div>


        {{-- Resume Highlights --}}
        <div class="grid gap-12 lg:grid-cols-12">

            <div class="lg:col-span-5">

                <span class="text-xs font-bold uppercase tracking-[0.2em] text-violet-400">
                    Professional Profile
                </span>

                <h3 class="mt-4 text-3xl font-black leading-tight text-white sm:text-4xl">
                    A Developer Focused on
                    <span class="text-violet-400">Building Impact.</span>
                </h3>

                <p class="mt-6 text-sm leading-8 text-gray-400">
                    I enjoy developing modern web applications,
                    exploring AI-powered solutions, and transforming
                    ideas into functional digital experiences.
                </p>

                <a href="{{ asset('files/cv.pdf') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="group mt-8 inline-flex items-center gap-3 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-7 py-4 text-sm font-bold text-white shadow-lg shadow-violet-900/30 transition hover:-translate-y-1 hover:shadow-violet-500/30">

                    <i class="fa-solid fa-file-pdf text-lg"></i>
                    Download My Resume
                    <i class="fa-solid fa-download transition group-hover:translate-y-1"></i>

                </a>

                <p class="mt-4 text-xs text-gray-600">
                    PDF format · Replace with your latest resume
                </p>

            </div>


            {{-- Highlights --}}
            <div class="grid gap-4 sm:grid-cols-2 lg:col-span-7">

                @foreach ($resumeHighlights as $highlight)

                    <div class="group rounded-2xl border border-white/[0.08] bg-[#11101b] p-6 transition duration-300 hover:border-violet-500/30 hover:bg-[#151326]">

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-violet-500/20 bg-violet-500/10 text-lg text-violet-400 transition group-hover:scale-110">
                            <i class="fa-solid {{ $highlight['icon'] }}"></i>
                        </div>

                        <h4 class="mt-6 text-base font-bold text-white">
                            {{ $highlight['title'] }}
                        </h4>

                        <p class="mt-3 text-sm leading-7 text-gray-400">
                            {{ $highlight['description'] }}
                        </p>

                    </div>

                @endforeach

            </div>

        </div>

        <p class="mt-12 text-center text-xs leading-6 text-gray-600">
            Add the official competition names, dates, organizers, project titles,
            and award certificates to make these achievements verifiable.
        </p>

    </div>

</section>
