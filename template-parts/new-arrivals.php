<?php
$collection = get_field( 'select_collection' );
$products_count = get_field( 'products_count' ) ? get_field( 'products_count' ) : 4;

// Build query args — fetch all products
$args = array(
    'post_type'      => 'product',
    'posts_per_page' => -1,
    'tax_query'      => array(),
);

if ( $collection ) {
    $args['tax_query'][] = array(
        'taxonomy' => 'product_category',
        'field'    => 'term_id',
        'terms'    => intval( $collection ),
    );
}

$products = new WP_Query( $args );
$all_products = $products->posts;
$initial_count = intval( $products_count );
?>

<section class="new-arrivals">
    <h2 class="new-arrivals__title">New Arrivals</h2>

    <?php if ( ! empty( $all_products ) ) : ?>
        <div class="new-arrivals__grid">
            <?php foreach ( $all_products as $index => $post ) : setup_postdata( $post ); ?>
                <?php
                $price      = get_field( 'price', $post->ID );
                $sale_price = get_field( 'sale_price', $post->ID );
                $rating     = get_field( 'rating', $post->ID );
                $image      = get_field( 'product_image', $post->ID );
                $is_extra = $index >= $initial_count;
                ?>
                <div class="product-card<?php if ( $is_extra ) : ?> is-extra<?php endif; ?>">
                    <?php if ( $image ) : ?>
                        <img
                            src="<?php echo esc_url( $image['url'] ); ?>"
                            alt="<?php echo esc_attr( $image['alt'] ? $image['alt'] : get_the_title( $post->ID ) ); ?>"
                            class="product-card__image"
                            loading="lazy"
                        >
                    <?php endif; ?>

                    <h3 class="product-card__title"><?php echo esc_html( get_the_title( $post->ID ) ); ?></h3>

                    <?php if ( $rating ) : ?>
                        <div class="product-card__rating">
                            <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                                <span><?php echo $i <= intval( $rating ) ? '★' : '☆'; ?></span>
                            <?php endfor; ?>
                        </div>
                    <?php endif; ?>

                    <div class="product-card__price">
                        <?php if ( $sale_price ) : ?>
                            <span class="product-card__price--sale">$<?php echo esc_html( $sale_price ); ?></span>
                            <span class="product-card__price--original">$<?php echo esc_html( $price ); ?></span>
                        <?php else : ?>
                            <span>$<?php echo esc_html( $price ); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ( count( $all_products ) > $initial_count ) : ?>
            <div class="new-arrivals__scroll-hint">
                <span>Swipe</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M13 6l6 6-6 6"/>
                </svg>
            </div>
            <div class="new-arrivals__footer">
                <button class="new-arrivals__view-more" id="viewMoreBtn">
                    View more
                </button>
            </div>
        <?php endif; ?>
    <?php else : ?>
        <p style="padding: 20px; text-align: center; color: #999;">No products found.</p>
    <?php endif; ?>

    <?php wp_reset_postdata(); ?>
</section>
