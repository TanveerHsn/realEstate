<?php
/**
 * single-property.php — Full property detail page.
 */
get_header();
the_post();

$pid         = get_the_ID();
$price       = get_post_meta( $pid, 'property_price',        true );
$price_suf   = get_post_meta( $pid, 'property_price_suffix', true );
$beds        = get_post_meta( $pid, 'property_bedrooms',     true );
$baths       = get_post_meta( $pid, 'property_bathrooms',    true );
$area        = get_post_meta( $pid, 'property_area',         true );
$area_unit   = get_post_meta( $pid, 'property_area_unit',    true ) ?: 'sqft';
$garage      = get_post_meta( $pid, 'property_garage',       true );
$floors      = get_post_meta( $pid, 'property_floors',       true );
$year        = get_post_meta( $pid, 'property_year_built',   true );
$address     = get_post_meta( $pid, 'property_address',      true );
$community   = get_post_meta( $pid, 'property_community',    true );
$city        = get_post_meta( $pid, 'property_city',         true ) ?: 'Dubai';
$lat         = get_post_meta( $pid, 'property_latitude',     true );
$lng         = get_post_meta( $pid, 'property_longitude',    true );
$agent_name  = get_post_meta( $pid, 'property_agent_name',  true ) ?: 'UrbanNest Team';
$agent_phone = get_post_meta( $pid, 'property_agent_phone', true ) ?: '971542567890';
$agent_email = get_post_meta( $pid, 'property_agent_email', true ) ?: 'info@urbannestrealty.ae';
$virtual     = get_post_meta( $pid, 'property_virtual_tour',true );
$video       = get_post_meta( $pid, 'property_video_url',   true );
$completion  = get_post_meta( $pid, 'property_completion',  true );
$roi         = get_post_meta( $pid, 'property_roi',         true );

$type_terms  = get_the_terms( $pid, 'property_type' );
$loc_terms   = get_the_terms( $pid, 'property_location' );
$stat_terms  = get_the_terms( $pid, 'property_status' );

$gallery_ids = get_post_meta( $pid, '_product_image_gallery', true ); // or custom field
$wa_msg      = rawurlencode( 'Hello, I am interested in: ' . get_the_title() . ' — ' . get_the_permalink() );
$wa_link     = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $agent_phone) . '?text=' . $wa_msg;

$amenities = [
    'Swimming Pool', 'Private Gym', 'Concierge Service', 'Covered Parking',
    'Children\'s Play Area', 'Barbecue Area', 'Business Centre',
    'Sauna & Steam Room', 'Rooftop Terrace', 'High-Speed Internet',
    'Smart Home System', 'Security 24/7',
];
?>

<main id="main-content" role="main">
    <div class="container">

        <!-- Breadcrumbs -->
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a>
            <span class="breadcrumbs__sep">/</span>
            <a href="<?php echo esc_url( home_url('/properties') ); ?>">Properties</a>
            <?php if ( $type_terms && ! is_wp_error($type_terms) ) : ?>
                <span class="breadcrumbs__sep">/</span>
                <a href="<?php echo esc_url( home_url('/properties/?type=' . $type_terms[0]->slug) ); ?>"><?php echo esc_html( $type_terms[0]->name ); ?></a>
            <?php endif; ?>
            <span class="breadcrumbs__sep">/</span>
            <span class="breadcrumbs__current"><?php the_title(); ?></span>
        </nav>

        <div class="single-property">

            <!-- Gallery -->
            <div class="property-hero-gallery">
                <div class="property-gallery-swiper swiper">
                    <div class="swiper-wrapper">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="swiper-slide">
                                <?php the_post_thumbnail( 'property-hero', [ 'alt' => get_the_title() ] ); ?>
                            </div>
                        <?php endif; ?>
                        <?php
                        // Additional gallery images stored as post meta (comma-separated IDs)
                        $gallery_meta = get_post_meta( $pid, 'property_gallery_ids', true );
                        if ( $gallery_meta ) :
                            $img_ids = array_map('intval', explode(',', $gallery_meta));
                            foreach ( $img_ids as $img_id ) :
                                $img = wp_get_attachment_image( $img_id, 'property-hero', false, [ 'alt' => get_the_title() ] );
                                if ( $img ) : ?>
                                    <div class="swiper-slide"><?php echo $img; ?></div>
                                <?php endif;
                            endforeach;
                        endif; ?>
                    </div>
                    <div class="swiper-button-prev gallery-btn-prev" aria-label="Previous image"></div>
                    <div class="swiper-button-next gallery-btn-next" aria-label="Next image"></div>
                </div>

                <!-- Thumbs -->
                <div class="gallery-thumb-swiper swiper">
                    <div class="swiper-wrapper">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="swiper-slide"><?php the_post_thumbnail('property-thumb'); ?></div>
                        <?php endif; ?>
                        <?php
                        if ( $gallery_meta ) :
                            foreach ( $img_ids as $img_id ) :
                                $img = wp_get_attachment_image( $img_id, 'property-thumb' );
                                if ( $img ) : ?>
                                    <div class="swiper-slide"><?php echo $img; ?></div>
                                <?php endif;
                            endforeach;
                        endif; ?>
                    </div>
                </div>

                <!-- Badges -->
                <div class="property-badge-gallery">
                    <?php if ( $stat_terms && ! is_wp_error($stat_terms) ) : ?>
                        <span class="property-badge badge--<?php echo esc_attr( $stat_terms[0]->slug ); ?>"><?php echo esc_html( $stat_terms[0]->name ); ?></span>
                    <?php endif; ?>
                    <?php if ( $type_terms && ! is_wp_error($type_terms) ) : ?>
                        <span class="property-badge badge--type"><?php echo esc_html( $type_terms[0]->name ); ?></span>
                    <?php endif; ?>
                </div>

                <!-- Share & Virtual Tour buttons -->
                <div style="position:absolute;top:1.25rem;right:1.25rem;z-index:3;display:flex;gap:.75rem;">
                    <?php if ( $virtual ) : ?>
                        <a href="<?php echo esc_url( $virtual ); ?>" target="_blank" rel="noopener"
                           class="btn btn--gold btn--sm" style="backdrop-filter:blur(4px);">
                           360° Virtual Tour
                        </a>
                    <?php endif; ?>
                    <?php if ( $video ) : ?>
                        <a href="<?php echo esc_url( $video ); ?>" target="_blank" rel="noopener"
                           class="btn btn--navy btn--sm" style="backdrop-filter:blur(4px);">
                           Watch Video
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Single Property Layout -->
            <div class="single-property__layout">

                <!-- ===== MAIN CONTENT ===== -->
                <div class="property-details-main">

                    <!-- Headline -->
                    <div class="property-headline">
                        <div>
                            <h1 class="property-title"><?php the_title(); ?></h1>
                            <p style="display:flex;align-items:center;gap:.5rem;font-size:.9rem;color:var(--color-gray-600);margin-top:.5rem;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:var(--color-gold)"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                <?php echo esc_html( trim( $community . ', ' . $city, ', ' ) ); ?>
                            </p>
                        </div>
                        <div class="property-price-block">
                            <div class="property-price-main"><?php echo esc_html( urbannest_format_price( $price ) ); ?></div>
                            <?php if ( $price_suf ) : ?>
                                <p class="property-price-note"><?php echo esc_html( $price_suf ); ?></p>
                            <?php endif; ?>
                            <?php if ( $roi ) : ?>
                                <p style="font-size:.8rem;color:var(--color-green);font-weight:600;margin-top:.25rem;">Expected ROI: <?php echo esc_html( $roi ); ?>%</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Meta Bar -->
                    <div class="property-meta-bar">
                        <?php if ( $beds !== '' ) : ?>
                            <div class="property-meta-item">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 4v16"/><path d="M2 8h18a2 2 0 012 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/></svg>
                                <strong><?php echo $beds ? esc_html($beds) : 'Studio'; ?></strong> Bedrooms
                            </div>
                        <?php endif; ?>
                        <?php if ( $baths ) : ?>
                            <div class="property-meta-item">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 6l6-4 1 4"/><path d="M2 22l2-2"/><path d="M2 10h20v2a8 8 0 01-8 8H10a8 8 0 01-8-8v-2z"/><path d="M22 22l-2-2"/></svg>
                                <strong><?php echo esc_html($baths); ?></strong> Bathrooms
                            </div>
                        <?php endif; ?>
                        <?php if ( $area ) : ?>
                            <div class="property-meta-item">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/></svg>
                                <strong><?php echo esc_html( number_format((float)$area) ); ?></strong> <?php echo esc_html($area_unit); ?>
                            </div>
                        <?php endif; ?>
                        <?php if ( $garage ) : ?>
                            <div class="property-meta-item">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="7" width="20" height="15" rx="2"/><path d="M16 7V5a2 2 0 00-4 0v2M8 7V5a2 2 0 00-4 0v2"/></svg>
                                <strong><?php echo esc_html($garage); ?></strong> Parking
                            </div>
                        <?php endif; ?>
                        <?php if ( $year ) : ?>
                            <div class="property-meta-item">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                <strong><?php echo esc_html($year); ?></strong> Year Built
                            </div>
                        <?php endif; ?>
                        <?php if ( $completion ) : ?>
                            <div class="property-meta-item">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                Completion: <strong><?php echo esc_html($completion); ?></strong>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Description -->
                    <div class="property-description">
                        <h2>About This Property</h2>
                        <?php the_content(); ?>
                    </div>

                    <!-- Amenities -->
                    <?php
                    $custom_amenities = get_post_meta( $pid, 'property_amenities', true );
                    $amenity_list = $custom_amenities ? array_map('trim', explode(',', $custom_amenities)) : $amenities;
                    ?>
                    <div class="property-amenities">
                        <h3>Amenities &amp; Features</h3>
                        <div class="amenities-grid">
                            <?php foreach ( $amenity_list as $am ) : ?>
                                <div class="amenity-item">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                    <?php echo esc_html( $am ); ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Location / Map -->
                    <?php if ( $lat && $lng ) : ?>
                        <div class="property-map">
                            <h3>Location</h3>
                            <p style="font-size:.875rem;color:var(--color-gray-600);margin-bottom:1rem;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align:middle;color:var(--color-gold)"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                <?php echo esc_html( $address ?: trim( $community . ', ' . $city, ', ' ) ); ?>
                            </p>
                            <div class="contact-map-embed">
                                <iframe
                                    title="Property Location"
                                    src="https://maps.google.com/maps?q=<?php echo esc_attr($lat); ?>,<?php echo esc_attr($lng); ?>&z=15&output=embed"
                                    allowfullscreen
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- ===== SIDEBAR ===== -->
                <aside class="property-sidebar">

                    <!-- Agent Card -->
                    <div class="agent-card">
                        <div class="agent-card__header">
                            <img src="<?php echo esc_url( URBANNEST_URI . '/assets/images/team/team-1.jpg' ); ?>"
                                 alt="<?php echo esc_attr( $agent_name ); ?>"
                                 class="agent-card__avatar">
                            <div class="agent-card__info">
                                <h4 class="agent-card__name"><?php echo esc_html( $agent_name ); ?></h4>
                                <p class="agent-card__role">Property Specialist</p>
                                <p class="agent-card__rating">⭐⭐⭐⭐⭐ 4.9/5 Google Rating</p>
                            </div>
                        </div>
                        <div class="agent-card__body">
                            <p style="font-size:.875rem;color:var(--color-gray-600);">Interested in this property? Contact me directly for more details, virtual tour, or to schedule a viewing.</p>
                        </div>
                        <div class="agent-card__body agent-card__actions">
                            <a href="tel:+<?php echo esc_attr( preg_replace('/[^0-9]/', '', $agent_phone) ); ?>" class="btn btn--navy btn--full">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.27 8.81a19.79 19.79 0 01-3-8.59A2 2 0 012.24 0h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 14.92z"/></svg>
                                Call: <?php echo esc_html( $agent_phone ); ?>
                            </a>
                            <a href="<?php echo esc_url( $wa_link ); ?>" target="_blank" rel="noopener" class="btn btn--whatsapp btn--full">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                                WhatsApp Agent
                            </a>
                            <a href="<?php echo esc_url( home_url('/contact/?property=' . $pid) ); ?>" class="btn btn--outline btn--full">
                                Book Viewing
                            </a>
                        </div>
                    </div>

                    <!-- Mortgage Calculator -->
                    <div class="mortgage-calc">
                        <h4>Mortgage Calculator</h4>
                        <form id="mortgageForm">
                            <div class="calc-field">
                                <label for="mc_price">Property Price (AED)</label>
                                <input type="number" id="mc_price" value="<?php echo esc_attr( $price ); ?>" min="0" step="50000">
                            </div>
                            <div class="calc-field">
                                <label for="mc_deposit">Down Payment (%)</label>
                                <input type="number" id="mc_deposit" value="20" min="0" max="100">
                            </div>
                            <div class="calc-field">
                                <label for="mc_rate">Interest Rate (% p.a.)</label>
                                <input type="number" id="mc_rate" value="4.5" min="0" max="30" step="0.1">
                            </div>
                            <div class="calc-field">
                                <label for="mc_years">Loan Term (Years)</label>
                                <select id="mc_years">
                                    <option value="10">10 Years</option>
                                    <option value="15">15 Years</option>
                                    <option value="20">20 Years</option>
                                    <option value="25" selected>25 Years</option>
                                </select>
                            </div>
                            <div class="mortgage-result" id="mortgageResult" hidden>
                                <div class="mortgage-result__label">Estimated Monthly Payment</div>
                                <div class="mortgage-result__amount">—</div>
                                <p style="font-size:.7rem;color:rgba(255,255,255,.4);margin-top:.5rem;">*Indicative only. Subject to bank approval and terms.</p>
                            </div>
                            <button type="submit" class="btn btn--navy btn--full" style="margin-top:1rem;">Calculate</button>
                        </form>
                    </div>

                    <!-- Share -->
                    <div style="background:var(--color-white);border:1px solid var(--color-gray-200);border-radius:var(--radius-lg);padding:1.25rem;">
                        <h4 style="font-size:1rem;margin-bottom:.875rem;">Share This Property</h4>
                        <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
                            <a href="https://wa.me/?text=<?php echo esc_attr($wa_msg); ?>" target="_blank" rel="noopener"
                               class="btn btn--whatsapp btn--sm">WhatsApp</a>
                            <a href="mailto:?subject=<?php echo esc_attr(get_the_title()); ?>&body=<?php echo esc_attr(get_the_permalink()); ?>"
                               class="btn btn--navy btn--sm">Email</a>
                            <button onclick="navigator.clipboard && navigator.clipboard.writeText('<?php echo esc_js(get_the_permalink()); ?>').then(() => alert('Link copied!'))"
                                    class="btn btn--outline btn--sm">Copy Link</button>
                        </div>
                    </div>

                </aside>
            </div><!-- .single-property__layout -->

        </div><!-- .single-property -->
    </div><!-- .container -->
</main>

<?php get_footer(); ?>
