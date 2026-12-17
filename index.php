<?php get_header(); ?>
    <div class="container">
        <div class="row">
            <header class="col-lg-24">
                <a href="<?php echo esc_url( home_url() ); ?>">
                    <h1><?php bloginfo( 'name' ); ?></h1>
                    <span><?php echo esc_html( get_bloginfo( 'description' ) ?: __( 'Personal Website', 'grayboy' ) ); ?></span>
                </a>
            </header>
            <aside class="col-lg-5 col-lg-offset-2 col-md-6 col-sm-8">
                <?php wp_nav_menu( array(
                    'theme_location' => 'top',
                    'container' => false,
                    'depth' => 1,
                ) ); ?>
            </aside>
            <div class="col-lg-14 col-md-18  col-sm-16">
                <?php if ( have_posts() ) : ?>
                    <?php while ( have_posts() ) : the_post(); ?>
                        <article>
                            <a href="<?php the_permalink() ?>"><h2><?php the_title(); ?></h2></a>
                            <?php

                            the_content( esc_html__( 'Read More...', 'grayboy' ) );
                            wp_link_pages();

                            edit_post_link();
                            ?>
                        </article>
                        <?php if ( is_singular() && ( comments_open() || get_comments_number() ) ) comments_template(); ?>
                    <?php endwhile; ?>
                    <?php posts_nav_link( ' ', __( 'Next Posts', 'grayboy' ), __( 'Previous Posts', 'grayboy' ) ); ?>
                <?php else : ?>
                    <h2>404</h2>
                    <p>There's nothing here. Try search:</p>
                    <form class="search" action="<?php echo esc_url( home_url() ); ?>">
                        <input type="text" placeholder="<?php esc_attr_e( 'Find...', 'grayboy' ); ?>" aria-label="<?php esc_attr_e( 'Search', 'grayboy' ); ?>" id="search-input" name="s">
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php get_footer(); ?>
