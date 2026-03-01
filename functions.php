<?php
/**
 * UrbanNest Realty — functions.php
 * Core theme bootstrap: enqueue, post types, taxonomies, menus, widgets, customizer.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'URBANNEST_VERSION', '1.0.0' );
define( 'URBANNEST_DIR',     get_template_directory() );
define( 'URBANNEST_URI',     get_template_directory_uri() );

/* -------------------------------------------------------
   1. THEME SUPPORT & MENUS
------------------------------------------------------- */
function urbannest_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
    add_theme_support( 'custom-logo', [
        'height'      => 60,
        'width'       => 220,
        'flex-width'  => true,
        'flex-height' => true,
    ] );
    add_theme_support( 'customize-selective-refresh-widgets' );

    register_nav_menus( [
        'primary'  => __( 'Primary Navigation', 'urbannest-realty' ),
        'footer'   => __( 'Footer Navigation',  'urbannest-realty' ),
    ] );

    add_image_size( 'property-card',  600, 420, true );
    add_image_size( 'property-hero', 1400, 800, true );
    add_image_size( 'property-thumb', 400, 280, true );
}
add_action( 'after_setup_theme', 'urbannest_setup' );

/* -------------------------------------------------------
   2. ENQUEUE SCRIPTS & STYLES
------------------------------------------------------- */
function urbannest_enqueue() {
    // Google Fonts
    wp_enqueue_style(
        'urbannest-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap',
        [],
        null
    );

    // Animate on Scroll
    wp_enqueue_style( 'aos', 'https://unpkg.com/aos@2.3.4/dist/aos.css', [], '2.3.4' );

    // Main stylesheet
    wp_enqueue_style( 'urbannest-main', URBANNEST_URI . '/assets/css/main.css', [ 'urbannest-fonts', 'aos' ], URBANNEST_VERSION );

    // Swiper (property slider)
    wp_enqueue_style(  'swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', [], '11' );
    wp_enqueue_script( 'swiper-js',  'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',  [], '11', true );

    // AOS
    wp_enqueue_script( 'aos-js', 'https://unpkg.com/aos@2.3.4/dist/aos.js', [], '2.3.4', true );

    // Main JS
    wp_enqueue_script(
        'urbannest-main',
        URBANNEST_URI . '/assets/js/main.js',
        [ 'jquery', 'swiper-js', 'aos-js' ],
        URBANNEST_VERSION,
        true
    );

    // Pass AJAX URL & nonce to JS
    wp_localize_script( 'urbannest-main', 'urbanNest', [
        'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
        'nonce'    => wp_create_nonce( 'urbannest_nonce' ),
        'siteUrl'  => get_site_url(),
        'currency' => 'AED',
    ] );

    if ( is_singular() && comments_open() ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'urbannest_enqueue' );

/* -------------------------------------------------------
   3. CUSTOM POST TYPE — Property
------------------------------------------------------- */
function urbannest_register_post_types() {
    $labels = [
        'name'               => _x( 'Properties',      'post type general name', 'urbannest-realty' ),
        'singular_name'      => _x( 'Property',        'post type singular name', 'urbannest-realty' ),
        'menu_name'          => __( 'Properties',      'urbannest-realty' ),
        'add_new'            => __( 'Add Property',    'urbannest-realty' ),
        'add_new_item'       => __( 'Add New Property','urbannest-realty' ),
        'edit_item'          => __( 'Edit Property',   'urbannest-realty' ),
        'view_item'          => __( 'View Property',   'urbannest-realty' ),
        'search_items'       => __( 'Search Properties','urbannest-realty' ),
        'not_found'          => __( 'No properties found', 'urbannest-realty' ),
        'not_found_in_trash' => __( 'No properties in trash', 'urbannest-realty' ),
    ];

    register_post_type( 'property', [
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => [ 'slug' => 'properties' ],
        'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
        'menu_icon'          => 'dashicons-building',
        'menu_position'      => 5,
        'show_in_rest'       => true,
    ] );
}
add_action( 'init', 'urbannest_register_post_types' );

/* -------------------------------------------------------
   4. TAXONOMIES — Property Type & Location
------------------------------------------------------- */
function urbannest_register_taxonomies() {
    // Property Type
    register_taxonomy( 'property_type', 'property', [
        'labels'       => [
            'name'          => __( 'Property Types', 'urbannest-realty' ),
            'singular_name' => __( 'Property Type',  'urbannest-realty' ),
            'add_new_item'  => __( 'Add Property Type', 'urbannest-realty' ),
        ],
        'hierarchical' => true,
        'rewrite'      => [ 'slug' => 'property-type' ],
        'show_in_rest' => true,
    ] );

    // Property Location / Area
    register_taxonomy( 'property_location', 'property', [
        'labels'       => [
            'name'          => __( 'Locations', 'urbannest-realty' ),
            'singular_name' => __( 'Location',  'urbannest-realty' ),
            'add_new_item'  => __( 'Add Location', 'urbannest-realty' ),
        ],
        'hierarchical' => false,
        'rewrite'      => [ 'slug' => 'location' ],
        'show_in_rest' => true,
    ] );

    // Property Status
    register_taxonomy( 'property_status', 'property', [
        'labels'       => [
            'name'          => __( 'Statuses', 'urbannest-realty' ),
            'singular_name' => __( 'Status',   'urbannest-realty' ),
        ],
        'hierarchical' => true,
        'rewrite'      => [ 'slug' => 'status' ],
        'show_in_rest' => true,
    ] );
}
add_action( 'init', 'urbannest_register_taxonomies' );

/* -------------------------------------------------------
   5. PROPERTY META BOXES
------------------------------------------------------- */
function urbannest_add_meta_boxes() {
    add_meta_box(
        'property_details',
        __( 'Property Details', 'urbannest-realty' ),
        'urbannest_property_details_callback',
        'property',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'urbannest_add_meta_boxes' );

function urbannest_property_details_callback( $post ) {
    wp_nonce_field( 'urbannest_save_property', 'urbannest_property_nonce' );
    $fields = [
        'property_price'        => [ 'label' => 'Price (AED)',          'type' => 'number' ],
        'property_price_suffix' => [ 'label' => 'Price Suffix',         'type' => 'text',   'placeholder' => 'e.g. / year or Onwards' ],
        'property_bedrooms'     => [ 'label' => 'Bedrooms',             'type' => 'number' ],
        'property_bathrooms'    => [ 'label' => 'Bathrooms',            'type' => 'number' ],
        'property_area'         => [ 'label' => 'Area (sqft)',          'type' => 'number' ],
        'property_area_unit'    => [ 'label' => 'Area Unit',            'type' => 'text',   'placeholder' => 'sqft' ],
        'property_garage'       => [ 'label' => 'Garage / Parking',     'type' => 'number' ],
        'property_floors'       => [ 'label' => 'Floors',               'type' => 'number' ],
        'property_year_built'   => [ 'label' => 'Year Built',           'type' => 'number' ],
        'property_address'      => [ 'label' => 'Full Address',         'type' => 'text' ],
        'property_community'    => [ 'label' => 'Community / Area',     'type' => 'text' ],
        'property_city'         => [ 'label' => 'City',                 'type' => 'text',   'placeholder' => 'Dubai' ],
        'property_latitude'     => [ 'label' => 'Latitude (map)',       'type' => 'text' ],
        'property_longitude'    => [ 'label' => 'Longitude (map)',      'type' => 'text' ],
        'property_agent_name'   => [ 'label' => 'Agent Name',           'type' => 'text' ],
        'property_agent_phone'  => [ 'label' => 'Agent Phone / WhatsApp','type' => 'text' ],
        'property_agent_email'  => [ 'label' => 'Agent Email',          'type' => 'email' ],
        'property_virtual_tour' => [ 'label' => 'Virtual Tour URL',     'type' => 'url' ],
        'property_video_url'    => [ 'label' => 'Video URL',            'type' => 'url' ],
        'property_featured'     => [ 'label' => 'Mark as Featured',     'type' => 'checkbox' ],
        'property_completion'   => [ 'label' => 'Completion Date',      'type' => 'text',   'placeholder' => 'Q4 2026' ],
        'property_roi'          => [ 'label' => 'Expected ROI (%)',     'type' => 'text' ],
    ];
    ?>
    <style>
        .urbannest-meta-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; padding: 12px 0; }
        .urbannest-meta-field label { display: block; font-weight: 600; margin-bottom: 4px; font-size: 12px; color: #555; text-transform: uppercase; letter-spacing: .5px; }
        .urbannest-meta-field input[type="text"],
        .urbannest-meta-field input[type="number"],
        .urbannest-meta-field input[type="email"],
        .urbannest-meta-field input[type="url"] { width: 100%; padding: 8px 10px; border: 1px solid #ddd; border-radius: 4px; }
        .urbannest-meta-field.full-width { grid-column: 1 / -1; }
    </style>
    <div class="urbannest-meta-grid">
    <?php foreach ( $fields as $key => $field ) :
        $value = get_post_meta( $post->ID, $key, true );
        $full  = ( $key === 'property_address' || $key === 'property_agent_name' );
        ?>
        <div class="urbannest-meta-field<?php echo $full ? ' full-width' : ''; ?>">
            <label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
            <?php if ( $field['type'] === 'checkbox' ) : ?>
                <input type="checkbox" id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>" value="1" <?php checked( $value, '1' ); ?> />
                <span style="font-size:13px;margin-left:4px;">Yes</span>
            <?php else : ?>
                <input type="<?php echo esc_attr( $field['type'] ); ?>"
                       id="<?php echo esc_attr( $key ); ?>"
                       name="<?php echo esc_attr( $key ); ?>"
                       value="<?php echo esc_attr( $value ); ?>"
                       placeholder="<?php echo esc_attr( $field['placeholder'] ?? '' ); ?>" />
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
    </div>
    <?php
}

function urbannest_save_property_meta( $post_id ) {
    if ( ! isset( $_POST['urbannest_property_nonce'] ) ||
         ! wp_verify_nonce( $_POST['urbannest_property_nonce'], 'urbannest_save_property' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $fields = [
        'property_price', 'property_price_suffix', 'property_bedrooms', 'property_bathrooms',
        'property_area', 'property_area_unit', 'property_garage', 'property_floors',
        'property_year_built', 'property_address', 'property_community', 'property_city',
        'property_latitude', 'property_longitude', 'property_agent_name', 'property_agent_phone',
        'property_agent_email', 'property_virtual_tour', 'property_video_url',
        'property_featured', 'property_completion', 'property_roi',
    ];

    foreach ( $fields as $field ) {
        if ( $field === 'property_featured' ) {
            update_post_meta( $post_id, $field, isset( $_POST[$field] ) ? '1' : '0' );
        } elseif ( isset( $_POST[$field] ) ) {
            update_post_meta( $post_id, $field, sanitize_text_field( wp_unslash( $_POST[$field] ) ) );
        }
    }
}
add_action( 'save_post_property', 'urbannest_save_property_meta' );

/* -------------------------------------------------------
   6. AJAX — Property Search
------------------------------------------------------- */
function urbannest_ajax_search() {
    check_ajax_referer( 'urbannest_nonce', 'nonce' );

    $args = [
        'post_type'      => 'property',
        'posts_per_page' => intval( $_POST['per_page'] ?? 9 ),
        'paged'          => intval( $_POST['paged'] ?? 1 ),
        'post_status'    => 'publish',
        'meta_query'     => [ 'relation' => 'AND' ],
        'tax_query'      => [ 'relation' => 'AND' ],
    ];

    // Keyword
    if ( ! empty( $_POST['keyword'] ) ) {
        $args['s'] = sanitize_text_field( $_POST['keyword'] );
    }

    // Location taxonomy
    if ( ! empty( $_POST['location'] ) ) {
        $args['tax_query'][] = [
            'taxonomy' => 'property_location',
            'field'    => 'slug',
            'terms'    => sanitize_text_field( $_POST['location'] ),
        ];
    }

    // Type taxonomy
    if ( ! empty( $_POST['type'] ) ) {
        $args['tax_query'][] = [
            'taxonomy' => 'property_type',
            'field'    => 'slug',
            'terms'    => sanitize_text_field( $_POST['type'] ),
        ];
    }

    // Status taxonomy
    if ( ! empty( $_POST['status'] ) ) {
        $args['tax_query'][] = [
            'taxonomy' => 'property_status',
            'field'    => 'slug',
            'terms'    => sanitize_text_field( $_POST['status'] ),
        ];
    }

    // Price range
    if ( ! empty( $_POST['min_price'] ) ) {
        $args['meta_query'][] = [
            'key'     => 'property_price',
            'value'   => intval( $_POST['min_price'] ),
            'compare' => '>=',
            'type'    => 'NUMERIC',
        ];
    }
    if ( ! empty( $_POST['max_price'] ) ) {
        $args['meta_query'][] = [
            'key'     => 'property_price',
            'value'   => intval( $_POST['max_price'] ),
            'compare' => '<=',
            'type'    => 'NUMERIC',
        ];
    }

    // Bedrooms
    if ( ! empty( $_POST['bedrooms'] ) ) {
        $args['meta_query'][] = [
            'key'     => 'property_bedrooms',
            'value'   => intval( $_POST['bedrooms'] ),
            'compare' => '>=',
            'type'    => 'NUMERIC',
        ];
    }

    $query = new WP_Query( $args );
    ob_start();

    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            get_template_part( 'template-parts/property', 'card' );
        }
    } else {
        echo '<div class="no-results"><p>' . esc_html__( 'No properties found. Try adjusting your search filters.', 'urbannest-realty' ) . '</p></div>';
    }

    $html = ob_get_clean();
    wp_reset_postdata();

    wp_send_json_success( [
        'html'       => $html,
        'found'      => $query->found_posts,
        'max_pages'  => $query->max_num_pages,
    ] );
}
add_action( 'wp_ajax_urbannest_search',        'urbannest_ajax_search' );
add_action( 'wp_ajax_nopriv_urbannest_search', 'urbannest_ajax_search' );

/* -------------------------------------------------------
   7. CONTACT FORM HANDLER
------------------------------------------------------- */
function urbannest_contact_form() {
    check_ajax_referer( 'urbannest_nonce', 'nonce' );

    $name    = sanitize_text_field( wp_unslash( $_POST['name']    ?? '' ) );
    $email   = sanitize_email(      wp_unslash( $_POST['email']   ?? '' ) );
    $phone   = sanitize_text_field( wp_unslash( $_POST['phone']   ?? '' ) );
    $message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
    $subject = sanitize_text_field( wp_unslash( $_POST['subject'] ?? 'General Inquiry' ) );

    if ( empty( $name ) || empty( $email ) || empty( $message ) ) {
        wp_send_json_error( [ 'message' => __( 'Please fill in all required fields.', 'urbannest-realty' ) ] );
    }

    if ( ! is_email( $email ) ) {
        wp_send_json_error( [ 'message' => __( 'Please enter a valid email address.', 'urbannest-realty' ) ] );
    }

    $to      = get_option( 'admin_email' );
    $headers = [
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . esc_html( $name ) . ' <' . esc_html( $email ) . '>',
        'Reply-To: ' . esc_html( $email ),
    ];

    $body = sprintf(
        '<h2>New Inquiry — UrbanNest Realty</h2>
        <p><strong>Name:</strong> %s</p>
        <p><strong>Email:</strong> %s</p>
        <p><strong>Phone:</strong> %s</p>
        <p><strong>Subject:</strong> %s</p>
        <p><strong>Message:</strong><br>%s</p>',
        esc_html( $name ),
        esc_html( $email ),
        esc_html( $phone ),
        esc_html( $subject ),
        nl2br( esc_html( $message ) )
    );

    $sent = wp_mail( $to, 'New Inquiry: ' . $subject . ' — UrbanNest Realty', $body, $headers );

    if ( $sent ) {
        wp_send_json_success( [ 'message' => __( 'Thank you! We will contact you within 24 hours.', 'urbannest-realty' ) ] );
    } else {
        wp_send_json_error( [ 'message' => __( 'Something went wrong. Please try again or call us directly.', 'urbannest-realty' ) ] );
    }
}
add_action( 'wp_ajax_urbannest_contact',        'urbannest_contact_form' );
add_action( 'wp_ajax_nopriv_urbannest_contact', 'urbannest_contact_form' );

/* -------------------------------------------------------
   8. HELPER FUNCTIONS
------------------------------------------------------- */
function urbannest_format_price( $price ) {
    if ( ! $price ) return '';
    if ( $price >= 1000000 ) {
        return 'AED ' . number_format( $price / 1000000, 1 ) . 'M';
    }
    if ( $price >= 1000 ) {
        return 'AED ' . number_format( $price / 1000, 0 ) . 'K';
    }
    return 'AED ' . number_format( $price, 0 );
}

function urbannest_get_whatsapp_link( $phone, $message = '' ) {
    $phone   = preg_replace( '/[^0-9]/', '', $phone );
    $message = rawurlencode( $message ?: 'Hello, I am interested in a property from UrbanNest Realty.' );
    return 'https://wa.me/' . $phone . '?text=' . $message;
}

function urbannest_property_badge( $post_id ) {
    $status_terms = get_the_terms( $post_id, 'property_status' );
    if ( $status_terms && ! is_wp_error( $status_terms ) ) {
        $status = $status_terms[0];
        $class  = sanitize_html_class( $status->slug );
        return '<span class="property-badge badge-' . $class . '">' . esc_html( $status->name ) . '</span>';
    }
    return '';
}

/* -------------------------------------------------------
   9. WIDGETS
------------------------------------------------------- */
function urbannest_register_widgets() {
    register_sidebar( [
        'name'          => __( 'Property Sidebar', 'urbannest-realty' ),
        'id'            => 'property-sidebar',
        'description'   => __( 'Widgets in this area appear on single property pages.', 'urbannest-realty' ),
        'before_widget' => '<div class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ] );

    register_sidebar( [
        'name'          => __( 'Blog Sidebar', 'urbannest-realty' ),
        'id'            => 'blog-sidebar',
        'description'   => __( 'Widgets in this area appear on blog pages.', 'urbannest-realty' ),
        'before_widget' => '<div class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ] );

    register_sidebar( [
        'name'          => __( 'Footer Column 1', 'urbannest-realty' ),
        'id'            => 'footer-col-1',
        'before_widget' => '<div class="widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h5 class="footer-widget-title">',
        'after_title'   => '</h5>',
    ] );
}
add_action( 'widgets_init', 'urbannest_register_widgets' );

/* -------------------------------------------------------
   10. EXCERPT LENGTH
------------------------------------------------------- */
add_filter( 'excerpt_length', fn() => 22, 999 );
add_filter( 'excerpt_more',   fn() => '…' );

/* -------------------------------------------------------
   11. DOCUMENT TITLE
------------------------------------------------------- */
add_filter( 'document_title_separator', fn() => '|' );

/* -------------------------------------------------------
   12. FLUSH REWRITE RULES ON ACTIVATION
------------------------------------------------------- */
function urbannest_flush_rewrite() {
    urbannest_register_post_types();
    urbannest_register_taxonomies();
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'urbannest_flush_rewrite' );

/* -------------------------------------------------------
   13. ADMIN COLUMN — Featured Thumbnail
------------------------------------------------------- */
function urbannest_property_columns( $cols ) {
    return array_merge(
        array_slice( $cols, 0, 2, true ),
        [ 'property_thumbnail' => __( 'Photo', 'urbannest-realty' ) ],
        array_slice( $cols, 2, null, true ),
        [
            'property_price'    => __( 'Price',     'urbannest-realty' ),
            'property_type_col' => __( 'Type',      'urbannest-realty' ),
            'property_beds'     => __( 'Beds/Baths','urbannest-realty' ),
            'property_featured_col' => __( 'Featured', 'urbannest-realty' ),
        ]
    );
}
add_filter( 'manage_property_posts_columns', 'urbannest_property_columns' );

function urbannest_property_column_data( $col, $post_id ) {
    switch ( $col ) {
        case 'property_thumbnail':
            $thumb = get_the_post_thumbnail( $post_id, [ 60, 42 ] );
            echo $thumb ?: '—';
            break;
        case 'property_price':
            echo esc_html( urbannest_format_price( get_post_meta( $post_id, 'property_price', true ) ) );
            break;
        case 'property_type_col':
            $terms = get_the_terms( $post_id, 'property_type' );
            echo $terms && ! is_wp_error( $terms ) ? esc_html( $terms[0]->name ) : '—';
            break;
        case 'property_beds':
            $beds  = get_post_meta( $post_id, 'property_bedrooms',  true );
            $baths = get_post_meta( $post_id, 'property_bathrooms', true );
            echo esc_html( $beds . ' / ' . $baths );
            break;
        case 'property_featured_col':
            echo get_post_meta( $post_id, 'property_featured', true ) === '1' ? '⭐' : '—';
            break;
    }
}
add_action( 'manage_property_posts_custom_column', 'urbannest_property_column_data', 10, 2 );
