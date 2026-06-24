document.addEventListener('DOMContentLoaded', function () {
    const tagsContainer = document.getElementById('issue-tags');
    const issueId = tagsContainer?.dataset.issueId;
    if (!issueId) return;

    /* ---------------------------------------------------------------
     * Tags: attach / detach via AJAX (no full page reload)
     * ------------------------------------------------------------- */
    function renderTags(tags) {
        tagsContainer.innerHTML = tags.map(tag => `
            <span class="badge me-1 mb-1" style="background-color: ${tag.color || '#6c757d'}">
                ${tag.name}
                <a href="#" class="text-white text-decoration-none ms-1 detach-tag" data-tag-id="${tag.id}">&times;</a>
            </span>
        `).join('');
        attachDetachTagHandlers();
    }

    function attachDetachTagHandlers() {
        tagsContainer.querySelectorAll('.detach-tag').forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const tagId = this.dataset.tagId;
                fetchJSON(`/issues/${issueId}/tags/${tagId}`, { method: 'DELETE' })
                    .then(data => renderTags(data.tags));
            });
        });
    }
    attachDetachTagHandlers();

    document.querySelectorAll('.attach-tag-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const tagId = this.dataset.tagId;
            fetchJSON(`/issues/${issueId}/tags/${tagId}`, { method: 'POST' })
                .then(data => {
                    renderTags(data.tags);
                    bootstrap.Modal.getInstance(document.getElementById('tagModal'))?.hide();
                });
        });
    });

    const newTagForm = document.getElementById('new-tag-form');
    newTagForm?.addEventListener('submit', function (e) {
        e.preventDefault();
        const errorBox = document.querySelector('[data-error-for="tag_name"]');
        errorBox.textContent = '';

        const formData = new FormData(newTagForm);
        fetchJSON('/tags', {
            method: 'POST',
            body: JSON.stringify({ name: formData.get('name'), color: formData.get('color') }),
        }).then(data => {
            // Attach the freshly created tag to this issue immediately.
            return fetchJSON(`/issues/${issueId}/tags/${data.tag.id}`, { method: 'POST' });
        }).then(data => {
            renderTags(data.tags);
            newTagForm.reset();
            bootstrap.Modal.getInstance(document.getElementById('tagModal'))?.hide();
        }).catch(err => {
            if (err.status === 422) {
                errorBox.textContent = Object.values(err.data.errors || {}).flat().join(' ');
            }
        });
    });

    /* ---------------------------------------------------------------
     * Comments: paginated AJAX load + AJAX create
     * ------------------------------------------------------------- */
    const commentsList = document.getElementById('comments-list');
    const loadMoreBtn = document.getElementById('load-more-comments');
    let nextPage = 1;

    function renderComment(comment) {
        const wrapper = document.createElement('div');
        wrapper.className = 'border-bottom pb-2 mb-2';
        wrapper.innerHTML = `
            <p class="mb-1"><strong>${comment.author_name}</strong>
                <span class="text-muted small"> &middot; ${new Date(comment.created_at).toLocaleString()}</span>
            </p>
            <p class="mb-0">${comment.body}</p>
        `;
        return wrapper;
    }

    function loadComments(page = 1, prepend = false) {
        fetchJSON(`/issues/${issueId}/comments?page=${page}`)
            .then(data => {
                if (prepend) {
                    commentsList.innerHTML = '';
                }
                data.data.forEach(comment => commentsList.appendChild(renderComment(comment)));
                nextPage = data.current_page + 1;
                loadMoreBtn.classList.toggle('d-none', !data.next_page_url);
            });
    }

    loadMoreBtn?.addEventListener('click', () => loadComments(nextPage));
    loadComments(1, true);

    const commentForm = document.getElementById('comment-form');
    commentForm?.addEventListener('submit', function (e) {
        e.preventDefault();
        document.querySelectorAll('[data-error-for]').forEach(el => el.textContent = '');

        const formData = new FormData(commentForm);
        fetchJSON(`/issues/${issueId}/comments`, {
            method: 'POST',
            body: JSON.stringify({
                author_name: formData.get('author_name'),
                body: formData.get('body'),
            }),
        }).then(data => {
            commentsList.prepend(renderComment(data.comment));
            commentForm.reset();
        }).catch(err => {
            if (err.status === 422) {
                Object.entries(err.data.errors || {}).forEach(([field, messages]) => {
                    const box = document.querySelector(`[data-error-for="${field}"]`);
                    if (box) box.textContent = messages.join(' ');
                });
            }
        });
    });

    /* ---------------------------------------------------------------
     * Members (bonus): assign / unassign via AJAX
     * ------------------------------------------------------------- */
    const membersList = document.getElementById('issue-members');

    function renderMembers(members) {
        membersList.innerHTML = members.map(member => `
            <li class="mb-1">
                ${member.name}
                <a href="#" class="text-danger text-decoration-none ms-1 detach-member" data-user-id="${member.id}">&times;</a>
            </li>
        `).join('');
        attachDetachMemberHandlers();
    }

    function attachDetachMemberHandlers() {
        membersList.querySelectorAll('.detach-member').forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const userId = this.dataset.userId;
                fetchJSON(`/issues/${issueId}/members/${userId}`, { method: 'DELETE' })
                    .then(data => renderMembers(data.members));
            });
        });
    }
    attachDetachMemberHandlers();

    document.getElementById('assign-member-btn')?.addEventListener('click', function () {
        const select = document.getElementById('member-select');
        const userId = select.value;
        if (!userId) return;

        fetchJSON(`/issues/${issueId}/members/${userId}`, { method: 'POST' })
            .then(data => {
                renderMembers(data.members);
                select.value = '';
                bootstrap.Modal.getInstance(document.getElementById('memberModal'))?.hide();
            });
    });
});
