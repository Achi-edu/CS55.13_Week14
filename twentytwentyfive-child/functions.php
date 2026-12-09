<?php

add_action( 'rest_api_init', function () {
	// Week12: posts by category
	register_rest_route(
		'twentytwentyfive-child/v1',
		'latest-posts/(?P<category_id>\d+)',
		array(
			'methods'             => 'GET',
			'callback'            => 'get_latest_posts_by_category',
			'permission_callback' => '__return_true',
		)
	);

	// Week13: all FOSS apps
	register_rest_route(
		'twentytwentyfive-child/v1',
		'foss-apps',
		array(
			'methods'             => 'GET',
			'callback'            => 'get_foss_apps',
			'permission_callback' => '__return_true',
		)
	);

	// Week13: one FOSS app by ID
	register_rest_route(
		'twentytwentyfive-child/v1',
		'foss-apps/(?P<id>\d+)',
		array(
			'methods'             => 'GET',
			'callback'            => 'get_foss_app_by_id',
			'permission_callback' => '__return_true',
		)
	);
});

function get_latest_posts_by_category( $request ) {
	$args = array(
		'category' => $request['category_id'],
	);

	$posts = get_posts( $args );
	if ( empty( $posts ) ) {
		return new WP_Error( 'empty_category', 'There are no posts to display', array( 'status' => 404 ) );
	}

	$response = new WP_REST_Response( $posts );
	$response->set_status( 200 );

	return $response;
}

function get_foss_apps( $request ) {
	global $wpdb;
// todo: I would normally create a helper for less repeated code but keeping it simple for the assignment.
	$sql = "
		SELECT
			p.ID,
			p.post_title AS title,
			p.post_name AS slug,
			license.meta_value AS license,
			version.meta_value AS version,
			language.meta_value AS language,
			homepage.meta_value AS homepage_url,
			logo.meta_value AS logo,
			description.meta_value AS description
		FROM {$wpdb->posts} AS p
		LEFT JOIN {$wpdb->postmeta} AS license
			ON p.ID = license.post_id AND license.meta_key = 'license'
		LEFT JOIN {$wpdb->postmeta} AS version
			ON p.ID = version.post_id AND version.meta_key = 'version'
		LEFT JOIN {$wpdb->postmeta} AS language
			ON p.ID = language.post_id AND language.meta_key = 'language'
		LEFT JOIN {$wpdb->postmeta} AS homepage
			ON p.ID = homepage.post_id AND homepage.meta_key = 'homepage_url'
		LEFT JOIN {$wpdb->postmeta} AS logo
			ON p.ID = logo.post_id AND logo.meta_key = 'logo'
		LEFT JOIN {$wpdb->postmeta} AS description
			ON p.ID = description.post_id AND description.meta_key = 'description'
		WHERE p.post_type = 'foss-apps'
			AND p.post_status = 'publish'
		ORDER BY p.post_title ASC
	";

	$results = $wpdb->get_results( $sql, ARRAY_A );

	if ( empty( $results ) ) {
		return new WP_Error( 'no_foss_apps', 'No FOSS apps found', array( 'status' => 404 ) );
	}

	$response = new WP_REST_Response( $results );
	$response->set_status( 200 );

	return $response;
}

function get_foss_app_by_id( $request ) {
	global $wpdb;

	$id = absint( $request['id'] );

	$sql = $wpdb->prepare(
		"
		SELECT
			p.ID,
			p.post_title AS title,
			p.post_name AS slug,
			license.meta_value AS license,
			version.meta_value AS version,
			language.meta_value AS language,
			homepage.meta_value AS homepage_url,
			logo.meta_value AS logo,
			description.meta_value AS description
		FROM {$wpdb->posts} AS p
		LEFT JOIN {$wpdb->postmeta} AS license
			ON p.ID = license.post_id AND license.meta_key = 'license'
		LEFT JOIN {$wpdb->postmeta} AS version
			ON p.ID = version.post_id AND version.meta_key = 'version'
		LEFT JOIN {$wpdb->postmeta} AS language
			ON p.ID = language.post_id AND language.meta_key = 'language'
		LEFT JOIN {$wpdb->postmeta} AS homepage
			ON p.ID = homepage.post_id AND homepage.meta_key = 'homepage_url'
		LEFT JOIN {$wpdb->postmeta} AS logo
			ON p.ID = logo.post_id AND logo.meta_key = 'logo'
		LEFT JOIN {$wpdb->postmeta} AS description
			ON p.ID = description.post_id AND description.meta_key = 'description'
		WHERE p.post_type = 'foss-apps'
			AND p.post_status = 'publish'
			AND p.ID = %d
		",
		$id
	);

	$results = $wpdb->get_results( $sql, ARRAY_A );

	if ( empty( $results ) ) {
		return new WP_Error( 'foss_app_not_found', 'FOSS app not found', array( 'status' => 404 ) );
	}

	$response = new WP_REST_Response( $results[0] );
	$response->set_status( 200 );

	return $response;
}

function add_custom_post_types() {
	register_post_type(
		'foss-apps',
		array(
			'labels'             => array(
				'name'               => __( 'FOSS Apps', 'textdomain' ),
				'singular_name'      => __( 'FOSS App', 'textdomain' ),
				'menu_name'          => 'FOSS Apps',
				'add_new'            => 'Add New',
				'add_new_item'       => 'Add FOSS App',
				'edit_item'          => 'Edit FOSS App',
				'new_item'           => 'New FOSS App',
				'view_item'          => 'View FOSS App',
				'all_items'          => 'All FOSS Apps',
				'search_items'       => 'Search FOSS Apps',
				'not_found'          => 'No FOSS apps found',
				'not_found_in_trash' => 'No FOSS apps found in Trash',
			),
			'public'             => true,
			'publicly_queryable' => true,
			'show_in_rest'       => true,
			'has_archive'        => true,
			'supports'           => array( 'title' ),
		)
	);
}
add_action( 'init', 'add_custom_post_types' );
