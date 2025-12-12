<?php
/**
 * Main header router for MXC Hybrid Theme
 * - Handles top bar, header ads, theme script, and loads variant headers.
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'metaxchron' ); ?></a>

<script>
(function() {
    var theme = localStorage.getItem('mxc_theme') || 'dark';
    document.body.setAttribute('data-theme', theme);
})();
</script>

<?php
// Common logo vars shared across all header layouts
$logo_url    = get_theme_mod( 'mxc_logo' );
$logo_retina = get_theme_mod( 'mxc_logo_retina' );
$logo_mobile = get_theme_mod( 'mxc_logo_mobile' );
$site_title  = get_bloginfo( 'name' );
$logo_width  = absint( get_theme_mod( 'mxc_logo_width', '200' ) );
$logo_max_h  = absint( get_theme_mod( 'mxc_logo_max_height', 80 ) );
$logo_mobile_width = absint( get_theme_mod( 'mxc_logo_mobile_width', 160 ) );

// Header style choice (glass, matte, gradient, subtle)
$header_style = get_theme_mod( 'mxc_header_style', 'glass' );
$header_bg_color   = get_theme_mod( 'mxc_header_bg_color', '#0b0b0f' );
$header_text_color = get_theme_mod( 'mxc_header_text_color', '#ffffff' );
$header_link_hover = get_theme_mod( 'mxc_header_link_hover', '#0d6efd' );
$header_padding    = absint( get_theme_mod( 'mxc_header_padding', 20 ) );
$sticky_header     = get_theme_mod( 'mxc_sticky_header', true );
$menu_alignment    = get_theme_mod( 'mxc_header_menu_alignment', 'auto' );
$header_cta_label  = get_theme_mod( 'mxc_header_cta_label', '' );
$header_cta_link   = get_theme_mod( 'mxc_header_cta_link', '' );
$header_cta_target = get_theme_mod( 'mxc_header_cta_target', false );

$show_topbar          = get_theme_mod( 'mxc_show_topbar', false );
$topbar_info          = get_theme_mod( 'mxc_topbar_info', '' );
$topbar_bg_color      = get_theme_mod( 'mxc_topbar_bg_color', '#000000' );
$topbar_text_color    = get_theme_mod( 'mxc_topbar_text_color', '#b3b3b3' );
$topbar_cta_label     = get_theme_mod( 'mxc_topbar_cta_label', '' );
$topbar_cta_link      = get_theme_mod( 'mxc_topbar_cta_link', '' );
$topbar_cta_target    = get_theme_mod( 'mxc_topbar_cta_target', false );

$default_alignment_map = array(
    'glass'    => 'center',
    'matte'    => 'spread',
    'gradient' => 'right',
    'subtle'   => 'compact',
);
$menu_choice = ( 'auto' === $menu_alignment || ! in_array( $menu_alignment, array( 'left', 'center', 'right', 'spread' ), true ) )
    ? ( isset( $default_alignment_map[ $header_style ] ) ? $default_alignment_map[ $header_style ] : 'center' )
    : $menu_alignment;

$menu_alignment_class = 'header-menu--' . $menu_choice;
$header_class         = 'site-header site-header--' . sanitize_html_class( $header_style ) . ( $sticky_header ? '' : ' is-static' );
$header_style_attr    = sprintf(
    '--mxc-header-bg:%1$s;--mxc-header-text:%2$s;--f-accent:%3$s;--mxc-header-hover:%3$s;--mxc-header-padding:%4$dpx;',
    esc_attr( $header_bg_color ),
    esc_attr( $header_text_color ),
    esc_attr( $header_link_hover ),
    $header_padding
);

$header_context = array(
    'logo_url'            => $logo_url,
    'logo_retina'         => $logo_retina,
    'logo_mobile'         => $logo_mobile,
    'site_title'          => $site_title,
    'header_style'        => $header_style,
    'header_class'        => $header_class,
    'header_style_attr'   => $header_style_attr,
    'menu_alignment'      => $menu_alignment_class,
    'header_cta_label'    => $header_cta_label,
    'header_cta_link'     => $header_cta_link,
    'header_cta_target'   => (bool) $header_cta_target,
);
?>

<?php if ( $show_topbar ) : ?>
    <div class="mxc-topbar" style="--mxc-topbar-bg: <?php echo esc_attr( $topbar_bg_color ); ?>; --mxc-topbar-text: <?php echo esc_attr( $topbar_text_color ); ?>; background: var(--mxc-topbar-bg); color: var(--mxc-topbar-text);">
        <div class="mxc-topbar-inner">
            <?php if ( $topbar_info ) : ?>
                <span><?php echo esc_html( $topbar_info ); ?></span>
            <?php endif; ?>
            <?php if ( $topbar_cta_label && $topbar_cta_link ) : ?>
                <a class="topbar-cta" href="<?php echo esc_url( $topbar_cta_link ); ?>" <?php echo $topbar_cta_target ? 'target="_blank" rel="noopener"' : ''; ?>>
                    <?php echo esc_html( $topbar_cta_label ); ?>
                </a>
            <?php endif; ?>
            <div class="mxc-topbar-socials">
                <?php if ( get_theme_mod( 'mxc_social_twitter' ) ) : ?>
                    <a href="<?php echo esc_url( get_theme_mod( 'mxc_social_twitter' ) ); ?>" aria-label="Twitter">
                        <i class="fab fa-x-twitter"></i>
                    </a>
                <?php endif; ?>
                <?php if ( get_theme_mod( 'mxc_social_facebook' ) ) : ?>
                    <a href="<?php echo esc_url( get_theme_mod( 'mxc_social_facebook' ) ); ?>" aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if ( get_theme_mod( 'mxc_ad_header' ) ) : ?>
    <div class="mxc-header-ad">
        <?php echo get_theme_mod( 'mxc_ad_header' ); // Sanitized via customizer ?>
    </div>
<?php endif; ?>

<style>
.site-logo {
    width: <?php echo esc_attr( $logo_width ); ?>px;
    max-width: 100%;
    height: auto;
    max-height: <?php echo esc_attr( $logo_max_h ); ?>px;
}
@media (max-width: 767.98px) {
    .site-logo {
        width: <?php echo esc_attr( $logo_mobile_width ); ?>px;
    }
}
</style>

<?php
// Load the variant layout
get_template_part( 'template-parts/headers/header', $header_style, $header_context );
?>

<!-- Shared mobile drawer for all header styles -->
<div class="mxc-mobile-drawer" id="mxc-drawer">
    <div class="mxc-drawer-inner">
        <div class="mxc-drawer-header">
            <h5 class="mxc-drawer-title"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h5>
            <div class="mxc-drawer-actions">
                <button class="mxc-theme-toggle" type="button" aria-label="<?php esc_attr_e( 'Toggle theme', 'metaxchron' ); ?>">
                    <i class="fas fa-sun"></i>
                </button>
                <button class="mxc-drawer-close" type="button" aria-label="<?php esc_attr_e( 'Close menu', 'metaxchron' ); ?>">×</button>
            </div>
        </div>

        <nav class="mxc-drawer-nav">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'menu_class'     => 'mxc-drawer-menu',
                'container'      => false,
                'fallback_cb'    => false,
            ) );
            ?>
        </nav>

        <div class="mxc-drawer-categories">
            <h6><?php _e( 'Categories', 'metaxchron' ); ?></h6>
            <ul>
                <?php wp_list_categories( array(
                    'title_li'   => '',
                    'show_count' => false,
                    'orderby'    => 'name',
                    'depth'      => 1,
                ) ); ?>
            </ul>
        </div>

        <div class="mxc-drawer-socials">
            <?php if ( get_theme_mod( 'mxc_social_twitter' ) ) : ?>
                <a href="<?php echo esc_url( get_theme_mod( 'mxc_social_twitter' ) ); ?>" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
            <?php endif; ?>
            <?php if ( get_theme_mod( 'mxc_social_facebook' ) ) : ?>
                <a href="<?php echo esc_url( get_theme_mod( 'mxc_social_facebook' ) ); ?>" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <?php endif; ?>
        </div>
    </div>
</div>
<div class="mxc-drawer-overlay" id="mxc-drawer-overlay" aria-hidden="true"></div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const toggles = document.querySelectorAll(".mxc-mobile-toggle");
    const drawer  = document.getElementById("mxc-drawer");
    const close   = document.querySelector(".mxc-drawer-close");
    const overlay = document.getElementById("mxc-drawer-overlay");

    const openDrawer = () => {
        drawer.classList.add("open");
        if (overlay) overlay.classList.add("open");
        document.body.classList.add("drawer-open");
        toggles.forEach(btn => btn.setAttribute("aria-expanded", "true"));
    };

    const closeDrawer = () => {
        drawer.classList.remove("open");
        if (overlay) overlay.classList.remove("open");
        document.body.classList.remove("drawer-open");
        toggles.forEach(btn => btn.setAttribute("aria-expanded", "false"));
    };

    toggles.forEach(btn => {
        btn.addEventListener("click", () => {
            openDrawer();
        });
    });

    if (close) {
        close.addEventListener("click", () => {
            closeDrawer();
        });
    }

    if (overlay) {
        overlay.addEventListener("click", closeDrawer);
    }

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && drawer.classList.contains("open")) {
            closeDrawer();
        }
    });
});
</script>

<div id="content" class="site-content">
    <?php if ( ! is_front_page() && function_exists( 'mxc_breadcrumbs' ) ) : ?>
        <div class="mxc-breadcrumb-wrap">
            <?php mxc_breadcrumbs(); ?>
        </div>
    <?php endif; ?>
