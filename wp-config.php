<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'shrihan_fashion' );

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
define( 'AUTH_KEY',         'Ln0U/ U*}AGSo&U}44G?VAQ,SVh[JrZ]c|(s&Y`pz2Xw/wpcy{`u^B:oMSF@v-1u' );
define( 'SECURE_AUTH_KEY',  'eac45e(7i1(3A&]bo!:ho$vsI[9-?e[$Pmo@1ne(z:wbd8Jb< U7bQLTTwn wDd`' );
define( 'LOGGED_IN_KEY',    'Ix73UV|E2QVhGvW_n)l7ii Lb}1~Qy6R}<CJ9 DYSlas`j(nmm$UAtp;`4K-(XMK' );
define( 'NONCE_KEY',        ')GV/0TIe9~NnOTi@oZDUZ}vb0bU<^}sB[A9{q}|aLeHpIo=;k7khyec~pupmD,>t' );
define( 'AUTH_SALT',        '(r?y|)l3}(X_]:VffjrfIgMfUpOvUUT4UMO1qgfNQAQ?;GpyU^%)aO<rXVB1_M1l' );
define( 'SECURE_AUTH_SALT', 'CJnmr0SlfRp^+7Lb)tb{L%`}E|ZtC^Zx0h(!(/:m2Z>8Ztel)_1_R~1A)8RV4TUj' );
define( 'LOGGED_IN_SALT',   'C`_4mzSd|b_C~!!#[CT.zP`$esF=KWd*`b{9X67KW{Z;ay?o]bUs[Pg?j3MIL0C$' );
define( 'NONCE_SALT',       '62i>le&[+oXFVo<t]n95b&no8?JI-_9siqibx;{Ub_YWiUWM{GLv4(EAB8XD$Ad:' );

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
