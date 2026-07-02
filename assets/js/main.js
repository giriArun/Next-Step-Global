const ready = (fn) => document.readyState !== 'loading' ? fn() : document.addEventListener('DOMContentLoaded', fn);

ready(() => {
    if (window.AOS) {
        AOS.init({ duration: 750, once: true, offset: 80 });
    }

    if (window.Swiper) {
        new Swiper('.countrySwiper', {
            slidesPerView: 1,
            spaceBetween: 24,
            loop: true,
            pagination: { el: '.countrySwiper .swiper-pagination', clickable: true },
            breakpoints: { 576: { slidesPerView: 2 }, 992: { slidesPerView: 3 }, 1200: { slidesPerView: 4 } },
        });

        new Swiper('.testimonialSwiper', {
            slidesPerView: 1,
            loop: true,
            autoplay: { delay: 4200 },
        });
    }

    const searchPanel = document.querySelector('.search-panel');
    document.querySelector('.search-toggle')?.addEventListener('click', () => {
        searchPanel?.classList.add('is-open');
        searchPanel?.querySelector('input')?.focus();
    });
    document.querySelector('.search-close')?.addEventListener('click', () => searchPanel?.classList.remove('is-open'));

    const counters = document.querySelectorAll('.counter');
    const runCounter = (counter) => {
        const target = Number(counter.dataset.target || 0);
        let current = 0;
        const step = Math.max(1, Math.ceil(target / 60));
        const timer = setInterval(() => {
            current += step;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            counter.textContent = current;
        }, 22);
    };

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    runCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        counters.forEach((counter) => observer.observe(counter));
    } else {
        counters.forEach(runCounter);
    }

    const faqSearch = document.querySelector('#faqSearch');
    const filterButtons = document.querySelectorAll('[data-category]');
    const faqItems = document.querySelectorAll('.faq-item');
    let activeCategory = 'All';

    const filterFaqs = () => {
        const query = (faqSearch?.value || '').toLowerCase();
        faqItems.forEach((item) => {
            const matchesCategory = activeCategory === 'All' || item.dataset.category === activeCategory;
            const matchesQuery = item.dataset.question?.includes(query);
            item.style.display = matchesCategory && matchesQuery ? '' : 'none';
        });
    };

    faqSearch?.addEventListener('input', filterFaqs);
    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            activeCategory = button.dataset.category || 'All';
            filterButtons.forEach((btn) => btn.classList.remove('active'));
            button.classList.add('active');
            filterFaqs();
        });
    });
    filterButtons[0]?.classList.add('active');
});
