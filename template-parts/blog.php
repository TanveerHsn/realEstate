<?php
/**
 * Template Part: Blog / Market Insights Section
 */
$blog_query = new WP_Query( [
    'post_type'      => 'post',
    'posts_per_page' => 3,
    'post_status'    => 'publish',
    'ignore_sticky_posts' => true,
] );

if ( ! $blog_query->have_posts() ) return;
?>

<section class="section section--blog" id="marketInsights">
    <div class="container">

        <!-- Section Header -->
        <div class="section-header" data-aos="fade-up">
            <span class="section-eyebrow">Market Insights</span>
            <h2 class="section-title">Dubai Real Estate Intelligence</h2>
            <p class="section-subtitle">Stay ahead with our expert analysis, market reports, and investment guides — updated weekly by our research team.</p>
        </div>

        <!-- Blog Grid -->
        <div class="blog-grid">
            <?php
            $post_num = 0;
            while ( $blog_query->have_posts() ) :
                $blog_query->the_post();
                $cat        = get_the_category();
                $cat_name   = $cat ? $cat[0]->name : 'Market Update';
                $read_time  = max( 1, (int) ( str_word_count( get_the_content() ) / 250 ) );
                $is_featured = ( $post_num === 0 );
                ?>
                <article class="blog-card<?php echo $is_featured ? ' blog-card--featured' : ''; ?>"
                         data-aos="fade-up"
                         data-aos-delay="<?php echo esc_attr( $post_num * 100 ); ?>">

                    <!-- Image -->
                    <div class="blog-card__image-wrap">
                        <a href="<?php the_permalink(); ?>" class="blog-card__image-link" tabindex="-1" aria-hidden="true">
                            <?php if ( has_post_thumbnail() ) :
                                the_post_thumbnail( 'medium_large', [
                                    'class'   => 'blog-card__img',
                                    'loading' => 'lazy',
                                    'alt'     => get_the_title(),
                                ] );
                            else : ?>
                                <div class="blog-card__img-placeholder">
                                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                </div>
                            <?php endif; ?>
                        </a>
                        <span class="blog-card__category"><?php echo esc_html( $cat_name ); ?></span>
                    </div>

                    <!-- Body -->
                    <div class="blog-card__body">
                        <div class="blog-card__meta">
                            <time class="blog-card__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                <?php echo esc_html( get_the_date( 'M j, Y' ) ); ?>
                            </time>
                            <span class="blog-card__read-time">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                <?php echo esc_html( $read_time ); ?> min read
                            </span>
                        </div>

                        <h3 class="blog-card__title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>

                        <p class="blog-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>

                        <div class="blog-card__footer">
                            <div class="blog-card__author">
                                <?php echo get_avatar( get_the_author_meta( 'ID' ), 32, '', get_the_author(), [ 'class' => 'blog-card__author-avatar' ] ); ?>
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
                $post_num++;
            endwhile;
            wp_reset_postdata();
            ?>
        </div>

        <!-- Newsletter + View All -->
        <div class="blog-footer-strip" data-aos="fade-up">
            <div class="blog-newsletter">
                <h4>Get Weekly Market Reports</h4>
                <p>Dubai property prices, rental yields, and investment opportunities — delivered to your inbox every Monday.</p>
                <form class="blog-newsletter-form" id="blogNewsletterForm">
                    <input type="email" name="email" placeholder="Enter your email address" required class="blog-newsletter-form__input">
                    <button type="submit" class="blog-newsletter-form__btn btn btn--gold">Subscribe Free</button>
                </form>
                <p class="blog-newsletter-form__note">Join 8,400+ investors. Unsubscribe anytime.</p>
            </div>

            <div class="blog-all-link">
                <a href="<?php echo esc_url( home_url( '/blog' ) ); ?>" class="btn btn--outline btn--lg">
                    View All Articles
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
                <p class="blog-all-link__desc">150+ in-depth guides, market reports, and investment tips.</p>
            </div>
        </div>

    </div>
</section>
