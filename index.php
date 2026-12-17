<?php get_header(); ?>
    <div class="container">
        <div class="row grayboy-layout">
            <header class="col-lg-24">
                <a href="<?php echo esc_url( home_url() ); ?>">
                    <h1><?php bloginfo( 'name' ); ?></h1>
                    <span><?php echo esc_html( get_bloginfo( 'description' ) ?: __( 'Personal Website', 'grayboy' ) ); ?></span>
                </a>
            </header>
            <nav class="grayboy-rail col-lg-5 col-lg-offset-2 col-md-6 col-sm-8" aria-label="<?php esc_attr_e( 'Navigation Menu', 'grayboy' ); ?>">
                <?php wp_nav_menu( array(
                    'theme_location' => 'top',
                    'container' => false,
                    'depth' => 1,
                ) ); ?>
            </nav>
            <main class="col-lg-14 col-md-18 col-sm-16">
                <?php if ( have_posts() ) : ?>
                    <?php while ( have_posts() ) : the_post(); ?>
                        <article>
                            <a href="<?php the_permalink() ?>"><h2 dir="auto"><?php the_title(); ?></h2></a>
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
                    <h2><?php esc_html_e( 'Nothing found', 'grayboy' ); ?></h2>
                    <p><?php esc_html_e( "There's nothing here. Try search:", 'grayboy' ); ?></p>
                    <form class="search" action="<?php echo esc_url( home_url() ); ?>">
                        <input type="text" placeholder="<?php esc_attr_e( 'Find...', 'grayboy' ); ?>" aria-label="<?php esc_attr_e( 'Search', 'grayboy' ); ?>" id="search-input" name="s">
                    </form>
                <?php endif; ?>
            </main>
        </div>
    </div>
<?php get_footer(); ?>
