
@php
    $skillCategories = [
        [
            'title' => 'Frontend Development',
            'subtitle' => 'Building beautiful user interfaces',
            'icon' => 'fa-display',
            'color' => 'violet',
            'skills' => [
                ['name' => 'HTML5', 'icon' => 'fa-html5', 'level' => 90],
                ['name' => 'CSS3', 'icon' => 'fa-css3-alt', 'level' => 85],
                ['name' => 'JavaScript', 'icon' => 'fa-js', 'level' => 75],
                ['name' => 'React', 'icon' => 'fa-react', 'level' => 70],
                ['name' => 'Tailwind CSS', 'icon' => 'fa-wind', 'level' => 85],
            ],
        ],
        [
            'title' => 'Backend Development',
            'subtitle' => 'Developing powerful server-side systems',
            'icon' => 'fa-server',
            'color' => 'indigo',
            'skills' => [
                ['name' => 'PHP', 'icon' => 'fa-php', 'level' => 85],
                ['name' => 'Laravel', 'icon' => 'fa-laravel', 'level' => 85],
                ['name' => 'C#', 'icon' => 'fa-csharp', 'level' => 85],
                ['name' => 'REST API', 'icon' => 'fa-code', 'level' => 75],
            ],
        ],
        [
            'title' => 'Database Management',
            'subtitle' => 'Managing and organizing data',
            'icon' => 'fa-database',
            'color' => 'cyan',
            'skills' => [
                ['name' => 'MySQL', 'icon' => 'fa-database', 'level' => 80],
                ['name' => 'Database Design', 'icon' => 'fa-diagram-project', 'level' => 75],
            ],
        ],
        [
            'title' => 'Tools & Workflow',
            'subtitle' => 'Tools that power my workflow',
            'icon' => 'fa-screwdriver-wrench',
            'color' => 'fuchsia',
            'skills' => [
                ['name' => 'Git', 'icon' => 'fa-git-alt', 'level' => 80],
                ['name' => 'GitHub', 'icon' => 'fa-github', 'level' => 85],
                ['name' => 'VS Code', 'icon' => 'fa-code', 'level' => 90],
            ],
        ],
    ];
@endphp

<section id="skills" class="relative overflow-hidden bg-[#0b0b16] px-6 py-18 sm:px-10 lg:px-16">

    {{-- Background Effects --}}
    <div class="pointer-events-none absolute -left-40 top-20 h-96 w-96 rounded-full bg-indigo-600/10 blur-[140px]"></div>
    <div class="pointer-events-none absolute -right-40 bottom-10 h-96 w-96 rounded-full bg-violet-600/10 blur-[140px]"></div>

    <div class="relative mx-auto max-w-7xl">

        {{-- Heading --}}
        <div class="mb-16 text-center">

            <span class="inline-flex items-center gap-2 rounded-full border border-violet-400/20 bg-violet-500/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.25em] text-violet-300">
                <i class="fa-solid fa-code"></i>
                My Expertise
            </span>

            <h2 class="mt-6 text-3xl font-black tracking-tight text-white sm:text-4xl lg:text-5xl">
                Skills &
                <span class="bg-gradient-to-r from-violet-400 via-purple-400 to-indigo-400 bg-clip-text text-transparent">
                    Technologies
                </span>
            </h2>

            <p class="mx-auto mt-5 max-w-2xl text-sm leading-7 text-gray-400 sm:text-base">
                The technologies and tools I use to transform ideas into
                powerful, modern and scalable digital experiences.
            </p>

        </div>

        {{-- Skill Categories --}}
        <div class="grid gap-7 md:grid-cols-2">

            @foreach($skillCategories as $category)

                <div class="group relative overflow-hidden rounded-3xl border border-white/[0.07] bg-[#11111f] p-7 transition duration-500 hover:-translate-y-2 hover:border-violet-500/30 hover:shadow-2xl hover:shadow-violet-950/20 sm:p-9">

                    {{-- Card Glow --}}
                    <div class="pointer-events-none absolute -right-20 -top-20 h-48 w-48 rounded-full bg-violet-600/10 blur-[80px] transition duration-500 group-hover:bg-violet-500/20"></div>

                    {{-- Category Header --}}
                    <div class="relative mb-8 flex items-center gap-5">

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-violet-400/20 bg-gradient-to-br from-violet-500/20 to-indigo-500/10 text-2xl text-violet-300 transition duration-300 group-hover:scale-110 group-hover:rotate-3">
                            <i class="fa-solid {{ $category['icon'] }}"></i>
                        </div>

                        <div>
                            <h3 class="text-xl font-extrabold text-white">
                                {{ $category['title'] }}
                            </h3>

                            <p class="mt-1 text-xs text-gray-500">
                                {{ $category['subtitle'] }}
                            </p>
                        </div>

                    </div>

                    {{-- Individual Skills --}}
                    <div class="relative space-y-6">

                        @foreach($category['skills'] as $skill)

                            <div class="skill-item">

                                <div class="mb-3 flex items-center justify-between">

                                    <div class="flex items-center gap-3">
                                        <i class="fa-brands {{ $skill['icon'] }} text-lg text-violet-400"></i>

                                        @if($skill['icon'] === 'fa-wind' || $skill['icon'] === 'fa-database' || $skill['icon'] === 'fa-diagram-project' || $skill['icon'] === 'fa-code')
                                            <i class="fa-solid {{ $skill['icon'] }} text-lg text-violet-400"></i>
                                        @endif

                                        <span class="text-sm font-semibold text-gray-200">
                                            {{ $skill['name'] }}
                                        </span>
                                    </div>

                                    <span class="text-xs font-bold tabular-nums text-violet-300">
                                        {{ $skill['level'] }}%
                                    </span>

                                </div>

                                <div class="h-2 overflow-hidden rounded-full bg-white/[0.07]">

                                    <div
                                        class="skill-progress h-full rounded-full bg-gradient-to-r from-violet-600 via-purple-500 to-indigo-400 shadow-[0_0_12px_rgba(139,92,246,0.45)]"
                                        style="width: {{ $skill['level'] }}%">
                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                    <div class="relative mt-8 border-t border-white/[0.07] pt-5">
                        <span class="text-xs font-semibold uppercase tracking-[0.2em] text-gray-600">
                            {{ count($category['skills']) }} Technologies
                        </span>
                    </div>

                </div>

            @endforeach

        </div>

        {{-- Bottom Highlight --}}
        <div class="mt-12 overflow-hidden rounded-3xl border border-violet-500/20 bg-gradient-to-r from-violet-950/50 via-[#151329] to-indigo-950/50 p-8 text-center sm:p-12">

            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-violet-400/20 bg-violet-500/15 text-2xl text-violet-300">
                <i class="fa-solid fa-lightbulb"></i>
            </div>

            <h3 class="mt-6 text-2xl font-black text-white sm:text-3xl">
                Always Learning. Always Building.
            </h3>

            <p class="mx-auto mt-4 max-w-xl text-sm leading-7 text-gray-400">
                Technology never stops evolving, and neither do I.
                I'm always exploring new tools, improving my skills and
                building better digital experiences.
            </p>

            <a href="{{ route('contact') }}"
               class="mt-7 inline-flex items-center gap-3 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-7 py-4 text-sm font-bold text-white shadow-lg shadow-violet-900/30 transition hover:-translate-y-1 hover:shadow-violet-500/30">
                Let's Work Together
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>

    </div>

</section>

@push('styles')
<style>
    .skill-progress {
        transform-origin: left;
        animation: skillGrow 1.5s cubic-bezier(.22, 1, .36, 1) both;
    }

    @keyframes skillGrow {
        from {
            transform: scaleX(0);
        }
        to {
            transform: scaleX(1);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .skill-progress {
            animation: none;
        }
    }
</style>
@endpush
