<?php
// Loop through 5 fixed logo slots, only render filled ones
$logo_count = 5;
$has_logos = false;

// Check if at least one logo is filled (so we don't render empty wrapper)
for ( $i = 1; $i <= $logo_count; $i++ ) {
    if ( get_field( "logo_{$i}_image" ) ) {
        $has_logos = true;
        break;
    }
}

if ( $has_logos ) : ?>
    <section class="brand-logos">
        <ul class="brand-logos__list">
            <?php for ( $i = 1; $i <= $logo_count; $i++ ) :
                $logo_image = get_field( "logo_{$i}_image" );
                $logo_name  = get_field( "logo_{$i}_name" );

                if ( $logo_image ) : ?>
                    <li class="brand-logos__item">
                        <img
                            src="<?php echo esc_url( $logo_image['url'] ); ?>"
                            alt="<?php echo esc_attr( $logo_name ? $logo_name : '' ); ?>"
                            class="brand-logos__image"
                        >
                    </li>
                <?php endif;
            endfor; ?>
        </ul>
    </section>
<?php endif; ?>