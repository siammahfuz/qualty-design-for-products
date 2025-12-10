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
define( 'DB_NAME', 'brandnstitch' );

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
define( 'AUTH_KEY',         ',FcG=WCs/dX:1!qSF25P(.ssP+RYW1Nwv=m.UzY`?fN*@M?f_[>-wF0+O1p23Y{w' );
define( 'SECURE_AUTH_KEY',  'JAtjpnG=:.Er9+9G1E%~q[X` D5,A)_3Uw63x2I>tn7$bQH#IJ|]&XjRM@Z_[D(R' );
define( 'LOGGED_IN_KEY',    '~[m:@|e%rI$8B}PlnzB!=6P_S14y4uJ/qH*z,F,ejPu|+&+Ss2Lu]$U{/TVi)J!#' );
define( 'NONCE_KEY',        'U<v`Jw]!(/ _%jjsHo.pO,U{iomiL]8MyE&[X/n-JDaWbMS$B<6eD{;q0POzh7k+' );
define( 'AUTH_SALT',        'ns@%:`OLm_%SD+T={{**pn?TT6I#)b;7| KSQUof+JaF[Oq[aIy&H$c)1fH?yl-8' );
define( 'SECURE_AUTH_SALT', 'ezRBV7AfCi!}zBD<s oYQlg+POKGc[r4W>7IKuecPOM6B(1~@~|{E>{X,uq6zT?z' );
define( 'LOGGED_IN_SALT',   '{R*z6t!cPPNk7+L]q!vNpj}?yT%SkwY4> *n1.ohY/@LS]?=u8NUI<D#M~6od4uZ' );
define( 'NONCE_SALT',       'Qx/PTHc-Vp>e???Hdrc)a*9*]<vsVvUg+`c>nx~wyOP2ex&v<26s;T50)O>4~,)l' );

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
