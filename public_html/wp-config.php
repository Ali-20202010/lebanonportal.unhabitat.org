<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the
 * installation. You don't have to use the web site, you can
 * copy this file to "wp-config.php" and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://codex.wordpress.org/Editing_wp-config.php
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define('WP_CACHE', true);
define( 'WPCACHEHOME', '/home/u528036666/domains/lebanonportal.unhabitat.org/public_html/wp-content/plugins/wp-super-cache/' );
define( 'DB_NAME', 'u528036666_gAIEy' );

/** MySQL database username */
define( 'DB_USER', 'u528036666_9bmvh' );

/** MySQL database password */
define( 'DB_PASSWORD', 'aLwv3zZ0aG' );

/** MySQL hostname */
define( 'DB_HOST', 'mysql' );

/** Database Charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The Database Collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',          'q#)+&aA?J,pv>C}-e%WI(zwIBy.[wN p8E  `R.lIR2DIt%WXOagQ0D|-ItH5d}C' );
define( 'SECURE_AUTH_KEY',   'uBf?{z;k@RU?eO}*y*%XyGFTva[y+S{nFlaCcw,].s~~`,eV59uf$nwPC/llVdu9' );
define( 'LOGGED_IN_KEY',     'nPJ%OYKBg.8l*XFERTOT(^qlhdhM4?nEK|I`4)Qw1<5F^BYOGqqpq6wOW?6`c*x<' );
define( 'NONCE_KEY',         '+FmXYVUeHcM{VlVQe9iE|o$Q`:=_#+JU}W0T8qFbw3fY!<_B6+%DE(;9,d:!Hf4^' );
define( 'AUTH_SALT',         '*h:I|&Jw#3a=3p>F%F:Y8TV?r!?&B{i|0cfDC{m^Svfvs^4IQ_iIX9}1!LP$ID}d' );
define( 'SECURE_AUTH_SALT',  '-,{gtXztT*EIoLG+(1$CZCl0W =l#]IDz}{3R%*v[0~7?Spq)TEK&I3m]W`ttWA,' );
define( 'LOGGED_IN_SALT',    '#1-BN+fPsJ?0S5D>q<nhZ`bKG2gmrG)b]O(OtWHZ7ja<X$PWAgRJ$H+{Q4WUU#qS' );
define( 'NONCE_SALT',        'p@X.ugbfwL|j^0-J_J|O* x$4qP(C5TtG731el1Tsapk7)Qk*xJB{wW(C%8V5U?@' );
define( 'WP_CACHE_KEY_SALT', '.PGc<rQn8h_=m,_*JU+69$QVX#RJ+V693|:WR5X/|kF(z_] *wKJ&nu}USWx ]^(' );

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';




/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __FILE__ ) . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';