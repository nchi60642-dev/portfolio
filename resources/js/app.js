document.addEventListener('DOMContentLoaded', () => {

    const menuToggle = document.getElementById('menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');

    if (menuToggle && mobileMenu) {

        menuToggle.addEventListener('click', () => {

            const isOpen = !mobileMenu.classList.contains('hidden');

            mobileMenu.classList.toggle('hidden');

            menuToggle.setAttribute(
                'aria-expanded',
                String(!isOpen)
            );

            menuToggle.innerHTML = isOpen
                ? `<svg xmlns="http://www.w3.org/2000/svg"
                     width="24" height="24"
                     viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round">
                     <path d="M4 6h16M4 12h16M4 18h16"/>
                   </svg>`
                : `<svg xmlns="http://www.w3.org/2000/svg"
                     width="24" height="24"
                     viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round">
                     <path d="m18 6-12 12M6 6l12 12"/>
                   </svg>`;

        });

        mobileMenu.querySelectorAll('a').forEach(link => {

            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                menuToggle.setAttribute('aria-expanded', 'false');
            });

        });

    }

});

// Hero Typing Animation

document.addEventListener('DOMContentLoaded', () => {

    const typingElement = document.getElementById('typing-text');

    if (!typingElement) return;

    const words = [
        'Web Applications',
        'Creative Websites',
        'Digital Experiences',
        'Modern UI Designs',
        'Smart Solutions',
    ];

    let wordIndex = 0;
    let charIndex = 0;
    let deleting = false;

    function typeEffect() {

        const currentWord = words[wordIndex];

        if (!deleting) {

            typingElement.textContent =
                currentWord.substring(0, charIndex + 1);

            charIndex++;

            if (charIndex === currentWord.length) {
                deleting = true;
                setTimeout(typeEffect, 1600);
                return;
            }

        } else {

            typingElement.textContent =
                currentWord.substring(0, charIndex - 1);

            charIndex--;

            if (charIndex === 0) {
                deleting = false;
                wordIndex = (wordIndex + 1) % words.length;
            }

        }

        setTimeout(typeEffect, deleting ? 45 : 90);
    }

    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        typeEffect();
    }

});
