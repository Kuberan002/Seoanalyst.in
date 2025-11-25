jQuery(document).ready(function($) {
    $('.upload-image-button').click(function(e) {
        e.preventDefault();
        const button = $(this);
        const container = button.closest('.seo-image-upload');
        const input = container.find('.image-url');
        const preview = container.find('.image-preview');

        const customUploader = wp.media({
            title: 'Select Image',
            button: {
                text: 'Use this image'
            },
            multiple: false
        });

        customUploader.on('select', function() {
            const attachment = customUploader.state().get('selection').first().toJSON();
            input.val(attachment.url);
            preview.html('<img src="' + attachment.url + '" style="max-width:150px;"/>');
        });

        customUploader.open();
    });
});
