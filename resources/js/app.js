import './bootstrap';

const safariNav = document.querySelector('.safari-nav');

if (safariNav) {
    const innerPageHeader = document.body.classList.contains('inner-page');
    const updateSafariNav = () => safariNav.classList.toggle('is-scrolled', innerPageHeader || window.scrollY > 70);
    updateSafariNav();
    window.addEventListener('scroll', updateSafariNav, { passive: true });

    const triggers = [...safariNav.querySelectorAll('[data-mega-toggle]')];
    const menus = [...safariNav.querySelectorAll('.mega-menu')];
    const mobileNavToggle = safariNav.querySelector('[data-mobile-nav-toggle]');
    const closeMenus = () => {
        menus.forEach((menu) => { menu.hidden = true; });
        triggers.forEach((trigger) => trigger.setAttribute('aria-expanded', 'false'));
        safariNav.classList.remove('has-mega-open');
    };
    const openMenu = (id) => {
        closeMenus();
        const menu = safariNav.querySelector(`#${CSS.escape(id)}`);
        const trigger = triggers.find((item) => item.dataset.megaToggle === id);
        if (!menu || !trigger) return;
        menu.hidden = false;
        trigger.setAttribute('aria-expanded', 'true');
        safariNav.classList.add('has-mega-open');
    };

    mobileNavToggle?.addEventListener('click', () => {
        const isOpen = safariNav.classList.toggle('mobile-nav-open');
        mobileNavToggle.setAttribute('aria-expanded', String(isOpen));
        if (!isOpen) closeMenus();
    });

    triggers.forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const expanded = trigger.getAttribute('aria-expanded') === 'true';
            if (expanded && !window.matchMedia('(hover: hover) and (pointer: fine)').matches) closeMenus();
            else openMenu(trigger.dataset.megaToggle);
        });
        trigger.addEventListener('mouseenter', () => {
            if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) openMenu(trigger.dataset.megaToggle);
        });
    });
    safariNav.querySelectorAll('.mega-close').forEach((button) => button.addEventListener('click', closeMenus));
    safariNav.addEventListener('mouseleave', () => {
        if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) closeMenus();
    });
    document.addEventListener('pointerdown', (event) => {
        if (!safariNav.contains(event.target)) {
            closeMenus();
            safariNav.classList.remove('mobile-nav-open');
            mobileNavToggle?.setAttribute('aria-expanded', 'false');
        }
    });
    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        if (safariNav.classList.contains('mobile-nav-open')) {
            safariNav.classList.remove('mobile-nav-open');
            mobileNavToggle?.setAttribute('aria-expanded', 'false');
        }
        if (!safariNav.classList.contains('has-mega-open')) return;
        const activeTrigger = triggers.find((trigger) => trigger.getAttribute('aria-expanded') === 'true');
        closeMenus();
        activeTrigger?.focus();
    });
}

const safariHero = document.querySelector('.safari-hero');

if (safariHero) {
    const slides = [...safariHero.querySelectorAll('.hero-slide')];
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let activeIndex = 0;
    let timer;

    const prepareTitle = (slide) => {
        const title = slide.querySelector('h1');
        const nodes = [...title.childNodes];
        const accessibleTitle = nodes.map((node) => node.nodeName === 'BR' ? '\n' : node.textContent).join('').trim();
        const content = document.createDocumentFragment();
        let wordIndex = 0;

        nodes.forEach((node) => {
            if (node.nodeName === 'BR') {
                content.append(document.createElement('br'));
                return;
            }

            node.textContent.split(/(\s+)/).filter(Boolean).forEach((part) => {
                if (/^\s+$/.test(part)) {
                    content.append(document.createTextNode(part));
                    return;
                }

                const word = document.createElement('span');
                word.className = 'hero-title-word';
                word.style.setProperty('--word-index', wordIndex++);
                word.textContent = part;
                content.append(word);
            });
        });

        title.setAttribute('aria-label', accessibleTitle);
        title.replaceChildren(content);
    };

    slides.forEach(prepareTitle);

    const showSlide = (index) => {
        activeIndex = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => {
            const active = i === activeIndex;
            slide.classList.toggle('is-active', active);
            slide.classList.remove('is-zooming');
            slide.setAttribute('aria-hidden', String(!active));
        });
        requestAnimationFrame(() => slides[activeIndex].classList.add('is-zooming'));
    };

    showSlide(0);

    const stopTimer = () => window.clearInterval(timer);
    const startTimer = () => {
        stopTimer();
        if (!reducedMotion) timer = window.setInterval(() => showSlide(activeIndex + 1), 7000);
    };

    safariHero.addEventListener('mouseenter', stopTimer);
    safariHero.addEventListener('mouseleave', startTimer);
    safariHero.addEventListener('focusin', stopTimer);
    safariHero.addEventListener('focusout', (event) => {
        if (!safariHero.contains(event.relatedTarget)) startTimer();
    });
    startTimer();
}

const journeySlider = document.querySelector('[data-journey-slider]');

if (journeySlider) {
    const track = journeySlider.querySelector('.journey-slider-track');
    const originalSlides = [...track.children];
    const cloneCount = Math.min(3, originalSlides.length);
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let index = 0;
    let timer;

    originalSlides.slice(0, cloneCount).forEach((slide) => {
        const clone = slide.cloneNode(true);
        clone.setAttribute('aria-hidden', 'true');
        clone.setAttribute('role', 'presentation');
        clone.inert = true;
        track.append(clone);
    });

    const distance = () => {
        const firstSlide = track.firstElementChild;
        const gap = parseFloat(getComputedStyle(track).gap) || 0;
        return firstSlide.getBoundingClientRect().width + gap;
    };

    const advance = () => {
        index += 1;
        track.style.transform = `translateX(-${index * distance()}px)`;
    };

    track.addEventListener('transitionend', (event) => {
        if (event.target !== track || event.propertyName !== 'transform' || index < originalSlides.length) return;
        track.classList.add('is-resetting');
        index = 0;
        track.style.transform = 'translateX(0)';
        track.getBoundingClientRect();
        track.classList.remove('is-resetting');
    });

    const stopTimer = () => window.clearInterval(timer);
    const startTimer = () => {
        stopTimer();
        if (!reducedMotion && originalSlides.length > 1) timer = window.setInterval(advance, 4800);
    };

    journeySlider.addEventListener('mouseenter', stopTimer);
    journeySlider.addEventListener('mouseleave', startTimer);
    journeySlider.addEventListener('focusin', stopTimer);
    journeySlider.addEventListener('focusout', (event) => {
        if (!journeySlider.contains(event.relatedTarget)) startTimer();
    });
    window.addEventListener('resize', () => {
        track.classList.add('is-resetting');
        index = 0;
        track.style.transform = 'translateX(0)';
        track.getBoundingClientRect();
        track.classList.remove('is-resetting');
    });
    startTimer();
}

const testimonialSlider = document.querySelector('[data-testimonial-slider]');

if (testimonialSlider) {
    const track = testimonialSlider.querySelector('.testimonial-track');
    const slides = [...track.children];
    const dots = [...testimonialSlider.querySelectorAll('[data-testimonial-dot]')];
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let index = 0;
    let timer;

    const showSlide = (nextIndex) => {
        index = (nextIndex + slides.length) % slides.length;
        track.style.transform = `translateX(-${index * 100}%)`;
        slides.forEach((slide, slideIndex) => slide.setAttribute('aria-hidden', String(slideIndex !== index)));
        dots.forEach((dot, dotIndex) => dot.setAttribute('aria-current', String(dotIndex === index)));
    };

    const stopTimer = () => window.clearInterval(timer);
    const startTimer = () => {
        stopTimer();
        if (!reducedMotion && slides.length > 1) timer = window.setInterval(() => showSlide(index + 1), 7000);
    };
    const changeSlide = (nextIndex) => {
        showSlide(nextIndex);
        startTimer();
    };

    testimonialSlider.querySelector('[data-testimonial-prev]')?.addEventListener('click', () => changeSlide(index - 1));
    testimonialSlider.querySelector('[data-testimonial-next]')?.addEventListener('click', () => changeSlide(index + 1));
    dots.forEach((dot) => dot.addEventListener('click', () => changeSlide(Number(dot.dataset.testimonialDot))));
    testimonialSlider.addEventListener('mouseenter', stopTimer);
    testimonialSlider.addEventListener('mouseleave', startTimer);
    testimonialSlider.addEventListener('focusin', stopTimer);
    testimonialSlider.addEventListener('focusout', (event) => {
        if (!testimonialSlider.contains(event.relatedTarget)) startTimer();
    });
    startTimer();
}
