<?php
/*
Template Name: Blog
*/
?>
<?php get_header( 'black' ); ?>

<main class="main">
	<section class="blog _section">
		<div class="container">
			<h3 class="title">ЭКСПЕРТНОЕ МНЕНИЕ</h3>
			<div class="blog__inner _inner">
		  <?php
		  global $post;
		  $myposts = get_posts( [
			  'numberposts'   => - 1,
			  'category_name' => '_blog',
		  ] );
		  if ( $myposts ) {
		  foreach ( $myposts as $post ) {
		  setup_postdata( $post );
		  ?>
				<div class="blog__item">
						<div class="blog__img">
			<?php the_post_thumbnail(array( 580, 385 )); ?>
						</div>
					<h4 class="blog__item-title"><?php the_title(); ?></h4>
			<?php the_content(); ?>
                  <form action="<?php echo get_permalink(); ?>">
					<button class="button button__white blog__button">Читать</button>
                    </form>
				</div>
		<?php }
		}
		wp_reset_postdata(); ?>
			</div>
		</div>
	</section>

</main>

<?php get_footer(); ?>


