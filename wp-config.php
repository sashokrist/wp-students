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
define( 'DB_NAME', 'students' );

/** Database username */
define( 'DB_USER', 'admin' );

/** Database password */
define( 'DB_PASSWORD', 'Strong_Admin_Passw0rd!' );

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
define( 'AUTH_KEY',         'U|$KpNsU~6_q-%:4vaUJv{p{C&ah.U[,$~Py.NfY|B`w(h?h*aD4<ws@Hdd]f]~;' );
define( 'SECURE_AUTH_KEY',  '&;:i`vko+>qWo-1falgMnk&-EA7WuX+!({)K4Gk-uAemM#_Dml&|:vyQl-xp]8RW' );
define( 'LOGGED_IN_KEY',    '_MJFZ%?TJROP3E}o1Mw#K[S$3)].k:Ys_,ghI0GG1:=|gb?YL;.a~n#7b4[z;w_e' );
define( 'NONCE_KEY',        'EEb]oS1U2woYRr-TCHz~@^n8E-;LuKRzev$6gBJ1`F5!j9io!TW54ap)Sp:O6nc@' );
define( 'AUTH_SALT',        's{(ECGzj!Yn[_Z CyDc~JcF[S_Y;4a1k&tGt<k69?3d4P?wgMjua[N WIIuU{xVf' );
define( 'SECURE_AUTH_SALT', 'rcReD2)5O>fLrG&:?Cn0RNV^-@^=v-cXJ&X)phxg%|_DRpRZ~uiF_K.A:fqs[}P8' );
define( 'LOGGED_IN_SALT',   'd>gDCmo&YQXxH<b&pp[O+;3Ie=#1kGCky/afT[hES Mh}{Tkw?^ho 5aD&Qa&Gg;' );
define( 'NONCE_SALT',       '/h8UnTiHy299U[$[i>Jm?v4JD$FJoY@l.9W^}nW[yf4D^Tt[l$LSPD#QV:F1J&![' );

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
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
define( 'SCRIPT_DEBUG', true );
define( 'SAVEQUERIES', true );

/* Add any custom values between this line and the "stop editing" line. */

// Disable FTP credentials prompt for plugin/theme installation
define('FS_METHOD', 'direct');

// Alternative: If direct method doesn't work, you can also try:
// define('FTP_HOST', 'localhost');
// define('FTP_USER', 'your-username');
// define('FTP_PASS', 'your-password');
// define('FTP_SSL', false);

// Suppress translation loading errors from third-party plugins
// define('WP_DEBUG_DISPLAY', false);
// define('WP_DEBUG_LOG', true);

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';