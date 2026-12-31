
<header id="main-navbar"
    class="fixed left-0 top-0 z-50 w-full border-b border-white/[0.06] bg-[#080811]/75 backdrop-blur-xl transition-all duration-500">

    <nav class="mx-auto flex h-20 max-w-7xl items-center justify-between px-6 lg:px-8">

        {{-- Logo --}}
        <a href="{{ url('/#home') }}"
           class="group flex items-center gap-3">

            <div class="relative flex h-11 w-11 items-center justify-center overflow-hidden rounded-xl bg-gradient-to-br from-violet-500 to-indigo-600 text-xl font-black text-white shadow-lg shadow-violet-900/30 transition duration-300 group-hover:rotate-6 group-hover:scale-105">
                P.

                <div class="absolute inset-0 bg-white/20 opacity-0 transition duration-300 group-hover:opacity-100"></div>
            </div>

            <div>
                <span class="block text-base font-extrabold tracking-tight text-white">
                    MyPortfolio
                </span>

                <span class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gray-500">
                    Developer & Designer
                </span>
            </div>

        </a>


        {{-- Desktop Navigation --}}
        <div class="hidden items-center gap-1 lg:flex" id="desktop-navigation">

            @php
                $navLinks = [
                    ['label' => 'Home', 'id' => 'home'],
                    ['label' => 'About', 'id' => 'about'],
                    ['label' => 'Skills', 'id' => 'skills'],
                    ['label' => 'Experience', 'id' => 'experience'],
                    ['label' => 'Projects', 'id' => 'projects'],
                    ['label' => 'Case Studies', 'id' => 'case-studies'],
                    ['label' => 'GitHub', 'id' => 'github'],
                    ['label' => 'Resume', 'id' => 'resume'],
                    ['label' => 'Contact', 'id' => 'contact'],
                ];
            @endphp

            @foreach ($navLinks as $link)

                <a href="{{ url('/#' . $link['id']) }}"
                   data-nav-link="{{ $link['id'] }}"
                   class="nav-link relative rounded-lg px-3 py-2.5 text-sm font-medium text-gray-400 transition duration-300 hover:bg-white/[0.04] hover:text-white">

                    {{ $link['label'] }}

                    <span class="nav-indicator absolute bottom-0 left-1/2 h-[2px] w-0 -translate-x-1/2 rounded-full bg-gradient-to-r from-violet-500 to-indigo-500 transition-all duration-300"></span>

                </a>

            @endforeach

        </div>


        {{-- Desktop Actions --}}
        <div class="hidden items-center gap-3 lg:flex">

            <a href="{{ asset('files/cv.pdf') }}"
               target="_blank"
               rel="noopener noreferrer"
               class="group inline-flex items-center gap-2 rounded-xl border border-white/[0.10] bg-white/[0.03] px-4 py-2.5 text-xs font-semibold text-gray-300 transition duration-300 hover:border-violet-500/40 hover:bg-violet-500/10 hover:text-white">

                <i class="fa-solid fa-download text-violet-400 transition group-hover:-translate-y-0.5"></i>

                Download CV
            </a>

            <a href="{{ url('/#contact') }}"
               class="group inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-5 py-3 text-xs font-bold text-white shadow-lg shadow-violet-900/20 transition duration-300 hover:-translate-y-0.5 hover:shadow-violet-500/30">

                Let's Talk

                <i class="fa-solid fa-arrow-up-right-from-square text-[10px] transition group-hover:translate-x-0.5 group-hover:-translate-y-0.5"></i>
            </a>

        </div>


        {{-- Mobile Menu Button --}}
        <button id="menu-toggle"
                type="button"
                aria-label="Toggle navigation menu"
                aria-expanded="false"
                aria-controls="mobile-menu"
                class="flex h-11 w-11 flex-col items-center justify-center gap-[6px] rounded-xl border border-white/[0.08] bg-white/[0.04] transition duration-300 hover:border-violet-500/40 lg:hidden">

            <span class="menu-line h-[2px] w-5 rounded-full bg-white transition duration-300"></span>
            <span class="menu-line h-[2px] w-5 rounded-full bg-white transition duration-300"></span>
            <span class="menu-line h-[2px] w-5 rounded-full bg-white transition duration-300"></span>

        </button>

    </nav>


    {{-- Mobile Navigation --}}
    <div id="mobile-menu"
         class="invisible absolute left-0 top-full w-full -translate-y-3 border-b border-white/[0.08] bg-[#0c0b16]/95 px-6 pb-6 pt-3 opacity-0 shadow-2xl shadow-black/40 backdrop-blur-2xl transition-all duration-300 lg:hidden">

        <div class="mx-auto max-w-7xl">

            <div class="grid grid-cols-2 gap-2">

                @foreach ($navLinks as $link)

                    <a href="{{ url('/#' . $link['id']) }}"
                       data-mobile-link="{{ $link['id'] }}"
                       class="mobile-nav-link flex items-center gap-3 rounded-xl border border-white/[0.05] bg-white/[0.02] px-4 py-3.5 text-sm font-medium text-gray-400 transition duration-300 hover:border-violet-500/30 hover:bg-violet-500/10 hover:text-white">

                        <span class="h-1.5 w-1.5 rounded-full bg-gray-600 transition duration-300"></span>

                        {{ $link['label'] }}

                    </a>

                @endforeach

            </div>


            {{-- Mobile Buttons --}}
            <div class="mt-5 grid grid-cols-2 gap-3">

                <a href="{{ asset('files/cv.pdf') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="flex items-center justify-center gap-2 rounded-xl border border-white/[0.10] bg-white/[0.03] px-4 py-3.5 text-xs font-semibold text-gray-300 transition hover:border-violet-500/40 hover:text-white">

                    <i class="fa-solid fa-download text-violet-400"></i>
                    Download CV

                </a>

                <a href="{{ url('/#contact') }}"
                   data-mobile-link="contact"
                   class="flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-4 py-3.5 text-xs font-bold text-white shadow-lg shadow-violet-900/20 transition hover:shadow-violet-500/30">

                    Let's Talk
                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>


            <p class="mt-6 text-center text-[10px] font-medium uppercase tracking-[0.2em] text-gray-600">
                Building Digital Experiences
            </p>

        </div>

    </div>

</header>


@push('styles')
<style>
    /* Navbar scroll state */
    #main-navbar.scrolled {
        background: rgba(8, 8, 17, 0.96);
        border-bottom-color: rgba(139, 92, 246, 0.18);
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.25);
    }

    /* Active desktop link */
    .nav-link.active {
        color: #c4b5fd;
        background: rgba(139, 92, 246, 0.08);
    }

    .nav-link.active .nav-indicator {
        width: 18px;
    }

    /* Active mobile link */
    .mobile-nav-link.active {
        color: #c4b5fd;
        border-color: rgba(139, 92, 246, 0.25);
        background: rgba(139, 92, 246, 0.10);
    }

    .mobile-nav-link.active span {
        background: #a78bfa;
        box-shadow: 0 0 10px rgba(167, 139, 250, 0.8);
    }

    /* Mobile menu visibility */
    #mobile-menu.menu-open {
        visibility: visible;
        opacity: 1;
        transform: translateY(0);
    }

    /* Hamburger animation */
    #menu-toggle.menu-active .menu-line:nth-child(1) {
        transform: translateY(8px) rotate(45deg);
    }

    #menu-toggle.menu-active .menu-line:nth-child(2) {
        opacity: 0;
        transform: scaleX(0);
    }

    #menu-toggle.menu-active .menu-line:nth-child(3) {
        transform: translateY(-8px) rotate(-45deg);
    }

    @media (prefers-reduced-motion: reduce) {
        #main-navbar,
        #mobile-menu,
        #menu-toggle,
        .nav-link,
        .nav-indicator {
            transition: none !important;
        }
    }
</style>
@endpush


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const navbar = document.getElementById('main-navbar');
    const menuToggle = document.getElementById('menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');

    const desktopLinks = document.querySelectorAll('[data-nav-link]');
    const mobileLinks = document.querySelectorAll('[data-mobile-link]');

    if (!navbar || !menuToggle || !mobileMenu) return;


    // Mobile menu toggle
    function closeMobileMenu() {
        mobileMenu.classList.remove('menu-open');
        menuToggle.classList.remove('menu-active');
        menuToggle.setAttribute('aria-expanded', 'false');
    }

    menuToggle.addEventListener('click', function () {

        const isOpen = mobileMenu.classList.toggle('menu-open');

        menuToggle.classList.toggle('menu-active', isOpen);
        menuToggle.setAttribute('aria-expanded', String(isOpen));

    });


    // Close menu when clicking outside
    document.addEventListener('click', function (event) {

        if (
            !navbar.contains(event.target) &&
            mobileMenu.contains(event.target) === false
        ) {
            closeMobileMenu();
        }

    });


    // Close menu when clicking a navigation link
    mobileLinks.forEach(function (link) {
        link.addEventListener('click', closeMobileMenu);
    });


    // Close menu with Escape key
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeMobileMenu();
        }
    });


    // Navbar scroll effect
    function handleNavbarScroll() {
        navbar.classList.toggle('scrolled', window.scrollY > 30);
    }

    window.addEventListener('scroll', handleNavbarScroll, {
        passive: true
    });

    handleNavbarScroll();


    // Active section indicator
    const sectionIds = [
        'home',
        'about',
        'skills',
        'experience',
        'projects',
        'contact'
    ];

    const sections = sectionIds
        .map(function (id) {
            return document.getElementById(id);
        })
        .filter(Boolean);


    function setActiveLink(id) {

        desktopLinks.forEach(function (link) {
            const active = link.dataset.navLink === id;
            link.classList.toggle('active', active);
        });

        mobileLinks.forEach(function (link) {
            const active = link.dataset.mobileLink === id;
            link.classList.toggle('active', active);
        });

    }


    if ('IntersectionObserver' in window && sections.length) {

        const observer = new IntersectionObserver(function (entries) {

            const visibleSections = entries
                .filter(function (entry) {
                    return entry.isIntersecting;
                })
                .sort(function (a, b) {
                    return b.intersectionRatio - a.intersectionRatio;
                });

            if (visibleSections.length) {
                setActiveLink(visibleSections[0].target.id);
            }

        }, {
            root: null,
            rootMargin: '-20% 0px -60% 0px',
            threshold: [0, 0.1, 0.25, 0.5]
        });

        sections.forEach(function (section) {
            observer.observe(section);
        });

    }


    // Initial active section
    const initialHash = window.location.hash.replace('#', '');

    if (sectionIds.includes(initialHash)) {
        setActiveLink(initialHash);
    } else {
        setActiveLink('home');
    }


    // Close mobile menu when screen becomes desktop
    window.addEventListener('resize', function () {
        if (window.innerWidth >= 1024) {
            closeMobileMenu();
        }
    });

});
</script>
@endpush
