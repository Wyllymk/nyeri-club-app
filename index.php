<?php
// The plugin draws every page. This file only runs if a request falls outside its routes.
defined( 'ABSPATH' ) || exit;
wp_safe_redirect( is_user_logged_in() ? home_url( '/book' ) : home_url( '/login' ) );
exit;
