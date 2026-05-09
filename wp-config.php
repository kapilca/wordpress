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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'kapil' );

/** Database password */
define( 'DB_PASSWORD', 'trivedi' );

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
define( 'AUTH_KEY',          ']3[7w1e^5X0=qX]BHa=?{(Qi& 2G:7H,:daF4CzFyBT<Uff8O0/94F58TlOyMx_@' );
define( 'SECURE_AUTH_KEY',   ';@Ef_D[xR,rK`!=M.S#NOAYm)(-nHb{5f+Xvo6w,Y #}9+A:Yk9Jj]0]e`G;.=_N' );
define( 'LOGGED_IN_KEY',     '#UrTso7,e!M.B*xIOz?~7SBT!Xa0Z[cF8>W+oO?$P,oqX`hy09Y/;B*?gw){(Cy_' );
define( 'NONCE_KEY',         ',f_vhuzpaCp[W-Z(^@8M<p|~bARkMQ|Wo|$n-6([7lf;%7V!|tZAR:JXTA}~Qf*;' );
define( 'AUTH_SALT',         '7hJMzRyHE]xJ^<Diixq&Cn~+HYAJ>p 4`jVVZG/Hm.oNY`e!M,5{CiIg8(/26)^m' );
define( 'SECURE_AUTH_SALT',  'ldal`d-1B1Kbd)@JI4wX/SMi]QiW&H}o^w}~hhV5*@JT?r&)X~3T*r-MH7.3#?et' );
define( 'LOGGED_IN_SALT',    'rsZCiCC*uq{ZHi)6XcC6HZTSDVv7 ]s2w*7)dUxhCx;_x7;+!xYL_+{ BS;TwV;:' );
define( 'NONCE_SALT',        'Iva@P|RhRW0~:E29#Dy{y_@IiWVtO|n*r@t*z*nhh +3mJLh,F?amKFajJqbOibo' );
define( 'WP_CACHE_KEY_SALT', 'w400QJYfHpb/SGHWc$W6=vR*5kQLJ-jtr!6IqCIAYM17/AGEm(m;I+f7sPp2n~vz' );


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

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
