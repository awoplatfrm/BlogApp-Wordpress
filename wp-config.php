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
define( 'DB_NAME', 'myproject2_db' );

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
define( 'AUTH_KEY',         '!B v[WpZ0afuqM/7C5:3.>F$87.w% <4v E)ca~GlJe}j0dG:)xZ7_;DQson[6fQ' );
define( 'SECURE_AUTH_KEY',  'vXkw&:~WbVGv]gLBD,3yjv~YO~[X2tJom,1Vv,yy$)sI|[h;nnx5SF8j.^Q?k;Kp' );
define( 'LOGGED_IN_KEY',    'rr@+YkM/r1WGvm[P]iV^-$AexWwH~cE>vzVlc0`}4[3Q`2DL^y3p%u  JH07iD1L' );
define( 'NONCE_KEY',        'IeHpV>Ar|d1+~YhcpDpfy^*Slzq#,IJ0JCd31DQN&qJS=A:Y=)Y6xMSXgFg/$|vK' );
define( 'AUTH_SALT',        'I-(/8r|4in_[#(z?b0oRgkY%o.K D}91B)jvi=w|+Idpe$l8b_63I<&JyGORz*P]' );
define( 'SECURE_AUTH_SALT', '+T|tz|T&QVuem0WN&SGqFFU/*iE~Gz<iq)>}W~2v&0;|jm~ZtTk>j-2[YGbI-;w/' );
define( 'LOGGED_IN_SALT',   '7r-9a*N@vB$cKxPSphI$]Hrt]4:.jePQ~Z9-:*b.TBe?{(M9u|rZ,mKHV2D(|`_.' );
define( 'NONCE_SALT',       'FAFr-FRCBu`2qKvsuq%%H}.&p2%,1|R_?U9(3j`,Ek+&AP:BS/3)e!z5@#+0N6Y&' );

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

define('FS_METHOD', 'direct');
