<?php
/**
 * Single article (post).
 *
 * @package fresh-consultant
 */

get_header();

while ( have_posts() ) :
	the_post();

	$cats         = get_the_category();
	$tags         = get_the_tags();
	$permalink    = get_permalink();
	$title        = get_the_title();
	$share_title  = rawurlencode( $title );
	$share_url    = rawurlencode( $permalink );
	$author_name  = fc_author_name();
	$initial      = strtoupper( substr( $author_name, 0, 1 ) );
	?>
	<article class="article-single">
		<div class="container article-single__container">
			<nav class="breadcrumb" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( home_url( '/artikel/' ) ); ?>">Artikel</a>
				<?php if ( $cats ) : ?>
					<span aria-hidden="true">/</span>
					<a href="<?php echo esc_url( add_query_arg( 'kategori', $cats[0]->slug, home_url( '/artikel/' ) ) ); ?>"><?php echo esc_html( $cats[0]->name ); ?></a>
				<?php endif; ?>
			</nav>

			<?php if ( $cats ) : ?>
				<a class="cat-pill" href="<?php echo esc_url( add_query_arg( 'kategori', $cats[0]->slug, home_url( '/artikel/' ) ) ); ?>"><?php echo esc_html( $cats[0]->name ); ?></a>
			<?php endif; ?>

			<h1 class="article-single__title"><?php the_title(); ?></h1>

			<?php if ( get_the_excerpt() ) : ?>
				<p class="article-single__lead"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 40 ) ); ?></p>
			<?php endif; ?>

			<div class="article-single__meta">
				<span class="article-author article-author--lg">
					<span class="avatar"><?php echo esc_html( $initial ); ?></span>
					<span>
						<strong><?php echo esc_html( $author_name ); ?></strong>
						<small>Praktisi K3 — FRESH Consultant</small>
					</span>
				</span>
				<span class="meta-item"><?php echo fc_icon( 'calendar' ); ?><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></span>
				<span class="meta-item"><?php echo fc_icon( 'clock' ); ?><?php echo esc_html( fc_reading_time() ); ?> menit baca</span>

				<span class="share-group" aria-label="Bagikan artikel">
					<a href="https://wa.me/?text=<?php echo esc_attr( $share_title ) . '%20' . esc_attr( $share_url ); ?>" target="_blank" rel="noopener" aria-label="Bagikan ke WhatsApp"><?php echo fc_icon( 'phone' ); ?></a>
					<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_attr( $share_url ); ?>" target="_blank" rel="noopener" aria-label="Bagikan ke Facebook"><?php echo fc_icon( 'facebook' ); ?></a>
					<a href="mailto:?subject=<?php echo esc_attr( $share_title ); ?>&body=<?php echo esc_attr( $share_url ); ?>" aria-label="Bagikan via email"><?php echo fc_icon( 'mail' ); ?></a>
					<button type="button" data-copy-link="<?php echo esc_url( $permalink ); ?>" aria-label="Salin tautan artikel"><?php echo fc_icon( 'link' ); ?></button>
				</span>
			</div>

			<figure class="article-single__figure">
				<img src="<?php echo esc_url( fc_article_image( get_the_ID(), 1 ) ); ?>" alt="<?php echo esc_attr( $title ); ?>">
				<?php if ( has_post_thumbnail() ) : ?>
					<figcaption><?php echo esc_html( wp_strip_all_tags( get_the_post_thumbnail_caption() ) ); ?></figcaption>
				<?php endif; ?>
			</figure>

			<div class="article-body">
				<?php the_content(); ?>
			</div>

			<?php if ( $tags ) : ?>
				<div class="article-tags">
					<?php echo fc_icon( 'tag' ); ?>
					<?php
					foreach ( $tags as $tag ) {
						printf(
							'<a href="%s">#%s</a>',
							esc_url( add_query_arg( 'q', $tag->name, home_url( '/artikel/' ) ) ),
							esc_html( $tag->name )
						);
					}
					?>
				</div>
			<?php endif; ?>
		</div>
	</article>

	<section class="article-cta">
		<div class="container">
			<div class="article-cta__inner">
				<div class="article-cta__pattern" aria-hidden="true"></div>
				<div class="article-cta__text">
					<h2>Butuh Konsultasi K3 untuk Perusahaan Anda?</h2>
					<p>Tim FRESH Consultant siap membantu kebutuhan pelatihan, sertifikasi kompetensi, dan pendampingan SMK3 di perusahaan Anda — tatap muka maupun online.</p>
				</div>
				<div class="article-cta__actions">
					<a class="btn btn-light btn-pill" href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>">Hubungi Kami</a>
					<a class="btn btn-outline-light btn-pill" href="<?php echo esc_url( home_url( '/pelatihan/' ) ); ?>">Lihat Pelatihan</a>
				</div>
			</div>
		</div>
	</section>

	<nav class="article-nav container" aria-label="Navigasi artikel">
		<div class="article-nav__item">
			<?php
			$prev = get_previous_post();
			if ( $prev ) :
				?>
				<span>Artikel Sebelumnya</span>
				<a href="<?php echo esc_url( get_permalink( $prev ) ); ?>"><?php echo esc_html( $prev->post_title ); ?></a>
			<?php endif; ?>
		</div>
		<div class="article-nav__item article-nav__item--next">
			<?php
			$next = get_next_post();
			if ( $next ) :
				?>
				<span>Artikel Berikutnya</span>
				<a href="<?php echo esc_url( get_permalink( $next ) ); ?>"><?php echo esc_html( $next->post_title ); ?></a>
			<?php endif; ?>
		</div>
	</nav>
	<?php
endwhile;

$related_args = array(
	'post_type'      => 'post',
	'post_status'    => 'publish',
	'posts_per_page' => 3,
	'post__not_in'   => array( get_the_ID() ),
	'orderby'        => 'date',
	'order'          => 'DESC',
);

$current_cats = get_the_category();
if ( $current_cats ) {
	$related_args['category__in'] = wp_list_pluck( $current_cats, 'term_id' );
}

$related = new WP_Query( $related_args );

if ( $related->post_count < 3 ) {
	$related = new WP_Query(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 3,
			'post__not_in'   => array( get_the_ID() ),
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);
}

if ( $related->have_posts() ) :
	?>
	<section class="related related--articles">
		<div class="container">
			<div class="related__head">
				<h2>Artikel Terkait</h2>
				<a class="readmore" href="<?php echo esc_url( home_url( '/artikel/' ) ); ?>">Semua Artikel <?php echo fc_icon( 'arrow-right' ); ?></a>
			</div>
			<div class="article-grid article-grid--3">
				<?php
				$index = 0;
				while ( $related->have_posts() ) :
					$related->the_post();
					$index++;
					get_template_part( 'template-parts/article-card', null, array( 'post_id' => get_the_ID(), 'index' => $index ) );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
	<?php
endif;

get_footer();
