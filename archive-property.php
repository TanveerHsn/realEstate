<?php
/**
 * archive-property.php — Properties listing page with sidebar filters & AJAX search.
 */
get_header();

$current_type     = sanitize_text_field( $_GET['type']      ?? '' );
$current_location = sanitize_text_field( $_GET['location']  ?? '' );
$current_status   = sanitize_text_field( $_GET['status']    ?? '' );
$current_min      = sanitize_text_field( $_GET['min_price'] ?? '' );
$current_max      = sanitize_text_field( $_GET['max_price'] ?? '' );
$current_beds     = sanitize_text_field( $_GET['bedrooms']  ?? '' );
$current_keyword  = sanitize_text_field( $_GET['keyword']   ?? '' );

$locations  = get_terms( [ 'taxonomy' => 'property_location', 'hide_empty' => false ] );
$types      = get_terms( [ 'taxonomy' => 'property_type',     'hide_empty' => false ] );
$statuses   = get_terms( [ 'taxonomy' => 'property_status',   'hide_empty' => false ] );

$paged      = max( 1, get_query_var('paged') );
$args       = [
    'post_type'      => 'property',
    'posts_per_page' => 9,
    'paged'          => $paged,
    'post_status'    => 'publish',
    'meta_query'     => [ 'relation' => 'AND' ],
    'tax_query'      => [ 'relation' => 'AND' ],
];
if ( $current_type )     $args['tax_query'][] = [ 'taxonomy' => 'property_type',     'field' => 'slug', 'terms' => $current_type ];
if ( $current_location ) $args['tax_query'][] = [ 'taxonomy' => 'property_location', 'field' => 'slug', 'terms' => $current_location ];
if ( $current_status )   $args['tax_query'][] = [ 'taxonomy' => 'property_status',   'field' => 'slug', 'terms' => $current_status ];
if ( $current_min )      $args['meta_query'][] = [ 'key' => 'property_price', 'value' => (int) $current_min, 'compare' => '>=', 'type' => 'NUMERIC' ];
if ( $current_max )      $args['meta_query'][] = [ 'key' => 'property_price', 'value' => (int) $current_max, 'compare' => '<=', 'type' => 'NUMERIC' ];
if ( $current_beds )     $args['meta_query'][] = [ 'key' => 'property_bedrooms', 'value' => (int) $current_beds, 'compare' => '>=', 'type' => 'NUMERIC' ];
if ( $current_keyword )  $args['s'] = $current_keyword;

$property_query = new WP_Query( $args );
?>

<main id="main-content" role="main">

    <!-- Page Hero -->
    <div class="page-hero">
        <div class="container page-hero__inner">
            <span class="section-eyebrow page-hero__eyebrow">Browse All</span>
            <h1 class="page-hero__title">
                <?php if ( $current_type ) :
                    $type_term = get_term_by( 'slug', $current_type, 'property_type' );
                    echo esc_html( $type_term ? $type_term->name . ' in Dubai' : 'Properties in Dubai' );
                else : ?>
                    Properties in Dubai
                <?php endif; ?>
            </h1>
            <p class="page-hero__subtitle">Luxury apartments, villas, off-plan, and commercial spaces across Dubai's finest communities.</p>
        </div>
    </div>

    <!-- Breadcrumbs -->
    <div class="container">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a>
            <span class="breadcrumbs__sep" aria-hidden="true">/</span>
            <span class="breadcrumbs__current">Properties</span>
            <?php if ( $current_type ) :
                $t = get_term_by( 'slug', $current_type, 'property_type' );
                if ( $t ) : ?>
                    <span class="breadcrumbs__sep" aria-hidden="true">/</span>
                    <span class="breadcrumbs__current"><?php echo esc_html( $t->name ); ?></span>
                <?php endif;
            endif; ?>
        </nav>
    </div>

    <!-- Archive Layout -->
    <div class="container">
        <div class="archive-layout">

            <!-- ====== FILTER SIDEBAR ====== -->
            <aside class="filter-sidebar" aria-label="Property Filters">
                <form id="sidebarFilterForm" class="filter-sidebar__card" action="<?php echo esc_url( home_url('/properties') ); ?>" method="GET">

                    <div class="filter-sidebar__header">
                        <h3>Filter Properties</h3>
                        <button type="reset" class="filter-clear-btn">Clear All</button>
                    </div>

                    <!-- Keyword -->
                    <div class="filter-section">
                        <p class="filter-section__title">Keyword / Reference</p>
                        <input type="text" name="keyword"
                               value="<?php echo esc_attr( $current_keyword ); ?>"
                               placeholder="Area, community, reference…"
                               class="price-input" style="width:100%;">
                    </div>

                    <!-- Property Type -->
                    <div class="filter-section">
                        <p class="filter-section__title">Property Type</p>
                        <div class="filter-group">
                            <?php if ( ! is_wp_error( $types ) ) :
                                foreach ( $types as $type ) : ?>
                                    <label class="filter-checkbox">
                                        <input type="radio" name="type" value="<?php echo esc_attr( $type->slug ); ?>" <?php checked( $current_type, $type->slug ); ?>>
                                        <span><?php echo esc_html( $type->name ); ?></span>
                                    </label>
                                <?php endforeach;
                            endif; ?>
                        </div>
                    </div>

                    <!-- Location -->
                    <div class="filter-section">
                        <p class="filter-section__title">Area / Community</p>
                        <select name="location" class="price-input" style="width:100%;">
                            <option value="">All Areas</option>
                            <?php if ( ! is_wp_error( $locations ) ) :
                                foreach ( $locations as $loc ) : ?>
                                    <option value="<?php echo esc_attr( $loc->slug ); ?>" <?php selected( $current_location, $loc->slug ); ?>>
                                        <?php echo esc_html( $loc->name ); ?>
                                    </option>
                                <?php endforeach;
                            endif; ?>
                        </select>
                    </div>

                    <!-- Status -->
                    <div class="filter-section">
                        <p class="filter-section__title">Status</p>
                        <div class="filter-group">
                            <?php if ( ! is_wp_error( $statuses ) ) :
                                foreach ( $statuses as $st ) : ?>
                                    <label class="filter-checkbox">
                                        <input type="radio" name="status" value="<?php echo esc_attr( $st->slug ); ?>" <?php checked( $current_status, $st->slug ); ?>>
                                        <span><?php echo esc_html( $st->name ); ?></span>
                                    </label>
                                <?php endforeach;
                            endif; ?>
                        </div>
                    </div>

                    <!-- Price Range -->
                    <div class="filter-section">
                        <p class="filter-section__title">Price Range (AED)</p>
                        <div class="price-inputs">
                            <input type="number" name="min_price" placeholder="Min"
                                   value="<?php echo esc_attr( $current_min ); ?>"
                                   class="price-input" min="0" step="50000">
                            <span class="price-input-sep">–</span>
                            <input type="number" name="max_price" placeholder="Max"
                                   value="<?php echo esc_attr( $current_max ); ?>"
                                   class="price-input" min="0" step="50000">
                        </div>
                    </div>

                    <!-- Bedrooms -->
                    <div class="filter-section">
                        <p class="filter-section__title">Minimum Bedrooms</p>
                        <input type="hidden" name="bedrooms" id="bedroomsInput" value="<?php echo esc_attr( $current_beds ); ?>">
                        <div class="beds-grid">
                            <?php
                            $bed_options = [ 'Studio' => '0', '1+' => '1', '2+' => '2', '3+' => '3', '4+' => '4', '5+' => '5' ];
                            foreach ( $bed_options as $label => $val ) : ?>
                                <button type="button"
                                        class="beds-btn<?php echo $current_beds === $val ? ' active' : ''; ?>"
                                        data-value="<?php echo esc_attr( $val ); ?>">
                                    <?php echo esc_html( $label ); ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="filter-section">
                        <button type="submit" class="btn btn--gold btn--full filter-apply-btn">
                            Apply Filters
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        </button>
                    </div>

                </form>

                <!-- Contact sidebar widget -->
                <div class="agent-card" style="margin-top:1.5rem;">
                    <div class="agent-card__header">
                        <img src="<?php echo esc_url( URBANNEST_URI . '/assets/images/team/team-1.jpg' ); ?>"
                             alt="Khalid Al Mansoori"
                             class="agent-card__avatar">
                        <div class="agent-card__info">
                            <h4 class="agent-card__name">Can't Find What You Need?</h4>
                            <p class="agent-card__role">Speak to our experts</p>
                        </div>
                    </div>
                    <div class="agent-card__body">
                        <p style="font-size:.875rem;color:var(--color-gray-600);margin-bottom:1rem;">Our team has access to off-market listings and pre-launch opportunities not available online.</p>
                        <div class="agent-card__actions">
                            <a href="tel:+97142567890" class="btn btn--navy btn--full">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.27 8.81a19.79 19.79 0 01-3-8.59A2 2 0 012.24 0h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 14.92z"/></svg>
                                Call Now
                            </a>
                            <a href="https://wa.me/971542567890" target="_blank" rel="noopener" class="btn btn--whatsapp btn--full">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                                WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- ====== MAIN RESULTS ====== -->
            <div class="archive-main">

                <!-- Toolbar -->
                <div class="archive-toolbar">
                    <p class="archive-count">
                        <?php if ( $property_query->found_posts > 0 ) : ?>
                            Showing <strong><?php echo esc_html( $property_query->found_posts ); ?></strong> properties
                            <?php if ( $current_location ) :
                                $loc = get_term_by( 'slug', $current_location, 'property_location' );
                                echo $loc ? ' in <strong>' . esc_html( $loc->name ) . '</strong>' : '';
                            endif; ?>
                        <?php else : ?>
                            <strong>0</strong> properties found
                        <?php endif; ?>
                    </p>
                    <div class="archive-sort">
                        <select name="orderby" id="archiveSort" onchange="this.form && this.form.submit()">
                            <option value="newest">Newest First</option>
                            <option value="price_asc">Price: Low to High</option>
                            <option value="price_desc">Price: High to Low</option>
                        </select>
                        <div class="view-toggle" role="group" aria-label="View toggle">
                            <button class="view-btn active" data-view="grid" aria-label="Grid view">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                            </button>
                            <button class="view-btn" data-view="list" aria-label="List view">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Results Grid -->
                <div class="properties-grid" id="ajaxResults">
                    <?php if ( $property_query->have_posts() ) :
                        while ( $property_query->have_posts() ) : $property_query->the_post();
                            get_template_part( 'template-parts/property', 'card' );
                        endwhile;
                        wp_reset_postdata();
                    else : ?>
                        <div class="no-results">
                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" style="color:var(--color-gray-300);margin-bottom:1rem;"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            <h3 style="font-size:1.25rem;margin-bottom:.5rem;">No properties match your search</h3>
                            <p>Try adjusting or clearing your filters, or <a href="<?php echo esc_url( home_url('/contact') ); ?>" style="color:var(--color-gold-dark);font-weight:600;">contact our team</a> for off-market options.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Pagination -->
                <div class="pagination" id="ajaxPagination" role="navigation" aria-label="Properties pagination">
                    <?php
                    echo paginate_links( [
                        'base'    => str_replace( 999999999, '%#%', esc_url( get_pagenum_link(999999999) ) ),
                        'format'  => '?paged=%#%',
                        'current' => $paged,
                        'total'   => $property_query->max_num_pages,
                        'prev_text' => '&larr;',
                        'next_text' => '&rarr;',
                    ] );
                    ?>
                </div>

            </div><!-- .archive-main -->
        </div><!-- .archive-layout -->
    </div>

</main>

<?php get_footer(); ?>
