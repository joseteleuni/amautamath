<?php get_header(); ?>

    <main id="primary" class="site-main col-md-8">

        <?php if ( have_posts() ) : ?>

            <header class="mb-4">
                <h1 class="page-title screen-reader-text">Últimos Problemas y Teoremas</h1>
            </header>

            <div class="row row-cols-1 row-cols-md-2 g-4"> <?php while ( have_posts() ) : the_post(); ?>
                    
                    <div class="col">
                        <div class="card h-100 shadow-sm"> <?php if ( has_post_thumbnail() ) : ?>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium', ['class' => 'card-img-top', 'alt' => get_the_title()]); ?>
                                </a>
                            <?php endif; ?>

                            <div class="card-body">
                                <div class="badge bg-primary mb-2">
                                    <?php the_category(', '); ?>
                                </div>

                                <h5 class="card-title">
                                    <a href="<?php the_permalink(); ?>" class="text-dark text-decoration-none">
                                        <?php the_title(); ?>
                                    </a>
                                </h5>
                                
                                <p class="card-text text-muted">
                                    <?php echo wp_trim_words( get_the_excerpt(), 15 ); ?>
                                </p>
                            </div>
                            
                            <div class="card-footer bg-white border-top-0">
                                <a href="<?php the_permalink(); ?>" class="btn btn-outline-primary btn-sm">Ver Problema</a>
                            </div>
                        </div>
                    </div>

                <?php endwhile; ?>

            </div> <div class="mt-5">
                <?php the_posts_navigation(); ?>
            </div>

        <?php else :
            get_template_part( 'template-parts/content', 'none' );
        endif; ?>

    </main>

    <aside id="secondary" class="widget-area col-md-4">
        <?php get_sidebar(); ?>
    </aside>

<?php get_footer(); ?>