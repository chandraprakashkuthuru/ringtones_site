<?php

// BEGIN Solid Security - Do not modify or remove this line
// Solid Security Config Details: 2
define( 'DISALLOW_FILE_EDIT', true ); // Disable File Editor - Security > Settings > WordPress Tweaks > File Editor
// END Solid Security - Do not modify or remove this line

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
define( 'DB_NAME', 'mysite_db' );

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

define('WP_ENVIRONMENT_TYPE', 'development');/**#@+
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
define( 'AUTH_KEY',         'ZZLT9WE=U&,e)P5^cL}w[BoW^W%ex6R2o=:=8(o-aB?o^a/Y(]^gM5]JS-D}8#ea' );
define( 'SECURE_AUTH_KEY',  'Id`C,Me7wG9#Qz:)9{@5HYcJ5z0^/Tnc|A$am[X*2~}mcQX>z*?!IbWhHQ-1zMGG' );
define( 'LOGGED_IN_KEY',    '?ee[_b2db]`O[=|ZKI},@^W&unQ,9j$`*G.w Vr]^-Od(zkMnY)VC6yYMIFZ:V$[' );
define( 'NONCE_KEY',        '_}RvuZE|]VpP<@x_4ZS$zhnGf+{%hQ}z`quwUe>yN4Uo]Ipe<(otdW_.kl&wU* ^' );
define( 'AUTH_SALT',        'do.COY[Fk!x<*aa51%4XgMr67qrw0B(wW[[A[&UajruMw7h)*{:]*1fUc=|yJGuY' );
define( 'SECURE_AUTH_SALT', 'I.|p{WbXmmcTftj]n_ZpHW4K~wa=U|K,tY%~R[SVSSPGG7.)AgWbV66Xd]8aotLk' );
define( 'LOGGED_IN_SALT',   '$,G-EhOWH`|@ady~l$!Wre!bjkZGI4/e-y-$/GX%Hv2am<,^}Uu6Zb#5M_FoA<ba' );
define( 'NONCE_SALT',       'gM(5dD!3G[Z|1,3LDW,[bIzoLLy=Zf9:g~G3u;`&|dQxE98}!7l`>e3sG&?dj}1r' );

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
