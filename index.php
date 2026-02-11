<?php get_header(); ?>

<?php if ( have_posts() ) : ?>
	<?php while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<div class="entry-summary">
				<?php the_excerpt(); ?>
			</div>
		</article>
	<?php endwhile; ?>

	<?php the_posts_pagination(); ?>

<?php else : ?>
	<article class="no-results not-found">
		<h2><?php _e( 'Aucun contenu trouvé', 'mytheme' ); ?></h2>
	</article>
<?php endif; ?>






<h3>Les cartes : </h3>
<?php
$args = array(
	'post_type' => 'randonnee',
	'posts_per_page' => 3,
	'tax_query' => array(
		array(
			'taxonomy' => 'difficulte',
			'field'    => 'slug',
			'terms'    => 'moyen',
		),
	),
);
$query = new WP_Query( $args );
if ( $query->have_posts() ) {
	echo '<h2>Randonnées - Difficulté : Moyen</h2>';
	while ( $query->have_posts() ) {
		$query->the_post();
		get_template_part( 'templates/rando-cards' );
	}
	wp_reset_postdata();
}

?>




<?php get_sidebar(); ?>
<?php get_footer(); ?>