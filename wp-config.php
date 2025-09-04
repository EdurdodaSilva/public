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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          '{P>+. !a]+LowR4)*?b5$<t__f7+9AyT}Bo*Rc8RBk.<An&9N16{<eT {gxs=2CX' );
define( 'SECURE_AUTH_KEY',   'M#xGHx|[`{r!f>.v6L/@=d32TmH_O%VwZ6xfe1JX]?&l:Q~y%H8!zYvYz:<sWk=g' );
define( 'LOGGED_IN_KEY',     ')],OO%X5[`{Uq~jYDoS,bQy?g#z2jUa+p{`z]0^R8^}Zhhu&Dyp3{~?75Ov1CLb~' );
define( 'NONCE_KEY',         'R*kUpb4|,Ko*Y*=d2;0Dt~d2uK(F)p/%l2kPZf^?H1b=d~ D|6%3zK&:Uk,{0QRY' );
define( 'AUTH_SALT',         'lKDC/o4>QTbuLkt]W|Nf}%Xpw-%C0CD5U5vBbxoU/L^$ac-Fx7/5[i]1TFF:MCJX' );
define( 'SECURE_AUTH_SALT',  '8q=EU`@=[6g|(f5eSZ0(`d?UL} fDaaYS0l[pxG9k`!<kfg@y*h$ !rens4@X6tL' );
define( 'LOGGED_IN_SALT',    'oJLUv]7M-Guq$Ek1|XsH@@G8)GF@S+IVG0(*:[}SHhf3lyd;gK$uVodDV)2?{TM/' );
define( 'NONCE_SALT',        'k--kx|Ax(fDeI,$n3[[/;Ai6A7Ue6kIPMF*49m3H6pg?>s1|96uK7n.QCN}ktCNR' );
define( 'WP_CACHE_KEY_SALT', ':@`N>@pA|`4KX:`PGXn1?-n9sLULzgv;2L~|kr&TC&),=4&]W=8ls]?*0+yv~h^U' );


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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
