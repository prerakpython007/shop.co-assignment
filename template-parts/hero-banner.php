<?php
$image = get_field( 'image' );
$heading = get_field( 'heading' );
$subheading = get_field( 'subheading' );
$button_text = get_field( 'button_text' );
$button_link = get_field( 'button_link' );
$stat_1 = get_field( 'stat_1' );
$title_1 = get_field( 'title_1' );
$stat_2 = get_field( 'stat_2' );
$title_2 = get_field( 'title_2' );
$stat_3 = get_field( 'stat_3' );
$title_3 = get_field( 'title_3' );
?>

<section class="hero-banner" id="hero-banner">
    <div class="hero-banner__content">
        <?php if ( $heading ) : ?>
            <h1 class="hero-banner__heading"><?php echo esc_html( $heading ); ?></h1>
        <?php endif; ?>

        <?php if ( $subheading ) : ?>
            <p class="hero-banner__subheading"><?php echo esc_html( $subheading ); ?></p>
        <?php endif; ?>

        <?php if ( $button_text && $button_link ) : ?>
            <a href="<?php echo esc_url( $button_link ); ?>" class="hero-banner__button">
                <?php echo esc_html( $button_text ); ?>
            </a>
        <?php endif; ?>

        <?php if ( $stat_1 !== '' || $title_1 !== '' || $stat_2 !== '' || $title_2 !== '' || $stat_3 !== '' || $title_3 !== '' ) : ?>
            <div class="hero-banner__stats">
                <div class="hero-banner__stat">
                    <span class="hero-banner__stat-number"><?php echo intval( $stat_1 ); ?>+</span>
                    <span class="hero-banner__stat-label"><?php echo esc_html( $title_1 ); ?></span>
                </div>
                <div class="hero-banner__stat">
                    <span class="hero-banner__stat-number"><?php echo intval( $stat_2 ); ?>+</span>
                    <span class="hero-banner__stat-label"><?php echo esc_html( $title_2 ); ?></span>
                </div>
                <div class="hero-banner__stat">
                    <span class="hero-banner__stat-number"><?php echo intval( $stat_3 ); ?>+</span>
                    <span class="hero-banner__stat-label"><?php echo esc_html( $title_3 ); ?></span>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php if ( $image ) : ?>
        <img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>" class="hero-banner__image">
    <?php endif; ?>
</section>