<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package amautamath
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'amautamath' ); ?></a>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'amautamath' ); ?></a>

    <header id="masthead" class="site-header mb-4">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark"> <div class="container">
                
                <a class="navbar-brand fw-bold" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    ∑ AmautaMath
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-menu" aria-controls="main-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="main-menu">
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'menu-1',
                            'menu_id'        => 'primary-menu',
                            'container'      => false, // Bootstrap ya es el contenedor
                            'menu_class'     => 'navbar-nav ms-auto', // ms-auto lo alinea a la derecha
                            'fallback_cb'    => '__return_false',
                            'items_wrap'     => '<ul id="%1$s" class="%2$s mb-2 mb-lg-0">%3$s</ul>',
                            // NOTA: Para que las clases de Bootstrap (nav-link) se apliquen a los <li> de WP,
                            // necesitarás una pequeña función extra o un walker, pero por ahora esto cargará la estructura base.
                        )
                    );
                    ?>
                </div>
            </div>
        </nav>
    </header>

    <div class="container"> 
        <div class="row">
