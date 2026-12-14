<?php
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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          'hm<qDS,:C0M>Bol.|NC$l=KfNu($_$/be{bW.nw(6)}W4WA8ARlp3L#dtmxW(@*l' );
define( 'SECURE_AUTH_KEY',   'BM#6v4JO)26ky1Fc<?Lm43>Ci^1Y$~hH!77}E|G~^P%KP3XR3$ZJ#l2y_xh}63&;' );
define( 'LOGGED_IN_KEY',     's)-qTH7Gv<IF]^fR9uHIO7<>5:,@!*9>w)??UO%2I?@Q+_amo{PEHu_AwrKg0bb}' );
define( 'NONCE_KEY',         '`]D~Mwm15dLUG|VdD|rJx%KDDjb?@KR:fs{#@k><t:A4%KC43gTQ$@.b@(%yL}l-' );
define( 'AUTH_SALT',         '?v4Ky:^^-uQHk>,[:BF>x1xa>knUd=epT]lSl.>n^h;GWH^q6R(i($$rHKVD0|G/' );
define( 'SECURE_AUTH_SALT',  '59AMLF^t,U;l5rc:P!ck:)ZEKw8!KobE|`OSH_ZV/+i XH~=~8la4FWSKN*XdvBL' );
define( 'LOGGED_IN_SALT',    ']!vo3w;RV$-w-DNZ,p%11YY!:Jjm+p[7eo^BNd,Kn4Ib{;R#YfaGX*w@^xM(z}G,' );
define( 'NONCE_SALT',        'Yx(ueU,hDs+Vz.Yvpoi,{({ak=LTd&?f&(h}>1q`3k+}~0PVGdlOx@C.kB_#*4>B' );
define( 'WP_CACHE_KEY_SALT', '&qd`0H:W%Mc{eG*YuUinu#]L/mi@p;92t!okis]Am|27qr%u7r{8bz#v5+Z7/VNk' );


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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
