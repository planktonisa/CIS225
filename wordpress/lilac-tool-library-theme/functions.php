<?php
if (!defined('ABSPATH')) {
    exit;
}

function lilac_tool_library_setup()
{
    load_theme_textdomain('lilac-tool-library', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array(
        'height' => 80,
        'width' => 240,
        'flex-height' => true,
        'flex-width' => true,
    ));
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_editor_style('style.css');
    register_nav_menus(array(
        'primary' => __('Primary navigation', 'lilac-tool-library'),
    ));
}
add_action('after_setup_theme', 'lilac_tool_library_setup');

function lilac_tool_library_content_width()
{
    $GLOBALS['content_width'] = 1040;
}
add_action('after_setup_theme', 'lilac_tool_library_content_width', 0);
