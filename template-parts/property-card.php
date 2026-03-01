<?php
/**
 * Template Part: Property Card
 * Reusable card for archive, featured listings, and AJAX search results.
 */
$price         = get_post_meta( get_the_ID(), 'property_price',        true );
$price_suffix  = get_post_meta( get_the_ID(), 'property_price_suffix', true );
$bedrooms      = get_post_meta( get_the_ID(), 'property_bedrooms',     true );
$bathrooms     = get_post_meta( get_the_ID(), 'property_bathrooms',    true );
$area          = get_post_meta( get_the_ID(), 'property_area',         true );
$area_unit     = get_post_meta( get_the_ID(), 'property_area_unit',    true ) ?: 'sqft';
$community     = get_post_meta( get_the_ID(), 'property_community',    true );
$city          = get_post_meta( get_the_ID(), 'property_city',         true ) ?: 'Dubai';
$agent_phone   = get_post_meta( get_the_ID(), 'property_agent_phone',  true ) ?: '971542567890';
$is_featured   = get_post_meta( get_the_ID(), 'property_featured',     true ) === '1';

$type_terms    = get_the_terms( get_the_ID(), 'property_type' );
$status_terms  = get_the_terms( get_the_ID(), 'property_status' );
$type_name     = ( $type_terms && ! is_wp_error( $type_terms ) ) ? $type_terms[0]->name : '';
$status_name   = ( $status_terms && ! is_wp_error( $status_terms ) ) ? $status_terms[0]->name : '';
$status_slug   = ( $status_terms && ! is_wp_error( $status_terms ) ) ? $status_terms[0]->slug : '';

$whatsapp_msg  = rawurlencode( 'Hello, I\'m interested in: ' . get_the_title() . ' — ' . get_the_permalink() );
$whatsapp_link = 'https://wa.me/' . preg_replace( '/[^0-9]/', '', $agent_phone ) . '?text=' . $whatsapp_msg;
?>

<article class="property-card" itemscope itemtype="https://schema.org/RealEstateListing">

    <!-- Image -->
    <div class="property-card__image-wrap">
        <a href="<?php the_permalink(); ?>" class="property-card__image-link" tabindex="-1" aria-hidden="true">
            <?php if ( has_post_thumbnail() ) :
                the_post_thumbnail( 'property-card', [
                    'class'   => 'property-card__img',
                    'loading' => 'lazy',
                    'itemprop'=> 'image',
                    'alt'     => get_the_title(),
                ] );
            else : ?>
                <img src="<?php echo esc_url( URBANNEST_URI . '/assets/images/property-placeholder.jpg' ); ?>"
                     alt="<?php echo esc_attr( get_the_title() ); ?>"
                     class="property-card__img"
                     width="600" height="420"
                     loading="lazy">
            <?php endif; ?>
        </a>

        <!-- Badges -->
        <div class="property-card__badges">
            <?php if ( $is_featured ) : ?>
                <span class="property-badge badge--featured">Featured</span>
            <?php endif; ?>
            <?php if ( $status_name ) : ?>
                <span class="property-badge badge--<?php echo esc_attr( $status_slug ); ?>"><?php echo esc_html( $status_name ); ?></span>
            <?php endif; ?>
            <?php if ( $type_name ) : ?>
                <span class="property-badge badge--type"><?php echo esc_html( $type_name ); ?></span>
            <?php endif; ?>
        </div>

        <!-- Favorite -->
        <button class="property-card__fav" aria-label="Save property" data-id="<?php the_ID(); ?>">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
        </button>

        <!-- Quick actions overlay -->
        <div class="property-card__overlay">
            <a href="<?php the_permalink(); ?>" class="property-card__quick-view">View Details</a>
            <a href="<?php echo esc_url( $whatsapp_link ); ?>" class="property-card__quick-wa" target="_blank" rel="noopener" aria-label="WhatsApp">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
            </a>
        </div>
    </div>

    <!-- Body -->
    <div class="property-card__body">

        <!-- Price -->
        <div class="property-card__price-row">
            <p class="property-card__price" itemprop="price">
                <?php echo esc_html( urbannest_format_price( $price ) ); ?>
                <?php if ( $price_suffix ) : ?>
                    <span class="property-card__price-suffix"><?php echo esc_html( $price_suffix ); ?></span>
                <?php endif; ?>
            </p>
            <?php if ( $area ) : ?>
                <p class="property-card__sqft"><?php echo esc_html( number_format( (float) $area ) . ' ' . $area_unit ); ?></p>
            <?php endif; ?>
        </div>

        <!-- Title -->
        <h3 class="property-card__title" itemprop="name">
            <a href="<?php the_permalink(); ?>" itemprop="url"><?php the_title(); ?></a>
        </h3>

        <!-- Location -->
        <p class="property-card__location" itemprop="address">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <?php echo esc_html( trim( $community . ', ' . $city, ', ' ) ); ?>
        </p>

        <!-- Features -->
        <div class="property-card__features">
            <?php if ( $bedrooms !== '' && $bedrooms !== false ) : ?>
                <span class="property-card__feature">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 4v16"/><path d="M2 8h18a2 2 0 012 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/></svg>
                    <strong><?php echo esc_html( $bedrooms ?: 'Studio' ); ?></strong>
                    <?php echo $bedrooms == 1 ? 'Bed' : 'Beds'; ?>
                </span>
            <?php endif; ?>
            <?php if ( $bathrooms ) : ?>
                <span class="property-card__feature">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 6l6-4 1 4"/><path d="M2 22l2-2"/><path d="M2 10h20v2a8 8 0 01-8 8H10a8 8 0 01-8-8v-2z"/><path d="M22 22l-2-2"/></svg>
                    <strong><?php echo esc_html( $bathrooms ); ?></strong>
                    <?php echo $bathrooms == 1 ? 'Bath' : 'Baths'; ?>
                </span>
            <?php endif; ?>
            <?php if ( $area ) : ?>
                <span class="property-card__feature">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/></svg>
                    <strong><?php echo esc_html( number_format( (float) $area ) ); ?></strong>
                    <?php echo esc_html( $area_unit ); ?>
                </span>
            <?php endif; ?>
        </div>

    </div>

    <!-- Footer -->
    <div class="property-card__footer">
        <a href="<?php the_permalink(); ?>" class="property-card__details-btn">
            View Details
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
        <a href="<?php echo esc_url( home_url( '/contact/?property=' . get_the_ID() ) ); ?>" class="property-card__inquiry-btn">
            Enquire
        </a>
    </div>

</article>
