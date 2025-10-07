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
define( 'DB_NAME', 'db_inkofikaa' );

/** Database username */
define( 'DB_USER', 'inkofikaa' );

/** Database password */
define( 'DB_PASSWORD', 'ft4&v}xULs_w' );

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
define( 'AUTH_KEY',         'opg?0Pw[57&7 !|q`C2+H=YfpRywZ;ODuOQ)>b.O`v;S&)8~cA##|:],g!Lnz1oC' );
define( 'SECURE_AUTH_KEY',  'YR}+,h{*01eg+t(^gxc?-2;r&|`fvGo+uxbkbS6ugWYLg!n2-^d/BR,,S6z!jaek' );
define( 'LOGGED_IN_KEY',    'r[R;#IC3C&z08c?1Y5^HiCD*nC$l/dZ=i(o`wSXf1twY5ZIP;!}1-:IheW4=FeOy' );
define( 'NONCE_KEY',        '=ZQH5Bfj#bE[sOXN+h2sz(1Sc8>;b*riXL#w)fxdL$_wF0I-[=1C5gl*5r*WK3z ' );
define( 'AUTH_SALT',        'iMZ;9k|4;TOAt5esi5MMA$}u~=aIE[|*H*]u(4E/{ia)W2 4<nkZyr)Ip_4oF5l8' );
define( 'SECURE_AUTH_SALT', '{:#DtI)/DYJ#,cOL21Xz]N!y@2MC@~|;~/ZFfG,z|Ssz8VIKl_j6F91RJzv[F]K>' );
define( 'LOGGED_IN_SALT',   'Y:|FdUa!Qjpi0?A3d:WL,NiKE7Sj</T*b%=%,TiI2H~wCG)3RP_gx%^i_j9<U&)$' );
define( 'NONCE_SALT',       'a]Lj_HVrCQJlf?0~.(=:w_D5#BEDe+N#|[!H.4yE?l.Q90S!=~>gzn#y$uk}N-Pr' );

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
