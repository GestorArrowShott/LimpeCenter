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
define( 'DB_NAME', 'u663875193_8WDPq' );

/** Database username */
define( 'DB_USER', 'u663875193_ZRWbd' );

/** Database password */
define( 'DB_PASSWORD', 'gF3jJp2iBZ' );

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
define( 'AUTH_KEY',          't UO_qqv*MJ/CK3Ihcu.~A<:bwl6)lS?3mV0*xDm42HQ]3`73v y599}ed$~Hl5]' );
define( 'SECURE_AUTH_KEY',   'EUKUAYiY{Sm* np>!4sq^9tWRCsEM:Kyndqh 7gAL.~@qU$bv_9Wuh=Y%CLC`)E~' );
define( 'LOGGED_IN_KEY',     '.QRVu}&+jC7hPW+PWicOKXgVR69nUz{*U[E+HaK}f9;G^gix~O}.Y_<dP}eK<|n!' );
define( 'NONCE_KEY',         'p>UbQr_] $.ivL]XxG*zNj=fRG]H3Gn7,>FPzRG(h(b}krxV_MVN1zsX~G1eH;IF' );
define( 'AUTH_SALT',         'rLl3a;6A.|X-I/=Y2uz/)cK#)w*I>R[y0uDC8py1lx}H+jOYrzn!tZJyg}rj@*|L' );
define( 'SECURE_AUTH_SALT',  'yQd.nNROkNG$I4FrS~bS6i7RJbOjc<HFxusRC:y*E)`/JD(kzu0=7vDvaR`Cn=fu' );
define( 'LOGGED_IN_SALT',    '~d*LN[)xn@`hyH!D7{{-dnG}KY 4Z%i;QCq!8MO$X}u3Y{>KKQk6w>mo1&JQ&P%j' );
define( 'NONCE_SALT',        'IvE[2Ut>)V]D<we37kae/UevxHJc/seeEK~oF[UhRQRC<nyr06)LYaKzJfC{hz9$' );
define( 'WP_CACHE_KEY_SALT', 'H@d1m62dN+ Z&H!6$)8Lc0F&<_Ci1Qkqrw;&weNhs)j51B$~&MJnEk&e=3CE~@{9' );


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
define( 'COOKIEHASH', '79132c06e340d24506f747dfe291014d' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
