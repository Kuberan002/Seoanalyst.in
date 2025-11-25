<?php
global $wpdb;

$team_members = [];
if ( isset($_SESSION['smartloginx_email']) ) {
    $email = sanitize_email($_SESSION['smartloginx_email']);
    $user  = $wpdb->get_row(
        $wpdb->prepare("SELECT id FROM seo_user_type WHERE email = %s", $email)
    );

    if ( $user ) {
        $team_members = $wpdb->get_results(
            $wpdb->prepare("SELECT * FROM agency_user_teams WHERE user_id = %d", $user->id),
            ARRAY_A
        );
    }
}
?>

<div class="step step-4">
    <div class="step-title">
        <h2><?php esc_html_e('Meet the Team', 'seoanalyst'); ?></h2>
        <p>
            <?php esc_html_e('30 seconds to lift-off', 'seoanalyst'); ?>
            <img src="<?php echo esc_url(plugin_dir_url(dirname(__FILE__, 2)) . 'assets/images/Rocket.png'); ?>" 
                 alt="<?php esc_attr_e('Rocket image', 'seoanalyst'); ?>" />
        </p>
    </div>

    <div class="team-members-wrapper" id="team-members-wrapper">
        <?php if ( !empty($team_members) ) : ?>
            <?php foreach ($team_members as $index => $member) : ?>
                <div class="reg_form-wrapper team-member-block">
                   <input type="hidden" name="team_mem_id[]" value="<?php echo esc_attr($member['id']); ?>">

                    <div class="reg-form-control form-half-width">
                        <label><?php esc_html_e('Team member name', 'seoanalyst'); ?></label>
                        <input type="text" name="team_mem_full_name[]" class="input-field"
                               value="<?php echo esc_attr($member['full_name']); ?>"
                               placeholder="<?php esc_attr_e('e.g. Member Name', 'seoanalyst'); ?>">
                    </div>

                    <div class="reg-form-control form-half-width">
                        <label><?php esc_html_e('Role / Title', 'seoanalyst'); ?></label>
                        <input type="text" name="team_mem__role[]" class="input-field"
                               value="<?php echo esc_attr($member['role_title']); ?>"
                               placeholder="<?php esc_attr_e('e.g. Head of SEO', 'seoanalyst'); ?>">
                    </div>

                    <div class="reg-form-control form-half-width">
                        <label><?php esc_html_e('LinkedIn Profile (Opt.)', 'seoanalyst'); ?></label>
                        <input type="text" name="team_mem_linkedin[]" class="input-field"
                               value="<?php echo esc_url($member['linkedin']); ?>"
                               placeholder="<?php esc_attr_e('Paste link here', 'seoanalyst'); ?>">
                    </div>

                    <div class="reg-form-control form-half-width">
                        
                        <label><?php esc_html_e('Photo / Avatar', 'seoanalyst'); ?></label>
                        <div class="d-flex">
                        <input type="file" name="team_mem_photo[]" class="input-field">
                        <?php if ( !empty($member['photo']) ) : ?>
                            <div class="uploaded-file">
                                <img src="<?php echo $member['photo'];?>">
                            </div>
                        <?php endif; ?>
                        
                        </div>
                    </div>

                    <div class="reg-form-control form-half-width">
                        <label><?php esc_html_e('One-Line Bio', 'seoanalyst'); ?></label>
                        <input type="text" name="team_mem_bio[]" class="input-field"
                               value="<?php echo esc_attr($member['bio']); ?>"
                               placeholder="<?php esc_attr_e('e.g. Passionate about growth', 'seoanalyst'); ?>">
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <!-- Default empty member block -->
           <div class="reg_form-wrapper team-member-block">
                <input type="hidden" name="team_mem_id[]" value="<?php echo esc_attr($member['id']); ?>">
                <div class="reg-form-control form-half-width">
                    <label><?php esc_html_e('Team member name', 'seoanalyst'); ?></label>
                    <input type="text" name="team_mem_full_name[]" class="input-field" placeholder="<?php esc_attr_e('e.g. Member Name', 'seoanalyst'); ?>">
                </div>

                <div class="reg-form-control form-half-width">
                    <label><?php esc_html_e('Role / Title', 'seoanalyst'); ?></label>
                    <input type="text" name="team_mem__role[]" class="input-field" placeholder="<?php esc_attr_e('e.g. Head of SEO', 'seoanalyst'); ?>">
                </div>

                <div class="reg-form-control form-half-width">
                    <label><?php esc_html_e('LinkedIn Profile (Opt.)', 'seoanalyst'); ?></label>
                    <input type="text" name="team_mem_linkedin[]" class="input-field" placeholder="<?php esc_attr_e('Paste link here', 'seoanalyst'); ?>">
                </div>

                <div class="reg-form-control form-half-width">
                    <label><?php esc_html_e('Photo / Avatar', 'seoanalyst'); ?></label>
                    <input type="file" name="team_mem_photo[]" class="input-field">
                </div>

                <div class="reg-form-control form-half-width">
                    <label><?php esc_html_e('One-Line Bio', 'seoanalyst'); ?></label>
                    <input type="text" name="team_mem_bio[]" class="input-field" placeholder="<?php esc_attr_e('e.g. Passionate about growth', 'seoanalyst'); ?>">
                </div>
            </div>
        <?php endif; ?>
    </div>

    <button type="button" id="add-member-btn" class="button add-member">
        <?php esc_html_e('Add Member', 'seoanalyst'); ?>
    </button>
</div>
<script>
jQuery(document).ready(function($) {
    $('.add-member').on('click', function(e) {
        e.preventDefault();

        var wrapper = $('.team-members-wrapper');
        var block   = $('.team-member-block').first().clone();

        // Reset input values
        block.find('input, textarea').each(function() {
            var type = $(this).attr('type');
            if (type === 'file' || type === 'checkbox' || type === 'radio') {
                $(this).prop('checked', false).val('');
            } else {
                $(this).val('');
            }
        });

        // Remove uploaded file preview if exists
        block.find('.uploaded-file').remove();

        // Update hidden team_mem_id
        block.find('input[name="team_mem_id[]"]').val('');

        // Append cloned block
        wrapper.append(block);
    });
});
</script>