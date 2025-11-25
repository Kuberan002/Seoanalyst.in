<?php
add_action('rest_api_init', function () {
    register_rest_route('professionals/v1', '/list', array(
        'methods'  => 'GET',
        'callback' => 'get_professional_list',
        'permission_callback' => '__return_true',
    ));
});

function get_professional_list(WP_REST_Request $request) {
    global $wpdb;

    // Get professionals with status = 1 directly using JOIN
    $users = $wpdb->get_results("
        SELECT sut.* 
        FROM seo_user_type sut
        INNER JOIN professional_users_status pus 
            ON sut.id = pus.user_id
        WHERE sut.user_types LIKE '%professional%'
          AND pus.status = 1
    ", ARRAY_A);

    $professionals = [];

    foreach ($users as $user) {
        $user_id = (int) $user['id'];

        // Fetch related rows
        $pu   = $wpdb->get_row($wpdb->prepare("SELECT * FROM professional_users WHERE user_id = %d", $user_id), ARRAY_A);
        $pus  = $wpdb->get_row($wpdb->prepare("SELECT * FROM professional_users_status WHERE user_id = %d", $user_id), ARRAY_A);
        $pusk = $wpdb->get_row($wpdb->prepare("SELECT * FROM professional_users_skills WHERE user_id = %d", $user_id), ARRAY_A);
        $pw   = $wpdb->get_row($wpdb->prepare("SELECT * FROM professional_worktype WHERE user_id = %d", $user_id), ARRAY_A);

        // Profile photo comes directly from seo_user_type
        $profile_photo = $user['profile_photo'] ?? null;

        // Merge all data safely
        $professional = array_merge(
            $user ?? [],
            $pu ?? [],
            $pus ?? [],
            $pusk ?? [],
            $pw ?? []
        );

        // Set unified profile_photo
        $professional['profile_photo'] = $profile_photo;

        // Prevent ID conflicts
        $professional['seo_user_id'] = $user['id'];
        unset($professional['id']);

        $professionals[] = $professional;
    }

    return rest_ensure_response($professionals);
}
