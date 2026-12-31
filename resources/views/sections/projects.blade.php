
@php
    $projects = [
        [
            'name' => 'SaleMate',
            'subtitle' => 'AI Commerce Assistant',
            'description' => 'An AI-powered social commerce assistant designed to help Myanmar SMEs manage product inquiries, customer conversations and order workflows through Telegram.',
            'category' => 'ai',
            'category_label' => 'AI & Automation',
            'image' => 'images/projects/salemate.png',
            'icon' => 'fa-robot',
            'status' => 'In Development',
            'featured' => true,
            'technologies' => ['Laravel', 'React', 'MySQL', 'Groq AI', 'Telegram API'],
            'demo' => null,
            'github' => null,
        ],
        [
            'name' => 'AI-Powered Learning Platform',
            'subtitle' => 'Smart Digital Education',
            'description' => 'A learning platform concept focused on online courses, structured learning experiences and AI-assisted educational features.',
            'category' => 'ai',
            'category_label' => 'AI & Education',
            'image' => 'images/projects/ai-learning.png',
            'icon' => 'fa-graduation-cap',
            'status' => 'In Development',
            'featured' => true,
            'technologies' => ['Laravel', 'React', 'AI Integration', 'MySQL'],
            'demo' => null,
            'github' => null,
        ],
        [
            'name' => 'Social Media Platform',
            'subtitle' => 'Community & Social Networking',
            'description' => 'A social networking platform concept with user profiles, content sharing, community interaction and modern social features.',
            'category' => 'web',
            'category_label' => 'Web Application',
            'image' => 'images/projects/social-platform.png',
            'icon' => 'fa-users',
            'status' => 'In Development',
            'featured' => true,
            'technologies' => ['Laravel', 'React', 'REST API', 'MySQL'],
            'demo' => null,
            'github' => null,
        ],
        [
            'name' => 'Smart Card',
            'subtitle' => 'Digital Business Card Designer',
            'description' => 'A customizable digital card platform with template management and a visual card design experience.',
            'category' => 'business',
            'category_label' => 'Business Application',
            'image' => 'images/projects/smart-card.png',
            'icon' => 'fa-id-card',
            'status' => 'In Development',
            'featured' => true,
            'technologies' => ['Laravel', 'PHP', 'Blade', 'MySQL'],
            'demo' => null,
            'github' => null,
        ],
        [
            'name' => 'E-Commerce Platform',
            'subtitle' => 'Modern Online Shopping',
            'description' => 'An online shopping experience with product browsing, shopping cart, checkout, order management and delivery workflows.',
            'category' => 'ecommerce',
            'category_label' => 'E-Commerce',
            'image' => 'images/projects/ecommerce.png',
            'icon' => 'fa-cart-shopping',
            'status' => 'Development Project',
            'featured' => false,
            'technologies' => ['Laravel', 'React', 'TypeScript', 'MySQL'],
            'demo' => null,
            'github' => null,
        ],
        [
            'name' => 'Personal Portfolio',
            'subtitle' => 'Creative Developer Portfolio',
            'description' => 'A personal portfolio website presenting development skills, selected projects, experience and contact information.',
            'category' => 'portfolio',
            'category_label' => 'Portfolio',
            'image' => 'images/projects/portfolio.png',
            'icon' => 'fa-window-maximize',
            'status' => 'In Development',
            'featured' => true,
            'technologies' => ['Laravel', 'Blade', 'Tailwind CSS', 'JavaScript'],
            'demo' => null,
            'github' => null,
        ],
    ];
@endphp

<section id="projects" class="relative overflow-hidden bg-[#080811] px-6 py-18 sm:px-10 lg:px-16">

    {{-- Background Atmosphere --}}
    <div class="pointer-events-none absolute -left-48 top-20 h-[500px] w-[500px] rounded-full bg-violet-700/[0.10] blur-[150px]"></div>
    <div class="pointer-events-none absolute -right-48 bottom-20 h-[500px] w-[500px] rounded-full bg-indigo-600/[0.10] blur-[150px]"></div>

    <div class="relative mx-auto max-w-7xl">

        {{-- Header --}}
        <div class="mb-14 text-center">

            <span class="inline-flex items-center gap-3 rounded-full border border-violet-400/20 bg-violet-500/[0.07] px-5 py-2.5 text-[10px] font-bold uppercase tracking-[0.3em] text-violet-300">
                <span class="h-2 w-2 rounded-full bg-violet-400 shadow-[0_0_12px_#a78bfa]"></span>
                My Works
            </span>

            <h2 class="mt-7 text-3xl font-black tracking-tight text-white sm:text-4xl lg:text-6xl">
                Featured
                <span class="bg-gradient-to-r from-violet-400 via-purple-400 to-indigo-400 bg-clip-text text-transparent">
                    Projects.
                </span>
            </h2>

            <p class="mx-auto mt-6 max-w-2xl text-sm leading-8 text-gray-400 sm:text-base">
                A selection of my development work and creative ideas,
                showcasing my passion for building modern digital experiences.
            </p>

            <div class="mx-auto mt-9 flex items-center justify-center gap-3">
                <div class="h-px w-12 bg-gradient-to-r from-transparent to-violet-500"></div>
                <i class="fa-solid fa-diamond text-xs text-violet-400"></i>
                <div class="h-px w-12 bg-gradient-to-l from-transparent to-violet-500"></div>
            </div>

        </div>

        {{-- Category Filters --}}
        <div class="mb-12 flex flex-wrap items-center justify-center gap-3">

            @php
                $filters = [
                    ['id' => 'all', 'label' => 'All Projects', 'icon' => 'fa-border-all'],
                    ['id' => 'web', 'label' => 'Web Apps', 'icon' => 'fa-window-maximize'],
                    ['id' => 'ecommerce', 'label' => 'E-Commerce', 'icon' => 'fa-cart-shopping'],
                    ['id' => 'ai', 'label' => 'AI Projects', 'icon' => 'fa-wand-magic-sparkles'],
                    ['id' => 'business', 'label' => 'Business', 'icon' => 'fa-briefcase'],
                    ['id' => 'portfolio', 'label' => 'Portfolio', 'icon' => 'fa-user'],
                ];
            @endphp

            @foreach($filters as $filter)
                <button
                    type="button"
                    class="project-filter {{ $loop->first ? 'is-active' : '' }} inline-flex items-center gap-2.5 rounded-full border border-white/10 bg-white/[0.03] px-5 py-3 text-xs font-bold text-gray-400 transition duration-300 hover:border-violet-400/40 hover:bg-violet-500/10 hover:text-white"
                    data-filter="{{ $filter['id'] }}"
                    aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                >
                    <i class="fa-solid {{ $filter['icon'] }}"></i>
                    {{ $filter['label'] }}
                </button>
            @endforeach

        </div>

        {{-- Projects Grid --}}
        <div id="projects-grid" class="grid gap-7 md:grid-cols-2 xl:grid-cols-3">

            @foreach($projects as $project)

                <article
                    class="project-card group relative overflow-hidden rounded-[1.7rem] border border-white/[0.08] bg-[#11111f] transition duration-500 hover:-translate-y-2 hover:border-violet-400/35 hover:shadow-[0_25px_80px_rgba(91,33,182,0.16)]"
                    data-category="{{ $project['category'] }}"
                >

                    {{-- Project Preview --}}
                    <div class="project-preview relative h-56 overflow-hidden bg-gradient-to-br from-[#24134a] via-[#17152f] to-[#0c1838] sm:h-60">

                        {{-- Decorative Fallback --}}
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="absolute h-48 w-48 rounded-full border border-white/10"></div>
                            <div class="absolute h-36 w-36 rounded-full border border-white/10"></div>
                            <div class="flex h-24 w-24 items-center justify-center rounded-3xl border border-white/15 bg-white/10 text-4xl text-violet-200 shadow-2xl backdrop-blur-xl">
                                <i class="fa-solid {{ $project['icon'] }}"></i>
                            </div>
                        </div>

                        {{-- Actual Project Screenshot --}}
                        <img
                            src="{{ asset($project['image']) }}"
                            alt="{{ $project['name'] }} project preview"
                            loading="lazy"
                            class="project-image absolute inset-0 h-full w-full object-cover object-center transition duration-700 group-hover:scale-110"
                            onerror="this.style.display='none';"
                        >

                        <div class="absolute inset-0 bg-gradient-to-t from-[#080811]/70 via-transparent to-black/10"></div>

                        {{-- Category --}}
                        <div class="absolute left-4 top-4">
                            <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-[#090914]/75 px-3.5 py-2 text-[10px] font-bold uppercase tracking-wider text-white shadow-lg backdrop-blur-xl">
                                <i class="fa-solid {{ $project['icon'] }} text-violet-300"></i>
                                {{ $project['category_label'] }}
                            </span>
                        </div>

                        {{-- Status --}}
                        <div class="absolute bottom-4 left-4">
                            <span class="rounded-full border border-white/15 bg-black/40 px-3 py-1.5 text-[10px] font-semibold text-gray-200 backdrop-blur-lg">
                                {{ $project['status'] }}
                            </span>
                        </div>

                        {{-- Preview Decoration --}}
                        <div class="absolute right-4 top-4 flex h-9 w-9 items-center justify-center rounded-full border border-white/20 bg-black/40 text-white backdrop-blur-lg transition duration-300 group-hover:rotate-45 group-hover:bg-violet-600">
                            <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                        </div>

                    </div>

                    {{-- Card Content --}}
                    <div class="relative p-6 sm:p-7">

                        @if($project['featured'])
                            <div class="mb-4 flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.2em] text-violet-300">
                                <i class="fa-solid fa-star"></i>
                                Featured Project
                            </div>
                        @endif

                        <h3 class="text-xl font-black text-white transition duration-300 group-hover:text-violet-200">
                            {{ $project['name'] }}
                        </h3>

                        <p class="mt-2 text-xs font-semibold text-violet-300">
                            {{ $project['subtitle'] }}
                        </p>

                        <p class="mt-4 min-h-[76px] text-sm leading-7 text-gray-400">
                            {{ $project['description'] }}
                        </p>

                        {{-- Technology Badges --}}
                        <div class="mt-5 flex min-h-[58px] flex-wrap content-start gap-2">
                            @foreach($project['technologies'] as $technology)
                                <span class="rounded-lg border border-white/[0.08] bg-white/[0.035] px-3 py-1.5 text-[10px] font-semibold text-gray-300 transition hover:border-violet-400/30 hover:text-violet-200">
                                    {{ $technology }}
                                </span>
                            @endforeach
                        </div>

                        {{-- Card Footer --}}
                        <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-white/[0.07] pt-5">

                            @if($project['demo'])
                                <a href="{{ $project['demo'] }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-4 py-3 text-xs font-bold text-white shadow-lg shadow-violet-900/20 transition hover:-translate-y-1 hover:shadow-violet-500/30">
                                    View Live Demo
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            @else
                                <span class="inline-flex items-center gap-2 rounded-xl border border-violet-400/20 bg-violet-500/10 px-4 py-3 text-xs font-bold text-violet-300">
                                    <i class="fa-solid fa-code"></i>
                                    Project Preview
                                </span>
                            @endif

                            @if($project['github'])
                                <a href="{{ $project['github'] }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   aria-label="View {{ $project['name'] }} source code"
                                   class="inline-flex items-center gap-2 text-xs font-bold text-gray-300 transition hover:text-white">
                                    <i class="fa-brands fa-github text-lg"></i>
                                    Source Code
                                </a>
                            @else
                                <span class="inline-flex items-center gap-2 text-xs font-semibold text-gray-600">
                                    <i class="fa-brands fa-github text-lg"></i>
                                    Coming Soon
                                </span>
                            @endif

                        </div>

                    </div>

                </article>

            @endforeach

        </div>

        {{-- No Results --}}
        <div id="projects-empty" class="hidden py-16 text-center">
            <i class="fa-solid fa-folder-open text-4xl text-violet-400"></i>
            <p class="mt-4 text-sm text-gray-400">No projects found in this category.</p>
        </div>

       
    </div>

</section>

@push('styles')
<style>
    .project-filter.is-active {
        border-color: rgba(167, 139, 250, .55);
        background: linear-gradient(110deg, #6d28d9, #4f46e5);
        color: #fff;
        box-shadow: 0 5px 25px rgba(109, 40, 217, .25);
    }

    .project-card {
        animation: projectAppear .65s cubic-bezier(.22, 1, .36, 1) both;
    }

    .project-card.is-hidden {
        display: none;
    }

    @keyframes projectAppear {
        from {
            opacity: 0;
            transform: translateY(25px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .project-card {
            animation: none;
        }

        .project-image,
        .project-filter {
            transition: none;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterButtons = document.querySelectorAll('.project-filter');
        const projectCards = document.querySelectorAll('.project-card');
        const emptyMessage = document.getElementById('projects-empty');

        if (!filterButtons.length || !projectCards.length) {
            return;
        }

        filterButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                const selectedCategory = this.dataset.filter;
                let visibleCount = 0;

                filterButtons.forEach(function (filter) {
                    const isActive = filter === button;

                    filter.classList.toggle('is-active', isActive);
                    filter.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                });

                projectCards.forEach(function (card) {
                    const matches =
                        selectedCategory === 'all' ||
                        card.dataset.category === selectedCategory;

                    card.classList.toggle('is-hidden', !matches);

                    if (matches) {
                        visibleCount++;
                    }
                });

                if (emptyMessage) {
                    emptyMessage.classList.toggle('hidden', visibleCount > 0);
                }
            });
        });
    });
</script>
@endpush
