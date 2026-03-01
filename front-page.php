<?php
/**
 * Homepage Template — front-page.php
 * Assembles all section template parts in order.
 */
get_header();
?>

<main id="main-content" role="main">
    <?php get_template_part( 'template-parts/hero' ); ?>
    <?php get_template_part( 'template-parts/featured-properties' ); ?>
    <?php get_template_part( 'template-parts/property-categories' ); ?>
    <?php get_template_part( 'template-parts/why-choose-us' ); ?>
    <?php get_template_part( 'template-parts/about' ); ?>
    <?php get_template_part( 'template-parts/testimonials' ); ?>
    <?php get_template_part( 'template-parts/cta' ); ?>
    <?php get_template_part( 'template-parts/blog' ); ?>
</main>

<?php get_footer(); ?>
