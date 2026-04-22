// Theme toggle functionality
const themes = {
    dark: {
        '--main-color': '#ff0000',
        '--secondary-color': '#b30000',
        '--text-color': '#ffffff',
        '--text-muted': '#cccccc',
        '--background-color': '#000000',
        '--box-shadow': '2px 2px 18px rgba(255, 0, 0, 0.15)',
        '--border-color': '#222222',
        '--card-shadow': '0 0 12px rgba(255, 0, 0, 0.35)',
        '--card-shadow-hover': '0 0 18px rgba(255, 0, 0, 0.45)'
    },
    light: {
        '--main-color': '#007bff',
        '--secondary-color': '#0056b3',
        '--text-color': '#000000',
        '--text-muted': '#666666',
        '--background-color': '#ffffff',
        '--box-shadow': '2px 2px 18px rgba(0, 0, 0, 0.1)',
        '--border-color': '#cccccc',
        '--card-shadow': '2px 2px 18px rgba(0, 0, 0, 0.1)',
        '--card-shadow-hover': '2px 2px 25px rgba(0, 0, 0, 0.15)'
    }
};

let currentTheme = 'dark';

function toggleTheme() {
    currentTheme = currentTheme === 'dark' ? 'light' : 'dark';
    const root = document.documentElement;
    const theme = themes[currentTheme];
    for (const [property, value] of Object.entries(theme)) {
        root.style.setProperty(property, value);
    }
    // Update icon
    const icon = document.getElementById('theme-icon');
    if (currentTheme === 'dark') {
        icon.className = 'bx bx-moon';
    } else {
        icon.className = 'bx bx-sun';
    }
    // Save to localStorage
    localStorage.setItem('theme', currentTheme);
}

// Load theme on page load
document.addEventListener('DOMContentLoaded', () => {
    const savedTheme = localStorage.getItem('theme') || 'dark';
    currentTheme = savedTheme;
    const root = document.documentElement;
    const theme = themes[currentTheme];
    for (const [property, value] of Object.entries(theme)) {
        root.style.setProperty(property, value);
    }

    setupDesignerBands();
});

function setupDesignerBands() {
    const strips = document.querySelectorAll('.designer-strip');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    strips.forEach((strip) => {
        const track = strip.querySelector('.designer-track');
        if (!track) {
            return;
        }

        if (track.dataset.marqueeReady === 'true') {
            return;
        }

        const pause = () => {
            strip.classList.add('is-paused');
        };

        const resume = () => {
            strip.classList.remove('is-paused');
        };

        if (prefersReducedMotion) {
            strip.style.overflowX = 'auto';
            strip.style.maskImage = 'none';
            strip.style.webkitMaskImage = 'none';
            return;
        }

        const cards = Array.from(track.children);
        cards.forEach((card) => {
            const clone = card.cloneNode(true);
            clone.setAttribute('aria-hidden', 'true');
            track.appendChild(clone);
        });

        track.dataset.marqueeReady = 'true';

        strip.addEventListener('mouseenter', pause);
        strip.addEventListener('mouseleave', resume);
        strip.addEventListener('focusin', pause);
        strip.addEventListener('focusout', resume);
        strip.addEventListener('touchstart', pause, { passive: true });
        strip.addEventListener('touchend', resume);
    });
}

