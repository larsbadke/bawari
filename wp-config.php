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
define( 'DB_NAME', 'bawari' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'Stolberg1988' );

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
define( 'AUTH_KEY',         'J^}Thq5b*o90v3~/=VvTb2fILGVo?_9}qe2#`S/raL%+3=yG:)IS?`Cm1vz*5xV;' );
define( 'SECURE_AUTH_KEY',  'zxKL_+`h!C5uctuL7x]YLi_&Y4I_Ct`c/y759OE2%!^:9d>q}WJx1K7aVEdzY:~L' );
define( 'LOGGED_IN_KEY',    'aoj?>Om.nDy6W-?f$q0RKFXRK5hAAt7_7yV0N1)lH,w44e-_[>79GH/n=p}Q+%S9' );
define( 'NONCE_KEY',        'bQ}1o0kJS.IlWuV, T;]mr ]L4CtbJ$?@*mS18T}V=0|XpS?BSbTxIh9zoi6xm=l' );
define( 'AUTH_SALT',        'efy)spadsu}Y/?kglf6C(LW>GI8T}Y(=k 1y`DY)@X`>QAuMK4(i]Sh?=@5+JAdQ' );
define( 'SECURE_AUTH_SALT', 'V/(gW +SDP`2zpM!%r}1r=48}yK[`2luv<4UEg+x[-HDOyo1]88mnCZgf:7[UA/~' );
define( 'LOGGED_IN_SALT',   '4``*GV=`kLUzw*{E&N,thWzNP>h2^NX2hl=O3ySYhkQUEkAxD|67-Or4) /+$ ^g' );
define( 'NONCE_SALT',       'KsU|{EQJOv+]Tpm@!5o66t6{2Ys^$35-0|?MGfX?IB0Yxv6.8QPa@2w0xDuVMlFl' );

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
