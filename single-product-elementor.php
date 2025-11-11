<?php
/**
 * Template Name: Product Elementor
 * Template for single product page with Elementor
 *
 * @package D-TECH
 */

get_header(); ?>

<div id="primary" class="content-area product-elementor-page">
    <main id="main" class="site-main" role="main">
        
        <?php while ( have_posts() ) : the_post(); ?>
            
            <?php if ( \Elementor\Plugin::$instance->db->is_built_with_elementor( get_the_ID() ) ) : ?>
                
                <!-- Elementor Product Content -->
                <div class="elementor-product-content">
                    <?php echo \Elementor\Plugin::$instance->frontend->get_builder_content( get_the_ID() ); ?>
                </div>
                
            <?php else : ?>
                
                <!-- Default Product Layout -->
                <div class="product-default-content">
                    <?php wc_get_template_part( 'content', 'single-product' ); ?>
                </div>
                
            <?php endif; ?>
            
        <?php endwhile; ?>
        
    </main><!-- #main -->
</div><!-- #primary -->

<?php get_footer(); ?>