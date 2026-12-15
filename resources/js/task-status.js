import $ from 'jquery';

const list = document.querySelector('#task-list');

function showToast(html) {
    const container = document.querySelector('#toast-container');

    container.insertAdjacentHTML('beforeend', html);

    $(container.lastElementChild)
        .toast('show')
        .on('hidden.bs.toast', (event) => event.currentTarget.remove());
}

async function toggleStatus(form) {
    const button = form.querySelector('button[type="submit"]');
    const body = new FormData(form);

    body.append('reorderable', list.dataset.reorderUrl ? '1' : '0');
    button.disabled = true;

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: { 'Accept': 'application/json' },
            body,
        });

        if (!response.ok) {
            throw new Error(`Status toggle failed with status ${response.status}`);
        }

        const { task, toast } = await response.json();

        form.closest('li').outerHTML = task;
        showToast(toast);
    } catch {
        form.submit();
    }
}

list.addEventListener('submit', (event) => {
    const form = event.target.closest('.js-status-toggle');

    if (form) {
        event.preventDefault();
        toggleStatus(form);
    }
});
