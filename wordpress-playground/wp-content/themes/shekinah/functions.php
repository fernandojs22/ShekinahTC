<?php
/** Theme assets and document support. */
add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
    add_theme_support( 'automatic-feed-links' );
} );
add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style( 'shekinah-style', get_stylesheet_uri(), array(), '0.3.2' );
    wp_enqueue_script( 'shekinah-navigation', get_template_directory_uri() . '/navigation.js', array(), '0.3.2', true );
} );

/** Make the primary menu editable in WordPress. */
add_action( 'after_setup_theme', function () {
    register_nav_menus( array( 'primary' => 'Navegación principal' ) );
} );

/** Seed the initial menu once for this new local installation. */
add_action( 'admin_init', function () {
    if ( ! current_user_can( 'edit_theme_options' ) || get_option( 'shekinah_initial_menu_created' ) ) {
        return;
    }
    $locations = get_theme_mod( 'nav_menu_locations', array() );
    if ( ! empty( $locations['primary'] ) ) {
        update_option( 'shekinah_initial_menu_created', 1 );
        return;
    }
    $menu = wp_get_nav_menu_object( 'Navegación principal SHEKINAH TC' );
    $menu_id = $menu ? $menu->term_id : wp_create_nav_menu( 'Navegación principal SHEKINAH TC' );
    if ( is_wp_error( $menu_id ) ) {
        return;
    }
    $existing = wp_get_nav_menu_items( $menu_id );
    if ( ! empty( $existing ) ) {
        return;
    }
    $pending = home_url( '/#en-preparacion' );
    $items = array(
        array( 'Inicio', home_url( '/' ), 0 ),
        array( 'Nosotros', $pending, 0 ),
        array( 'Quiénes somos', $pending, 2 ),
        array( 'Misión, visión y valores', $pending, 2 ),
        array( 'Lo que creemos', $pending, 2 ),
        array( 'Pastores y líderes', $pending, 2 ),
        array( 'Conéctate', $pending, 0 ),
        array( 'Células de Gales', $pending, 7 ),
        array( 'Ministerios', $pending, 7 ),
        array( 'Escuela Bíblica', $pending, 7 ),
        array( 'Escríbenos', $pending, 7 ),
        array( 'Multimedia', 'https://www.youtube.com/@ishekinahtc', 0 ),
        array( 'Dádivas', $pending, 0 ),
        array( 'Visítanos', home_url( '/#visitanos' ), 0 ),
    );
    $ids = array();
    foreach ( $items as $i => $item ) {
        $id = wp_update_nav_menu_item( $menu_id, 0, array(
            'menu-item-title' => $item[0],
            'menu-item-url' => $item[1],
            'menu-item-status' => 'publish',
            'menu-item-type' => 'custom',
            'menu-item-parent-id' => $item[2] ? $ids[ $item[2] - 1 ] : 0,
            'menu-item-position' => $i + 1,
        ) );
        if ( is_wp_error( $id ) || ! $id ) {
            return;
        }
        $ids[] = $id;
    }
    $locations['primary'] = $menu_id;
    set_theme_mod( 'nav_menu_locations', $locations );
    update_option( 'shekinah_initial_menu_created', 1 );
} );

/** Render menu items using native accessible disclosure controls. */
function shekinah_primary_menu() {
    $locations = get_nav_menu_locations();
    $items = ! empty( $locations['primary'] ) ? wp_get_nav_menu_items( $locations['primary'] ) : false;
    if ( empty( $items ) ) {
        return false;
    }
    $children = array();
    foreach ( $items as $item ) {
        if ( $item->menu_item_parent ) {
            $children[ $item->menu_item_parent ][] = $item;
        }
    }
    foreach ( $items as $item ) {
        if ( $item->menu_item_parent ) {
            continue;
        }
        if ( ! empty( $children[ $item->ID ] ) ) {
            echo '<details><summary>' . esc_html( $item->title ) . '</summary><div class="dropdown">';
            foreach ( $children[ $item->ID ] as $child ) {
                echo '<a href="' . esc_url( $child->url ) . '">' . esc_html( $child->title ) . '</a>';
            }
            echo '</div></details>';
        } else {
            $is_home = is_front_page() && untrailingslashit( $item->url ) === untrailingslashit( home_url( '/' ) );
            $current = $is_home ? ' class="nav-current" aria-current="page"' : '';
            echo '<a href="' . esc_url( $item->url ) . '"' . $current . '>' . esc_html( $item->title ) . '</a>';
        }
    }
    return true;
}
