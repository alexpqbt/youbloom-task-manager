import $ from 'jquery';
import 'bootstrap/js/dist/util';
import 'bootstrap/js/dist/modal';
import 'bootstrap/js/dist/toast';

$('.toast').toast('show');

if (document.querySelector('#task-list')) {
    import('./task-status.js');
}

if (document.querySelector('#task-list[data-reorder-url]')) {
    import('./tasks-reorder.js');
}

$('#deleteTaskModal').on('show.bs.modal', (event) => {
    const button = $(event.relatedTarget);

    $(event.currentTarget).find('form').attr('action', button.attr('data-action'));
    $('#deleteTaskTitle').text(button.attr('data-title'));
});
