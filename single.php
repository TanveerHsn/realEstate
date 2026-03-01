<?php
/**
 * single.php — Blog post template.
 */
get_header();
the_post();
$read_time = max( 1, (int) ( str_word_count( get_the_content() ) / 250 ) );
?>

<main id="main-content" role="main">
    <div class="page-hero">
        <div class="container page-hero__inner" style="max-width:760px;">
            <?php $cats = get_the_category();
            if ( $cats ) : ?>
                <span class="section-eyebrow page-hero__eyebrow"><?php echo esc_html( $cats[0]->name ); ?></span>
            <?php endif; ?>
            <h1 class="page-hero__title" style="font-size:clamp(1.75rem,4vw,3rem);"><?php the_title(); ?></h1>
            <div style="display:flex;align-items:center;gap:1.25rem;flex-wrap:wrap;margin-top:1rem;">
                <div style="display:flex;align-items:center;gap:.625rem;">
                    <?php echo get_avatar( get_the_author_meta('ID'), 40, '', '', ['style'=>'border-radius:50%;border:2px solid var(--color-gold);'] ); ?>
                    <span style="font-size:.875rem;color:rgba(255,255,255,.7);"><?php the_author(); ?></span>
                </div>
                <span style="font-size:.875rem;color:rgba(255,255,255,.5);">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align:middle;"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <?php echo esc_html( get_the_date('F j, Y') ); ?>
                </span>
                <span style="font-size:.875rem;color:rgba(255,255,255,.5);"><?php echo esc_html($read_time); ?> min read</span>
            </div>
        </div>
    </div>

    <div class="container" style="padding-block:3rem;">
        <div style="display:grid;grid-template-columns:1fr 320px;gap:3rem;align-items:start;">
            <article class="post-content">
                <?php if ( has_post_thumbnail() ) :
                    the_post_thumbnail('large', ['style'=>'width:100%;border-radius:var(--radius-lg);margin-bottom:2rem;','loading'=>'eager']); endif; ?>
                <div class="entry-content" style="max-width:720px;font-size:1.0625rem;line-height:1.8;color:var(--color-gray-700);">
                    <?php the_content(); ?>
                </div>

                <!-- Tags -->
                <?php $tags = get_the_tags();
                if ($tags) : ?>
                    <div style="margin-top:2rem;padding-top:1.5rem;border-top:1px solid var(--color-gray-200);display:flex;flex-wrap:wrap;gap:.5rem;">
                        <?php foreach ($tags as $tag) : ?>
                            <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"
                               style="font-size:.75rem;padding:.3rem .75rem;border:1px solid var(--color-gray-300);border-radius:var(--radius-full);color:var(--color-gray-600);transition:all .2s;">
                                #<?php echo esc_html($tag->name); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Author Box -->
                <div style="background:var(--color-off-white);border:1px solid var(--color-gray-200);border-radius:var(--radius-lg);padding:1.5rem;margin-top:2.5rem;display:flex;gap:1.25rem;align-items:flex-start;">
                    <?php echo get_avatar(get_the_author_meta('ID'), 72, '', '', ['style'=>'border-radius:50%;flex-shrink:0;']); ?>
                    <div>
                        <h4 style="font-size:1rem;margin-bottom:.25rem;"><?php the_author(); ?></h4>
                        <p style="font-size:.875rem;color:var(--color-gold-dark);font-weight:600;margin-bottom:.5rem;">UrbanNest Realty — Property Expert</p>
                        <p style="font-size:.875rem;color:var(--color-gray-600);line-height:1.65;"><?php echo esc_html(get_the_author_meta('description') ?: 'Specialised real estate analyst providing market insights and investment guidance for the Dubai property market.'); ?></p>
                    </div>
                </div>

                <?php comments_template(); ?>
            </article>

            <!-- Sidebar -->
            <aside style="position:sticky;top:calc(var(--header-height) + 1rem);">
                <?php if ( is_active_sidebar('blog-sidebar') ) :
                    dynamic_sidebar('blog-sidebar');
                else : ?>
                    <!-- Default sidebar widgets -->
                    <div class="agent-card" style="margin-bottom:1.5rem;">
                        <div class="agent-card__header">
                            <img src="<?php echo esc_url(URBANNEST_URI . '/assets/images/team/team-1.jpg'); ?>" alt="Expert" class="agent-card__avatar">
                            <div class="agent-card__info">
                                <h4 class="agent-card__name">Need Property Advice?</h4>
                                <p class="agent-card__role">Free consultation available</p>
                            </div>
                        </div>
                        <div class="agent-card__body">
                            <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn--gold btn--full">Book a Free Consultation</a>
                        </div>
                    </div>

                    <div style="background:var(--color-navy);border-radius:var(--radius-lg);padding:1.5rem;color:var(--color-white);">
                        <h4 style="color:var(--color-white);margin-bottom:.5rem;">Get Weekly Market Reports</h4>
                        <p style="font-size:.875rem;color:rgba(255,255,255,.6);margin-bottom:1rem;">Dubai property trends delivered to your inbox every Monday.</p>
                        <form id="sidebarNewsletterForm" class="newsletter-form">
                            <input type="email" placeholder="Your email" class="newsletter-form__input" required>
                            <button type="submit" class="newsletter-form__btn">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </div>
</main>

<?php get_footer(); ?>
