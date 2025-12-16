<?php
/**
 * archive.php
 * El diseño para las listas de categorías, etiquetas y fechas.
 */

get_header(); ?>

<div class="archive-header bg-light py-5 mb-5 border-bottom">
    <div class="container text-center">
        <h1 class="display-5 fw-bold text-dark mb-3">
            <?php the_archive_title(); ?>
        </h1>
        
        <div class="lead text-muted mx-auto" style="max-width: 700px;">
            <?php the_archive_description(); ?>
        </div>
    </div>
</div>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-10"> <?php if ( have_posts() ) : ?>

                <div class="list-group list-group-flush">
                    <?php 
                    /* INICIO DEL BUCLE */
                    while ( have_posts() ) : the_post(); 
                    ?>

                    <article id="post-<?php the_ID(); ?>" <?php post_class('card mb-4 border-0 shadow-sm overflow-hidden hover-card'); ?>>
                        <div class="row g-0 align-items-center">
                            
                            <?php if ( has_post_thumbnail() ) : ?>
                            <div class="col-md-4">
                                <a href="<?php the_permalink(); ?>" class="d-block h-100">
                                    <?php 
                                    // Cargamos una versión recortada para optimizar carga
                                    the_post_thumbnail('medium_large', ['class' => 'img-fluid w-100 h-100 object-fit-cover rounded-start', 'style' => 'min-height: 250px;']); 
                                    ?>
                                </a>
                            </div>
                            <?php endif; ?>

                            <div class="<?php echo has_post_thumbnail() ? 'col-md-8' : 'col-12'; ?>">
                                <div class="card-body p-4 p-md-5">
                                    
                                    <div class="mb-2">
                                        <?php 
                                        // Muestra las categorías sin enlace para no distraer, o con enlace si prefieres
                                        $categories = get_the_category();
                                        if ( ! empty( $categories ) ) {
                                            echo '<span class="badge bg-secondary opacity-75">' . esc_html( $categories[0]->name ) . '</span>';
                                        }
                                        ?>
                                        <small class="text-muted ms-2">
                                            📅 <?php echo get_the_date(); ?>
                                        </small>
                                    </div>

                                    <h2 class="card-title h3 fw-bold mb-3">
                                        <a href="<?php the_permalink(); ?>" class="text-dark text-decoration-none stretched-link">
                                            <?php the_title(); ?>
                                        </a>
                                    </h2>

                                    <div class="card-text text-muted mb-3">
                                        <?php the_excerpt(); ?>
                                    </div>

                                    <span class="text-primary fw-bold small text-uppercase">
                                        Leer problema completo &rarr;
                                    </span>

                                </div>
                            </div>
                        </div>
                    </article>

                    <?php endwhile; ?>
                </div>

                <div class="mt-5 d-flex justify-content-center">
                    <?php
                    the_posts_pagination( array(
                        'prev_text' => '<span class="btn btn-outline-dark me-2">&laquo; Anterior</span>',
                        'next_text' => '<span class="btn btn-outline-dark ms-2">Siguiente &raquo;</span>',
                        'screen_reader_text' => ' ', // Oculta el título "Navegación de entradas"
                    ) );
                    ?>
                </div>

            <?php else : ?>
                <div class="alert alert-warning text-center">
                    <h3>Todavía no hay problemas en esta categoría.</h3>
                    <p>Estamos formulando los ejercicios. ¡Vuelve pronto!</p>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php
get_footer();