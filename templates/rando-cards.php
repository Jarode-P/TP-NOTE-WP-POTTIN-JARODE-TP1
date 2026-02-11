 <?php
?>
<article class="rando-card">

    <h2 class="rando-name">
        <a href="<?php the_permalink(); ?>">
            <?php the_title(); ?>
        </a>
    </h2>
    <div class="rando-meta">
        <p><strong>Distance en km :</strong> <?php echo get_field('distance_km'); ?> km</p>
        <p><strong>Durée :</strong> <?php echo get_field('duree'); ?></p>
        <p><strong>Image :</strong> <img src="<?php echo get_field('image'); ?>" alt="<?php ?>"></p>
    </div>
</article>
