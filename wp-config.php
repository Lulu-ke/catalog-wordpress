<?php
// Portside catalog: environment-driven WordPress configuration.
$dbHost = getenv('WORDPRESS_DB_HOST') ?: '127.0.0.1';
$dbName = getenv('WORDPRESS_DB_NAME') ?: 'wordpress';
$dbUser = getenv('WORDPRESS_DB_USER') ?: 'wordpress';
$dbPass = getenv('WORDPRESS_DB_PASSWORD') ?: '';
$table_prefix = 'wp_';
define( 'DB_NAME', $dbName );
define( 'DB_USER', $dbUser );
define( 'DB_PASSWORD', $dbPass );
define( 'DB_HOST', $dbHost );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );
$keys = array( 'AUTH_KEY','SECURE_AUTH_KEY','LOGGED_IN_KEY','NONCE_KEY','AUTH_SALT','SECURE_AUTH_SALT','LOGGED_IN_SALT','NONCE_SALT' );
foreach ( $keys as $i => $k ) {
    define( $k, (getenv('WP_SALT_' . $i) ?: 'portside-static-salt-' . $i . '-' . $dbName) );
}
define( 'WP_HOME', 'https://' . $_SERVER['HTTP_HOST'] );
define( 'WP_SITEURL', WP_HOME );
define( 'FS_METHOD', 'direct' );
if ( ! defined( 'ABSPATH' ) ) define( 'ABSPATH', __DIR__ . '/' );
require_once ABSPATH . 'wp-settings.php';
