<?php
/**
 * Plugin Name: Lilac City Tool Library
 * Description: Editable tool and event catalogs, signup forms, and a community board for the Lilac City Tool Library.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: CIS225 Student
 * Text Domain: lilac-tool-library
 */
if (!defined('ABSPATH')) {
    exit;
}

define('LCTL_VERSION', '1.0.0');
define('LCTL_PATH', plugin_dir_path(__FILE__));
define('LCTL_URL', plugin_dir_url(__FILE__));

function lctl_register_content_types()
{
    register_post_type('lctl_tool', array(
        'labels' => array(
            'name' => __('Tools', 'lilac-tool-library'),
            'singular_name' => __('Tool', 'lilac-tool-library'),
            'add_new_item' => __('Add New Tool', 'lilac-tool-library'),
            'edit_item' => __('Edit Tool', 'lilac-tool-library'),
        ),
        'public' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-hammer',
        'has_archive' => false,
        'rewrite' => array('slug' => 'library-tool'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
    ));

    register_taxonomy('lctl_tool_category', 'lctl_tool', array(
        'labels' => array(
            'name' => __('Tool Categories', 'lilac-tool-library'),
            'singular_name' => __('Tool Category', 'lilac-tool-library'),
        ),
        'public' => true,
        'show_in_rest' => true,
        'hierarchical' => true,
    ));

    register_post_type('lctl_event', array(
        'labels' => array(
            'name' => __('Events', 'lilac-tool-library'),
            'singular_name' => __('Event', 'lilac-tool-library'),
            'add_new_item' => __('Add New Event', 'lilac-tool-library'),
            'edit_item' => __('Edit Event', 'lilac-tool-library'),
        ),
        'public' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-calendar-alt',
        'has_archive' => false,
        'rewrite' => array('slug' => 'library-event'),
        'supports' => array('title', 'editor', 'excerpt'),
    ));

    register_post_type('lctl_board_post', array(
        'labels' => array(
            'name' => __('Community Board Posts', 'lilac-tool-library'),
            'singular_name' => __('Community Board Post', 'lilac-tool-library'),
        ),
        'public' => false,
        'show_ui' => true,
        'show_in_rest' => false,
        'menu_icon' => 'dashicons-format-chat',
        'supports' => array('title', 'editor'),
    ));
}
add_action('init', 'lctl_register_content_types');

function lctl_register_meta()
{
    $common = array(
        'type' => 'string',
        'single' => true,
        'show_in_rest' => true,
        'sanitize_callback' => 'sanitize_text_field',
        'auth_callback' => function () {
            return current_user_can('edit_posts');
        },
    );
    register_post_meta('lctl_tool', '_lctl_condition', $common);
    register_post_meta('lctl_tool', '_lctl_loan_length', $common);
    register_post_meta('lctl_tool', '_lctl_featured_month', array_merge($common, array(
        'type' => 'boolean',
        'sanitize_callback' => 'rest_sanitize_boolean',
    )));
    register_post_meta('lctl_event', '_lctl_event_date', $common);
    register_post_meta('lctl_event', '_lctl_event_time', $common);
}
add_action('init', 'lctl_register_meta');

function lctl_add_meta_boxes()
{
    add_meta_box('lctl-tool-details', __('Tool details', 'lilac-tool-library'), 'lctl_tool_meta_box', 'lctl_tool', 'normal', 'default');
    add_meta_box('lctl-event-details', __('Event details', 'lilac-tool-library'), 'lctl_event_meta_box', 'lctl_event', 'normal', 'default');
}
add_action('add_meta_boxes', 'lctl_add_meta_boxes');

function lctl_tool_meta_box($post)
{
    wp_nonce_field('lctl_save_meta', 'lctl_meta_nonce');
    ?>
    <p><label for="lctl_condition"><?php esc_html_e('Condition (for example, Good or Like New)', 'lilac-tool-library'); ?></label><br>
        <input class="widefat" id="lctl_condition" name="lctl_condition" value="<?php echo esc_attr(get_post_meta($post->ID, '_lctl_condition', true)); ?>"></p>
    <p><label for="lctl_loan_length"><?php esc_html_e('Loan length (for example, 7 days)', 'lilac-tool-library'); ?></label><br>
        <input class="widefat" id="lctl_loan_length" name="lctl_loan_length" value="<?php echo esc_attr(get_post_meta($post->ID, '_lctl_loan_length', true)); ?>"></p>
    <p><label><input type="checkbox" name="lctl_featured_month" value="1" <?php checked(get_post_meta($post->ID, '_lctl_featured_month', true), '1'); ?>>
        <?php esc_html_e('Feature this as the Tool of the Month', 'lilac-tool-library'); ?></label></p>
    <p><?php esc_html_e('Add a description in the editor, choose a category, and set a Featured image for this tool.', 'lilac-tool-library'); ?></p>
    <?php
}

function lctl_event_meta_box($post)
{
    wp_nonce_field('lctl_save_meta', 'lctl_meta_nonce');
    ?>
    <p><label for="lctl_event_date"><?php esc_html_e('Event date', 'lilac-tool-library'); ?></label><br>
        <input type="date" id="lctl_event_date" name="lctl_event_date" value="<?php echo esc_attr(get_post_meta($post->ID, '_lctl_event_date', true)); ?>"></p>
    <p><label for="lctl_event_time"><?php esc_html_e('Start time', 'lilac-tool-library'); ?></label><br>
        <input type="text" id="lctl_event_time" name="lctl_event_time" value="<?php echo esc_attr(get_post_meta($post->ID, '_lctl_event_time', true)); ?>" placeholder="10:00 a.m."></p>
    <p><?php esc_html_e('Write the event description in the editor below.', 'lilac-tool-library'); ?></p>
    <?php
}

function lctl_save_meta($post_id)
{
    if (!isset($_POST['lctl_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['lctl_meta_nonce'])), 'lctl_save_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (get_post_type($post_id) === 'lctl_tool') {
        foreach (array('lctl_condition' => '_lctl_condition', 'lctl_loan_length' => '_lctl_loan_length') as $field => $meta_key) {
            if (isset($_POST[$field])) {
                update_post_meta($post_id, $meta_key, sanitize_text_field(wp_unslash($_POST[$field])));
            }
        }
        update_post_meta($post_id, '_lctl_featured_month', isset($_POST['lctl_featured_month']) ? '1' : '0');
    }

    if (get_post_type($post_id) === 'lctl_event') {
        if (isset($_POST['lctl_event_date'])) {
            $date = sanitize_text_field(wp_unslash($_POST['lctl_event_date']));
            $date_parts = explode('-', $date);
            $valid_date = count($date_parts) === 3
                && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)
                && checkdate((int) $date_parts[1], (int) $date_parts[2], (int) $date_parts[0]);
            if ($date === '' || $valid_date) {
                update_post_meta($post_id, '_lctl_event_date', $date);
            }
        }
        if (isset($_POST['lctl_event_time'])) {
            update_post_meta($post_id, '_lctl_event_time', sanitize_text_field(wp_unslash($_POST['lctl_event_time'])));
        }
    }
}
add_action('save_post', 'lctl_save_meta');

function lctl_activate()
{
    lctl_register_content_types();
    lctl_seed_site_content();
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'lctl_activate');

function lctl_seed_site_content()
{
    $page_definitions = array(
        'home' => array(
            'title' => 'Home',
            'content' => '<!-- wp:html --><section class="hero-panel"><h1>Borrow a tool. Build something good.</h1><p>Neighbors helping neighbors make, repair, and grow. The Lilac City Tool Library makes useful tools affordable and accessible to everyone in our community.</p><div class="hero-actions"><a class="button-link" href="/tool-catalog/">Explore the tool catalog</a><a class="button-link" href="/membership/">Join the library</a></div></section><!-- /wp:html --><!-- wp:heading --><h2 class="wp-block-heading">A library for making things happen</h2><!-- /wp:heading --><!-- wp:paragraph --><p>We share tools, practical skills, and a little extra confidence. Borrow what you need for a project, return it when you are done, and help keep good equipment in circulation for the next neighbor.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class="wp-block-heading">Tool of the Month</h2><!-- /wp:heading --><!-- wp:shortcode -->[lctl_tool_of_month]<!-- /wp:shortcode --><!-- wp:heading --><h2 class="wp-block-heading">There is a place for you here</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Become a member, share your skills as a volunteer, or stop by a workshop to meet the community. Reduced-cost memberships are available.</p><!-- /wp:paragraph --><!-- wp:buttons --><div class="wp-block-buttons"><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/events/">See upcoming events</a></div><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/volunteer-donate/">Volunteer or donate</a></div></div><!-- /wp:buttons -->',
        ),
        'tool-catalog' => array(
            'title' => 'Tool Catalog',
            'content' => '<!-- wp:paragraph --><p>Browse the collection by category. Each listing shows a tool description, its current condition, and how long you can borrow it. Ask us about availability before planning a project.</p><!-- /wp:paragraph --><!-- wp:shortcode -->[lctl_tool_catalog]<!-- /wp:shortcode -->',
        ),
        'membership' => array(
            'title' => 'Membership',
            'content' => '<!-- wp:paragraph --><p>Membership keeps shared tools in good repair and makes borrowing possible for the whole community. Choose the option that works for you; there is no online payment on this site.</p><!-- /wp:paragraph --><!-- wp:columns --><div class="wp-block-columns"><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Standard — $30</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Annual membership for community members who can pay the standard rate.</p><!-- /wp:paragraph --></div><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Reduced-cost — $10</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Annual membership at a lower rate. No explanation or proof is needed.</p><!-- /wp:paragraph --></div></div><!-- /wp:columns --><!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Request a membership</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Send a request and the library team will follow up with next steps. This form does not collect payment.</p><!-- /wp:paragraph --><!-- wp:shortcode -->[lctl_membership_form]<!-- /wp:shortcode -->',
        ),
        'volunteer-donate' => array(
            'title' => 'Volunteer & Donate',
            'content' => '<!-- wp:heading --><h2 class="wp-block-heading">Share your time and skills</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Help welcome members, care for tools, lead a workshop, or lend a hand at a community event. Tell us what you enjoy doing and we will be in touch.</p><!-- /wp:paragraph --><!-- wp:shortcode -->[lctl_volunteer_form]<!-- /wp:shortcode --><!-- wp:heading --><h2 class="wp-block-heading">Support the library</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Donations of useful, working tools help the collection grow. Online donations are not set up yet, so please contact the library team to arrange a tool donation. No payment is taken on this site.</p><!-- /wp:paragraph --><!-- wp:paragraph --><p><a class="button-link" href="/community-board/">Connect with the community</a></p><!-- /wp:paragraph -->',
        ),
        'events' => array(
            'title' => 'Events & Workshops',
            'content' => '<!-- wp:paragraph --><p>Learn a new skill, meet your neighbors, and get more from the tools you borrow. Event details are maintained by the library team.</p><!-- /wp:paragraph --><!-- wp:shortcode -->[lctl_events]<!-- /wp:shortcode -->',
        ),
        'community-board' => array(
            'title' => 'Community Board',
            'content' => '<!-- wp:paragraph --><p>Share a project idea, ask a neighbor for a tip, or celebrate something you made. Please keep posts kind, useful, and community-minded. Posts are publicly visible.</p><!-- /wp:paragraph --><!-- wp:shortcode -->[lctl_community_board]<!-- /wp:shortcode -->',
        ),
    );

    $page_ids = array();
    foreach ($page_definitions as $slug => $page) {
        $existing = get_page_by_path($slug, OBJECT, 'page');
        if ($existing) {
            $page_ids[$slug] = $existing->ID;
            continue;
        }
        $page_id = wp_insert_post(array(
            'post_type' => 'page',
            'post_status' => 'publish',
            'post_title' => $page['title'],
            'post_name' => $slug,
            'post_content' => $page['content'],
        ), true);
        if (is_wp_error($page_id)) {
            wp_die(esc_html($page_id->get_error_message()));
        }
        $page_ids[$slug] = $page_id;
    }

    if (isset($page_ids['home'])) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $page_ids['home']);
    }

    $terms = array('Hand Tools', 'Power Tools', 'Garden Tools');
    foreach ($terms as $term_name) {
        if (!term_exists($term_name, 'lctl_tool_category')) {
            wp_insert_term($term_name, 'lctl_tool_category');
        }
    }

    $tools = array(
        array('Claw Hammer', 'A dependable hammer for framing, small repairs, and everyday projects.', 'Hand Tools', 'Good', '7 days', 'hammer'),
        array('Tape Measure', 'A sturdy 25-foot tape measure for accurate cuts and confident planning.', 'Hand Tools', 'Like New', '7 days', 'tape-measure'),
        array('Hand Saw', 'A versatile hand saw for making clean cuts without power.', 'Hand Tools', 'Good', '7 days', 'hand-saw'),
        array('Cordless Drill', 'A rechargeable drill for fastening and drilling holes around the home.', 'Power Tools', 'Good', '3 days', 'cordless-drill'),
        array('Circular Saw', 'A handheld circular saw for straight cuts in lumber and sheet goods.', 'Power Tools', 'Good', '3 days', 'circular-saw'),
        array('Garden Rake', 'A sturdy bow rake for leveling soil, spreading mulch, and tidying beds.', 'Garden Tools', 'Like New', '7 days', 'garden-rake'),
    );
    foreach ($tools as $index => $tool) {
        $existing_tool = get_page_by_path(sanitize_title($tool[0]), OBJECT, 'lctl_tool');
        if ($existing_tool) {
            continue;
        }
        $tool_id = wp_insert_post(array(
            'post_type' => 'lctl_tool',
            'post_status' => 'publish',
            'post_title' => $tool[0],
            'post_name' => sanitize_title($tool[0]),
            'post_content' => $tool[1],
        ), true);
        if (is_wp_error($tool_id)) {
            wp_die(esc_html($tool_id->get_error_message()));
        }
        update_post_meta($tool_id, '_lctl_condition', $tool[3]);
        update_post_meta($tool_id, '_lctl_loan_length', $tool[4]);
        update_post_meta($tool_id, '_lctl_featured_month', $index === 0 ? '1' : '0');
        wp_set_object_terms($tool_id, $tool[2], 'lctl_tool_category');
        update_post_meta($tool_id, '_lctl_image_slug', $tool[5]);
    }

    $events = array(
        array('Fix-It Basics: Small Home Repairs', 'Learn how to choose the right hand tool and tackle simple household fixes safely.', '2026-12-12', '10:00 a.m.'),
        array('Garden Bed Prep Workshop', 'Get hands-on practice with garden tools and plan a healthy bed for the next growing season.', '2026-12-19', '1:00 p.m.'),
        array('Drill & Driver 101', 'A beginner-friendly introduction to drill bits, safe handling, and common fastening jobs.', '2026-12-26', '11:00 a.m.'),
    );
    foreach ($events as $event) {
        if (get_page_by_path(sanitize_title($event[0]), OBJECT, 'lctl_event')) {
            continue;
        }
        $event_id = wp_insert_post(array(
            'post_type' => 'lctl_event',
            'post_status' => 'publish',
            'post_title' => $event[0],
            'post_name' => sanitize_title($event[0]),
            'post_content' => $event[1],
        ), true);
        if (is_wp_error($event_id)) {
            wp_die(esc_html($event_id->get_error_message()));
        }
        update_post_meta($event_id, '_lctl_event_date', $event[2]);
        update_post_meta($event_id, '_lctl_event_time', $event[3]);
    }

    $menu = wp_get_nav_menu_object('Lilac City Main Menu');
    if (!$menu) {
        $menu_id = wp_create_nav_menu('Lilac City Main Menu');
        if (is_wp_error($menu_id)) {
            wp_die(esc_html($menu_id->get_error_message()));
        }
        foreach (array('home', 'tool-catalog', 'membership', 'volunteer-donate', 'events', 'community-board') as $slug) {
            if (isset($page_ids[$slug])) {
                wp_update_nav_menu_item($menu_id, 0, array(
                    'menu-item-object-id' => $page_ids[$slug],
                    'menu-item-object' => 'page',
                    'menu-item-type' => 'post_type',
                    'menu-item-status' => 'publish',
                ));
            }
        }
        $locations = get_theme_mod('nav_menu_locations', array());
        $locations['primary'] = $menu_id;
        set_theme_mod('nav_menu_locations', $locations);
    }
}

function lctl_enqueue_styles()
{
    wp_enqueue_style('lctl-components', LCTL_URL . 'assets/css/components.css', array(), LCTL_VERSION);
}
add_action('wp_enqueue_scripts', 'lctl_enqueue_styles');

function lctl_card_image($post_id)
{
    if (has_post_thumbnail($post_id)) {
        return get_the_post_thumbnail($post_id, 'medium_large', array('class' => 'lctl-tool-image'));
    }
    $slug = get_post_meta($post_id, '_lctl_image_slug', true);
    $allowed = array('hammer', 'tape-measure', 'hand-saw', 'cordless-drill', 'circular-saw', 'garden-rake');
    if (!in_array($slug, $allowed, true)) {
        $slug = 'hammer';
    }
    return sprintf(
        '<img class="lctl-tool-image" src="%s" alt="%s" loading="lazy">',
        esc_url(LCTL_URL . 'assets/images/' . $slug . '.svg'),
        esc_attr(get_the_title($post_id))
    );
}

function lctl_tool_card($post_id)
{
    $condition = get_post_meta($post_id, '_lctl_condition', true);
    $loan_length = get_post_meta($post_id, '_lctl_loan_length', true);
    ob_start();
    ?>
    <article class="lctl-card">
        <?php echo wp_kses_post(lctl_card_image($post_id)); ?>
        <div class="lctl-card-body">
            <h3><?php echo esc_html(get_the_title($post_id)); ?></h3>
            <div><?php echo wp_kses_post(apply_filters('the_content', get_post_field('post_content', $post_id))); ?></div>
            <p>
                <?php if ($condition !== '') : ?><span class="lctl-badge"><?php echo esc_html(sprintf(__('Condition: %s', 'lilac-tool-library'), $condition)); ?></span><?php endif; ?>
                <?php if ($loan_length !== '') : ?><span class="lctl-badge"><?php echo esc_html(sprintf(__('Loan: %s', 'lilac-tool-library'), $loan_length)); ?></span><?php endif; ?>
            </p>
        </div>
    </article>
    <?php
    return ob_get_clean();
}

function lctl_tool_of_month_shortcode()
{
    $query = new WP_Query(array(
        'post_type' => 'lctl_tool',
        'post_status' => 'publish',
        'posts_per_page' => 1,
        'meta_key' => '_lctl_featured_month',
        'meta_value' => '1',
    ));
    if (!$query->have_posts()) {
        return '<p>' . esc_html__('Our next Tool of the Month will be announced soon.', 'lilac-tool-library') . '</p>';
    }
    $query->the_post();
    $html = '<div class="lctl-grid lctl-featured-tool">' . lctl_tool_card(get_the_ID()) . '</div>';
    wp_reset_postdata();
    return $html;
}
add_shortcode('lctl_tool_of_month', 'lctl_tool_of_month_shortcode');

function lctl_tool_catalog_shortcode()
{
    $terms = get_terms(array('taxonomy' => 'lctl_tool_category', 'hide_empty' => true));
    if (is_wp_error($terms) || empty($terms)) {
        return '<p>' . esc_html__('The tool catalog is being updated. Please check back soon.', 'lilac-tool-library') . '</p>';
    }
    ob_start();
    foreach ($terms as $term) :
        $query = new WP_Query(array(
            'post_type' => 'lctl_tool',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'orderby' => 'title',
            'order' => 'ASC',
            'tax_query' => array(array(
                'taxonomy' => 'lctl_tool_category',
                'field' => 'term_id',
                'terms' => $term->term_id,
            )),
        ));
        if ($query->have_posts()) :
            ?>
            <section class="lctl-tool-category">
                <h2><?php echo esc_html($term->name); ?></h2>
                <div class="lctl-grid">
                    <?php while ($query->have_posts()) : $query->the_post(); ?>
                        <?php echo lctl_tool_card(get_the_ID()); ?>
                    <?php endwhile; ?>
                </div>
            </section>
            <?php
        endif;
        wp_reset_postdata();
    endforeach;
    return ob_get_clean();
}
add_shortcode('lctl_tool_catalog', 'lctl_tool_catalog_shortcode');

function lctl_events_shortcode()
{
    $query = new WP_Query(array(
        'post_type' => 'lctl_event',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'meta_key' => '_lctl_event_date',
        'orderby' => 'meta_value',
        'order' => 'ASC',
        'meta_query' => array(array(
            'key' => '_lctl_event_date',
            'value' => current_time('Y-m-d'),
            'compare' => '>=',
            'type' => 'DATE',
        )),
    ));
    if (!$query->have_posts()) {
        return '<p>' . esc_html__('No upcoming events are listed right now. Please check back soon.', 'lilac-tool-library') . '</p>';
    }
    ob_start();
    ?>
    <div class="lctl-grid lctl-events">
        <?php while ($query->have_posts()) : $query->the_post(); ?>
            <?php
            $date = get_post_meta(get_the_ID(), '_lctl_event_date', true);
            $time = get_post_meta(get_the_ID(), '_lctl_event_time', true);
            $date_object = DateTime::createFromFormat('Y-m-d', $date);
            ?>
            <article class="lctl-card">
                <div class="lctl-card-body">
                    <p class="lctl-event-date">
                        <?php echo esc_html($date_object ? wp_date(get_option('date_format'), $date_object->getTimestamp()) : $date); ?>
                        <?php if ($time !== '') : ?> · <?php echo esc_html($time); ?><?php endif; ?>
                    </p>
                    <h3><?php the_title(); ?></h3>
                    <div><?php the_content(); ?></div>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
    <?php
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('lctl_events', 'lctl_events_shortcode');

function lctl_notice_from_query()
{
    if (!isset($_GET['lctl_status'])) {
        return '';
    }
    $status = sanitize_key(wp_unslash($_GET['lctl_status']));
    $messages = array(
        'sent' => __('Thanks! Your request has been sent to the library team.', 'lilac-tool-library'),
        'posted' => __('Your post is now on the community board.', 'lilac-tool-library'),
        'invalid' => __('Please check the form and enter valid information.', 'lilac-tool-library'),
        'failed' => __('The request could not be sent right now. Please try again later.', 'lilac-tool-library'),
    );
    if (!isset($messages[$status])) {
        return '';
    }
    $class = in_array($status, array('invalid', 'failed'), true) ? ' is-error' : '';
    return '<p class="lctl-notice' . esc_attr($class) . '" role="status">' . esc_html($messages[$status]) . '</p>';
}

function lctl_form_markup($form_type)
{
    ob_start();
    echo lctl_notice_from_query();
    ?>
    <form class="lctl-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="<?php echo esc_attr($form_type); ?>">
        <?php wp_nonce_field($form_type, 'lctl_nonce'); ?>
        <div class="lctl-honeypot" aria-hidden="true">
            <label for="<?php echo esc_attr($form_type); ?>-website"><?php esc_html_e('Leave this field empty', 'lilac-tool-library'); ?></label>
            <input id="<?php echo esc_attr($form_type); ?>-website" type="text" name="website" tabindex="-1" autocomplete="off">
        </div>
        <div class="form-field">
            <label for="<?php echo esc_attr($form_type); ?>-name"><?php esc_html_e('Name', 'lilac-tool-library'); ?></label>
            <input id="<?php echo esc_attr($form_type); ?>-name" name="name" type="text" autocomplete="name" maxlength="100" required>
        </div>
        <div class="form-field">
            <label for="<?php echo esc_attr($form_type); ?>-email"><?php esc_html_e('Email', 'lilac-tool-library'); ?></label>
            <input id="<?php echo esc_attr($form_type); ?>-email" name="email" type="email" autocomplete="email" maxlength="190" required>
        </div>
        <?php if ($form_type === 'lctl_membership_request') : ?>
            <div class="form-field">
                <label for="membership-type"><?php esc_html_e('Membership option', 'lilac-tool-library'); ?></label>
                <select id="membership-type" name="membership_type" required>
                    <option value=""><?php esc_html_e('Choose an option', 'lilac-tool-library'); ?></option>
                    <option value="standard"><?php esc_html_e('Standard — $30', 'lilac-tool-library'); ?></option>
                    <option value="reduced"><?php esc_html_e('Reduced-cost — $10', 'lilac-tool-library'); ?></option>
                </select>
            </div>
        <?php else : ?>
            <div class="form-field">
                <label for="volunteer-interest"><?php esc_html_e('How would you like to help?', 'lilac-tool-library'); ?></label>
                <textarea id="volunteer-interest" name="interest" maxlength="2000" required></textarea>
            </div>
        <?php endif; ?>
        <button type="submit"><?php echo esc_html($form_type === 'lctl_membership_request' ? __('Request membership', 'lilac-tool-library') : __('Send volunteer signup', 'lilac-tool-library')); ?></button>
    </form>
    <?php
    return ob_get_clean();
}

function lctl_membership_form_shortcode()
{
    return lctl_form_markup('lctl_membership_request');
}
add_shortcode('lctl_membership_form', 'lctl_membership_form_shortcode');

function lctl_volunteer_form_shortcode()
{
    return lctl_form_markup('lctl_volunteer_signup');
}
add_shortcode('lctl_volunteer_form', 'lctl_volunteer_form_shortcode');

function lctl_process_signup()
{
    $action = isset($_POST['action']) ? sanitize_key(wp_unslash($_POST['action'])) : '';
    if (!in_array($action, array('lctl_membership_request', 'lctl_volunteer_signup'), true)) {
        wp_die(esc_html__('Invalid form request.', 'lilac-tool-library'), '', array('response' => 400));
    }
    if (!isset($_POST['lctl_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['lctl_nonce'])), $action)) {
        wp_die(esc_html__('Please reload the page and submit the form again.', 'lilac-tool-library'), '', array('response' => 403));
    }
    if (!empty($_POST['website'])) {
    wp_safe_redirect(add_query_arg('lctl_status', 'invalid', home_url('/membership/')));
        exit;
    }

    $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    if ($name === '' || !is_email($email)) {
        wp_safe_redirect(add_query_arg('lctl_status', 'invalid', wp_get_referer() ?: home_url('/')));
        exit;
    }
    if ($action === 'lctl_membership_request') {
        $type = isset($_POST['membership_type']) ? sanitize_key(wp_unslash($_POST['membership_type'])) : '';
        if (!in_array($type, array('standard', 'reduced'), true)) {
            wp_safe_redirect(add_query_arg('lctl_status', 'invalid', wp_get_referer() ?: home_url('/membership/')));
            exit;
        }
        $details = $type === 'standard' ? 'Standard ($30)' : 'Reduced-cost ($10)';
        $subject = __('New membership request', 'lilac-tool-library');
        $message = sprintf("Name: %s\nEmail: %s\nMembership: %s\n", $name, $email, $details);
    } else {
        $interest = isset($_POST['interest']) ? sanitize_textarea_field(wp_unslash($_POST['interest'])) : '';
        if ($interest === '') {
            wp_safe_redirect(add_query_arg('lctl_status', 'invalid', wp_get_referer() ?: home_url('/volunteer-donate/')));
            exit;
        }
        $subject = __('New volunteer signup', 'lilac-tool-library');
        $message = sprintf("Name: %s\nEmail: %s\nHow they would like to help:\n%s\n", $name, $email, $interest);
    }
    $sent = wp_mail(get_option('admin_email'), $subject, $message, array('Reply-To: ' . $name . ' <' . $email . '>'));
    $status = $sent ? 'sent' : 'failed';
    wp_safe_redirect(add_query_arg('lctl_status', $status, wp_get_referer() ?: home_url('/')));
    exit;
}
add_action('admin_post_nopriv_lctl_membership_request', 'lctl_process_signup');
add_action('admin_post_lctl_membership_request', 'lctl_process_signup');
add_action('admin_post_nopriv_lctl_volunteer_signup', 'lctl_process_signup');
add_action('admin_post_lctl_volunteer_signup', 'lctl_process_signup');

function lctl_community_board_shortcode()
{
    ob_start();
    echo lctl_notice_from_query();
    ?>
    <form class="lctl-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="lctl_submit_board_post">
        <?php wp_nonce_field('lctl_submit_board_post', 'lctl_nonce'); ?>
        <div class="lctl-honeypot" aria-hidden="true">
            <label for="board-website"><?php esc_html_e('Leave this field empty', 'lilac-tool-library'); ?></label>
            <input id="board-website" type="text" name="website" tabindex="-1" autocomplete="off">
        </div>
        <div class="form-field">
            <label for="board-username"><?php esc_html_e('Username', 'lilac-tool-library'); ?></label>
            <input id="board-username" name="username" type="text" maxlength="60" required>
        </div>
        <div class="form-field">
            <label for="board-title"><?php esc_html_e('Post title', 'lilac-tool-library'); ?></label>
            <input id="board-title" name="title" type="text" maxlength="120" required>
        </div>
        <div class="form-field">
            <label for="board-content"><?php esc_html_e('Your post', 'lilac-tool-library'); ?></label>
            <textarea id="board-content" name="content" maxlength="2000" required></textarea>
        </div>
        <button type="submit"><?php esc_html_e('Post to the board', 'lilac-tool-library'); ?></button>
    </form>
    <?php
    $query = new WP_Query(array(
        'post_type' => 'lctl_board_post',
        'post_status' => 'publish',
        'posts_per_page' => 30,
        'orderby' => 'date',
        'order' => 'DESC',
    ));
    if ($query->have_posts()) :
        ?>
        <div class="lctl-board-list" aria-label="<?php esc_attr_e('Community posts', 'lilac-tool-library'); ?>">
            <?php while ($query->have_posts()) : $query->the_post(); ?>
                <article class="lctl-board-post">
                    <h3><?php the_title(); ?></h3>
                    <p><strong><?php echo esc_html(get_post_meta(get_the_ID(), '_lctl_board_username', true)); ?></strong>
                        <span> · <?php echo esc_html(get_the_date()); ?></span></p>
                    <div><?php echo nl2br(esc_html(get_the_content())); ?></div>
                </article>
            <?php endwhile; ?>
        </div>
        <?php
    else :
        echo '<p>' . esc_html__('Be the first to share something with the community.', 'lilac-tool-library') . '</p>';
    endif;
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('lctl_community_board', 'lctl_community_board_shortcode');

function lctl_process_board_post()
{
    if (!isset($_POST['lctl_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['lctl_nonce'])), 'lctl_submit_board_post')) {
        wp_die(esc_html__('Please reload the page and submit your post again.', 'lilac-tool-library'), '', array('response' => 403));
    }
    if (!empty($_POST['website'])) {
        wp_safe_redirect(add_query_arg('lctl_status', 'invalid', home_url('/community-board/')));
        exit;
    }
    $username = isset($_POST['username']) ? sanitize_text_field(wp_unslash($_POST['username'])) : '';
    $title = isset($_POST['title']) ? sanitize_text_field(wp_unslash($_POST['title'])) : '';
    $content = isset($_POST['content']) ? sanitize_textarea_field(wp_unslash($_POST['content'])) : '';
    if ($username === '' || $title === '' || $content === '' || strlen($username) > 60 || strlen($title) > 120 || strlen($content) > 2000) {
        wp_safe_redirect(add_query_arg('lctl_status', 'invalid', home_url('/community-board/')));
        exit;
    }
    $post_id = wp_insert_post(array(
        'post_type' => 'lctl_board_post',
        'post_status' => 'publish',
        'post_title' => $title,
        'post_content' => $content,
    ), true);
    if (is_wp_error($post_id)) {
        wp_die(esc_html($post_id->get_error_message()));
    }
    update_post_meta($post_id, '_lctl_board_username', $username);
    wp_safe_redirect(add_query_arg('lctl_status', 'posted', home_url('/community-board/')));
    exit;
}
add_action('admin_post_nopriv_lctl_submit_board_post', 'lctl_process_board_post');
add_action('admin_post_lctl_submit_board_post', 'lctl_process_board_post');
