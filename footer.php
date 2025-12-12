</div><!-- #content -->

<?php
// Fetch Mega Footer Settings
$footer_type        = get_theme_mod( 'mxc_footer_type', 'mega' ); // mega vs classic
$footer_width       = get_theme_mod( 'mxc_footer_width', 'container' ); // container vs full
$container_class    = ( $footer_width === 'full' ) ? 'container-fluid' : 'container';

// Styling Variables for Inline CSS
$footer_bg          = get_theme_mod( 'mxc_footer_bg_color', '#000000' );
$footer_text        = get_theme_mod( 'mxc_footer_text_color', '#f5f5f5' );
$footer_link        = get_theme_mod( 'mxc_footer_link_color', '#8dc0ff' );
$footer_border      = get_theme_mod( 'mxc_footer_border_top', '#1f1f1f' );
$footer_padding_top = absint( get_theme_mod( 'mxc_footer_padding_top', 40 ) );
$footer_padding_btm = absint( get_theme_mod( 'mxc_footer_padding_bottom', 40 ) );

// Row-specific styling (Mega Mode)
$top_bg             = get_theme_mod( 'mxc_footer_top_bg', '#0d6efd' );
$main_bg            = get_theme_mod( 'mxc_footer_main_bg', '#050505' );
$bottom_bg          = get_theme_mod( 'mxc_footer_bottom_bg', '#000000' );

// CSS Classes
$footer_class = 'site-footer mt-5 footer-type-' . esc_attr( $footer_type );
if ( $footer_type === 'classic' ) {
    $footer_style = get_theme_mod( 'mxc_footer_style', 'classic' );
    $footer_class .= ' footer-style-' . esc_attr( $footer_style );
}

// Inline Styles
$styles = "--mxc-footer-text: " . esc_attr( $footer_text ) . ";";
$styles .= "--mxc-footer-link: " . esc_attr( $footer_link ) . ";";
$styles .= "--mxc-footer-border: " . esc_attr( $footer_border ) . ";";
$styles .= "--mxc-footer-pt: " . esc_attr( $footer_padding_top ) . "px;";
$styles .= "--mxc-footer-pb: " . esc_attr( $footer_padding_btm ) . "px;";

// In Classic mode, use the single BG color. In Mega mode, sections handle their own BGs, but we set a default.
if ( $footer_type === 'classic' ) {
    $styles .= "--mxc-footer-bg: " . esc_attr( $footer_bg ) . ";";
} else {
    $styles .= "--mxc-footer-bg: " . esc_attr( $main_bg ) . ";";
}
?>

<footer class="<?php echo esc_attr( $footer_class ); ?>" style="<?php echo $styles; ?>">

    <?php if ( $footer_type === 'mega' ) : ?>

        <!-- ===============================================================
             ROW 1: TOP BAR (CTA / Newsletter)
             =============================================================== -->
        <?php if ( get_theme_mod( 'mxc_footer_top_enable', false ) ) : ?>
            <div class="footer-top py-4" style="background-color: <?php echo esc_attr( $top_bg ); ?>; color: #fff;">
                <div class="<?php echo esc_attr( $container_class ); ?>">
                    <div class="footer-top-content text-center">
                        <?php echo do_shortcode( wp_kses_post( get_theme_mod( 'mxc_footer_top_content' ) ) ); ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- ===============================================================
             ROW 2: MAIN WIDGET AREA
             =============================================================== -->
        <div class="footer-main py-5" style="background-color: <?php echo esc_attr( $main_bg ); ?>;">
            <div class="<?php echo esc_attr( $container_class ); ?>">
                <div class="row g-5">

                    <?php
                    // Calculate Columns
                    $branding_enabled = get_theme_mod( 'mxc_footer_main_branding_enable', true );
                    $widget_cols_count = absint( get_theme_mod( 'mxc_footer_columns', 3 ) );

                    // Determine grid widths
                    // If branding is enabled, it takes one slot.
                    // Total slots = (branding ? 1 : 0) + widget_cols_count
                    // BUT Bootstrap uses 12 grid system.

                    // Logic: If branding enabled, give it col-lg-4 or col-lg-3 depending on space.
                    // Remaining space divided by widgets.

                    if ( $branding_enabled ) {
                        // Branding Column
                        ?>
                        <div class="col-lg-4 col-md-12 footer-branding-col">
                            <div class="footer-brand mb-4">
                                <?php
                                $f_logo = get_theme_mod( 'mxc_footer_main_logo' );
                                if ( $f_logo ) {
                                    echo '<img src="' . esc_url( $f_logo ) . '" alt="' . get_bloginfo( 'name' ) . '" class="img-fluid mb-3" style="max-height: 50px;">';
                                } else {
                                    echo '<h2 class="h4 text-white">' . get_bloginfo( 'name' ) . '</h2>';
                                }
                                ?>
                                <div class="footer-about opacity-75">
                                    <?php echo wpautop( wp_kses_post( get_theme_mod( 'mxc_footer_main_about' ) ) ); ?>
                                </div>
                            </div>

                            <?php if ( get_theme_mod( 'mxc_show_footer_social', true ) ) : ?>
                                <div class="footer-socials mb-4">
                                    <?php get_template_part( 'template-parts/share-buttons', 'footer' ); // Helper if needed, or inline loop ?>
                                    <div class="d-flex gap-2">
                                        <?php
                                        $socials = array( 'facebook' => 'facebook-f', 'twitter' => 'x-twitter', 'instagram' => 'instagram', 'linkedin' => 'linkedin-in', 'github' => 'github', 'youtube' => 'youtube', 'tiktok' => 'tiktok' );
                                        foreach ( $socials as $key => $icon ) {
                                            $url = get_theme_mod( 'mxc_social_' . $key );
                                            if ( $url ) {
                                                echo '<a href="' . esc_url( $url ) . '" class="btn btn-sm btn-outline-light rounded-circle social-icon-btn"><i class="fab fa-' . esc_attr( $icon ) . '"></i></a>';
                                            }
                                        }
                                        ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php
                        // Remaining columns for widgets
                        $remaining_col_width = 8; // 12 - 4
                        $widget_col_class = 'col-lg-' . floor( $remaining_col_width / $widget_cols_count );
                        // On tablet (md), stack them differently
                        $widget_col_class .= ' col-md-6';

                    } else {
                        // No branding column, use full 12 grid
                        $widget_col_class = 'col-lg-' . ( 12 / $widget_cols_count ) . ' col-md-6';
                    }

                    // Render Widgets
                    for ( $i = 1; $i <= $widget_cols_count; $i++ ) {
                        if ( is_active_sidebar( 'footer-' . $i ) ) {
                            echo '<div class="' . esc_attr( $widget_col_class ) . '">';
                            dynamic_sidebar( 'footer-' . $i );
                            echo '</div>';
                        }
                    }
                    ?>

                </div>
            </div>
        </div>

        <!-- ===============================================================
             ROW 3: BOTTOM BAR (Copyright, Payments, Apps)
             =============================================================== -->
        <div class="footer-bottom py-3 border-top border-secondary" style="background-color: <?php echo esc_attr( $bottom_bg ); ?>; border-color: rgba(255,255,255,0.1) !important;">
            <div class="<?php echo esc_attr( $container_class ); ?>">
                <div class="row align-items-center gy-3">

                    <!-- Copyright -->
                    <div class="col-md-4 text-center text-md-start">
                        <small class="opacity-50">
                            <?php echo esc_html( get_theme_mod( 'mxc_footer_copyright', '© 2023 MetaXChron.' ) ); ?>
                        </small>
                    </div>

                    <!-- Payment Icons -->
                    <div class="col-md-4 text-center">
                        <div class="footer-payments d-inline-flex gap-2">
                            <?php
                            $payments = array('visa' => 'cc-visa', 'mastercard' => 'cc-mastercard', 'amex' => 'cc-amex', 'paypal' => 'cc-paypal', 'stripe' => 'cc-stripe', 'bitcoin' => 'bitcoin');
                            foreach ( $payments as $key => $icon ) {
                                if ( get_theme_mod( 'mxc_footer_payment_' . $key ) ) {
                                    echo '<span class="text-white opacity-50 fs-4"><i class="fab fa-' . esc_attr( $icon ) . '"></i></span>';
                                }
                            }
                            ?>
                        </div>
                    </div>

                    <!-- App Links -->
                    <div class="col-md-4 text-center text-md-end">
                        <div class="footer-apps d-inline-flex gap-2">
                            <?php
                            $ios = get_theme_mod( 'mxc_footer_app_ios' );
                            $android = get_theme_mod( 'mxc_footer_app_android' );

                            if ( $ios ) {
                                echo '<a href="' . esc_url( $ios ) . '" class="btn btn-sm btn-dark border border-secondary d-inline-flex align-items-center gap-2"><i class="fab fa-apple fs-5"></i> <span class="d-flex flex-column align-items-start lh-1"><span style="font-size:0.6rem">Download on the</span><span class="fw-bold" style="font-size:0.8rem">App Store</span></span></a>';
                            }
                            if ( $android ) {
                                echo '<a href="' . esc_url( $android ) . '" class="btn btn-sm btn-dark border border-secondary d-inline-flex align-items-center gap-2"><i class="fab fa-google-play fs-5"></i> <span class="d-flex flex-column align-items-start lh-1"><span style="font-size:0.6rem">GET IT ON</span><span class="fw-bold" style="font-size:0.8rem">Google Play</span></span></a>';
                            }
                            ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    <?php else : ?>
        <!-- ===============================================================
             CLASSIC FOOTER (Legacy Fallback)
             =============================================================== -->
        <div class="container">
            <!-- Footer Widgets -->
            <div class="row g-4 mb-4 footer-widgets">
                <?php
                $cols = get_theme_mod( 'mxc_footer_columns', 2 );
                $col_class = 'col-md-' . ( 12 / $cols );

                for ( $i = 1; $i <= $cols; $i++ ) {
                    if ( is_active_sidebar( 'footer-' . $i ) ) {
                        echo '<div class="' . esc_attr( $col_class ) . '">';
                        dynamic_sidebar( 'footer-' . $i );
                        echo '</div>';
                    }
                }
                ?>
            </div>

            <!-- Footer Bottom Bar -->
            <div class="row footer-bottom border-top border-secondary pt-3 align-items-center">
                <div class="col-md-4 text-center text-md-start mb-2 mb-md-0 footer-brand">
                    <p class="mb-0 small">
                        <?php echo esc_html( get_theme_mod( 'mxc_footer_text', '© 2023 MetaXChron. All rights reserved.' ) ); ?>
                    </p>
                </div>

                <div class="col-md-4 text-center mb-2 mb-md-0 footer-nav">
                    <?php
                    if ( has_nav_menu( 'footer' ) ) {
                        wp_nav_menu( array(
                            'theme_location' => 'footer',
                            'container'      => false,
                            'menu_class'     => 'list-inline mb-0 footer-menu',
                            'depth'          => 1,
                            'item_spacing'   => 'discard',
                            'fallback_cb'    => false,
                        ) );
                    }
                    ?>
                </div>

                <div class="col-md-4 text-center text-md-end footer-social">
                    <?php if ( get_theme_mod( 'mxc_show_footer_social', true ) ) : ?>
                        <div class="d-flex justify-content-center justify-content-md-end gap-3 footer-social-icons">
                            <?php
                            $socials = array(
                                'facebook'  => 'fab fa-facebook-f',
                                'twitter'   => 'fab fa-x-twitter',
                                'instagram' => 'fab fa-instagram',
                                'linkedin'  => 'fab fa-linkedin-in',
                                'github'    => 'fab fa-github',
                                'youtube'   => 'fab fa-youtube',
                                'tiktok'    => 'fab fa-tiktok',
                            );

                            foreach ( $socials as $key => $icon ) {
                                $url = get_theme_mod( 'mxc_social_' . $key );
                                if ( $url ) {
                                    echo '<a href="' . esc_url( $url ) . '" class="text-white-50 text-decoration-none transition-colors"><i class="' . esc_attr( $icon ) . '"></i></a>';
                                }
                            }
                            ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

</footer>

<?php if ( get_theme_mod( 'mxc_show_scroll_top', true ) ) : ?>
    <button id="mxc-scroll-top" class="btn btn-primary rounded-circle shadow-lg" aria-label="<?php esc_attr_e( 'Scroll to top', 'metaxchron' ); ?>">
        <i class="fas fa-arrow-up"></i>
    </button>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
