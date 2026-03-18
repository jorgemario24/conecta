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
define( 'DB_NAME', 'conecta' );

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
define( 'AUTH_KEY',         '[@1.+SKeMiy%n=sa[n*3/;w ?v(l4Pn[ cZtR%#BfZ(!v.$bU5cO__=cBGN6%&ay' );
define( 'SECURE_AUTH_KEY',  'QBHF |OG-i1$dmSV)?4L0Ygwd*;MG-yIw97f;~Zb|Y4|HJj{^mwA!#<mq&hrpw%1' );
define( 'LOGGED_IN_KEY',    '[Na6U?rv^_)Us3!naX`N3u|[hL^2 yR/`wp -+1<.6#AKqn{iv<VZ{8^SRuCw231' );
define( 'NONCE_KEY',        'j)sbB&pH`PyvLE{{.vn9m/oBw$cU}8[[[V59g>T3eJdW=.qz^%f@f?6u8Al:*7:Y' );
define( 'AUTH_SALT',        '.1DZvm[+}6|%q:4TSLnt[&t+^Ct]|%v~Oe8XQmz#Kbs)Nxk[S9{zV%;XSO?!B[M-' );
define( 'SECURE_AUTH_SALT', '*~D`Un[2)fWUIhRZRZU<O+.R[hzbjw]F;,#O~7k_[LtVRC!$R9Hf^EQi6WHEc(S_' );
define( 'LOGGED_IN_SALT',   'CG`Zr~R=p!<`h;bH/I]Ym@7;tCB|y7NF.2={&v]yt&x}tU~TiK;WTeehS1o{^1F9' );
define( 'NONCE_SALT',       'YgdXkdaW7A&09@!!,_5{[UMsn0B;`i7xC]ip3#^icZ1NzC8IX;*yIkCY!V-Rc_mf' );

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
