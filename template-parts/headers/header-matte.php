<?php
/**
 * Header Style: Dark Matte
 */
$logo_url        = isset( $logo_url ) ? $logo_url : get_theme_mod( 'mxc_logo' );
$logo_retina     = isset( $logo_retina ) ? $logo_retina : get_theme_mod( 'mxc_logo_retina' );
$logo_mobile     = isset( $logo_mobile ) ? $logo_mobile : get_theme_mod( 'mxc_logo_mobile' );
$site_title      = isset( $site_title ) ? $site_title : get_bloginfo( 'name' );
$header_class    = isset( $header_class ) ? $header_class : 'site-header site-header--matte';
$header_style    = isset( $header_style ) ? $header_style : 'matte';
$style_attr      = ! empty( $header_style_attr ) ? ' style="' . esc_attr( $header_style_attr ) . '"' : '';
$menu_alignment  = isset( $menu_alignment ) ? $menu_alignment : 'header-menu--spread';
$header_cta_lbl  = isset( $header_cta_label ) ? $header_cta_label : '';
$header_cta_link = isset( $header_cta_link ) ? $header_cta_link : '';
$cta_new_tab     = ! empty( $header_cta_target );
$search_id       = 'mxc-header-search-' . esc_attr( $header_style );
?>
<header class="<?php echo esc_attr( $header_class ); ?>"<?php echo $style_attr; ?>>
    <div class="site-header-inner">
        <div class="header-left">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-link centered">
                <?php if ( $logo_url ) : ?>
                    <picture>
                        <?php if ( $logo_mobile ) : ?>
                            <source media="(max-width: 575.98px)" srcset="<?php echo esc_url( $logo_mobile ); ?>">
                        <?php endif; ?>
                        <?php if ( $logo_retina ) : ?>
                            <img src="<?php echo esc_url( $logo_url ); ?>" srcset="<?php echo esc_url( $logo_url ); ?> 1x, <?php echo esc_url( $logo_retina ); ?> 2x" alt="<?php echo esc_attr( $site_title ); ?>" class="site-logo" decoding="async" fetchpriority="high">
                        <?php else : ?>
                            <img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $site_title ); ?>" class="site-logo" decoding="async" fetchpriority="high">
                        <?php endif; ?>
                    </picture>
                <?php else : ?>
                    <span class="site-title"><?php echo esc_html( $site_title ); ?></span>
                <?php endif; ?>
            </a>
        </div>

        <nav class="header-nav hide-on-mobile">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'menu_class'     => 'header-menu ' . esc_attr( $menu_alignment ),
                'container'      => false,
                'fallback_cb'    => false,
            ) );
            ?>
        </nav>

        <div class="header-actions">
                <?php if ( $header_cta_lbl && $header_cta_link ) : ?>
                    <a class="header-cta" href="<?php echo esc_url( $header_cta_link ); ?>" <?php echo $cta_new_tab ? 'target="_blank" rel="noopener"' : ''; ?>>
                        <?php echo esc_html( $header_cta_lbl ); ?>
                    </a>
                <?php endif; ?>

            <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="header-icon" aria-label="<?php esc_attr_e( 'View cart', 'metaxchron' ); ?>">
                    <i class="fas fa-shopping-cart"></i>
                    <?php if ( WC()->cart && WC()->cart->get_cart_contents_count() > 0 ) : ?>
                        <span class="cart-badge"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                    <?php endif; ?>
                </a>
            <?php endif; ?>

            <button class="header-icon mxc-theme-toggle" type="button" aria-label="<?php esc_attr_e( 'Toggle theme', 'metaxchron' ); ?>">
                <i class="fas fa-sun"></i>
            </button>

            <button class="mxc-mobile-toggle" type="button" aria-label="<?php esc_attr_e( 'Open menu and categories', 'metaxchron' ); ?>" aria-controls="mxc-drawer" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>
