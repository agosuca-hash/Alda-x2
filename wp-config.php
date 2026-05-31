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
define( 'DB_NAME', 'Alda' );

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
define( 'AUTH_KEY',         'vq)B# ahi!&@c}a:0f>yq0lK~~;S3N)LMW@K 3bk8KPgl!IIj5w&_NuMzQ;2Z=xy' );
define( 'SECURE_AUTH_KEY',  'mD!Kss}3I$r$$!!|OsSYs7/.a8RvL!i_k[YJ$X4LvU-uEY@,b4J/K$Da!)~@H9x+' );
define( 'LOGGED_IN_KEY',    'S:@}P.lM03so;b,+qvW#GWXcD,j,uv}&|t9Cvs_AMYY/r)*pGsEmZ0QM!7?pp[#V' );
define( 'NONCE_KEY',        '[f;C7D7RE1+Vi FwU[|(4K*TCZ2%f_KU*X51^glQ/iYZ7Jj^0I..*JJdK:wqYEHu' );
define( 'AUTH_SALT',        'X{G6qDmjJ[ppF{}sj?lHwuvnO5t8j*70x}qMug~FchY7wGTZOBU Uj,+O?b<Tmpd' );
define( 'SECURE_AUTH_SALT', '$OQ~wMO;LSeS 3zIj_@ =(+B.#m7RBEq5{q$AL/i-&6&wSeQ+(`7rY(?&9`Ka, x' );
define( 'LOGGED_IN_SALT',   '<d D?[E+D(`pwVg7++C>2h1-_a6NXqGA-wfa6N Sm7NW1|?FP=`gcsMY@=;7P6|Y' );
define( 'NONCE_SALT',       'Oa]}~`]vNgezQw;XF((T:yj5V_{1DdXV({+j^as`{~d>QxA> ?*4.! 6L`6.0;-=' );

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
