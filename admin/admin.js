jQuery(document).ready(function($){

    $('.wpim-upload').on('click', function(e){
        e.preventDefault();
        let target = $('#' + $(this).data('target'));

        let media = wp.media({
            title: "Select Logo",
            multiple: false
        });

        media.on("select", function(){
            let url = media.state().get('selection').first().toJSON().url;
            target.val(url);
        });

        media.open();
    });

    $('.wpim-color-field').wpColorPicker();
});
