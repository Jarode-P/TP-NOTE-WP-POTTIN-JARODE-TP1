<?php
get_header(); ?>

<main>

    <h1>Archive des randonnées</h1>
<div class="rando-archive">
    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <?php get_template_part( 'templates/rando-cards' ); ?>
        <?php endwhile; ?>

        <?php the_posts_pagination(); ?>

    <?php else : ?>
        <article class="no-results not-found">
            <h2><?php _e( 'Aucune randonnée trouvée', 'mytheme' ); ?></h2>
        </article>
    <?php endif; ?>
