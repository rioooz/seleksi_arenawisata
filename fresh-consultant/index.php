<?php
/**
 * Generic index (search results & archives fallback).
 *
 * @package fresh-consultant
 */

get_header();
?>
<section class="page-hero">
	<div class="container">
		<span class="eyebrow">Artikel</span>
		<h1>
			<?php
			if ( is_search() ) {
				printf( 'Hasil pencarian: &ldquo;%s&rdquo;', esc_html( get_search_query() ) );
			} elseif ( is_category() ) {
				single_cat_title();
			} elseif ( is_tag() ) {
				single_tag_title();
			} else {
				echo 'Artikel';
			}
			?>
		</h1>
		<p><a href="<?php echo esc_url( home_url( '/artikel/' ) ); ?>" style="color:#9db8e6">Lihat semua artikel &rarr;</a></p>
	</div>
</section>

<div class="container articles-wrap articles-wrap--single">
	<?php if ( have_posts() ) : ?>
		<div class="article-grid article-grid--3">
			<?php
			$index = 0;
			while ( have_posts() ) :
				the_post();
				$index++;
				get_template_part( 'template-parts/article-card', null, array( 'post_id' => get_the_ID(), 'index' => $index ) );
			endwhile;
			?>
		</div>
		<?php the_posts_pagination( array( 'mid_size' => 2 ) ); ?>
	<?php else : ?>
		<div class="empty-state articles-empty">
			<h2>Tidak ada artikel ditemukan</h2>
			<p>Coba kata kunci lain atau jelajahi artikel kami.</p>
			<a class="btn btn-primary btn-pill" href="<?php echo esc_url( home_url( '/artikel/' ) ); ?>">Lihat Semua Artikel</a>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
