<?php
/**
 * Template Name: Basic
 * Template Post Type: degree
 */
?>
<?php get_header(); the_post(); ?>

<div class="container mb-5 mt-3 mt-lg-5">
	<article class="<?php echo $post->post_status; ?> post-list-item">
		<?php 
		/*
		if ( has_post_thumbnail() )	{	
		
			$thumbnail_id = get_post_thumbnail_id( get_the_ID() );

			if ( $thumbnail_id ) {
				// Check if the 'large' intermediate size was actually generated
				$large_image = wp_get_attachment_image_src( $thumbnail_id, 'large' );
				
				// $large_image[3] is true if 'large' exists, false if WP fell back to 'full'
				$size = ( ! empty( $large_image[3] ) ) ? 'large' : 'full';

				echo get_the_post_thumbnail( get_the_ID(), $size, array( 'class' => 'mx-auto d-block mb-3' ) );
			}			
		
		}
		*/
		the_content();		
		?>
	</article>
</div>

<?php get_footer(); ?>
