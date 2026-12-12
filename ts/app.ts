export interface ObvInit {
    is_single: boolean;
    post_id: number;
    restfulBase: string;
    nonce: string;
    darkmode: boolean;
    version: string;
    is_archive: boolean;
    archive_id: number;
    comment_success_text: string;
    now_text: string;
    copy_success_text: string;
    copy_fail_text: string;
    like_success_text: string;
    like_already_text: string;
    error_text: string;
    theme_dark_label: string;
    theme_light_label: string;
    theme_auto_label: string;
}

declare global {
    interface Window {
        obvInit?: ObvInit;
    }
}

const DEFAULT_OBV_INIT: ObvInit = {
    is_single: false,
    post_id: 0,
    restfulBase: '/wp-json/',
    nonce: '',
    darkmode: false,
    version: '2.3.0',
    is_archive: false,
    archive_id: 0,
    comment_success_text: 'Comment submitted successfully!',
    now_text: 'Just now',
    copy_success_text: 'Link copied to clipboard!',
    copy_fail_text: 'Failed to copy link.',
    like_success_text: 'Thanks for your like!',
    like_already_text: 'You have already liked this post.',
    error_text: 'Request failed, please try again.',
    theme_dark_label: 'Dark theme',
    theme_light_label: 'Light theme',
    theme_auto_label: 'System theme',
};

let activeNoticeTimer: number | null = null;

export class CoffinBase {
    is_single: boolean;
    post_id: number;
    is_archive: boolean;
    darkmode: boolean;
    VERSION: string;
    obvInit: ObvInit;

    constructor() {
        const init = Object.assign({}, DEFAULT_OBV_INIT, window.obvInit || {});
        this.is_single = Boolean(init.is_single);
        this.post_id = Number(init.post_id) || 0;
        this.is_archive = Boolean(init.is_archive);
        this.darkmode = Boolean(init.darkmode);
        this.VERSION = init.version;
        this.obvInit = init;
    }

    getCookie(name: string): string {
        if (!document.cookie) {
            return '';
        }
        const prefix = encodeURIComponent(name) + '=';
        const cookies = document.cookie.split(';');
        for (const raw of cookies) {
            const trimmed = raw.trim();
            if (trimmed.indexOf(prefix) === 0) {
                return decodeURIComponent(trimmed.substring(prefix.length));
            }
        }
        return '';
    }

    setCookie(name: string, value: string, days: number): void {
        const date = new Date();
        date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
        const expires = 'expires=' + date.toUTCString();
        const secure = window.location.protocol === 'https:' ? ';Secure' : '';
        document.cookie = `${encodeURIComponent(name)}=${encodeURIComponent(value)};${expires};path=/;SameSite=Lax${secure}`;
    }

    showNotice(message: string, type: 'success' | 'error' = 'success'): void {
        if (activeNoticeTimer !== null) {
            window.clearTimeout(activeNoticeTimer);
            activeNoticeTimer = null;
        }

        document.querySelectorAll('.notice--wrapper').forEach((el) => el.remove());

        const notice = document.createElement('div');
        notice.className = `notice--wrapper${type === 'error' ? ' is-error' : ''}`;
        notice.setAttribute('role', 'status');
        notice.setAttribute('aria-live', 'polite');
        notice.textContent = message;

        document.body.appendChild(notice);

        requestAnimationFrame(() => {
            notice.classList.add('is-active');
        });

        activeNoticeTimer = window.setTimeout(() => {
            notice.classList.remove('is-active');
            window.setTimeout(() => {
                notice.remove();
            }, 280);
            activeNoticeTimer = null;
        }, 3000);
    }
}
