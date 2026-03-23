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
define( 'DB_NAME', 'sj-design' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',         '/Qlaq>@t*2S,HZc)xb5gMq_#;icTY[}YTuy8C,cjVBfilDf}kOW.VfX(zFkg+B6R' );
define( 'SECURE_AUTH_KEY',  'a6g@!}1goM^sEj7H1nFu+[uTSE]/#6SyZb wX>Z_Y_TMAO&</|&2aR`J~S`?j$nE' );
define( 'LOGGED_IN_KEY',    '5_,Q~YZ`D?9py5q*4YAi!s3x9m,qaoDpklv0%q:Oy!m31cIxd05Y=s(A_-*-D~]V' );
define( 'NONCE_KEY',        'xUZcl^B-;iv(a,WYtU_BB*SscJ5Ud1iFF,fvB<ccY;MiO3j1BTl?NZfEF72`%#tM' );
define( 'AUTH_SALT',        '@#)L>Wq$p~xivQA%]bM;AA;^i@uazcT>kMmU6`^jBI%F/]d%AQwf0NyR$ eu5n/b' );
define( 'SECURE_AUTH_SALT', '0ytJ35ZI*c&b}a*@VLyzLbxsk~ip`}*rJmwXy[8-::d~UQZ+*ZpM[)hG+lz(YP-:' );
define( 'LOGGED_IN_SALT',   'b6Dm[yN=tha@rpb~Ih/:SMSu2qO*,3B-Kgjq0ka7]!y.Q8181miDred~=!C25MR!' );
define( 'NONCE_SALT',       '`]h[.gJO/:j>Fv2ic-p9;g`r+G@zDLpaV2wlMV-2o_pM7m5L$hnlc2SZrJM>o=G5' );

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
