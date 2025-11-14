$(document).ready(function() {
    $('select[name=firma_id]').change(function() {
        var firmaId = $(this).val();

        $.ajax({
            url: '/oddzialy/' + firmaId,
            type: 'GET',
            success: function(data) {
                $('select[name=oddzial_firmy_id]').html(data.html);
            }
        });
    });
});