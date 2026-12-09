<?php
/** Remove this plugin's settings and restrictions for the current site. */
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

global $wpdb;
delete_metadata( 'user', 0, $wpdb->get_blog_prefix() . 'wccou_cod_restricted', '', true );
delete_option( 'wccou_settings' );
delete_option( 'wccou_restricted_user_ids' );
