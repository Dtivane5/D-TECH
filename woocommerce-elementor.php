<?php
/**
 * Template Name: WooCommerce Elementor Shop
 * Template for WooCommerce shop page with Elementor
 *
 * @package D-TECH
 */

get_header(); ?>

<div id="primary" class="content-area woocommerce-elementor-page">
    <main id="main" class="site-main" role="main">
        
        <?php if ( \Elementor\Plugin::$instance->db->is_built_with_elementor( get_the_ID() ) ) : ?>
            
            <!-- Elementor Content -->
            <div class="elementor-shop-content">
                <?php echo \Elementor\Plugin::$instance->frontend->get_builder_content( get_the_ID() ); ?>
            </div>
            
        <?php else : ?>
            
            <!-- Default WooCommerce Shop Layout -->
            <?php if ( have_posts() ) : ?>
                
                <header class="woocommerce-products-header">
                    <?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
                        <h1 class="woocommerce-products-header__title page-title"><?php woocommerce_page_title(); ?></h1>
                    <?php endif; ?>
                    
                    <?php
                    /**
                     * Hook: woocommerce_archive_description
                     */
                    do_action( 'woocommerce_archive_description' );
                    ?>
                </header>
                
                <?php
                /**
                 * Hook: woocommerce_before_shop_loop
                 */
                do_action( 'woocommerce_before_shop_loop' );
                
                woocommerce_product_loop_start();
                
                if ( wc_get_loop_prop( 'total' ) ) {
                    while ( have_posts() ) {
                        the_post();
                        
                        /**
                         * Hook: woocommerce_shop_loop
                         */
                        do_action( 'woocommerce_shop_loop' );
                        
                        wc_get_template_part( 'content', 'product' );
                    }
                }
                
                woocommerce_product_loop_end();
                
                /**
                 * Hook: woocommerce_after_shop_loop
                 */
                do_action( 'woocommerce_after_shop_loop' );
                
            else :
                
                /**
                 * Hook: woocommerce_no_products_found
                 */
                do_action( 'woocommerce_no_products_found' );
                
            endif;
            ?>
            
        <?php endif; ?>
        
    </main><!-- #main -->
</div><!-- #primary -->

<?php get_footer(); ?>