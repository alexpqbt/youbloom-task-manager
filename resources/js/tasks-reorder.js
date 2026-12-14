import Sortable from 'sortablejs';

const list = document.querySelector('#task-list');
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

const currentOrder = () => Array.from(list.children, (item) => item.dataset.id);

let originalOrder = [];

function restoreOrder() {
    originalOrder.forEach((id) => {
        list.append(list.querySelector(`[data-id="${id}"]`));
    });
}

function showError() {
    document.querySelector('#reorder-error')?.remove();

    const alert = document.createElement('div');
    alert.id = 'reorder-error';
    alert.className = 'alert alert-danger';
    alert.textContent = 'Could not save new order. Please try again.';
    list.before(alert);
}

async function saveOrder(ids) {
    try {
        const response = await fetch(list.dataset.reorderUrl, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ ids }),
        });

        if (!response.ok) {
            throw new Error(`Reorder failed with status ${response.status}`);
        }
    } catch {
        restoreOrder();
        showError();
    }
}

Sortable.create(list, {
    handle: '.js-drag-handle',
    onStart() {
        originalOrder = currentOrder();
    },
    onEnd() {
        const ids = currentOrder();

        if (ids.join() !== originalOrder.join()) {
            saveOrder(ids);
        }
    },
});
