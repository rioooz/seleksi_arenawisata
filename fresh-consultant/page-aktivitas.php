<?php
/**
 * Template Name: Aktivitas
 *
 * @package fresh-consultant
 */

get_header();

$kategori_labels = fc_activity_categories();

$query = new WP_Query(
	array(
		'post_type'      => 'aktivitas',
		'posts_per_page' => -1,
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);
?>
<section class="page-hero">
	<div class="container">
		<span class="eyebrow">Dokumentasi Kegiatan</span>
		<h1>Aktivitas</h1>
		<p>
			<?php
			while ( have_posts() ) :
				the_post();
				echo wp_kses_post( get_the_content() ? get_the_content() : 'Kegiatan pelatihan, sertifikasi, dan pendampingan K3 yang diselenggarakan oleh FRESH Consultant di berbagai perusahaan dan instansi.' );
			endwhile;
			?>
		</p>
	</div>
</section>

<section class="activity-section">
	<div class="container">
		<div class="activity-filters" role="tablist" aria-label="Filter kategori aktivitas">
			<button type="button" class="activity-filter is-active" data-filter="semua">Semua Kegiatan</button>
			<?php foreach ( $kategori_labels as $slug => $label ) : ?>
				<button type="button" class="activity-filter" data-filter="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $label ); ?></button>
			<?php endforeach; ?>
		</div>

		<?php if ( $query->have_posts() ) : ?>
			<div class="activity-grid" id="activityGrid">
				<?php
				$index = 0;
				while ( $query->have_posts() ) :
					$query->the_post();
					$index++;

					$kat_slug  = fc_meta( '_fc_akt_kategori' ) ? fc_meta( '_fc_akt_kategori' ) : 'pelatihan';
					$kat_label = isset( $kategori_labels[ $kat_slug ] ) ? $kategori_labels[ $kat_slug ] : 'Pelatihan';
					$tanggal   = fc_meta( '_fc_akt_tanggal' );
					$lokasi    = fc_meta( '_fc_akt_lokasi' );
					?>
					<article class="activity-card" data-kategori="<?php echo esc_attr( $kat_slug ); ?>">
						<a class="activity-card__media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
							<img src="<?php echo esc_url( fc_activity_image( get_the_ID(), $index ) ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy">
							<span class="activity-card__pill"><?php echo esc_html( $kat_label ); ?></span>
						</a>
						<div class="activity-card__body">
							<p class="activity-meta">
								<?php if ( $tanggal ) : ?>
									<span><?php echo fc_icon( 'calendar' ); ?><?php echo esc_html( $tanggal ); ?></span>
								<?php endif; ?>
								<?php if ( $lokasi ) : ?>
									<span><?php echo fc_icon( 'pin' ); ?><?php echo esc_html( $lokasi ); ?></span>
								<?php endif; ?>
							</p>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p class="activity-card__text"><?php echo esc_html( wp_trim_words( get_the_content(), 26 ) ); ?></p>
							<a class="readmore" href="<?php the_permalink(); ?>">Baca Selengkapnya <?php echo fc_icon( 'arrow-right' ); ?></a>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<p class="activity-empty" id="activityEmpty" hidden>Tidak ada kegiatan pada kategori ini.</p>
		<?php else : ?>
			<p class="empty-state">Belum ada kegiatan yang terdokumentasi.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
