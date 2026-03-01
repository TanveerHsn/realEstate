<?php
/**
 * Template Part: Property Categories
 */
$categories = [
    [
        'title'    => 'Apartments',
        'slug'     => 'apartment',
        'count'    => '840+',
        'desc'     => 'Modern studios to penthouses in Dubai\'s skyline',
        'icon'     => '<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3"><rect x="3" y="2" width="18" height="20" rx="1"/><line x1="9" y1="22" x2="9" y2="12"/><line x1="15" y1="22" x2="15" y2="12"/><rect x="6" y="5" width="3" height="3"/><rect x="15" y="5" width="3" height="3"/><rect x="6" y="11" width="3" height="3"/><rect x="15" y="11" width="3" height="3"/><path d="M9 12h6v10H9z"/></svg>',
        'bg_color' => '#F0EAD8',
        'featured_areas' => 'Downtown Dubai · Marina · Business Bay',
    ],
    [
        'title'    => 'Villas & Townhouses',
        'slug'     => 'villa',
        'count'    => '320+',
        'desc'     => 'Exclusive gated communities with private pools',
        'icon'     => '<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9,22 9,12 15,12 15,22"/></svg>',
        'bg_color' => '#E8F0E8',
        'featured_areas' => 'Arabian Ranches · Dubai Hills · Palm Jumeirah',
    ],
    [
        'title'    => 'Commercial',
        'slug'     => 'commercial',
        'count'    => '180+',
        'desc'     => 'Premium offices, retail, and warehouse spaces',
        'icon'     => '<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3"><rect x="2" y="3" width="20" height="18" rx="1"/><path d="M8 3v18"/><path d="M16 3v18"/><path d="M2 9h20"/><path d="M2 15h20"/></svg>',
        'bg_color' => '#E8EAF0',
        'featured_areas' => 'DIFC · Business Bay · JLT',
    ],
    [
        'title'    => 'Off-Plan Projects',
        'slug'     => 'off-plan',
        'count'    => '95+',
        'desc'     => 'Invest early in Dubai\'s most anticipated developments',
        'icon'     => '<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3"><polygon points="12,2 2,7 12,12 22,7"/><polyline points="2,17 12,22 22,17"/><polyline points="2,12 12,17 22,12"/></svg>',
        'bg_color' => '#F0E8E8',
        'featured_areas' => 'Dubai Creek · MBR City · Emaar Beachfront',
    ],
];
?>

<section class="section section--categories" id="propertyCategories">
    <div class="container">

        <!-- Section Header -->
        <div class="section-header" data-aos="fade-up">
            <span class="section-eyebrow">Browse By Category</span>
            <h2 class="section-title">Find Your Ideal Property Type</h2>
            <p class="section-subtitle">Whether you're looking for a city apartment, a spacious villa, or a smart investment — we have it all.</p>
        </div>

        <!-- Categories Grid -->
        <div class="categories-grid">
            <?php foreach ( $categories as $i => $cat ) : ?>
                <a href="<?php echo esc_url( home_url( '/properties/?type=' . $cat['slug'] ) ); ?>"
                   class="category-card"
                   style="--cat-bg: <?php echo esc_attr( $cat['bg_color'] ); ?>;"
                   data-aos="fade-up"
                   data-aos-delay="<?php echo esc_attr( $i * 100 ); ?>">

                    <div class="category-card__icon">
                        <?php echo $cat['icon']; // Icon is trusted SVG markup ?>
                    </div>

                    <div class="category-card__body">
                        <div class="category-card__count"><?php echo esc_html( $cat['count'] ); ?></div>
                        <h3 class="category-card__title"><?php echo esc_html( $cat['title'] ); ?></h3>
                        <p class="category-card__desc"><?php echo esc_html( $cat['desc'] ); ?></p>
                        <p class="category-card__areas"><?php echo esc_html( $cat['featured_areas'] ); ?></p>
                    </div>

                    <div class="category-card__arrow">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </div>

                </a>
            <?php endforeach; ?>
        </div>

        <!-- Community Showcase -->
        <div class="community-strip" data-aos="fade-up" data-aos-delay="200">
            <span class="community-strip__label">Top Communities:</span>
            <?php
            $areas = [
                'Downtown Dubai'        => home_url( '/properties/?location=downtown-dubai' ),
                'Dubai Marina'          => home_url( '/properties/?location=dubai-marina' ),
                'Palm Jumeirah'         => home_url( '/properties/?location=palm-jumeirah' ),
                'Business Bay'          => home_url( '/properties/?location=business-bay' ),
                'JVC'                   => home_url( '/properties/?location=jvc' ),
                'Dubai Hills Estate'    => home_url( '/properties/?location=dubai-hills' ),
                'Arabian Ranches'       => home_url( '/properties/?location=arabian-ranches' ),
                'DIFC'                  => home_url( '/properties/?location=difc' ),
                'Emaar Beachfront'      => home_url( '/properties/?location=emaar-beachfront' ),
            ];
            foreach ( $areas as $label => $url ) : ?>
                <a href="<?php echo esc_url( $url ); ?>" class="community-tag"><?php echo esc_html( $label ); ?></a>
            <?php endforeach; ?>
        </div>

    </div>
</section>
