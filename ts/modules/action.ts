import { CoffinBase } from '../app';

type ThemeMode = 'dark' | 'light' | 'auto';

export class CoffinAction extends CoffinBase {
    private likeBtn: HTMLButtonElement | null;
    private likePending = false;
    private selector = '.like-btn';

    constructor() {
        super();
        this.likeBtn = document.querySelector(this.selector);

        if (this.likeBtn) {
            this.likeBtn.addEventListener('click', () => {
                this.handleLike();
            });
            if (this.getCookie('like_' + this.post_id)) {
                this.likeBtn.classList.add('is-active');
                this.likeBtn.setAttribute('aria-pressed', 'true');
            }
        }

        if (this.darkmode) {
            this.initThemeSwitcher();
        }

        this.initCopyLink();

        if (this.is_single && this.post_id > 0) {
            this.trackPostView();
        }

        if (this.is_archive && this.obvInit.archive_id > 0) {
            this.trackArchiveView();
        }
    }

    private getStoredTheme(): ThemeMode {
        try {
            const saved = localStorage.getItem('theme');
            if (saved === 'dark' || saved === 'light' || saved === 'auto') {
                return saved;
            }
        } catch {
            // ignore storage restrictions
        }
        return 'auto';
    }

    private applyTheme(mode: ThemeMode): void {
        try {
            localStorage.setItem('theme', mode);
        } catch {
            // ignore storage restrictions
        }

        document.body.classList.remove('dark', 'auto');
        if (mode === 'dark') {
            document.body.classList.add('dark');
        } else if (mode === 'auto') {
            document.body.classList.add('auto');
        }

        this.syncThemeButtons(mode);
    }

    private syncThemeButtons(mode: ThemeMode): void {
        document.querySelectorAll<HTMLElement>('.cThemeSwitcher [data-action-value]').forEach((btn) => {
            const active = btn.dataset.actionValue === mode;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
    }

    private initThemeSwitcher(): void {
        const theme = this.getStoredTheme();

        const floatingHtml = `<div class="cThemeSwitcher cThemeSwitcher--floating" role="group" aria-label="Theme mode">
            <button type="button" data-action-value="dark" aria-label="${this.escapeAttr(this.obvInit.theme_dark_label)}" title="${this.escapeAttr(this.obvInit.theme_dark_label)}">
                <svg fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24" width="16" aria-hidden="true">
                    <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"></path>
                </svg>
            </button>
            <button type="button" data-action-value="light" aria-label="${this.escapeAttr(this.obvInit.theme_light_label)}" title="${this.escapeAttr(this.obvInit.theme_light_label)}">
                <svg fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24" width="16" aria-hidden="true">
                    <circle cx="12" cy="12" r="5"></circle>
                    <path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"></path>
                </svg>
            </button>
            <button type="button" data-action-value="auto" aria-label="${this.escapeAttr(this.obvInit.theme_auto_label)}" title="${this.escapeAttr(this.obvInit.theme_auto_label)}">
                <svg fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24" width="16" aria-hidden="true">
                    <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                    <path d="M8 21h8M12 17v4"></path>
                </svg>
            </button>
        </div>`;

        document.body.insertAdjacentHTML('beforeend', floatingHtml);
        this.syncThemeButtons(theme);

        document.querySelectorAll<HTMLElement>('.cThemeSwitcher [data-action-value]').forEach((item) => {
            item.addEventListener('click', () => {
                const value = item.dataset.actionValue as ThemeMode | undefined;
                if (!value || item.classList.contains('is-active')) return;
                this.applyTheme(value);
            });
        });
    }

    private initCopyLink(): void {
        const shareBtn = document.querySelector('.cArticle--share');
        if (!shareBtn) return;

        shareBtn.addEventListener('click', () => {
            const url = window.location.href;
            if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
                navigator.clipboard
                    .writeText(url)
                    .then(() => {
                        this.showNotice(this.obvInit.copy_success_text, 'success');
                    })
                    .catch(() => {
                        this.fallbackCopy(url);
                    });
            } else {
                this.fallbackCopy(url);
            }
        });
    }

    private fallbackCopy(text: string): void {
        try {
            const textarea = document.createElement('textarea');
            textarea.value = text;
            textarea.setAttribute('readonly', '');
            textarea.style.position = 'fixed';
            textarea.style.opacity = '0';
            document.body.appendChild(textarea);
            textarea.select();
            const ok = document.execCommand('copy');
            textarea.remove();
            if (ok) {
                this.showNotice(this.obvInit.copy_success_text, 'success');
            } else {
                this.showNotice(this.obvInit.copy_fail_text, 'error');
            }
        } catch {
            this.showNotice(this.obvInit.copy_fail_text, 'error');
        }
    }

    private trackPostView(): void {
        const url = this.obvInit.restfulBase + 'coffin/v1/view';
        fetch(url, {
            method: 'POST',
            body: JSON.stringify({ id: this.post_id }),
            headers: {
                'X-WP-Nonce': this.obvInit.nonce,
                'Content-Type': 'application/json',
            },
        }).catch(() => {
            // Silently ignore analytics failure
        });
    }

    private trackArchiveView(): void {
        if (!document.querySelector('.cTerm--header')) return;
        const id = this.obvInit.archive_id;
        fetch(`${this.obvInit.restfulBase}coffin/v1/archive/${id}`, {
            method: 'POST',
            headers: {
                'X-WP-Nonce': this.obvInit.nonce,
                'Content-Type': 'application/json',
            },
        }).catch(() => {
            // Silently ignore analytics failure
        });
    }

    private handleLike(): void {
        if (!this.likeBtn || this.likePending) return;

        if (this.getCookie('like_' + this.post_id)) {
            this.showNotice(this.obvInit.like_already_text, 'success');
            return;
        }

        this.likePending = true;
        const url = this.obvInit.restfulBase + 'coffin/v1/like';

        fetch(url, {
            method: 'POST',
            body: JSON.stringify({ id: this.post_id }),
            headers: {
                'X-WP-Nonce': this.obvInit.nonce,
                'Content-Type': 'application/json',
            },
        })
            .then((response) => {
                if (!response.ok) {
                    throw new Error('Request failed');
                }
                return response.json();
            })
            .then((data) => {
                this.likePending = false;
                if (data && data.code === 200) {
                    this.likeBtn?.classList.add('is-active');
                    this.likeBtn?.setAttribute('aria-pressed', 'true');
                    this.setCookie('like_' + this.post_id, '1', 1);
                    this.showNotice(this.obvInit.like_success_text, 'success');
                } else {
                    this.showNotice((data && data.message) || this.obvInit.error_text, 'error');
                }
            })
            .catch(() => {
                this.likePending = false;
                this.showNotice(this.obvInit.error_text, 'error');
            });
    }

    private escapeAttr(value: string): string {
        return value
            .replace(/&/g, '&amp;')
            .replace(/"/g, '&quot;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }
}
