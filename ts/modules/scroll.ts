export class CoffinScroll {
    private ticking = false;

    constructor() {
        const backToTop = document.querySelector('.backToTop') as HTMLElement | null;
        if (!backToTop) return;

        const updateVisibility = () => {
            this.ticking = false;
            const offset = window.scrollY || window.pageYOffset;
            backToTop.classList.toggle('is-active', offset > 240);
        };

        updateVisibility();

        window.addEventListener(
            'scroll',
            () => {
                if (!this.ticking) {
                    this.ticking = true;
                    requestAnimationFrame(updateVisibility);
                }
            },
            { passive: true }
        );

        backToTop.addEventListener('click', () => {
            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            window.scrollTo({ top: 0, behavior: prefersReduced ? 'auto' : 'smooth' });
        });
    }
}
