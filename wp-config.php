<?php
define( 'WP_CACHE', true );

/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'u707679173_C6Oc3' );

/** Database username */
define( 'DB_USER', 'u707679173_f79qJ' );

/** Database password */
define( 'DB_PASSWORD', 'YdAHWU1EOT' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          'K8knI#%dBvx?pdB&Z[7K?SpjqiD/-olO.e{4BD>oE1sVQ%X}a)W[h|f73!v ^-3q' );
define( 'SECURE_AUTH_KEY',   'C^uX78E;`?[m&}tuB&Ai8H8f7U Z8E1=DkM_%$|1$*MnRd. TXc93E].;.5f?U8g' );
define( 'LOGGED_IN_KEY',     ':&}AAcC E=i1y/_RZ=.-=oJt2a(#v+mde|j8^ qCj;i/91C%@cn]j7?syxH91ny=' );
define( 'NONCE_KEY',         'a3#UO]H@}A*V9oxO1n%Y8m;0L~Etyi6G&]P py,et{T=!qw5aT)u:i~U+M)cgqmx' );
define( 'AUTH_SALT',         'ws4F&LLE90|M P)Q=46Als0d7DsY%h^l;+QZ<!eUOsbllA5aO+lbLR5:Eo)kkFNb' );
define( 'SECURE_AUTH_SALT',  '7d;7$9P?:UJV|29(zjRsdw|fLNap>-%WmWA#0CqhL|B|8)c^&;(ZZe>M]9NvzPS_' );
define( 'LOGGED_IN_SALT',    'N_Yf:zet,^Or;_9_C{|c8~vA_fJq 8I7;M{dci2HWoa0;jg,Zx1su2W~NET[q#5X' );
define( 'NONCE_SALT',        'C?B(?j=q>FCO<f+u,1gi|^V(l<27Fj^7fWQ(7&;O;Gs)?AgHqCg2J<tuN4|F&0XJ' );
define( 'WP_CACHE_KEY_SALT', 'E#C}8]*w:yR$p5qm?}[7l=B<6I]#M~Q/X,cIY~:mBk`$AxtN3eZm(.SOVBH;%b0)' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', 'd827bff1c62be73231319620c1c7bb46' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
