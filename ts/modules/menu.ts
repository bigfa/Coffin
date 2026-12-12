function projectMomentum(velocityPxPerSec: number, decelerationRate = 0.992): number {
    return ((velocityPxPerSec / 1000) * decelerationRate) / (1 - decelerationRate);
}

function rubberband(overshoot: number, dimension: number, constant = 0.25): number {
    return (overshoot * dimension * constant) / (dimension + constant * Math.abs(overshoot));
}

export class CoffinMenu {
    private header: HTMLElement | null;
    private drawer: HTMLElement | null;
    private scrim: HTMLElement | null;
    private toggleBtn: HTMLButtonElement | null;
    private searchBtn: HTMLButtonElement | null;
    private closeBtn: HTMLButtonElement | null;
    private lastTrigger: HTMLElement | null = null;
    private isOpen = false;
    private scrollTicking = false;

    constructor() {
        this.header = document.querySelector('.metabar');
        this.drawer = document.getElementById('cMobileDrawer');
        this.scrim = document.getElementById('cDrawerScrim');
        this.toggleBtn = document.querySelector('.cMenuToggle');
        this.searchBtn = document.querySelector('.cSearchToggle');
        this.closeBtn = document.querySelector('.cDrawer--close');

        this.bindHeaderScroll();
        this.bindDrawerEvents();
        this.initSubmenus();
        this.initSwipeToClose();
    }

    private bindHeaderScroll(): void {
        if (!this.header) return;

        const updateHeader = () => {
            this.scrollTicking = false;
            const y = window.scrollY || window.pageYOffset;
            this.header?.classList.toggle('is-scrolled', y > 8);
        };

        updateHeader();
        window.addEventListener(
            'scroll',
            () => {
                if (!this.scrollTicking) {
                    this.scrollTicking = true;
                    requestAnimationFrame(updateHeader);
                }
            },
            { passive: true }
        );
    }

    private bindDrawerEvents(): void {
        if (!this.drawer || !this.scrim) return;

        this.toggleBtn?.addEventListener('click', () => {
            if (this.isOpen) {
                this.close();
            } else {
                this.open(this.toggleBtn);
            }
        });

        this.searchBtn?.addEventListener('click', () => {
            this.open(this.searchBtn, true);
        });

        this.closeBtn?.addEventListener('click', () => {
            this.close();
        });

        this.scrim.addEventListener('click', () => {
            this.close();
        });

        document.addEventListener('keydown', (event: KeyboardEvent) => {
            if (event.key === 'Escape' && this.isOpen) {
                this.close();
            }
        });

        const desktopQuery = window.matchMedia('(min-width: 769px)');
        const onMediaChange = (e: MediaQueryListEvent | MediaQueryList) => {
            if (e.matches && this.isOpen) {
                this.close(false);
            }
        };
        if (desktopQuery.addEventListener) {
            desktopQuery.addEventListener('change', onMediaChange);
        }
    }

    private initSubmenus(): void {
        if (!this.drawer) return;

        const parents = this.drawer.querySelectorAll('.cDrawer--menu .menu-item-has-children');
        parents.forEach((item) => {
            const submenu = item.querySelector(':scope > .sub-menu') as HTMLElement | null;
            const link = item.querySelector(':scope > a') as HTMLAnchorElement | null;
            if (!submenu || !link) return;

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'cSubmenuToggle';
            btn.setAttribute('aria-expanded', 'false');
            btn.setAttribute('aria-label', link.textContent ? `${link.textContent.trim()} submenu` : 'Toggle submenu');
            btn.innerHTML =
                '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"></path></svg>';

            const toggleSubmenu = () => {
                const expanded = btn.getAttribute('aria-expanded') === 'true';
                btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
                btn.classList.toggle('is-expanded', !expanded);
                submenu.classList.toggle('is-open', !expanded);
            };

            btn.addEventListener('click', toggleSubmenu);

            const href = (link.getAttribute('href') || '').trim();
            if (href === '' || href === '#') {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    toggleSubmenu();
                });
            }

            // Auto-expand active ancestor submenu
            if (item.classList.contains('current-menu-ancestor') || item.classList.contains('current-menu-parent')) {
                btn.setAttribute('aria-expanded', 'true');
                btn.classList.add('is-expanded');
                submenu.classList.add('is-open');
            }

            link.insertAdjacentElement('afterend', btn);
        });
    }

    private initSwipeToClose(): void {
        if (!this.drawer || !this.scrim) return;
        const drawer = this.drawer;
        const scrim = this.scrim;

        let pointerId: number | null = null;
        let startX = 0;
        let startY = 0;
        let currentDx = 0;
        let dragging = false;
        let directionLocked: 'horizontal' | 'vertical' | null = null;
        let samples: Array<{ x: number; t: number }> = [];

        const resetStyles = () => {
            drawer.classList.remove('is-dragging');
            drawer.style.transform = '';
            scrim.style.transition = '';
            scrim.style.opacity = '';
        };

        drawer.addEventListener('pointerdown', (e: PointerEvent) => {
            if (!this.isOpen || e.pointerType === 'mouse') return;
            pointerId = e.pointerId;
            startX = e.clientX;
            startY = e.clientY;
            currentDx = 0;
            dragging = false;
            directionLocked = null;
            samples = [{ x: e.clientX, t: performance.now() }];
        });

        drawer.addEventListener('pointermove', (e: PointerEvent) => {
            if (pointerId !== e.pointerId || !this.isOpen) return;

            const dx = e.clientX - startX;
            const dy = e.clientY - startY;

            if (!directionLocked) {
                if (Math.abs(dx) < 10 && Math.abs(dy) < 10) return;
                directionLocked = Math.abs(dx) > Math.abs(dy) ? 'horizontal' : 'vertical';
                if (directionLocked === 'horizontal') {
                    dragging = true;
                    drawer.classList.add('is-dragging');
                    scrim.style.transition = 'none';
                    try {
                        drawer.setPointerCapture(e.pointerId);
                    } catch {
                        // ignore if pointer cannot be captured
                    }
                }
            }

            if (!dragging) return;

            const width = drawer.offsetWidth || 300;
            currentDx = dx >= 0 ? dx : rubberband(dx, width, 0.22);
            drawer.style.transform = `translate3d(${currentDx}px, 0, 0)`;

            const progress = Math.max(0, Math.min(1, 1 - Math.max(0, currentDx) / width));
            scrim.style.opacity = String(progress);

            const now = performance.now();
            samples.push({ x: e.clientX, t: now });
            if (samples.length > 5) {
                samples.shift();
            }
        });

        const onPointerEnd = (e: PointerEvent) => {
            if (pointerId !== e.pointerId) return;
            pointerId = null;

            if (!dragging) return;
            dragging = false;

            const width = drawer.offsetWidth || 300;
            let velocity = 0;
            if (samples.length >= 2) {
                const first = samples[0];
                const last = samples[samples.length - 1];
                const dt = (last.t - first.t) / 1000;
                if (dt > 0) {
                    velocity = (last.x - first.x) / dt;
                }
            }

            const projected = currentDx + projectMomentum(velocity, 0.99);
            resetStyles();

            if (projected > width * 0.35 || currentDx > width * 0.45) {
                this.close();
            }
        };

        drawer.addEventListener('pointerup', onPointerEnd);
        drawer.addEventListener('pointercancel', onPointerEnd);
    }

    public open(trigger: HTMLElement | null = null, focusSearch = false): void {
        if (!this.drawer || !this.scrim) return;

        this.lastTrigger = trigger;
        this.isOpen = true;
        this.drawer.classList.add('is-open');
        this.drawer.setAttribute('aria-hidden', 'false');
        this.scrim.classList.add('is-open');
        this.scrim.setAttribute('aria-hidden', 'false');
        this.toggleBtn?.setAttribute('aria-expanded', 'true');
        document.body.classList.add('is-drawer-open');

        requestAnimationFrame(() => {
            if (focusSearch) {
                const input = this.drawer?.querySelector('.cDrawer--search .search-field') as HTMLInputElement | null;
                input?.focus();
            } else {
                this.closeBtn?.focus();
            }
        });
    }

    public close(restoreFocus = true): void {
        if (!this.drawer || !this.scrim) return;

        this.isOpen = false;
        this.drawer.classList.remove('is-open');
        this.drawer.setAttribute('aria-hidden', 'true');
        this.scrim.classList.remove('is-open');
        this.scrim.setAttribute('aria-hidden', 'true');
        this.toggleBtn?.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('is-drawer-open');

        if (restoreFocus && this.lastTrigger) {
            this.lastTrigger.focus();
            this.lastTrigger = null;
        }
    }
}
