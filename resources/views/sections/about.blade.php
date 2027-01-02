
<section id="about" class="relative overflow-hidden bg-[#080811] px-6 py-18 sm:px-10 lg:px-16">

    {{-- Background Effects --}}
    <div class="pointer-events-none absolute -left-40 top-40 h-96 w-96 rounded-full bg-violet-700/10 blur-[140px]"></div>
    <div class="pointer-events-none absolute -right-40 bottom-0 h-96 w-96 rounded-full bg-indigo-600/10 blur-[140px]"></div>

    <div class="relative mx-auto max-w-7xl">

        {{-- Section Heading --}}
        <div class="mb-16 text-center">
            <span class="mb-5 inline-flex items-center gap-2 rounded-full border border-violet-400/20 bg-violet-500/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.25em] text-violet-300">
                <span class="h-2 w-2 animate-pulse rounded-full bg-violet-400"></span>
                Discover My Story
            </span>

            <h2 class="text-3xl font-black tracking-tight text-white sm:text-5xl lg:text-5xl">
                About <span class="bg-gradient-to-r from-violet-400 via-purple-400 to-indigo-400 bg-clip-text text-transparent">Me</span>
            </h2>

            <p class="mx-auto mt-5 max-w-2xl text-sm leading-7 text-gray-400 sm:text-base">
                A passionate developer focused on building meaningful digital
                experiences through creativity, technology and innovation.
            </p>
        </div>

        {{-- Main Content --}}
        <div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-20">

            {{-- Left: Profile Card --}}
            <div class="relative mx-auto w-full max-w-md">

                <div class="absolute -inset-1 rounded-[2rem] bg-gradient-to-br from-violet-600 via-indigo-500 to-purple-600 opacity-30 blur-xl"></div>

                <div class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-[#11111f] p-4 shadow-2xl shadow-violet-950/30">

                    <div class="relative overflow-hidden rounded-[1.5rem] bg-gradient-to-br from-violet-950 to-indigo-950">

                        <img
                            src="{{ asset('images/profile.png') }}"
                            alt="Profile portrait"
                            class="h-[420px] w-full object-cover object-center"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        >

                        <div style="display:none"
                            class="h-[420px] w-full items-center justify-center">
                            <div class="text-center">
                                <div class="mx-auto mb-4 flex h-24 w-24 items-center justify-center rounded-full border border-white/20 bg-white/10 text-4xl text-white">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                                <p class="text-sm text-violet-200">Add Your Profile Photo</p>
                            </div>
                        </div>

                        <div class="absolute inset-0 bg-gradient-to-t from-[#080811] via-transparent to-transparent"></div>

                        <div class="absolute bottom-6 left-6">
                            <p class="text-xs font-bold uppercase tracking-[0.3em] text-violet-300">
                                The Person Behind The Code
                            </p>
                            <h3 class="mt-2 text-3xl font-black text-white">
                                Nay Chi Phway
                            </h3>
                            <p class="mt-1 text-sm text-gray-300">
                                Full-Stack Developer
                            </p>
                        </div>
                    </div>

                    {{-- Profile Footer --}}
                    <div class="grid grid-cols-2 gap-3 p-3">

                        <div class="rounded-xl border border-white/[0.06] bg-white/[0.03] p-4">
                            <i class="fa-solid fa-location-dot text-violet-400"></i>
                            <p class="mt-2 text-xs text-gray-500">Location</p>
                            <p class="mt-1 text-sm font-semibold text-white">Myanmar</p>
                        </div>

                        <div class="rounded-xl border border-white/[0.06] bg-white/[0.03] p-4">
                            <i class="fa-solid fa-code text-violet-400"></i>
                            <p class="mt-2 text-xs text-gray-500">Specialization</p>
                            <p class="mt-1 text-sm font-semibold text-white">Web Development</p>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Right: About Content --}}
            <div>

                <span class="text-sm font-bold uppercase tracking-[0.25em] text-violet-400">
                    Who I Am
                </span>

                <h3 class="mt-5 text-3xl font-extrabold leading-tight text-white sm:text-4xl">
                    Turning Ideas Into
                    <span class="bg-gradient-to-r from-violet-400 to-indigo-400 bg-clip-text text-transparent">
                        Digital Reality.
                    </span>
                </h3>

                <p class="mt-7 text-base leading-8 text-gray-400">
                    Hello! I'm <span class="font-semibold text-white">Nay Chi Phway</span>,
                    a passionate web developer who enjoys transforming ideas into
                    beautiful, functional and user-friendly digital products.
                </p>

                <p class="mt-5 text-base leading-8 text-gray-400">
                    I enjoy working across the full development process — from
                    designing intuitive interfaces to developing reliable backend
                    systems. My goal is to create digital experiences that combine
                    elegant design with practical functionality.
                </p>

                {{-- Highlights --}}
                <div class="mt-9 grid gap-4 sm:grid-cols-2">

                    <div class="group flex gap-4 rounded-2xl border border-white/[0.07] bg-white/[0.03] p-5 transition duration-300 hover:-translate-y-1 hover:border-violet-500/40 hover:bg-violet-500/[0.06]">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-violet-500/15 text-xl text-violet-400 transition group-hover:bg-violet-500 group-hover:text-white">
                            <i class="fa-solid fa-laptop-code"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-white">Clean Development</h4>
                            <p class="mt-2 text-sm leading-6 text-gray-500">
                                Structured, maintainable and scalable code.
                            </p>
                        </div>
                    </div>

                    <div class="group flex gap-4 rounded-2xl border border-white/[0.07] bg-white/[0.03] p-5 transition duration-300 hover:-translate-y-1 hover:border-indigo-500/40 hover:bg-indigo-500/[0.06]">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-indigo-500/15 text-xl text-indigo-400 transition group-hover:bg-indigo-500 group-hover:text-white">
                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-white">Creative Design</h4>
                            <p class="mt-2 text-sm leading-6 text-gray-500">
                                Modern interfaces with thoughtful details.
                            </p>
                        </div>
                    </div>

                </div>

                {{-- CTA --}}
                <div class="mt-10 flex flex-wrap items-center gap-5">
                    <a href="{{ route('projects') }}"
                       class="group inline-flex items-center gap-3 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-7 py-4 text-sm font-bold text-white shadow-lg shadow-violet-900/30 transition duration-300 hover:-translate-y-1 hover:shadow-violet-500/30">
                        Explore My Projects
                        <i class="fa-solid fa-arrow-right transition group-hover:translate-x-1"></i>
                    </a>

                    <a href="{{ asset('files/cv.pdf') }}"
                       download
                       class="inline-flex items-center gap-2 text-sm font-semibold text-gray-400 transition hover:text-white">
                        <i class="fa-solid fa-download text-violet-400"></i>
                        Download CV
                    </a>
                </div>

            </div>
        </div>

        {{-- Statistics --}}
        <div class="mt-24 grid grid-cols-2 gap-4 border-t border-white/[0.08] pt-12 lg:grid-cols-4">

            @php
                $stats = [
                    ['number' => '05+', 'label' => 'Projects Built', 'icon' => 'fa-rocket'],
                    ['number' => '05+', 'label' => 'Core Technologies', 'icon' => 'fa-layer-group'],
                    ['number' => '100%', 'label' => 'Passion for Learning', 'icon' => 'fa-heart'],
                    ['number' => '24/7', 'label' => 'Curiosity & Creativity', 'icon' => 'fa-lightbulb'],
                ];
            @endphp

            @foreach($stats as $stat)
                <div class="group rounded-2xl border border-white/[0.06] bg-white/[0.02] p-4 text-center transition duration-300 hover:-translate-y-2 hover:border-violet-500/30 hover:bg-violet-500/[0.04]">
                    <i class="fa-solid {{ $stat['icon'] }} text-xl text-violet-400"></i>
                    <h4 class="mt-4 text-2xl font-black text-white sm:text-3xl">
                        {{ $stat['number'] }}
                    </h4>
                    <p class="mt-2 text-xs font-medium text-gray-500 sm:text-sm">
                        {{ $stat['label'] }}
                    </p>
                </div>
            @endforeach

        </div>

    </div>
</section>
