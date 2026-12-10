<?php
/**
 * Template Name: Artikel
 *
 * @package fresh-consultant
 */

get_header();

$search   = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$kat_slug = isset( $_GET['kategori'] ) ? sanitize_title( wp_unslash( $_GET['kategori'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$paged    = isset( $_GET['hal'] ) ? max( 1, (int) $_GET['hal'] ) : 1; // phpcs:ignore WordPress.Security.NonceVerification

// Featured article: newest post, only on page 1 without filters.
$featured = null;
if ( 1 === $paged && ! $search && ! $kat_slug ) {
	$feat_query = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 1,
			'ignore_sticky_posts' => true,
		)
	);
	if ( $feat_query->have_posts() ) {
		$featured = $feat_query->posts[0];
	}
}

$args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 6,
	'paged'               => $paged,
	'ignore_sticky_posts' => true,
);

if ( $featured ) {
	$args['post__not_in'] = array( $featured->ID );
}

if ( $search ) {
	$args['s'] = $search;
}

if ( $kat_slug ) {
	$args['category_name'] = $kat_slug;
}

$query = new WP_Query( $args );

$all_cats = get_categories( array( 'orderby' => 'name', 'hide_empty' => true ) );
$base_url = home_url( '/artikel/' );
?>
<section class="articles-hero">
	<div class="articles-hero__pattern" aria-hidden="true"></div>
	<div class="container articles-hero__inner">
		<span class="eyebrow">Portal Informasi K3</span>
		<h1>Wawasan K3, Konstruksi &amp; Pengembangan SDM</h1>
		<p class="articles-hero__lead">Artikel praktis dan edukatif seputar Keselamatan dan Kesehatan Kerja, SMK3, alat pelindung diri, sertifikasi kompetensi, serta pengembangan sumber daya manusia — ditulis oleh praktisi FRESH Consultant.</p>

		<form class="articles-search" role="search" method="get" action="<?php echo esc_url( $base_url ); ?>">
			<?php echo fc_icon( 'search' ); ?>
			<input type="search" name="q" value="<?php echo esc_attr( $search ); ?>" placeholder="Cari artikel, misalnya: APD, SMK3, ketinggian..." aria-label="Cari artikel">
			<?php if ( $kat_slug ) : ?>
				<input type="hidden" name="kategori" value="<?php echo esc_attr( $kat_slug ); ?>">
			<?php endif; ?>
			<button class="btn btn-primary btn-pill" type="submit">Cari Artikel</button>
		</form>
	</div>
</section>

<div class="container articles-wrap">
	<?php if ( $featured ) : ?>
		<article class="featured-article">
			<a class="featured-article__media" href="<?php echo esc_url( get_permalink( $featured->ID ) ); ?>">
				<img src="<?php echo esc_url( fc_article_image( $featured->ID, 1 ) ); ?>" alt="<?php echo esc_attr( $featured->post_title ); ?>">
				<span class="featured-article__badge">Artikel Unggulan</span>
			</a>
			<div class="featured-article__body">
				<?php
				$feat_cats = get_the_category( $featured->ID );
				if ( $feat_cats ) :
					?>
					<a class="cat-pill" href="<?php echo esc_url( add_query_arg( 'kategori', $feat_cats[0]->slug, $base_url ) ); ?>"><?php echo esc_html( $feat_cats[0]->name ); ?></a>
				<?php endif; ?>
				<h2><a href="<?php echo esc_url( get_permalink( $featured->ID ) ); ?>"><?php echo esc_html( $featured->post_title ); ?></a></h2>
				<p><?php echo esc_html( wp_trim_words( $featured->post_excerpt ? $featured->post_excerpt : $featured->post_content, 32 ) ); ?></p>
				<p class="article-meta">
					<span><?php echo fc_icon( 'calendar' ); ?><?php echo esc_html( get_the_date( 'j F Y', $featured->ID ) ); ?></span>
					<span><?php echo fc_icon( 'clock' ); ?><?php echo esc_html( fc_reading_time( $featured->ID ) ); ?> menit baca</span>
					<span><?php echo fc_icon( 'user' ); ?><?php echo esc_html( fc_author_name( $featured->ID ) ); ?></span>
				</p>
				<a class="btn btn-primary btn-pill" href="<?php echo esc_url( get_permalink( $featured->ID ) ); ?>">Baca Artikel <?php echo fc_icon( 'arrow-right' ); ?></a>
			</div>
		</article>
	<?php endif; ?>

	<nav class="article-cats" aria-label="Kategori artikel">
		<a class="article-cat<?php echo '' === $kat_slug ? ' is-active' : ''; ?>" href="<?php echo esc_url( $base_url ); ?>">Semua</a>
		<?php foreach ( $all_cats as $cat ) : ?>
			<a class="article-cat<?php echo $kat_slug === $cat->slug ? ' is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'kategori', $cat->slug, $base_url ) ); ?>">
				<?php echo esc_html( $cat->name ); ?> <sup><?php echo esc_html( $cat->count ); ?></sup>
			</a>
		<?php endforeach; ?>
	</nav>

	<div class="articles-layout">
		<div class="articles-main">
			<?php if ( $query->have_posts() ) : ?>
				<div class="article-grid">
					<?php
					$index = $featured ? 1 : 0;
					while ( $query->have_posts() ) :
						$query->the_post();
						$index++;
						get_template_part( 'template-parts/article-card', null, array( 'post_id' => get_the_ID(), 'index' => $index ) );
					endwhile;
					wp_reset_postdata();
					?>
				</div>

				<?php
				// Manual pagination preserving search/category filters.
				$total = (int) $query->max_num_pages;
				if ( $total > 1 ) :
					$link_for = function ( $page ) use ( $base_url, $search, $kat_slug ) {
						$params = array();
						if ( $search ) {
							$params['q'] = $search;
						}
						if ( $kat_slug ) {
							$params['kategori'] = $kat_slug;
						}
						if ( $page > 1 ) {
							$params['hal'] = $page;
						}
						return $params ? add_query_arg( $params, $base_url ) : $base_url;
					};
					?>
					<nav class="pagination" aria-label="Navigasi halaman artikel">
						<?php if ( $paged > 1 ) : ?>
							<a class="page-numbers prev" href="<?php echo esc_url( $link_for( $paged - 1 ) ); ?>"><?php echo fc_icon( 'arrow-left' ); ?></a>
						<?php endif; ?>
						<?php for ( $n = 1; $n <= $total; $n++ ) : ?>
							<?php if ( $n === $paged ) : ?>
								<span class="page-numbers current"><?php echo esc_html( $n ); ?></span>
							<?php else : ?>
								<a class="page-numbers" href="<?php echo esc_url( $link_for( $n ) ); ?>"><?php echo esc_html( $n ); ?></a>
							<?php endif; ?>
						<?php endfor; ?>
						<?php if ( $paged < $total ) : ?>
							<a class="page-numbers next" href="<?php echo esc_url( $link_for( $paged + 1 ) ); ?>"><?php echo fc_icon( 'arrow-right' ); ?></a>
						<?php endif; ?>
					</nav>
					<?php
				endif;
			else :
				?>
				<div class="empty-state articles-empty">
					<h2>Tidak ada artikel ditemukan</h2>
					<p>Coba gunakan kata kunci lain atau jelajahi kategori yang tersedia.</p>
					<a class="btn btn-primary btn-pill" href="<?php echo esc_url( $base_url ); ?>">Lihat Semua Artikel</a>
				</div>
				<?php
			endif;
			?>
		</div>

		<aside class="articles-sidebar">
			<div class="sidebar-card">
				<h4>Terbaru</h4>
				<?php
				$recent = new WP_Query(
					array(
						'post_type'      => 'post',
						'posts_per_page' => 4,
						'orderby'        => 'date',
						'order'          => 'DESC',
					)
				);
				if ( $recent->have_posts() ) :
					?>
					<ul class="sidebar-posts">
						<?php
						$ri = 0;
						while ( $recent->have_posts() ) :
							$recent->the_post();
							$ri++;
							?>
							<li>
								<a href="<?php the_permalink(); ?>">
									<img src="<?php echo esc_url( fc_article_image( get_the_ID(), $ri ) ); ?>" alt="" loading="lazy">
									<span>
										<strong><?php the_title(); ?></strong>
										<small><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></small>
									</span>
								</a>
							</li>
							<?php
						endwhile;
						wp_reset_postdata();
						?>
					</ul>
					<?php
				endif;
				?>
			</div>

			<div class="sidebar-card">
				<h4>Kategori</h4>
				<ul class="sidebar-cats">
					<li><a href="<?php echo esc_url( $base_url ); ?>">Semua Artikel <span><?php echo esc_html( wp_count_posts()->publish ); ?></span></a></li>
					<?php foreach ( $all_cats as $cat ) : ?>
						<li><a href="<?php echo esc_url( add_query_arg( 'kategori', $cat->slug, $base_url ) ); ?>"><?php echo esc_html( $cat->name ); ?> <span><?php echo esc_html( $cat->count ); ?></span></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="sidebar-cta">
				<span class="sidebar-cta__icon"><?php echo fc_icon( 'phone' ); ?></span>
				<h4>Butuh Konsultasi K3?</h4>
				<p>Diskusikan kebutuhan pelatihan dan sertifikasi perusahaan Anda dengan tim FRESH Consultant.</p>
				<a class="btn btn-light btn-pill" href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>">Hubungi Kami</a>
				<a class="sidebar-cta__link" href="<?php echo esc_url( home_url( '/pelatihan/' ) ); ?>">Lihat Program Pelatihan</a>
			</div>
		</aside>
	</div>
</div>

<?php
get_footer();
