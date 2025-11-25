<?php
add_action('rest_api_init', function () {
    register_rest_route('agency/v1', '/list', [
        'methods'  => 'GET',
        'callback' => 'get_agency_list',
        'permission_callback' => '__return_true', // public endpoint
    ]);
});

/**
 * Get all agency data, with optional filtering by city or growth.
 */
function get_agency_list(WP_REST_Request $request) {
    global $wpdb;

    // Read query parameters
    $cities     = $request->get_param('city');       // string or array
    $growth_min = (int) $request->get_param('growth_min');
    $growth_max = (int) $request->get_param('growth_max');

    // Base query (only active agencies)
    $sql = "
        SELECT au.*, aus.status AS agency_status,  aus.slug, ach.*
        FROM agency_users au
        INNER JOIN agency_user_status aus ON au.user_id = aus.user_id
        LEFT JOIN agency_user_achivement ach ON au.user_id = ach.user_id
        WHERE aus.status = 1
    ";

    $where = [];

    // Filter by cities
    if ( ! empty($cities) ) {
        if ( is_array($cities) ) {
            $placeholders = implode(',', array_fill(0, count($cities), '%s'));
            $where[] = $wpdb->prepare("au.location_city IN ($placeholders)", ...$cities);
        } else {
            $where[] = $wpdb->prepare("au.location_city = %s", $cities);
        }
    }

    // Filter by growth
    if ( $growth_min ) {
        $where[] = $wpdb->prepare("ach.seo_growth >= %d", $growth_min);
    }
    if ( $growth_max ) {
        $where[] = $wpdb->prepare("ach.seo_growth <= %d", $growth_max);
    }

    // Append WHERE conditions
    if ( ! empty($where) ) {
        $sql .= " AND " . implode(" AND ", $where);
    }

    // Execute query
    $results = $wpdb->get_results($sql, ARRAY_A);
    $agencies = [];

    foreach ($results as $row) {
        // Awards + certifications (safe unserialize)
        $awards = (!empty($row['award_docus']) && is_serialized($row['award_docus']))
            ? maybe_unserialize($row['award_docus'])
            : [];

        $certs = (!empty($row['certifications']) && is_serialized($row['certifications']))
            ? maybe_unserialize($row['certifications'])
            : [];

        // Team photos
        $team_photos = $wpdb->get_col(
            $wpdb->prepare("SELECT photo FROM agency_user_teams WHERE user_id = %d", $row['user_id'])
        );

        // Services (safe unserialize)
        $services = [];
        if ( ! empty($row['services']) && is_serialized($row['services']) ) {
            $services = maybe_unserialize($row['services']);
            if ( ! is_array($services) ) {
                $services = [];
            }
        }

        // Build agency response
        $agencies[] = [
            'id'          => (int) $row['user_id'],
            'name'        => $row['company_name'] ?? '',
            'logo'        => $row['logo'] ?: '',
            'tagline'     => $row['tagline'] ?? '',
            'city'        => $row['location_city'] ?? '',
            'success'     => $row['boldest_success_story'] ?? '',
            'growth'      => $row['seo_growth'] ?? '',
             'slug'       => $row['slug'] ?? '',
            'top_keyword' => $row['top_ranking_keyword'] ?? '',
            'offers'      => $row['offers'] ?? '',
            'services'    => $services,
            'budget'      => $row['budget'] ?? '',
            'team'        => $team_photos,
            'awards'      => $awards,
            'certs'       => $certs,
            'created_at'  => $row['created_at'] ?? null,
            'updated_at'  => $row['updated_at'] ?? null,
        ];
    }

    return rest_ensure_response($agencies);
}
