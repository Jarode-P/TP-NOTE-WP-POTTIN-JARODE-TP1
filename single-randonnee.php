<?php get_header(); ?>

<main>




<div>

    <p><strong>Distance en km :</strong> <?php echo get_field('distance_km'); ?></p>

    <p><strong>Durée :</strong> <?php echo get_field('duree'); ?></p>

    <p><strong>Image :</strong> <img src="<?php echo get_field('image'); ?>" alt="<?php ?>"></p>

</div>

<div>
    <h2>Répéteur - point d'intérêt :</h2>
    <?php 
    $points_interets = get_field('points_interets');
    if ($points_interets) {
        foreach ($points_interets as $point) {
            echo '<tr>';
            echo '<td class="stat-value">' ."access difficile : ". (esc_html($point['access_difficile']) === 1 ? 'Oui' : 'Non') . '</td>';
            echo '<br><td class="stat-value">' ."nom : ". esc_html($point['nom']) . '</td>';
            echo '</tr>';
        }
        echo '</table>';
    }
    ?>
</div>


</main>

