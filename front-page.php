<?php
/**
 * Template Name: Página de Inicio AmautaMath
 * front-page.php: La fachada principal de nuestra web.
 */

get_header(); ?>

<div class="hero-section position-relative text-white text-center d-flex align-items-center justify-content-center" 
     style="background-image: url('http://localhost:9000/wp-content/uploads/2025/12/Gemini_Generated_Image_jynseijynseijyns31-scaled.png'); 
            background-size: cover; 
            background-position: center; 
            height: 450px;">
    
    <div class="overlay position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>

    <div class="container position-relative z-2">
        <h1 class="display-3 fw-bold mb-3">AmautaMath</h1>
        
        <p class="lead fs-4 text-light mx-auto" style="max-width: 800px;">
            ¡Bienvenido al dojo de las mentes brillantes! 🧠✨ <br>
            Donde los números cobran vida y los desafíos se convierten en medallas. 
            Prepárate para entrenar tu mente, conquistar teoremas difíciles y alcanzar la gloria olímpica. 
            <strong>¡Las matemáticas nunca fueron tan emocionantes!</strong>
        </p>
        
        <a href="#categorias" class="btn btn-warning btn-lg mt-3 fw-bold">Empieza a Entrenar 👇</a>
    </div>
</div>

<div id="categorias" class="container py-5 my-5">
    
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark">Nuestras Áreas de Entrenamiento</h2>
        <p class="text-muted">Selecciona tu campo de batalla</p>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
        
        <?php
        /**
         * CONFIGURACIÓN MANUAL DE LAS TARJETAS
         * Aquí definimos qué categoría va en cada tarjeta.
         * Tienes que asegurarte que el 'slug' coincida con lo que creaste en el administrador.
         * Cambia las URLs de 'imagen' por las que subas a tu WordPress.
         */
        $categorias_amauta = array(
            array(
                'slug'        => 'teoria-numeros', // El slug de la categoría en WP
                'titulo'      => 'Teoría de Números',
                'imagen'      => 'https://images.unsplash.com/photo-1614332287897-cdc485fa562d?auto=format&fit=crop&w=500&q=60', 
                'descripcion' => 'Primos, divisibilidad y los secretos de los enteros.'
            ),
            array(
                'slug'        => 'algebra',
                'titulo'      => 'Álgebra',
                'imagen'      => 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?auto=format&fit=crop&w=500&q=60',
                'descripcion' => 'Polinomios, desigualdades y funciones complejas.'
            ),
            array(
                'slug'        => 'combinatoria',
                'titulo'      => 'Combinatoria',
                'imagen'      => 'https://images.unsplash.com/photo-1509228468518-180dd4864904?auto=format&fit=crop&w=500&q=60',
                'descripcion' => 'Conteo, probabilidad y el arte de ordenar.'
            ),
            array(
                'slug'        => 'geometria',
                'titulo'      => 'Geometría',
                'imagen'      => 'https://images.unsplash.com/photo-1543466835-00a7907e9de1?auto=format&fit=crop&w=500&q=60',
                'descripcion' => 'Ángulos, trazos auxiliares y belleza visual.'
            ),
        );

        // EL BUCLE PERSONALIZADO (Iteramos sobre nuestro array de datos)
        foreach ($categorias_amauta as $cat) : 
            // Buscamos el enlace real de la categoría en WordPress
            $category_object = get_category_by_slug($cat['slug']);
            
            // Si la categoría existe, obtenemos su link. Si no, ponemos # (para que no rompa)
            $link = $category_object ? get_category_link($category_object->term_id) : '#';
        ?>

        <div class="col">
            <div class="card h-100 shadow border-0 transition-hover">
                
                <div class="ratio ratio-4x3">
                    <img src="<?php echo esc_url($cat['imagen']); ?>" class="card-img-top object-fit-cover" alt="<?php echo esc_attr($cat['titulo']); ?>">
                </div>

                <div class="card-body text-center">
                    <h5 class="card-title fw-bold"><?php echo esc_html($cat['titulo']); ?></h5>
                    <p class="card-text small text-muted"><?php echo esc_html($cat['descripcion']); ?></p>
                </div>
                
                <div class="card-footer bg-white border-0 pb-3 text-center">
                    <a href="<?php echo esc_url($link); ?>" class="btn btn-outline-primary btn-sm stretched-link rounded-pill px-4">Entrar al Dojo</a>
                </div>

            </div>
        </div>

        <?php endforeach; ?>

    </div>
</div>

<?php
get_footer();