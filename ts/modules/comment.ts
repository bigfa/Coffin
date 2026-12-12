import { CoffinBase } from '../app';

interface CommentResponseData {
    author_avatar_urls: string;
    comment_author: string;
    author_badges?: string;
    comment_content: string;
    comment_date: string;
    comment_date_gmt: string;
    comment_ID: number;
    comment_approved?: string;
}

export class CoffinComment extends CoffinBase {
    private loading = false;

    constructor() {
        super();
        this.init();
    }

    private init(): void {
        const form = document.querySelector('.comment-form') as HTMLFormElement | null;
        if (!form) return;

        form.addEventListener('submit', (event: Event) => {
            event.preventDefault();
            if (this.loading) return;

            const formData = new FormData(form);
            const formDataObj: Record<string, FormDataEntryValue> = {};
            formData.forEach((value, key) => {
                formDataObj[key] = value;
            });

            const submitBtn = form.querySelector<HTMLInputElement | HTMLButtonElement>('.submit');
            this.loading = true;
            if (submitBtn) {
                submitBtn.disabled = true;
            }

            fetch(this.obvInit.restfulBase + 'coffin/v1/comment', {
                method: 'POST',
                body: JSON.stringify(formDataObj),
                headers: {
                    'X-WP-Nonce': this.obvInit.nonce,
                    'Content-Type': 'application/json',
                },
            })
                .then((response) => response.json())
                .then((data: { code?: number; message?: string; data?: CommentResponseData }) => {
                    this.loading = false;
                    if (submitBtn) {
                        submitBtn.disabled = false;
                    }

                    if (!data || data.code !== 200 || !data.data) {
                        this.showNotice((data && data.message) || this.obvInit.error_text, 'error');
                        return;
                    }

                    this.appendComment(data.data);
                })
                .catch(() => {
                    this.loading = false;
                    if (submitBtn) {
                        submitBtn.disabled = false;
                    }
                    this.showNotice(this.obvInit.error_text, 'error');
                });
        });
    }

    private appendComment(comment: CommentResponseData): void {
        const cancelLink = document.getElementById('cancel-comment-reply-link');
        const respond = document.getElementById('respond');
        const tempDiv = document.getElementById('wp-temp-form-div');
        const commentParentInput = document.getElementById('comment_parent') as HTMLInputElement | null;
        const parentId = commentParentInput ? commentParentInput.value : '0';

        const html = `<li class="comment cComment--item" id="comment-${Number(comment.comment_ID)}">
            <div class="cComment--block comment-body__fresh" id="div-comment-${Number(comment.comment_ID)}">
                <div class="cComment--info">
                    <div class="cComment--avatar">
                        <img alt="" src="${comment.author_avatar_urls}" class="avatar" height="38" width="38" />
                    </div>
                    <div class="cComment--meta">
                        <div class="cComment--authorRow">
                            <div class="cComment--author">
                                <span class="cComment--authorName">${comment.comment_author}</span>
                                ${comment.author_badges || ''}
                            </div>
                            <time class="cComment--time">${this.obvInit.now_text}</time>
                        </div>
                    </div>
                </div>
                <div class="cComment--content">
                    ${comment.comment_content}
                </div>
            </div>
        </li>`;

        if (cancelLink) {
            cancelLink.style.display = 'none';
            cancelLink.onclick = null;
        }
        if (commentParentInput) {
            commentParentInput.value = '0';
        }
        if (tempDiv && respond && tempDiv.parentNode) {
            tempDiv.parentNode.insertBefore(respond, tempDiv);
            tempDiv.parentNode.removeChild(tempDiv);
        }

        document.querySelector('.comment-body__fresh')?.classList.remove('comment-body__fresh');

        const commentInput = document.getElementById('comment') as HTMLTextAreaElement | null;
        if (commentInput) {
            commentInput.value = '';
        }

        if (parentId && parentId !== '0') {
            const parentEl = document.getElementById('comment-' + parentId);
            if (parentEl) {
                let childrenList = parentEl.querySelector(':scope > ol.children') as HTMLElement | null;
                if (!childrenList) {
                    childrenList = document.createElement('ol');
                    childrenList.className = 'children';
                    parentEl.appendChild(childrenList);
                }
                childrenList.insertAdjacentHTML('beforeend', html);
            } else {
                document.querySelector('.cComment--list')?.insertAdjacentHTML('beforeend', html);
            }
        } else {
            document.querySelector('.no--comment')?.remove();
            document.querySelector('.cComment--list')?.insertAdjacentHTML('beforeend', html);
        }

        const newComment = document.getElementById(`comment-${Number(comment.comment_ID)}`);
        if (newComment) {
            newComment.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        const countEl = document.querySelector('.cComment--count');
        if (countEl) {
            const current = parseInt((countEl.textContent || '0').replace(/,/g, ''), 10);
            if (!Number.isNaN(current)) {
                countEl.textContent = String(current + 1);
            }
        } else {
            const titleEl = document.querySelector('.cComment--heroTitle');
            if (titleEl) {
                const badge = document.createElement('span');
                badge.className = 'cComment--count';
                badge.textContent = '1';
                titleEl.appendChild(badge);
            }
        }

        this.showNotice(this.obvInit.comment_success_text, 'success');
    }
}
