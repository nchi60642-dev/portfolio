
<footer class="relative overflow-hidden border-t border-white/[0.07] bg-[#080811]">

    {{-- Background Effects --}}
    <div class="pointer-events-none absolute -left-40 top-20 h-80 w-80 rounded-full bg-violet-600/10 blur-[120px]"></div>
    <div class="pointer-events-none absolute -right-40 bottom-0 h-80 w-80 rounded-full bg-indigo-600/10 blur-[120px]"></div>

    <div class="relative mx-auto max-w-7xl px-6 lg:px-8">

        {{-- Top CTA --}}
        <div class="relative overflow-hidden rounded-3xl border border-white/[0.08] bg-gradient-to-br from-[#171329] via-[#11101e] to-[#101426] px-8 py-12 sm:px-12 lg:px-16">

            <div class="pointer-events-none absolute -right-20 -top-32 h-80 w-80 rounded-full bg-violet-600/20 blur-[100px]"></div>

            <div class="relative flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">

                <div class="max-w-2xl">
                    <span class="mb-5 inline-flex items-center gap-2 rounded-full border border-violet-400/20 bg-violet-400/[0.08] px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-violet-300">
                        <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span>
                        Let's Build Something
                    </span>

                    <h2 class="text-3xl font-black leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl">
                        Have a project in
                        <span class="bg-gradient-to-r from-violet-400 to-indigo-400 bg-clip-text text-transparent">
                            mind?
                        </span>
                    </h2>

                    <p class="mt-5 max-w-xl text-sm leading-7 text-gray-400 sm:text-base">
                        Let's work together to create something meaningful,
                        creative, and impactful. I'm always open to discussing
                        new projects and opportunities.
                    </p>
                </div>

                <a href="{{ url('/#contact') }}"
                   class="group inline-flex shrink-0 items-center gap-3 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-7 py-4 text-sm font-bold text-white shadow-lg shadow-violet-900/30 transition duration-300 hover:-translate-y-1 hover:shadow-violet-500/30">

                    Let's Talk

                    <i class="fa-solid fa-arrow-up-right-from-square transition-transform duration-300 group-hover:translate-x-1 group-hover:-translate-y-1"></i>
                </a>

            </div>
        </div>


        {{-- Main Footer --}}
        <div class="grid grid-cols-1 gap-12 py-16 sm:grid-cols-2 lg:grid-cols-12 lg:gap-10">

            {{-- Brand --}}
            <div class="lg:col-span-5">

                <a href="{{ url('/') }}" class="group inline-flex items-center gap-3">

                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-500 to-indigo-600 text-xl font-black text-white shadow-lg shadow-violet-900/30 transition duration-300 group-hover:rotate-6 group-hover:scale-105">
                        P.
                    </div>

                    <div>
                        <span class="block text-lg font-extrabold tracking-tight text-white">
                            MyPortfolio
                        </span>
                        <span class="text-xs font-medium tracking-wider text-gray-500">
                            DEVELOPER & DESIGNER
                        </span>
                    </div>

                </a>

                <p class="mt-6 max-w-sm text-sm leading-7 text-gray-400">
                    Building modern digital experiences with clean code,
                    creative design, and thoughtful solutions.
                    Turning ideas into meaningful products.
                </p>

                {{-- Social Links --}}
                <div class="mt-7 flex items-center gap-3">

                    <a href="https://github.com/your-username"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="GitHub"
                       class="flex h-11 w-11 items-center justify-center rounded-xl border border-white/[0.08] bg-white/[0.03] text-gray-400 transition duration-300 hover:-translate-y-1 hover:border-violet-500/40 hover:bg-violet-500/10 hover:text-white">
                        <i class="fa-brands fa-github text-lg"></i>
                    </a>

                    <a href="https://linkedin.com/in/your-username"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="LinkedIn"
                       class="flex h-11 w-11 items-center justify-center rounded-xl border border-white/[0.08] bg-white/[0.03] text-gray-400 transition duration-300 hover:-translate-y-1 hover:border-violet-500/40 hover:bg-violet-500/10 hover:text-white">
                        <i class="fa-brands fa-linkedin-in text-lg"></i>
                    </a>

                    <a href="https://facebook.com/your-username"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="Facebook"
                       class="flex h-11 w-11 items-center justify-center rounded-xl border border-white/[0.08] bg-white/[0.03] text-gray-400 transition duration-300 hover:-translate-y-1 hover:border-violet-500/40 hover:bg-violet-500/10 hover:text-white">
                        <i class="fa-brands fa-facebook-f text-lg"></i>
                    </a>

                </div>

            </div>


            {{-- Quick Links --}}
            <div class="lg:col-span-2">

                <h3 class="mb-6 text-sm font-bold uppercase tracking-[0.15em] text-white">
                    Quick Links
                </h3>

                <ul class="space-y-4 text-sm text-gray-400">

                    <li>
                        <a href="{{ url('/#home') }}"
                           class="transition hover:translate-x-1 hover:text-violet-400">
                            Home
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/#about') }}"
                           class="transition hover:translate-x-1 hover:text-violet-400">
                            About Me
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/#skills') }}"
                           class="transition hover:translate-x-1 hover:text-violet-400">
                            Skills
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/#experience') }}"
                           class="transition hover:translate-x-1 hover:text-violet-400">
                            Experience
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/#projects') }}"
                           class="transition hover:translate-x-1 hover:text-violet-400">
                            Projects
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/#contact') }}"
                           class="transition hover:translate-x-1 hover:text-violet-400">
                            Contact
                        </a>
                    </li>

                </ul>

            </div>


            {{-- Services --}}
            <div class="lg:col-span-2">

                <h3 class="mb-6 text-sm font-bold uppercase tracking-[0.15em] text-white">
                    Services
                </h3>

                <ul class="space-y-4 text-sm text-gray-400">

                    <li>Web Development</li>
                    <li>Frontend Development</li>
                    <li>Backend Development</li>
                    <li>API Integration</li>
                    <li>UI/UX Implementation</li>
                    <li>Responsive Design</li>

                </ul>

            </div>


            {{-- Contact --}}
            <div class="lg:col-span-3">

                <h3 class="mb-6 text-sm font-bold uppercase tracking-[0.15em] text-white">
                    Get In Touch
                </h3>

                <div class="space-y-5">

                    <div class="flex items-start gap-3">

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-violet-500/20 bg-violet-500/10 text-violet-400">
                            <i class="fa-regular fa-envelope"></i>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Email</p>
                            <a href="mailto:nchi60642@gmail.com"
                               class="mt-1 block break-all text-sm text-gray-300 transition hover:text-violet-400">
                                nchi60642@gmail.com
                            </a>
                        </div>

                    </div>
                    


                    <div class="flex items-start gap-3">

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-violet-500/20 bg-violet-500/10 text-violet-400">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Location</p>
                            <p class="mt-1 text-sm text-gray-300">
                                Myanmar
                            </p>
                        </div>

                    </div>


                    <div class="flex items-start gap-3">

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-violet-500/20 bg-violet-500/10 text-violet-400">
                            <i class="fa-regular fa-clock"></i>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Availability</p>
                            <p class="mt-1 text-sm text-emerald-400">
                                Open to Opportunities
                            </p>
                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- Bottom Bar --}}
        <div class="flex flex-col items-center justify-between gap-5 border-t border-white/[0.07] py-7 sm:flex-row">

            <p class="text-center text-xs text-gray-500 sm:text-left">
                © {{ date('Y') }}
                <span class="font-semibold text-gray-300">MyPortfolio</span>.
                All rights reserved.
            </p>

            <div class="flex items-center gap-6 text-xs text-gray-500">

                <a href="{{ url('/#home') }}"
                   class="transition hover:text-violet-400">
                    Back to Home
                </a>

                <span class="h-1 w-1 rounded-full bg-gray-700"></span>

                <span>
                    Crafted with
                    <i class="fa-solid fa-heart mx-1 text-violet-500"></i>
                    & passion
                </span>

            </div>

            {{-- Back To Top --}}
            <button id="back-to-top"
                    type="button"
                    aria-label="Back to top"
                    class="group flex h-11 w-11 items-center justify-center rounded-xl border border-white/[0.08] bg-white/[0.03] text-gray-400 transition duration-300 hover:-translate-y-1 hover:border-violet-500/40 hover:bg-violet-500 hover:text-white">

                <i class="fa-solid fa-arrow-up transition-transform duration-300 group-hover:-translate-y-1"></i>

            </button>

        </div>

    </div>

</footer>


@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const backToTop = document.getElementById('back-to-top');

        if (backToTop) {
            backToTop.addEventListener('click', function () {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }
    });
</script>
@endpush
