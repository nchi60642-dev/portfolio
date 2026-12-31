
@php
    $githubUsername = 'arkarlin806-cmd';

    $repositories = [
        [
            'name' => 'SaleMate',
            'description' => 'AI-powered commerce assistant for social sellers.',
            'language' => 'PHP',
            'icon' => 'fa-robot',
            'url' => 'https://github.com/arkarlin806-cmd/salemate',
            'tags' => ['Laravel', 'React', 'MySQL'],
        ],
        [
            'name' => 'Social Media Platform',
            'description' => 'A full-stack social networking application.',
            'language' => 'JavaScript',
            'icon' => 'fa-users',
            'url' => 'https://github.com/arkarlin806-cmd/social-media-platform',
            'tags' => ['C#', 'Tailwind CSS', 'API'],
        ],
        [
            'name' => 'AI Learning Platform',
            'description' => 'An AI-assisted digital learning platform.',
            'language' => 'PHP',
            'icon' => 'fa-graduation-cap',
            'url' => 'https://github.com/arkarlin806-cmd/ai-learning-platform',
            'tags' => ['Laravel', 'AI', 'MySQL'],
        ],
    ];
@endphp

<section id="github" class="relative overflow-hidden bg-[#080811] py-14 sm:py-20">

    <div class="pointer-events-none absolute right-0 top-20 h-96 w-96 rounded-full bg-indigo-600/[0.08] blur-[130px]"></div>

    <div class="relative mx-auto max-w-7xl px-6 lg:px-8">

        {{-- Heading --}}
        <div class="mb-16 flex flex-col justify-between gap-8 lg:flex-row lg:items-end">

            <div class="max-w-2xl">

                <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.04] px-4 py-2 text-xs font-bold uppercase tracking-[0.2em] text-gray-300">
                    <i class="fa-brands fa-github"></i>
                    Open Source
                </span>

                <h2 class="mt-6 text-3xl font-black tracking-tight text-white sm:text-4xl lg:text-5xl">
                    Code. Build.
                    <span class="bg-gradient-to-r from-violet-400 to-indigo-400 bg-clip-text text-transparent">
                        Share.
                    </span>
                </h2>

                <p class="mt-5 text-base leading-8 text-gray-400">
                    Explore my GitHub profile, repositories, and development work.
                    I believe in continuous learning and building in public.
                </p>

            </div>

            <a href="https://github.com/{{ $githubUsername }}"
               target="_blank"
               rel="noopener noreferrer"
               class="group inline-flex w-fit items-center gap-3 rounded-xl border border-white/10 bg-white/[0.04] px-6 py-4 text-sm font-bold text-white transition duration-300 hover:-translate-y-1 hover:border-violet-500/40 hover:bg-violet-500/10">

                <i class="fa-brands fa-github text-xl"></i>
                Visit GitHub Profile
                <i class="fa-solid fa-arrow-up-right-from-square text-xs transition group-hover:translate-x-1 group-hover:-translate-y-1"></i>

            </a>

        </div>


        {{-- GitHub Profile Card --}}
        <div class="relative overflow-hidden rounded-3xl border border-white/[0.08] bg-gradient-to-br from-[#171329] to-[#10101a] p-7 sm:p-10">

            <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-violet-600/15 blur-[90px]"></div>

            <div class="relative flex flex-col items-center gap-7 sm:flex-row">

                <div class="flex h-24 w-24 shrink-0 items-center justify-center rounded-3xl border border-white/10 bg-black/30 text-5xl text-white shadow-xl">
                    <i class="fa-brands fa-github"></i>
                </div>

                <div class="flex-1 text-center sm:text-left">

                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-violet-400">
                        Developer Profile
                    </p>

                    <h3 class="mt-2 text-2xl font-black text-white sm:text-3xl">
                        {{ '@' . $githubUsername }}
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-gray-400">
                        Software development, open-source exploration,
                        and building practical digital solutions.
                    </p>

                </div>

                <a href="https://github.com/{{ $githubUsername }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-black transition hover:-translate-y-1 hover:bg-violet-100">

                    Explore Profile
                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>

            {{-- Contribution Graph --}}
            <div class="relative mt-9 overflow-hidden rounded-2xl border border-white/[0.08] bg-black/20 p-5">

                <div class="mb-5 flex items-center justify-between gap-3">

                    <h4 class="text-sm font-bold text-white">
                        Contribution Activity
                    </h4>

                    <span class="text-xs text-gray-500">
                        GitHub Activity
                    </span>

                </div>

                <img
                    src="https://ghchart.rshah.org/8b5cf6/{{ $githubUsername }}"
                    alt="GitHub contribution graph for {{ $githubUsername }}"
                    loading="lazy"
                    decoding="async"
                    class="mx-auto w-full max-w-3xl opacity-90"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                >

                <p style="display:none"
                   class="py-5 text-center text-xs text-gray-500">
                    Contribution graph is currently unavailable.
                    Visit GitHub to view activity.
                </p>

                <p class="mt-4 text-center text-[10px] text-gray-600">
                    Contribution graph provided by an external service.
                </p>

            </div>

        </div>


        {{-- Featured Repositories --}}
        <div class="mt-14">

            <div class="mb-7 flex items-center justify-between">
                <h3 class="text-xl font-black text-white sm:text-2xl">
                    Featured Repositories
                </h3>

                <span class="text-xs font-semibold text-violet-400">
                    Selected Projects
                </span>
            </div>


            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">

                @foreach ($repositories as $repo)

                    <a href="{{ $repo['url'] }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="group rounded-2xl border border-white/[0.08] bg-[#11101b] p-6 transition duration-300 hover:-translate-y-2 hover:border-violet-500/30 hover:bg-[#151326]">

                        <div class="flex items-center justify-between">

                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-500/10 text-lg text-violet-400 transition group-hover:bg-violet-500 group-hover:text-white">
                                <i class="fa-solid {{ $repo['icon'] }}"></i>
                            </div>

                            <i class="fa-solid fa-arrow-up-right-from-square text-sm text-gray-600 transition group-hover:-translate-y-1 group-hover:translate-x-1 group-hover:text-violet-400"></i>

                        </div>

                        <h4 class="mt-6 text-lg font-bold text-white">
                            {{ $repo['name'] }}
                        </h4>

                        <p class="mt-3 min-h-[48px] text-sm leading-6 text-gray-400">
                            {{ $repo['description'] }}
                        </p>

                        <div class="mt-6 flex flex-wrap gap-2">

                            @foreach ($repo['tags'] as $tag)

                                <span class="rounded-md border border-white/[0.07] bg-white/[0.03] px-2.5 py-1.5 text-[10px] font-semibold text-gray-400">
                                    {{ $tag }}
                                </span>

                            @endforeach

                        </div>

                        <div class="mt-6 flex items-center justify-between border-t border-white/[0.07] pt-4">

                            <span class="flex items-center gap-2 text-xs text-gray-400">
                                <span class="h-2 w-2 rounded-full bg-violet-400"></span>
                                {{ $repo['language'] }}
                            </span>

                            <span class="text-xs font-semibold text-violet-400 transition group-hover:text-violet-300">
                                View Repository
                            </span>

                        </div>

                    </a>

                @endforeach

            </div>

            <p class="mt-6 text-center text-xs leading-6 text-gray-600">
                Replace the example repository URLs with your actual public GitHub repositories.
                Only list repositories that exist and are accessible.
            </p>

        </div>

    </div>

</section>
