<?php
if (!defined('ABSPATH')) {
    exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e('Skip to content', 'lilac-tool-library'); ?></a>
<header class="site-header">
    <div class="header-inner">
        <div class="brand">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" rel="home" aria-label="<?php echo esc_attr(get_bloginfo('name') ?: 'Lilac City Tool Library'); ?>">
                <svg class="brand-mark" viewBox="0 0 64 64" role="img" aria-labelledby="brand-mark-title">
                    <title id="brand-mark-title"><?php esc_html_e('Lilac City Tool Library logo', 'lilac-tool-library'); ?></title>
                    <circle cx="32" cy="32" r="30" fill="#d7c4f2"/>
                    <path d="M17 46 39 15l8 6-22 31h-8z" fill="#292632"/>
                    <path d="m35 18 7-9 12 9-7 9z" fill="#ffe28a" stroke="#292632" stroke-width="2"/>
                    <path d="M12 49h39" stroke="#292632" stroke-width="4" stroke-linecap="round"/>
                </svg>
                </a>
            <?php endif; ?>
            <a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php echo esc_html(get_bloginfo('name') ?: 'Lilac City Tool Library'); ?></a>
        </div>
        <nav class="site-nav" aria-label="<?php esc_attr_e('Main navigation', 'lilac-tool-library'); ?>">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container' => false,
                'fallback_cb' => 'wp_page_menu',
                'depth' => 1,
            ));
            ?>
        </nav>
    </div>
</header>
<main id="main-content" class="site-main">
