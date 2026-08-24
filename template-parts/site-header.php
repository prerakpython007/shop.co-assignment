<?php
$home_id   = 12;
$logo      = get_field( 'logo', $home_id );
$cart_icon = get_field( 'cart_icon', $home_id );
$user_icon = get_field( 'user_icon', $home_id );
?>

<header class="site-header">
    <div class="site-header__left">
        <button class="site-header__hamburger" id="menuToggle" aria-label="Toggle menu" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>

        <div class="site-header__logo">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <?php if ( $logo ) : ?>
                    <img src="<?php echo esc_url( $logo ); ?>" alt="<?php bloginfo( 'name' ); ?>">
                <?php else : ?>
                    <?php bloginfo( 'name' ); ?>
                <?php endif; ?>
            </a>
        </div>

        <nav class="site-header__nav" id="mobileNav">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'site-header__nav-list',
                'fallback_cb'    => false,
            ) );
            ?>
        </nav>

        <div class="site-header__search" id="mobileSearch">
            <img class="site-header__search-icon" src="http://shopco.local/wp-content/uploads/2026/08/search.png" alt="">
            <input type="text" placeholder="Search for products...">
        </div>
    </div>

    <div class="site-header__icons">
        <button class="site-header__icon" id="searchToggle" aria-label="Search" aria-expanded="false">
            <img src="http://shopco.local/wp-content/uploads/2026/08/search.png" alt="Search">
        </button>

        <a href="#" class="site-header__icon" aria-label="Cart">
            <?php if ( $cart_icon ) : ?>
                <img src="<?php echo esc_url( $cart_icon ); ?>" alt="Cart">
            <?php endif; ?>
        </a>

        <a href="#" class="site-header__icon" aria-label="Account">
            <?php if ( $user_icon ) : ?>
                <img src="<?php echo esc_url( $user_icon ); ?>" alt="Account">
            <?php endif; ?>
        </a>
    </div>
</header>