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
define( 'DB_NAME', 'pwi2' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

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
define( 'AUTH_KEY',         'eG%KB{j*CSG6yr<e2~u]]s=Y:Rj~g:S(x.lM:Tae9E4E={wGr&{p|Pk-nN&V_Ga<' );
define( 'SECURE_AUTH_KEY',  'ceH1F=J!6L%DQ%P8pRz#OJ`Q&XN]UWDgL(c0uv{;k#J&aME|06k3ynXG6l[U2I6{' );
define( 'LOGGED_IN_KEY',    '$>7LI~W/F=*er^ev(d3kTV2U7_.A>$89~/1zAac^E.|.#U7]G6fklCZg<pDnwm#f' );
define( 'NONCE_KEY',        '[iwUM$C[JFzl+Dcc=OKNhXthH7v{1yLYT;EW-PLHas [WRTM9A#r)ky~rlK&quM,' );
define( 'AUTH_SALT',        'BIPV>|qM_W/cM<YV=<M_[( *Pcmd=If0~Bc3j((b_mv%O35qrax9G.5v!C3u08yx' );
define( 'SECURE_AUTH_SALT', '_yrySWi[3XF #)~~fU|!+Q,nLxru1TwJ q7nS@v!__X4~0*<OI2iehfw2E^-ZXVD' );
define( 'LOGGED_IN_SALT',   '<5^q6`eH#yxbji#[AL0vz_lVf9p9Q~yR6g=NOp+HMsh}X`)/bn#pY:]2w%#x{Z9N' );
define( 'NONCE_SALT',       'iNg:/OB>/~422g={qS{bu8e0417e%)]}>FwKLZVP>7HGLRGW,/5oeQ;bC^b>N)y^' );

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
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
