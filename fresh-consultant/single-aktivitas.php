<?php
/**
 * Detail aktivitas.
 *
 * @package fresh-consultant
 */

get_header();

while ( have_posts() ) :
	the_post();

	$kategori_labels = fc_activity_categories();
	$kat_slug        = fc_meta( '_fc_akt_kategori' ) ? fc_meta( '_fc_akt_kategori' ) : 'pelatihan';
	$kat_label       = isset( $kategori_labels[ $kat_slug ] ) ? $kategori_labels[ $kat_slug ] : 'Pelatihan';
	$tanggal         = fc_meta( '_fc_akt_tanggal' );
	$lokasi          = fc_meta( '_fc_akt_lokasi' );
	?>
	<section class="page-hero page-hero--activity">
		<div class="container">
			<span class="eyebrow"><?php echo esc_html( $kat_label ); ?></span>
			<h1><?php the_title(); ?></h1>
		</div>
	</section>

	<article class="single-activity">
		<div class="container">
			<figure class="single-activity__figure">
				<img src="<?php echo esc_url( fc_activity_image( get_the_ID(), 1 ) ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
			</figure>

			<ul class="activity-strip">
				<?php if ( $tanggal ) : ?>
					<li><?php echo fc_icon( 'calendar' ); ?><span><?php echo esc_html( $tanggal ); ?></span></li>
				<?php endif; ?>
				<?php if ( $lokasi ) : ?>
					<li><?php echo fc_icon( 'pin' ); ?><span><?php echo esc_html( $lokasi ); ?></span></li>
				<?php endif; ?>
				<li><?php echo fc_icon( 'check' ); ?><span><?php echo esc_html( $kat_label ); ?></span></li>
			</ul>

			<div class="detail-prose single-activity__content">
				<?php the_content(); ?>
			</div>

			<a class="readmore readmore--back" href="<?php echo esc_url( home_url( '/aktivitas/' ) ); ?>"><?php echo fc_icon( 'arrow-left' ); ?> Kembali ke Semua Aktivitas</a>
		</div>
	</article>
	<?php
endwhile;

$related = new WP_Query(
	array(
		'post_type'      => 'aktivitas',
		'posts_per_page' => 3,
		'post__not_in'   => array( get_the_ID() ),
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);

if ( $related->have_posts() ) :
	?>
	<section class="related">
		<div class="container">
			<h2>Kegiatan Lainnya</h2>
			<div class="activity-grid">
				<?php
				$index = 0;
				while ( $related->have_posts() ) :
					$related->the_post();
					$index++;
					$kat_slug  = fc_meta( '_fc_akt_kategori' ) ? fc_meta( '_fc_akt_kategori' ) : 'pelatihan';
					$kat_label = isset( $kategori_labels[ $kat_slug ] ) ? $kategori_labels[ $kat_slug ] : 'Pelatihan';
					?>
					<article class="activity-card">
						<a class="activity-card__media" href="<?php the_permalink(); ?>">
							<img src="<?php echo esc_url( fc_activity_image( get_the_ID(), $index ) ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy">
							<span class="activity-card__pill"><?php echo esc_html( $kat_label ); ?></span>
						</a>
						<div class="activity-card__body">
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p class="activity-card__text"><?php echo esc_html( wp_trim_words( get_the_content(), 22 ) ); ?></p>
							<a class="readmore" href="<?php the_permalink(); ?>">Baca Selengkapnya <?php echo fc_icon( 'arrow-right' ); ?></a>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
	<?php
endif;

get_footer();
