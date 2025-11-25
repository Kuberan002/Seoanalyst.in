jQuery(document).ready(function($) {
    $("#edit-professional .skils-grid li").on("click", function(e) {
        if (!$(e.target).is("input[type='checkbox']")) {
            e.preventDefault();
            let checkbox = $(this).find("input[type='checkbox']");
            checkbox.prop("checked", !checkbox.prop("checked"));
        }
    });
});
jQuery(document).ready(function($) {
    $('#add-member-btn').click( function() {
        let $wrapper = $('#team-members-wrapper');
        let $block   = $('.team-member-block').first().clone();

        // Reset input values in cloned block
        $block.find('input').each(function() {
            if ($(this).attr('type') === 'file' || $(this).attr('type') === 'checkbox') {
                $(this).val('');
                $(this).prop('checked', false);
            } else {
                $(this).val('');
            }
        });

        // Remove uploaded file section if exists
        $block.find('.uploaded-file').remove();

        // Append cloned block
        $wrapper.append($block);
    });
});
