import $ from 'jquery';
import 'bootstrap/js/dist/util';
import 'bootstrap/js/dist/alert';
import 'bootstrap/js/dist/modal';

$('#deleteTaskModal').on('show.bs.modal', (event) => {
    const button = $(event.relatedTarget);

    $(event.currentTarget).find('form').attr('action', button.data('action'));
    $('#deleteTaskTitle').text(button.data('title'));
});
