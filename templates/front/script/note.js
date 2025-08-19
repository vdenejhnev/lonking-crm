$(document).ready(function() {
    $.post(
        '/ajax/front/note.php', 
        {
            action: 'get'
        }, 
        function(response) {
            $('.note-text').html(response);
        },
        'json'
    );
});
