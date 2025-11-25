<?php
/**
 * Register custom sitemap providers for Rank Math.
 *
 * Adds custom sitemaps for:
 * - Professional users
 * - Agency users
 */

use RankMath\Sitemap\Router;
use RankMath\Sitemap\Providers\Provider;

add_filter( 'rank_math/sitemap/providers', function( $providers ) {

	/**
	 * Class Professional_Sitemap_Provider
	 */
	class Professional_Sitemap_Provider {

		/**
		 * Check if provider handles the given type.
		 *
		 * @param string $type Sitemap type.
		 * @return bool
		 */
		public function handles_type( $type ) {
			return 'professionals' === $type;
		}

		/**
		 * Return sitemap index links.
		 *
		 * @param int $max_entries Maximum entries.
		 * @return array
		 */
		public function get_index_links( $max_entries ) {
			return array(
				array(
					'loc'     => trailingslashit( home_url( 'professionals-sitemap.xml' ) ),
					'lastmod' => gmdate( 'Y-m-d' ),
				),
			);
		}

		/**
		 * Return sitemap links for professionals.
		 *
		 * @param string $type         Sitemap type.
		 * @param int    $max_entries  Max entries.
		 * @param int    $current_page Current page.
		 * @return array
		 */
		public function get_sitemap_links( $type, $max_entries, $current_page ) {
			global $wpdb;

			if ( 'professionals' !== $type ) {
				return array();
			}

			$results = $wpdb->get_results(
				"
				SELECT 
					u.id AS user_id,
					u.name,
					u.email,
					ps.slug,
					p.city,
					ps.created_date
				FROM seo_user_type u
				INNER JOIN professional_users_status ps ON ps.user_id = u.id
				INNER JOIN professional_users p ON p.user_id = u.id
				WHERE JSON_CONTAINS(u.user_types, '\"professional\"')
					AND ps.status = 1
				"
			);

			$links = array();

			foreach ( $results as $row ) {
				$slug_with_city = sanitize_title( $row->slug );
				$url            = home_url( 'professionals/' . $slug_with_city . '/' );

				$links[] = array(
					'loc' => esc_url( $url ),
					'mod' => gmdate( 'Y-m-d', strtotime( $row->created_date ) ),
				);
			}

			return $links;
		}
	}

	/**
	 * Class Agency_Sitemap_Provider
	 */
	class Agency_Sitemap_Provider {

		/**
		 * Check if provider handles the given type.
		 *
		 * @param string $type Sitemap type.
		 * @return bool
		 */
		public function handles_type( $type ) {
			return 'agencies' === $type;
		}

		/**
		 * Return sitemap index links.
		 *
		 * @param int $max_entries Maximum entries.
		 * @return array
		 */
		public function get_index_links( $max_entries ) {
			return array(
				array(
					'loc'     => trailingslashit( home_url( 'agencies-sitemap.xml' ) ),
					'lastmod' => gmdate( 'Y-m-d' ),
				),
			);
		}

		/**
		 * Return sitemap links for agencies.
		 *
		 * @param string $type         Sitemap type.
		 * @param int    $max_entries  Max entries.
		 * @param int    $current_page Current page.
		 * @return array
		 */
		public function get_sitemap_links( $type, $max_entries, $current_page ) {
			global $wpdb;

			if ( 'agencies' !== $type ) {
				return array();
			}

			$results = $wpdb->get_results(
				"
				SELECT 
					u.id AS user_id,
					u.name,
					a.slug,
					a.created_date
				FROM seo_user_type u
				INNER JOIN agency_user_status a ON a.user_id = u.id
				WHERE JSON_CONTAINS(u.user_types, '\"agent\"')
					AND a.status = 1
				"
			);

			$links = array();

			foreach ( $results as $row ) {
				$slug = sanitize_title( $row->slug );
				$url  = home_url( 'agencies/' . $slug . '/' );

				$links[] = array(
					'loc' => esc_url( $url ),
					'mod' => gmdate( 'Y-m-d', strtotime( $row->created_date ) ),
				);
			}

			return $links;
		}
	}

	$providers['professional'] = new Professional_Sitemap_Provider();
	$providers['agency']       = new Agency_Sitemap_Provider();

	return $providers;
});
