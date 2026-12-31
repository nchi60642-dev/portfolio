
@php
    $caseStudies = [
        [
            'number' => '01',
            'name' => 'SaleMate',
            'category' => 'AI Commerce Platform',
            'tagline' => 'Building an AI-powered sales assistant for social commerce.',
            'problem' => 'Online sellers need to manually answer repetitive customer questions, check inventory, and process orders across messaging platforms.',
            'solution' => 'Designed an AI sales assistant that uses product, inventory, and delivery data to answer customer questions and support order creation.',
            'features' => [
                'AI-powered customer conversations',
                'Product and inventory integration',
                'Order creation workflow',
                'Delivery fee calculation',
            ],
            'stack' => ['Laravel', 'React', 'PHP', 'MySQL', 'Telegram API', 'Groq AI'],
            'result' => 'A modular social-commerce assistant with database-grounded product and order workflows.',
            'icon' => 'fa-robot',
            'gradient' => 'from-violet-600/20 to-indigo-600/10',
            'status' => 'Development Case Study',
        ],
        [
            'number' => '02',
            'name' => 'Social Media Platform',
            'category' => 'Full-Stack Web Application',
            'tagline' => 'Creating a connected experience for digital communities.',
            'problem' => 'Users need a convenient platform to publish content, discover updates, and interact with a community.',
            'solution' => 'Designed a full-stack application concept with user accounts, content workflows, and interactive social features.',
            'features' => [
                'User authentication',
                'Content publishing',
                'Social interactions',
                'Responsive user interface',
            ],
            'stack' => ['Laravel', 'React', 'MySQL', 'Tailwind CSS'],
            'result' => 'A structured social platform concept with scalable application architecture.',
            'icon' => 'fa-users',
            'gradient' => 'from-cyan-600/20 to-blue-600/10',
            'status' => 'Development Case Study',
        ],
        [
            'number' => '03',
            'name' => 'AI-Powered Learning Platform',
            'category' => 'Artificial Intelligence',
            'tagline' => 'Making digital learning smarter and more accessible.',
            'problem' => 'Learners need more personalized learning experiences and convenient ways to access learning support.',
            'solution' => 'Designed an AI-assisted learning experience with learning resources, structured content, and intelligent assistance.',
            'features' => [
                'AI learning assistant',
                'Structured learning resources',
                'Progress tracking concept',
                'Responsive learning interface',
            ],
            'stack' => ['Laravel', 'React', 'AI Integration', 'MySQL'],
            'result' => 'An AI-enabled learning platform concept focused on a more personalized learning journey.',
            'icon' => 'fa-graduation-cap',
            'gradient' => 'from-fuchsia-600/20 to-violet-600/10',
            'status' => 'Development Case Study',
        ],
    ];
@endphp

<section id="case-studies" class="relative overflow-hidden bg-[#0a0913] py-14 sm:py-22">

    <div class="pointer-events-none absolute -left-40 top-40 h-96 w-96 rounded-full bg-violet-600/[0.08] blur-[130px]"></div>
    <div class="pointer-events-none absolute -right-40 bottom-20 h-96 w-96 rounded-full bg-indigo-600/[0.08] blur-[130px]"></div>

    <div class="relative mx-auto max-w-7xl px-6 lg:px-8">

        {{-- Heading --}}
        <div class="mx-auto mb-16 max-w-3xl text-center">

            <span class="inline-flex items-center gap-2 rounded-full border border-violet-500/20 bg-violet-500/[0.08] px-4 py-2 text-xs font-bold uppercase tracking-[0.2em] text-violet-300">
                <i class="fa-solid fa-layer-group"></i>
                Behind The Projects
            </span>

            <h2 class="mt-6 text-4xl font-black tracking-tight text-white sm:text-5xl lg:text-6xl">
                Project
                <span class="bg-gradient-to-r from-violet-400 to-indigo-400 bg-clip-text text-transparent">
                    Case Studies
                </span>
            </h2>

            <p class="mt-6 text-base leading-8 text-gray-400">
                More than just screenshots. Explore the problems,
                thinking, technical decisions, and solutions behind my projects.
            </p>

        </div>


        {{-- Case Study Cards --}}
        <div class="space-y-8">

            @foreach ($caseStudies as $case)

                <article class="group relative overflow-hidden rounded-3xl border border-white/[0.08] bg-[#11101b] transition duration-500 hover:-translate-y-1 hover:border-violet-500/30">

                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-br {{ $case['gradient'] }} opacity-40 transition duration-500 group-hover:opacity-100"></div>

                    <div class="relative grid gap-8 p-7 sm:p-10 lg:grid-cols-12 lg:gap-12">

                        {{-- Project Identity --}}
                        <div class="lg:col-span-4">

                            <div class="flex items-center justify-between">

                                <span class="text-sm font-bold tracking-[0.25em] text-violet-400">
                                    CASE / {{ $case['number'] }}
                                </span>

                                <i class="fa-solid {{ $case['icon'] }} text-3xl text-violet-400/70 transition duration-500 group-hover:scale-110 group-hover:text-violet-300"></i>

                            </div>

                            <p class="mt-10 text-xs font-bold uppercase tracking-[0.2em] text-gray-500">
                                {{ $case['category'] }}
                            </p>

                            <h3 class="mt-3 text-3xl font-black text-white sm:text-4xl">
                                {{ $case['name'] }}
                            </h3>

                            <p class="mt-5 text-sm leading-7 text-gray-400">
                                {{ $case['tagline'] }}
                            </p>

                            <span class="mt-7 inline-flex rounded-full border border-violet-500/20 bg-violet-500/[0.08] px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-violet-300">
                                {{ $case['status'] }}
                            </span>

                        </div>


                        {{-- Case Study Details --}}
                        <div class="space-y-7 lg:col-span-8">

                            <div class="grid gap-6 sm:grid-cols-2">

                                <div>
                                    <h4 class="flex items-center gap-2 text-sm font-bold text-white">
                                        <i class="fa-solid fa-circle-exclamation text-rose-400"></i>
                                        The Problem
                                    </h4>

                                    <p class="mt-3 text-sm leading-7 text-gray-400">
                                        {{ $case['problem'] }}
                                    </p>
                                </div>

                                <div>
                                    <h4 class="flex items-center gap-2 text-sm font-bold text-white">
                                        <i class="fa-solid fa-lightbulb text-amber-400"></i>
                                        The Solution
                                    </h4>

                                    <p class="mt-3 text-sm leading-7 text-gray-400">
                                        {{ $case['solution'] }}
                                    </p>
                                </div>

                            </div>


                            {{-- Key Features --}}
                            <div>
                                <h4 class="mb-4 text-sm font-bold text-white">
                                    Key Features
                                </h4>

                                <div class="grid gap-3 sm:grid-cols-2">

                                    @foreach ($case['features'] as $feature)

                                        <div class="flex items-center gap-3 text-sm text-gray-400">
                                            <i class="fa-solid fa-check text-xs text-violet-400"></i>
                                            {{ $feature }}
                                        </div>

                                    @endforeach

                                </div>
                            </div>


                            {{-- Technologies --}}
                            <div>
                                <h4 class="mb-4 text-sm font-bold text-white">
                                    Technologies Used
                                </h4>

                                <div class="flex flex-wrap gap-2">

                                    @foreach ($case['stack'] as $technology)

                                        <span class="rounded-lg border border-white/[0.08] bg-white/[0.04] px-3 py-2 text-xs font-semibold text-gray-300">
                                            {{ $technology }}
                                        </span>

                                    @endforeach

                                </div>
                            </div>


                            {{-- Outcome --}}
                            <div class="rounded-2xl border border-emerald-500/15 bg-emerald-500/[0.04] p-5">

                                <h4 class="flex items-center gap-2 text-sm font-bold text-emerald-300">
                                    <i class="fa-solid fa-chart-line"></i>
                                    Project Outcome
                                </h4>

                                <p class="mt-3 text-sm leading-7 text-gray-400">
                                    {{ $case['result'] }}
                                </p>

                            </div>

                        </div>

                    </div>

                </article>

            @endforeach

        </div>

        <p class="mt-8 text-center text-xs leading-6 text-gray-600">
            Case study descriptions are project summaries. Update them with verified implementation details and measured results before publishing.
        </p>

    </div>

</section>
