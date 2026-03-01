<?php
/**
 * Template Part: Hero Section
 * Full-screen hero with overlay, headline, and advanced property search bar.
 */
$hero_image = get_theme_mod( 'hero_background_image', URBANNEST_URI . '/assets/images/hero-bg.jpg' );
$hero_badge  = get_theme_mod( 'hero_badge_text', 'Dubai\'s Most Trusted Luxury Agency' );
$hero_title  = get_theme_mod( 'hero_title',      'Find Your Perfect Home in Dubai' );
$hero_sub    = get_theme_mod( 'hero_subtitle',   'Explore thousands of premium properties — villas, apartments, off-plan, and commercial — in Dubai\'s most sought-after communities.' );

// Get taxonomy terms for dropdowns
$locations = get_terms( [ 'taxonomy' => 'property_location', 'hide_empty' => false ] );
$types     = get_terms( [ 'taxonomy' => 'property_type',     'hide_empty' => false ] );
?>

<section class="hero" style="background-image: url('<?php echo esc_url( $hero_image ); ?>');" aria-label="Hero">
    <!-- Gradient overlay -->
    <div class="hero__overlay"></div>

    <!-- Particles decoration -->
    <div class="hero__particles" aria-hidden="true">
        <span class="particle"></span><span class="particle"></span>
        <span class="particle"></span><span class="particle"></span>
        <span class="particle"></span><span class="particle"></span>
    </div>

    <div class="container hero__content">

        <!-- Badge -->
        <div class="hero__badge" data-aos="fade-down" data-aos-duration="800">
            <span class="badge-dot"></span>
            <?php echo esc_html( $hero_badge ); ?>
        </div>

        <!-- Headline -->
        <h1 class="hero__title" data-aos="fade-up" data-aos-duration="900" data-aos-delay="100">
            <?php echo wp_kses_post( $hero_title ); ?>
        </h1>

        <!-- Sub-headline -->
        <p class="hero__subtitle" data-aos="fade-up" data-aos-duration="900" data-aos-delay="200">
            <?php echo esc_html( $hero_sub ); ?>
        </p>

        <!-- Stats Strip -->
        <div class="hero__stats" data-aos="fade-up" data-aos-duration="900" data-aos-delay="300">
            <div class="hero__stat">
                <strong class="hero__stat-num" data-count="2500">0</strong>
                <span class="hero__stat-label">Properties Listed</span>
            </div>
            <div class="hero__stat-divider" aria-hidden="true"></div>
            <div class="hero__stat">
                <strong class="hero__stat-num" data-count="1800">0</strong>
                <span class="hero__stat-label">Happy Clients</span>
            </div>
            <div class="hero__stat-divider" aria-hidden="true"></div>
            <div class="hero__stat">
                <strong class="hero__stat-num" data-count="15">0</strong>
                <span class="hero__stat-label">Years Experience</span>
            </div>
            <div class="hero__stat-divider" aria-hidden="true"></div>
            <div class="hero__stat">
                <strong class="hero__stat-num" data-count="98">0</strong>
                <span class="hero__stat-label">% Client Satisfaction</span>
            </div>
        </div>

        <!-- Advanced Search Bar -->
        <div class="hero__search-wrapper" data-aos="fade-up" data-aos-duration="900" data-aos-delay="400">

            <!-- Search Tabs -->
            <div class="search-tabs">
                <button class="search-tab active" data-tab="buy">Buy</button>
                <button class="search-tab" data-tab="rent">Rent</button>
                <button class="search-tab" data-tab="off-plan">Off-Plan</button>
                <button class="search-tab" data-tab="commercial">Commercial</button>
            </div>

            <form class="hero-search" id="heroSearchForm" action="<?php echo esc_url( home_url( '/properties' ) ); ?>" method="GET">
                <input type="hidden" name="tab" id="searchTabInput" value="buy">

                <div class="hero-search__fields">

                    <!-- Location -->
                    <div class="hero-search__field hero-search__field--location">
                        <label class="hero-search__label">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            Location
                        </label>
                        <select name="location" class="hero-search__select">
                            <option value="">All Dubai Areas</option>
                            <?php if ( ! is_wp_error( $locations ) ) :
                                foreach ( $locations as $loc ) : ?>
                                    <option value="<?php echo esc_attr( $loc->slug ); ?>"><?php echo esc_html( $loc->name ); ?></option>
                                <?php endforeach;
                            endif; ?>
                        </select>
                    </div>

                    <div class="hero-search__divider" aria-hidden="true"></div>

                    <!-- Property Type -->
                    <div class="hero-search__field">
                        <label class="hero-search__label">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9,22 9,12 15,12 15,22"/></svg>
                            Property Type
                        </label>
                        <select name="type" class="hero-search__select">
                            <option value="">All Types</option>
                            <?php if ( ! is_wp_error( $types ) ) :
                                foreach ( $types as $type ) : ?>
                                    <option value="<?php echo esc_attr( $type->slug ); ?>"><?php echo esc_html( $type->name ); ?></option>
                                <?php endforeach;
                            endif; ?>
                        </select>
                    </div>

                    <div class="hero-search__divider" aria-hidden="true"></div>

                    <!-- Price Range -->
                    <div class="hero-search__field">
                        <label class="hero-search__label">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
                            Price Range
                        </label>
                        <select name="price_range" class="hero-search__select" id="priceRangeSelect">
                            <option value="">Any Price</option>
                            <option value="0-500000">Under AED 500K</option>
                            <option value="500000-1000000">AED 500K – 1M</option>
                            <option value="1000000-2000000">AED 1M – 2M</option>
                            <option value="2000000-5000000">AED 2M – 5M</option>
                            <option value="5000000-10000000">AED 5M – 10M</option>
                            <option value="10000000-999999999">Above AED 10M</option>
                        </select>
                        <input type="hidden" name="min_price" id="minPrice">
                        <input type="hidden" name="max_price" id="maxPrice">
                    </div>

                    <div class="hero-search__divider" aria-hidden="true"></div>

                    <!-- Bedrooms -->
                    <div class="hero-search__field hero-search__field--beds">
                        <label class="hero-search__label">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 4v16"/><path d="M2 8h18a2 2 0 012 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/></svg>
                            Bedrooms
                        </label>
                        <select name="bedrooms" class="hero-search__select">
                            <option value="">Any Beds</option>
                            <option value="0">Studio</option>
                            <option value="1">1+</option>
                            <option value="2">2+</option>
                            <option value="3">3+</option>
                            <option value="4">4+</option>
                            <option value="5">5+</option>
                        </select>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="hero-search__submit">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <span>Search</span>
                    </button>
                </div>

                <!-- Advanced Toggle -->
                <div class="hero-search__advanced-toggle">
                    <button type="button" class="advanced-toggle-btn" id="advancedToggle">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg>
                        Advanced Filters
                    </button>
                    <div class="hero-search__quick-tags">
                        <a href="<?php echo esc_url( home_url( '/properties/?type=villa' ) ); ?>" class="quick-tag">Villas</a>
                        <a href="<?php echo esc_url( home_url( '/properties/?location=dubai-marina' ) ); ?>" class="quick-tag">Dubai Marina</a>
                        <a href="<?php echo esc_url( home_url( '/properties/?location=palm-jumeirah' ) ); ?>" class="quick-tag">Palm Jumeirah</a>
                        <a href="<?php echo esc_url( home_url( '/properties/?type=off-plan' ) ); ?>" class="quick-tag">Off-Plan</a>
                        <a href="<?php echo esc_url( home_url( '/properties/?location=downtown-dubai' ) ); ?>" class="quick-tag">Downtown Dubai</a>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="hero__scroll-indicator" aria-hidden="true">
        <span class="scroll-indicator__dot"></span>
        <span class="scroll-indicator__text">Scroll to explore</span>
    </div>
</section>
