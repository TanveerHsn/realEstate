<?php
/**
 * Template Part: Testimonials Section
 */
$testimonials = [
    [
        'name'       => 'James Thornton',
        'location'   => 'London, UK',
        'role'       => 'Property Investor',
        'rating'     => 5,
        'text'       => 'UrbanNest guided me through purchasing two off-plan units in Dubai Marina. Their ROI analysis was spot-on — both units are now generating 8.5% annual yield. The process was seamless despite me being overseas. I cannot recommend them highly enough.',
        'property'   => 'Dubai Marina — 2BR Apartment',
        'value'      => 'AED 2.4M',
        'avatar'     => URBANNEST_URI . '/assets/images/testimonials/t1.jpg',
    ],
    [
        'name'       => 'Priya Sharma',
        'location'   => 'Mumbai, India',
        'role'       => 'First-Time Buyer',
        'rating'     => 5,
        'text'       => 'As a first-time buyer in Dubai, I was nervous about the process. Arjun from UrbanNest was incredible — patient, knowledgeable, and always available on WhatsApp. He found us the perfect apartment in JVC within our budget. We moved in 6 weeks after first contact!',
        'property'   => 'Jumeirah Village Circle — 1BR',
        'value'      => 'AED 750K',
        'avatar'     => URBANNEST_URI . '/assets/images/testimonials/t2.jpg',
    ],
    [
        'name'       => 'Dmitri Volkov',
        'location'   => 'Moscow, Russia',
        'role'       => 'HNW Investor',
        'rating'     => 5,
        'text'       => 'I have worked with agencies in London, Paris, and Dubai. UrbanNest stands apart in terms of professionalism and market depth. Natalia secured me an off-plan penthouse at pre-launch price — it appreciated 40% before handover. Exceptional.',
        'property'   => 'Palm Jumeirah — Penthouse',
        'value'      => 'AED 18M',
        'avatar'     => URBANNEST_URI . '/assets/images/testimonials/t3.jpg',
    ],
    [
        'name'       => 'Sarah & Michael Chen',
        'location'   => 'Singapore',
        'role'       => 'Family Relocation',
        'rating'     => 5,
        'text'       => 'Relocating a family of five is stressful enough without the added complexity of finding a school-district villa. Sophie at UrbanNest managed everything — school proximity analysis, community walkthrough, and even connected us with a relocation consultant. Five stars.',
        'property'   => 'Arabian Ranches 3 — 5BR Villa',
        'value'      => 'AED 6.2M',
        'avatar'     => URBANNEST_URI . '/assets/images/testimonials/t4.jpg',
    ],
    [
        'name'       => 'Ahmed Al Rashidi',
        'location'   => 'Dubai, UAE',
        'role'       => 'Repeat Client (3rd Purchase)',
        'rating'     => 5,
        'text'       => 'I have bought and sold three properties through UrbanNest over 7 years. They always achieve above-asking price for my sales, and their after-sales support through the DLD process is unrivalled in Dubai. Loyal customer for life.',
        'property'   => 'Downtown Dubai — 3BR Apartment',
        'value'      => 'AED 4.8M',
        'avatar'     => URBANNEST_URI . '/assets/images/testimonials/t5.jpg',
    ],
    [
        'name'       => 'Claudia Becker',
        'location'   => 'Frankfurt, Germany',
        'role'       => 'Commercial Investor',
        'rating'     => 5,
        'text'       => 'We acquired three retail units in DIFC through UrbanNest\'s commercial division. Their understanding of commercial yields, fit-out regulations, and tenant placement was impressive. The team managed the entire transaction while I remained in Germany.',
        'property'   => 'DIFC — Retail Units (×3)',
        'value'      => 'AED 11.5M',
        'avatar'     => URBANNEST_URI . '/assets/images/testimonials/t6.jpg',
    ],
];
?>

<section class="section section--testimonials" id="testimonials">
    <div class="container">

        <!-- Section Header -->
        <div class="section-header" data-aos="fade-up">
            <span class="section-eyebrow">Client Stories</span>
            <h2 class="section-title">What Our Clients Say</h2>
            <p class="section-subtitle">Real experiences from real clients across 45+ countries who trusted UrbanNest Realty with their most important property decisions.</p>
        </div>

        <!-- Rating Summary -->
        <div class="rating-summary" data-aos="fade-up" data-aos-delay="100">
            <div class="rating-summary__stars">
                <?php for ( $s = 1; $s <= 5; $s++ ) : ?>
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="#C9A96E"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                <?php endfor; ?>
            </div>
            <div class="rating-summary__score">4.9 / 5.0</div>
            <div class="rating-summary__count">Based on 1,247 verified reviews on Google, Bayut & Property Finder</div>
        </div>

        <!-- Testimonials Slider -->
        <div class="testimonials-swiper swiper" data-aos="fade-up" data-aos-delay="200">
            <div class="swiper-wrapper">
                <?php foreach ( $testimonials as $t ) : ?>
                    <div class="swiper-slide">
                        <div class="testimonial-card">

                            <!-- Quote Mark -->
                            <div class="testimonial-card__quote-mark" aria-hidden="true">
                                <svg width="48" height="36" viewBox="0 0 48 36" fill="none"><path d="M0 36V22.8C0 10.2 6.4 3.2 19.2 0L21.6 3.6C15.6 5.6 12 10 11.6 16H20V36H0ZM28 36V22.8C28 10.2 34.4 3.2 47.2 0L49.6 3.6C43.6 5.6 40 10 39.6 16H48V36H28Z" fill="currentColor"/></svg>
                            </div>

                            <!-- Rating -->
                            <div class="testimonial-card__rating">
                                <?php for ( $s = 1; $s <= $t['rating']; $s++ ) : ?>
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="#C9A96E"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <?php endfor; ?>
                            </div>

                            <!-- Text -->
                            <blockquote class="testimonial-card__text">
                                <p><?php echo esc_html( $t['text'] ); ?></p>
                            </blockquote>

                            <!-- Property Info -->
                            <div class="testimonial-card__property">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9,22 9,12 15,12 15,22"/></svg>
                                <?php echo esc_html( $t['property'] ); ?> &nbsp;&bull;&nbsp; <?php echo esc_html( $t['value'] ); ?>
                            </div>

                            <!-- Author -->
                            <div class="testimonial-card__author">
                                <div class="testimonial-card__avatar">
                                    <img src="<?php echo esc_url( $t['avatar'] ); ?>"
                                         alt="<?php echo esc_attr( $t['name'] ); ?>"
                                         width="56" height="56"
                                         loading="lazy">
                                </div>
                                <div class="testimonial-card__author-info">
                                    <strong><?php echo esc_html( $t['name'] ); ?></strong>
                                    <span><?php echo esc_html( $t['role'] ); ?> &middot; <?php echo esc_html( $t['location'] ); ?></span>
                                </div>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Controls -->
            <div class="testimonials-swiper__pagination swiper-pagination"></div>
            <div class="testimonials-swiper__prev swiper-button-prev" aria-label="Previous"></div>
            <div class="testimonials-swiper__next swiper-button-next" aria-label="Next"></div>
        </div>

        <!-- Google Reviews Link -->
        <div class="review-platforms" data-aos="fade-up">
            <span class="review-platforms__label">Also find us on:</span>
            <a href="#" class="review-platform-link" target="_blank" rel="noopener">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
                Google Reviews
            </a>
            <a href="#" class="review-platform-link" target="_blank" rel="noopener">Property Finder</a>
            <a href="#" class="review-platform-link" target="_blank" rel="noopener">Bayut</a>
            <a href="#" class="review-platform-link" target="_blank" rel="noopener">Dubizzle</a>
        </div>

    </div>
</section>
