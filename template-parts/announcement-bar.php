<?php
$announcement_text = get_field( 'announcement_text' );
$link_url = get_field( 'link_url' );

if ( $announcement_text ) : ?>
    <div class="announcement-bar">
        <?php if ( $link_url ) : ?>
            <a href="<?php echo esc_url( $link_url ); ?>">
                <?php echo esc_html( $announcement_text ); ?>
            </a>
        <?php else : ?>
            <p><?php echo esc_html( $announcement_text ); ?></p>
        <?php endif; ?>
    </div>
<?php endif; ?>