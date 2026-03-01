<?php
/**
 * Template Part: Featured Properties Section
 */
$featured_query = new WP_Query( [
    'post_type'      => 'property',
    'posts_per_page' => 6,
    'post_status'    => 'publish',
    'meta_query'     => [
        [
            'key'   => 'property_featured',
            'value' => '1',
        ],
    ],
] );

// Fallback — if no featured properties, show latest
if ( ! $featured_query->have_posts() ) {
    $featured_query = new WP_Query( [
        'post_type'      => 'property',
        'posts_per_page' => 6,
        'post_status'    => 'publish',
    ] );
}

if ( ! $featured_query->have_posts() ) return;
?>

<section class="section section--featured-properties" id="featuredProperties">
    <div class="container">

        <!-- Section Header -->
        <div class="section-header" data-aos="fade-up">
            <span class="section-eyebrow">Handpicked For You</span>
            <h2 class="section-title">Featured Properties</h2>
            <p class="section-subtitle">Explore our curated selection of premium properties across Dubai's most prestigious communities.</p>
        </div>

        <!-- Filter Tabs -->
        <div class="property-filter-tabs" data-aos="fade-up" data-aos-delay="100">
            <button class="filter-tab active" data-filter="*">All</button>
            <button class="filter-tab" data-filter=".type-apartment">Apartments</button>
            <button class="filter-tab" data-filter=".type-villa">Villas</button>
            <button class="filter-tab" data-filter=".type-off-plan">Off-Plan</button>
            <button class="filter-tab" data-filter=".type-commercial">Commercial</button>
        </div>

        <!-- Properties Grid -->
        <div class="properties-grid" id="featuredGrid">
            <?php
            $delay = 0;
            while ( $featured_query->have_posts() ) :
                $featured_query->the_post();
                $type_terms = get_the_terms( get_the_ID(), 'property_type' );
                $type_slug  = ( $type_terms && ! is_wp_error( $type_terms ) ) ? 'type-' . $type_terms[0]->slug : '';
                ?>
                <div class="properties-grid__item <?php echo esc_attr( $type_slug ); ?>"
                     data-aos="fade-up"
                     data-aos-delay="<?php echo esc_attr( $delay * 100 ); ?>">
                    <?php get_template_part( 'template-parts/property', 'card' ); ?>
                </div>
                <?php
                $delay++;
                if ( $delay > 5 ) $delay = 0;
            endwhile;
            wp_reset_postdata();
            ?>
        </div>

        <!-- CTA -->
        <div class="section-cta" data-aos="fade-up">
            <a href="<?php echo esc_url( home_url( '/properties' ) ); ?>" class="btn btn--outline btn--lg">
                View All Properties
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
        </div>

    </div>
</section>

<?php
// Isotope-like pure CSS filtering — handled via JS in main.js
?>
