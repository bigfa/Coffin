interface AdminObvInit {
    nonce: string;
    ajaxurl: string;
    success_message: string;
    error_message: string;
    upload_title: string;
    upload_button?: string;
}

declare const obvInit: AdminObvInit;
declare const wp: {
    media: (options: Record<string, unknown>) => {
        open: () => {
            on: (event: string, cb: () => void) => void;
            state: () => {
                get: (key: string) => {
                    first: () => { toJSON: () => { url: string } };
                };
            };
        };
    };
};

(function () {
    const tabItems = document.querySelectorAll<HTMLLIElement>('.leftpanel li');
    const tabPanels = document.querySelectorAll<HTMLElement>('.div-tab');

    tabItems.forEach((item, index) => {
        item.addEventListener('click', () => {
            tabItems.forEach((el) => {
                el.classList.remove('active');
                el.querySelector('button')?.setAttribute('aria-selected', 'false');
            });
            item.classList.add('active');
            item.querySelector('button')?.setAttribute('aria-selected', 'true');

            tabPanels.forEach((panel) => panel.classList.add('hidden'));
            tabPanels[index]?.classList.remove('hidden');
        });
    });

    const uploadBtn = document.getElementById('upload-categoryCover');
    uploadBtn?.addEventListener('click', (event) => {
        event.preventDefault();
        const frame = wp
            .media({
                title: obvInit.upload_title,
                multiple: false,
                button: {
                    text: obvInit.upload_button || obvInit.upload_title,
                },
            })
            .open();

        frame.on('select', () => {
            const uploaded = frame.state().get('selection').first();
            const imageUrl = uploaded.toJSON().url;
            const input = document.getElementById('_category_cover') as HTMLInputElement | null;
            if (input) {
                input.value = imageUrl;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    });

    const showAdminNotice = (message: string, isError = false) => {
        document.getElementById('coffin-settings_updated')?.remove();

        const wrapper = document.createElement('div');
        wrapper.id = 'coffin-settings_updated';
        wrapper.className = `notice ${isError ? 'notice-error' : 'notice-success'} is-dismissible`;

        const p = document.createElement('p');
        const strong = document.createElement('strong');
        strong.textContent = message;
        p.appendChild(strong);

        const dismiss = document.createElement('button');
        dismiss.type = 'button';
        dismiss.className = 'notice-dismiss';
        dismiss.addEventListener('click', () => wrapper.remove());

        wrapper.appendChild(p);
        wrapper.appendChild(dismiss);

        const pureWrap = document.querySelector('.pure-wrap');
        pureWrap?.parentNode?.insertBefore(wrapper, pureWrap);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    const form = document.getElementById('pure-form') as HTMLFormElement | null;
    const saveBtn = document.getElementById('pure-save') as HTMLButtonElement | null;
    let saving = false;

    form?.addEventListener('submit', (event) => {
        event.preventDefault();
        if (saving) return;

        saving = true;
        if (saveBtn) saveBtn.disabled = true;

        const formData = new FormData(form);
        formData.set('action', 'coffin_setting');
        if (obvInit.nonce) {
            formData.set('_wpnonce', obvInit.nonce);
        }

        const body = new URLSearchParams();
        formData.forEach((value, key) => {
            body.append(key, String(value));
        });

        fetch(obvInit.ajaxurl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
            },
            body: body.toString(),
        })
            .then((response) => response.json())
            .then((data: { code?: number; message?: string }) => {
                saving = false;
                if (saveBtn) saveBtn.disabled = false;

                if (data && data.code === 200) {
                    showAdminNotice(data.message || obvInit.success_message, false);
                } else {
                    showAdminNotice((data && data.message) || obvInit.error_message, true);
                }
            })
            .catch(() => {
                saving = false;
                if (saveBtn) saveBtn.disabled = false;
                showAdminNotice(obvInit.error_message, true);
            });
    });

    document.querySelectorAll<HTMLButtonElement>('.pure-setting-switch').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const targetId = toggle.getAttribute('data-id');
            const input = targetId ? (document.getElementById(targetId) as HTMLInputElement | null) : null;
            const willBeActive = !toggle.classList.contains('active');

            toggle.classList.toggle('active', willBeActive);
            toggle.setAttribute('aria-checked', willBeActive ? 'true' : 'false');

            if (input) {
                input.value = willBeActive ? '1' : '0';
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    });
})();
