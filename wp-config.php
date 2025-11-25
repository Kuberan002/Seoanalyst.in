<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'tamiupgs_tamiupgs_seoanalyst_prod_db' );

/** Database username */
define( 'DB_USER', 'tamiupgs_seoanalyst_users' );

/** Database password */
define( 'DB_PASSWORD', '9?4guUt^v!Lh' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
// define( 'WP_DEBUG_DISPLAY', true );
define('WP_DEBUG_DISPLAY', false);
@ini_set('display_errors', 0);



/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         'P|}Mu_9%Q|I&/kd57tD2gid/14V50vV8mt%OXvDx%r,:+CHIO@a;zHwg`j4iEjfQ');
define('SECURE_AUTH_KEY',  ']7HR!96+)?=e^+zl*^LB}yF,lal+WD|c4^Tysoa9T+g,Ib6)zqEErMb]k#F6F&A_');
define('LOGGED_IN_KEY',    '/{H$1Ko-2cj%sy4@<ASmx`p!i|1Ix:+^2JJZdyd%>#4(0d.2~6kd:nIiYO+?(6h)');
define('NONCE_KEY',        'zvv2neJ~R,Y4$FzC/I$capWe&I}m]}<Th?N >C9]SL(-cY.p5#qd}2(qc]Zh#2<k');
define('AUTH_SALT',        'Ppz#*4^w|FM4VSo|yV)VaW]g;Eq]}(uV|{@GvhQ4B+ecsThjfCc9wpW_@+-?Fh-c');
define('SECURE_AUTH_SALT', '&%:74~2TN?R)0ShH$K/LNiB#82@k&!4#U^qD}Z>7/$`tQL?3$2R8V33d&0R+@D>B');
define('LOGGED_IN_SALT',   'V*O3~+%|9/CW{&z3h+w8}7-(``aM+S&^mE!mKnZ0A__|M;`%00Y+;B*;}imR +gX');
define('NONCE_SALT',       '.rHl)vRsa@g1%Zl*u<?[aAc0T.P7`VUq^K_*zAL#q:0&*lB9m{6jKHaI4|.iWB:/');

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
// define( 'WP_DEBUG', true );
// define( 'WP_DEBUG_LOG', true );
// define( 'WP_DEBUG_DISPLAY', true );


/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';

// $seo_user = new wpdb(
//     'tamiupgs_seoanalyst_users',        // DB user (same as primary or custom)
//     '9?4guUt^v!Lh',                        // DB password (same or custom)
//     'tamiupgs_seoanalyst_users_db',       // SECOND DB name
//     'localhost'                           // DB host
// );