<?php
/**
 * index.php — WordPress fallback template (blog / home if front-page not set).
 */
get_header();
?>

<main id="main-content" role="main">
    <div class="page-hero">
        <div class="container page-hero__inner">
            <span class="section-eyebrow page-hero__eyebrow">Latest From</span>
            <h1 class="page-hero__title">Market Insights &amp; News</h1>
            <p class="page-hero__subtitle">Dubai real estate updates, investment guides, and community spotlights from the UrbanNest team.</p>
        </div>
    </div>

    <section class="section">
        <div class="container">
            <?php if ( have_posts() ) : ?>
                <div class="blog-grid">
                    <?php
                    $i = 0;
                    while ( have_posts() ) :
                        the_post();
                        $cat       = get_the_category();
                        $cat_name  = $cat ? $cat[0]->name : 'Market Update';
                        $read_time = max( 1, (int) ( str_word_count( get_the_content() ) / 250 ) );
                        ?>
                        <article class="blog-card<?php echo $i === 0 ? ' blog-card--featured' : ''; ?>" data-aos="fade-up" data-aos-delay="<?php echo esc_attr( ( $i % 3 ) * 80 ); ?>">
                            <div class="blog-card__image-wrap">
                                <a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
                                    <?php if ( has_post_thumbnail() ) :
                                        the_post_thumbnail( 'medium_large', [ 'class' => 'blog-card__img', 'loading' => 'lazy', 'alt' => get_the_title() ] );
                                    else : ?>
                                        <div class="blog-card__img-placeholder" style="height:240px;background:var(--color-gray-100);display:flex;align-items:center;justify-content:center;color:var(--color-gray-300);">
                                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                        </div>
                                    <?php endif; ?>
                                </a>
                                <span class="blog-card__category"><?php echo esc_html( $cat_name ); ?></span>
                            </div>
                            <div class="blog-card__body">
                                <div class="blog-card__meta">
                                    <time class="blog-card__date" datetime="<?php echo esc_attr( get_the_date('c') ); ?>">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                        <?php echo esc_html( get_the_date('M j, Y') ); ?>
                                    </time>
                                    <span class="blog-card__read-time">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        <?php echo esc_html( $read_time ); ?> min read
                                    </span>
                                </div>
                                <h2 class="blog-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                                <p class="blog-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
                                <div class="blog-card__footer">
                                    <div class="blog-card__author">
                                        <?php echo get_avatar( get_the_author_meta('ID'), 28, '', get_the_author(), ['class' => 'blog-card__author-avatar'] ); ?>
                                        <span><?php the_author(); ?></span>
                                    </div>
                                    <a href="<?php the_permalink(); ?>" class="blog-card__read-more">
                                        Read Article
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                        <?php
                        $i++;
                    endwhile;
                    ?>
                </div>

                <div class="pagination" role="navigation" aria-label="<?php esc_attr_e( 'Posts Navigation', 'urbannest-realty' ); ?>">
                    <?php echo paginate_links( [ 'type' => 'list', 'prev_text' => '&larr;', 'next_text' => '&rarr;' ] ); ?>
                </div>

            <?php else : ?>
                <div class="no-results">
                    <p><?php esc_html_e( 'No posts found. Check back soon for market insights.', 'urbannest-realty' ); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
