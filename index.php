<?php
/**
 * The main template file.
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 * Learn more: http://codex.wordpress.org/Template_Hierarchy
 *
 * @package SKT Full Width
 */

get_header(); ?>

<?php if( is_front_page() || (is_home() && !get_option('page_for_posts')) ) { ?>

    <!-- Home page com slider -->
    <div class="home-content">
        <?php if( have_posts() ) : ?>
            <?php while( have_posts() ) : the_post(); ?>
                <div class="home-page-content">
                    <?php the_content(); ?>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>

<?php } elseif( is_home() && get_option('page_for_posts') ) { ?>

    <!-- Blog page -->
    <div id="primary" class="content-area">
        <div id="content" class="site-content container">
            <main id="main" class="site-main" role="main">
                <header class="page"><h1 class="entry-title">Blog</h1></header>
                <div class="blog-post">
                    <?php if( have_posts() ) : ?>
                        <?php while( have_posts() ) : the_post(); ?>
                            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                                <header class="entry-header">
                                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                                    <div class="entry-meta">
                                        <?php echo get_the_date(); ?> | <?php the_author(); ?>
                                    </div>
                                </header>
                                <div class="entry-content">
                                    <?php the_excerpt(); ?>
                                    <a href="<?php the_permalink(); ?>" class="read-more">Leia mais</a>
                                </div>
                            </article>
                        <?php endwhile; ?>
                        <?php skt_full_width_pagination(); ?>
                    <?php else : ?>
                        <p>Nenhum post encontrado.</p>
                    <?php endif; ?>
                </div><!-- blog-post -->
                <div class="clear"></div>
            </main><!-- main -->
        </div>
    </div>

<?php } else { ?>

    <!-- Páginas genéricas -->
    <div id="primary" class="content-area">
        <div id="content" class="site-content container">
            <main id="main" class="site-main" role="main">
                <?php if( have_posts() ) : ?>
                    <?php while( have_posts() ) : the_post(); ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                            <header class="entry-header">
                                <h1 class="entry-title"><?php the_title(); ?></h1>
                            </header>
                            <div class="entry-content">
                                <?php the_content(); ?>
                            </div>
                        </article>
                    <?php endwhile; ?>
                <?php else : ?>
                    <p>Conteúdo não encontrado.</p>
                <?php endif; ?>
            </main>
        </div>
    </div>

<?php } ?>

<?php get_footer(); ?>