
<section id="home" class="lux-hero relative isolate min-h-screen overflow-hidden bg-[#080811] text-white">

    {{-- BACKGROUND EFFECTS --}}
    <div class="lux-grid"></div>
    <div class="lux-glow lux-glow-one"></div>
    <div class="lux-glow lux-glow-two"></div>

    <div class="absolute right-[10%] top-32 text-5xl text-violet-500/20 animate-pulse">
        ✳
    </div>

    <div class="absolute bottom-32 left-[8%] text-3xl text-indigo-400/20">
        ✦
    </div>

    {{-- MAIN CONTENT --}}
    <div class="relative z-10 mx-auto grid min-h-[calc(100vh-80px)] max-w-7xl items-center gap-14 px-6 pt-34 py-14 lg:grid-cols-[1.05fr_0.95fr] lg:px-8">

        {{-- LEFT CONTENT --}}
        <div class="lux-content">

            {{-- STATUS --}}
            <div class="mb-9 inline-flex items-center gap-3 rounded-full border border-emerald-400/20 bg-emerald-400/[0.06] px-5 py-2.5 backdrop-blur-xl">

                <span class="relative flex h-2.5 w-2.5">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60"></span>
                    <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                </span>

                <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-emerald-300">
                    Available for opportunities
                </span>

                <span class="text-emerald-400">✦</span>

            </div>

            {{-- INTRO --}}
            <div class="mb-5 flex items-center gap-4">

                <span class="h-px w-10 bg-violet-500"></span>

                <span class="text-xs font-bold uppercase tracking-[0.35em] text-violet-300">
                    Hello, I'm
                </span>

            </div>

            {{-- HEADING --}}
            <h1 class="text-4xl font-black leading-[0.95] tracking-[-0.065em] sm:text-4xl lg:text-[50px]">

                <span class="block text-white">
                    Nay Chi Phway
                </span>

                <span class="lux-gradient mt-4 block pb-3">
                    Creative
                </span>

                <span class="block text-white">
                    Developer<span class="text-violet-500">.</span>
                </span>

            </h1>

            {{-- TYPING --}}
            <div class="mt-9 flex min-h-9 items-center gap-2 text-lg font-semibold text-gray-400 sm:text-xl">

                <span>I create</span>

                <span id="lux-typing" class="text-violet-300">
                    Digital Experiences
                </span>

                <span class="lux-cursor text-violet-400">|</span>

            </div>

            {{-- DESCRIPTION --}}
            <p class="mt-7 max-w-xl text-base leading-8 text-gray-400 sm:text-lg">
                Turning ambitious ideas into exceptional digital
                experiences. I build modern web applications,
                beautiful interfaces and intelligent solutions
                that leave a lasting impression.
            </p>

            {{-- ACTION BUTTONS --}}
            <div class="mt-10 flex flex-wrap gap-4">

                <a href="{{ route('contact') }}"
                   class="lux-primary-btn group inline-flex items-center gap-4 rounded-xl px-7 py-4 font-bold text-white">

                    Let's Talk

                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/15 transition group-hover:translate-x-1">

                        <svg class="h-4 w-4"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">
                            <path d="M5 12h14m-7-7 7 7-7 7"/>
                        </svg>

                    </span>

                </a>

                <a href="{{ asset('files/cv.pdf') }}"
                   download
                   class="lux-secondary-btn inline-flex items-center gap-3 rounded-xl px-7 py-4 font-bold text-white">

                    <svg class="h-5 w-5"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <path d="m7 10 5 5 5-5M12 15V3"/>
                    </svg>

                    Download CV

                </a>

            </div>

            {{-- SOCIAL LINKS --}}
            <div class="mt-14 flex flex-wrap items-center gap-5">

                <span class="text-[10px] font-bold tracking-[0.25em] text-gray-500">
                    CONNECT WITH ME
                </span>

                <span class="h-px w-8 bg-white/10"></span>

                <a href="https://github.com"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="GitHub"
                   class="lux-social">

                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 .9a11.1 11.1 0 0 0-3.51 21.63c.55.1.76-.24.76-.53v-2.08c-3.1.67-3.76-1.31-3.76-1.31-.5-1.29-1.23-1.63-1.23-1.63-1.01-.69.08-.68.08-.68 1.12.08 1.71 1.15 1.71 1.15.99 1.7 2.6 1.21 3.23.93.1-.72.39-1.21.71-1.49-2.48-.28-5.09-1.24-5.09-5.51 0-1.22.44-2.22 1.15-3-.12-.28-.5-1.42.11-2.96 0 0 .94-.3 3.05 1.15a10.6 10.6 0 0 1 5.55 0c2.11-1.45 3.05-1.15 3.05-1.15.61 1.54.23 2.68.11 2.96.72.78 1.15 1.78 1.15 3 0 4.28-2.61 5.22-5.1 5.5.4.35.75 1.02.75 2.06V22c0 .29.2.63.76.52A11.1 11.1 0 0 0 12 .9Z"/>
                    </svg>

                </a>

                <a href="https://linkedin.com"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="LinkedIn"
                   class="lux-social">

                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M20.45 2H3.55A1.55 1.55 0 0 0 2 3.55v16.9A1.55 1.55 0 0 0 3.55 22h16.9A1.55 1.55 0 0 0 22 20.45V3.55A1.55 1.55 0 0 0 20.45 2ZM8 18.5H4.5V9H8ZM6.25 7.7a2.03 2.03 0 1 1 0-4.06 2.03 2.03 0 0 1 0 4.06ZM19.5 18.5H16v-4.62c0-1.1-.02-2.51-1.53-2.51-1.53 0-1.77 1.2-1.77 2.43v4.7h-3.5V9h3.36v1.3h.05c.47-.9 1.62-1.85 3.33-1.85 3.56 0 3.56 2.34 3.56 5.38Z"/>
                    </svg>

                </a>

                <a href="https://facebook.com"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="Facebook"
                   class="lux-social">

                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M13.5 21v-8.2h2.75l.41-3.2H13.5V7.56c0-.93.26-1.56 1.59-1.56h1.7V3.14C16.49 3.05 15.44 3 14.21 3c-2.58 0-4.34 1.57-4.34 4.45V9.6H7v3.2h2.87V21Z"/>
                    </svg>

                </a>

            </div>

        </div>

        {{-- RIGHT VISUAL --}}
        <div class="lux-visual relative mx-auto w-full max-w-[520px]">

            {{-- Outer Glow --}}
            <div class="lux-image-glow"></div>

            {{-- Decorative Rings --}}
            <div class="lux-ring lux-ring-one"></div>
            <div class="lux-ring lux-ring-two"></div>

            {{-- Main Portrait --}}
            <div class="lux-portrait relative z-10 mx-auto aspect-[4/5] w-[80%] max-w-[380px] overflow-hidden rounded-[190px_190px_35px_35px] border border-violet-300/20 bg-gradient-to-br from-violet-900 to-indigo-950 shadow-[0_30px_100px_rgba(124,58,237,0.2)]">

                <div class="absolute inset-0 z-10 bg-gradient-to-t from-[#080811]/50 via-transparent to-violet-500/10"></div>

                <img src="{{ asset('images/profile.png') }}"
                     alt="Your Name - Creative Developer"
                     class="h-full w-full object-cover object-center">

            </div>

            {{-- FLOATING CODE CARD --}}
            <div class="lux-float-one absolute -left-2 top-[20%] z-20 rounded-2xl border border-white/10 bg-[#171624]/90 p-4 shadow-2xl shadow-violet-950/40 backdrop-blur-2xl sm:-left-10">

                <div class="flex items-center gap-3">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-500/15 text-xl font-black text-violet-300">
                        &lt;/&gt;
                    </div>

                    <div>
                        <p class="text-sm font-extrabold text-white">Clean Code</p>
                        <p class="text-xs text-gray-500">Built with passion</p>
                    </div>

                </div>

            </div>

            {{-- FLOATING DESIGN CARD --}}
            <div class="lux-float-two absolute -right-2 top-[50%] z-20 rounded-2xl border border-white/10 bg-[#171624]/90 p-4 shadow-2xl shadow-violet-950/40 backdrop-blur-2xl sm:-right-10">

                <div class="flex items-center gap-3">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-500/15 text-2xl text-blue-300">
                        ✦
                    </div>

                    <div>
                        <p class="text-sm font-extrabold text-white">Creative UI</p>
                        <p class="text-xs text-gray-500">Pixel perfect design</p>
                    </div>

                </div>

            </div>

            {{-- TOP CORNER LABEL --}}
            <div class="absolute right-5 top-0 z-20 rounded-full border border-violet-400/20 bg-violet-500/10 px-4 py-2 backdrop-blur-xl">

                <span class="text-[10px] font-bold tracking-[0.2em] text-violet-300">
                    ✦ DIGITAL CREATOR
                </span>

            </div>

            {{-- BOTTOM TECHNOLOGY CARD --}}
            <div class="absolute -bottom-6 left-1/2 z-20 flex -translate-x-1/2 items-center gap-2 whitespace-nowrap rounded-2xl border border-white/10 bg-[#171624]/95 px-5 py-4 shadow-2xl backdrop-blur-2xl">

                <span class="rounded-lg bg-orange-500/15 px-3 py-2 text-xs font-bold text-orange-300">
                    HTML
                </span>

                <span class="rounded-lg bg-blue-500/15 px-3 py-2 text-xs font-bold text-blue-300">
                    CSS
                </span>

                <span class="rounded-lg bg-violet-500/15 px-3 py-2 text-xs font-bold text-violet-300">
                    PHP
                </span>

                <span class="rounded-lg bg-yellow-500/15 px-3 py-2 text-xs font-bold text-yellow-300">
                    JS
                </span>

            </div>

            {{-- DECORATIVE ORBIT DOTS --}}
            <span class="absolute left-[8%] top-[10%] z-20 h-3 w-3 rounded-full bg-violet-400 shadow-[0_0_20px_#A78BFA]"></span>

            <span class="absolute bottom-[18%] right-[5%] z-20 h-2 w-2 rounded-full bg-blue-400 shadow-[0_0_20px_#60A5FA]"></span>

        </div>

    </div>

    {{-- BOTTOM SCROLL --}}
    <div class="relative z-10 flex justify-center pb-10">

        <a href="#about" class="group flex flex-col items-center gap-3">

            <span class="text-[10px] font-bold tracking-[0.3em] text-gray-600 transition group-hover:text-violet-400">
                SCROLL TO EXPLORE
            </span>

            <div class="flex h-10 w-6 justify-center rounded-full border border-white/20 p-1">

                <span class="h-2 w-1 rounded-full bg-violet-400 animate-bounce"></span>

            </div>

        </a>

    </div>

</section>


{{-- PREMIUM HERO CSS --}}
@push('styles')
<style>

    .lux-hero {
        background:
            radial-gradient(ellipse at 50% 0%, rgba(89, 57, 180, .13), transparent 45%),
            #080811;
    }

    .lux-grid {
        position: absolute;
        inset: 0;
        z-index: -1;
        pointer-events: none;
        opacity: .14;
        background-image:
            linear-gradient(rgba(255,255,255,.05) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,.05) 1px, transparent 1px);
        background-size: 65px 65px;
        mask-image: linear-gradient(to bottom, black, transparent 90%);
    }

    .lux-glow {
        position: absolute;
        width: 450px;
        height: 450px;
        border-radius: 50%;
        filter: blur(120px);
        pointer-events: none;
        animation: luxGlow 12s ease-in-out infinite alternate;
    }

    .lux-glow-one {
        top: 5%;
        left: -180px;
        background: rgba(124, 58, 237, .18);
    }

    .lux-glow-two {
        right: -200px;
        bottom: 0;
        background: rgba(79, 70, 229, .17);
        animation-delay: -6s;
    }

    @keyframes luxGlow {
        from { transform: translate(0,0) scale(1); }
        to { transform: translate(80px,60px) scale(1.2); }
    }

    .lux-gradient {
        background: linear-gradient(
            100deg,
            #A78BFA 0%,
            #818CF8 35%,
            #C084FC 65%,
            #8B5CF6 100%
        );
        background-size: 200% auto;
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: gradientFlow 6s ease infinite;
    }

    @keyframes gradientFlow {
        0%, 100% { background-position: 0% center; }
        50% { background-position: 100% center; }
    }

    .lux-content {
        animation: luxEnter 1s cubic-bezier(.2,.8,.2,1) both;
    }

    .lux-visual {
        animation: luxVisualEnter 1.2s cubic-bezier(.2,.8,.2,1) both;
    }

    @keyframes luxEnter {
        from {
            opacity: 0;
            transform: translateY(35px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes luxVisualEnter {
        from {
            opacity: 0;
            transform: translateX(35px) scale(.94);
        }
        to {
            opacity: 1;
            transform: translateX(0) scale(1);
        }
    }

    .lux-image-glow {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 80%;
        aspect-ratio: 1;
        transform: translate(-50%,-50%);
        border-radius: 50%;
        background: rgba(124,58,237,.3);
        filter: blur(100px);
    }

    .lux-ring {
        position: absolute;
        top: 50%;
        left: 50%;
        border: 1px solid rgba(167,139,250,.2);
        border-radius: 50%;
        transform: translate(-50%,-50%);
        pointer-events: none;
    }

    .lux-ring-one {
        width: 110%;
        aspect-ratio: 1;
        animation: luxRotate 40s linear infinite;
    }

    .lux-ring-two {
        width: 125%;
        aspect-ratio: 1;
        border-style: dashed;
        border-color: rgba(129,140,248,.13);
        animation: luxRotate 65s linear infinite reverse;
    }

    @keyframes luxRotate {
        to { transform: translate(-50%,-50%) rotate(360deg); }
    }

    .lux-float-one {
        animation: luxFloatOne 5s ease-in-out infinite;
    }

    .lux-float-two {
        animation: luxFloatTwo 6s ease-in-out infinite;
    }

    @keyframes luxFloatOne {
        0%,100% { transform: translateY(0); }
        50% { transform: translateY(-15px); }
    }

    @keyframes luxFloatTwo {
        0%,100% { transform: translateY(0); }
        50% { transform: translateY(15px); }
    }

    .lux-primary-btn {
        background: linear-gradient(110deg,#7C3AED,#6366F1,#8B5CF6);
        background-size: 200% auto;
        box-shadow: 0 10px 35px rgba(124,58,237,.25);
        transition: all .35s ease;
    }

    .lux-primary-btn:hover {
        background-position: right center;
        transform: translateY(-4px);
        box-shadow: 0 15px 45px rgba(124,58,237,.4);
    }

    .lux-secondary-btn {
        border: 1px solid rgba(255,255,255,.13);
        background: rgba(255,255,255,.035);
        transition: all .3s ease;
    }

    .lux-secondary-btn:hover {
        border-color: rgba(167,139,250,.6);
        background: rgba(124,58,237,.1);
        transform: translateY(-4px);
    }

    .lux-social {
        display: flex;
        height: 43px;
        width: 43px;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 14px;
        background: rgba(255,255,255,.035);
        color: #9CA3AF;
        transition: all .3s ease;
    }

    .lux-social svg {
        height: 19px;
        width: 19px;
    }

    .lux-social:hover {
        transform: translateY(-5px);
        border-color: #8B5CF6;
        background: #7C3AED;
        color: white;
        box-shadow: 0 8px 25px rgba(124,58,237,.35);
    }

    .lux-cursor {
        animation: luxBlink .8s step-end infinite;
    }

    @keyframes luxBlink {
        50% { opacity: 0; }
    }

    @media (max-width: 1023px) {
        .lux-visual {
            margin-top: 40px;
        }

        .lux-ring-one {
            width: 100%;
        }

        .lux-ring-two {
            width: 115%;
        }
    }

    @media (max-width: 640px) {
        .lux-hero {
            overflow: hidden;
        }

        .lux-visual {
            margin-top: 20px;
        }

        .lux-portrait {
            width: 75%;
        }

        .lux-ring-one {
            width: 95%;
        }

        .lux-ring-two {
            width: 110%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .lux-glow,
        .lux-gradient,
        .lux-content,
        .lux-visual,
        .lux-ring,
        .lux-float-one,
        .lux-float-two,
        .lux-cursor,
        .animate-ping,
        .animate-pulse,
        .animate-bounce {
            animation: none !important;
        }
    }

</style>
@endpush


{{-- TYPING ANIMATION --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const element = document.getElementById('lux-typing');

    if (!element) return;

    const words = [
        'Digital Experiences',
        'Web Applications',
        'Creative Solutions',
        'Modern Interfaces',
        'Smart Products'
    ];

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        element.textContent = words[0];
        return;
    }

    let wordIndex = 0;
    let charIndex = words[0].length;
    let deleting = true;

    function animateTyping() {

        const currentWord = words[wordIndex];

        if (deleting) {

            charIndex--;

            element.textContent = currentWord.substring(0, charIndex);

            if (charIndex <= 0) {
                deleting = false;
                wordIndex = (wordIndex + 1) % words.length;
                setTimeout(animateTyping, 400);
                return;
            }

            setTimeout(animateTyping, 45);

        } else {

            const nextWord = words[wordIndex];

            charIndex++;

            element.textContent = nextWord.substring(0, charIndex);

            if (charIndex >= nextWord.length) {
                deleting = true;
                setTimeout(animateTyping, 1800);
                return;
            }

            setTimeout(animateTyping, 85);

        }

    }

    setTimeout(animateTyping, 1800);

});
</script>
@endpush
