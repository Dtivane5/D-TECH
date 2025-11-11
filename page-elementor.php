<?php
/**
 * Template Name: Elementor Full Width
 * Template for pages built with Elementor
 *
 * @package D-TECH
 */

get_header(); ?>

<div id="primary" class="content-area elementor-full-width">
    <main id="main" class="site-main" role="main">
        
        <?php while ( have_posts() ) : the_post(); ?>
            
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'elementor-page-content' ); ?>>
                
                <div class="entry-content">
                    <?php 
                    // Check if page is built with Elementor
                    if ( \Elementor\Plugin::$instance->db->is_built_with_elementor( get_the_ID() ) ) {
                        // Display Elementor content
                        echo \Elementor\Plugin::$instance->frontend->get_builder_content( get_the_ID() );
                    } else {
                        // Display regular page content
                        the_content();
                    }
                    ?>
                </div><!-- .entry-content -->
                
                <?php if ( comments_open() || get_comments_number() ) : ?>
                    <div class="comments-area">
                        <?php comments_template(); ?>
                    </div>
                <?php endif; ?>
                
            </article><!-- #post-## -->
            
        <?php endwhile; ?>
        
    </main><!-- #main -->
</div><!-- #primary -->

<?php get_footer(); ?>