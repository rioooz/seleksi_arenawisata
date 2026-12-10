<?php
/**
 * Generic page.
 *
 * @package fresh-consultant
 */

get_header();
?>
<div class="page-default">
	<div class="container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<h1 class="page-default__title"><?php the_title(); ?></h1>
			<div class="detail-prose"><?php the_content(); ?></div>
			<?php
		endwhile;
		?>
	</div>
</div>
<?php
get_footer();
