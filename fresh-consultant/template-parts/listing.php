<?php
/**
 * Listing pelatihan (Beranda / Pelatihan).
 *
 * @package fresh-consultant
 */

$paged = max( 1, (int) get_query_var( 'paged' ), (int) ( $_GET['hal'] ?? 1 ) ); // phpcs:ignore WordPress.Security.NonceVerification
$search = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification

$sertifikasi     = fc_pelatihan_query( 'sertifikasi', $paged, $search );
$non_sertifikasi = fc_pelatihan_query( 'non-sertifikasi', $paged, $search );

$listing_url = get_permalink();
if ( ! $listing_url ) {
	$listing_url = home_url( '/pelatihan/' );
}
?>
<section class="hero">
	<div class="hero__bg"></div>
	<div class="container hero__inner">
		<span class="eyebrow">Program Pelatihan</span>
		<h1>Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional</h1>
	</div>
</section>

<section class="listing">
	<div class="container">
		<div class="search-card">
			<form class="search-card__row" role="search" method="get" action="<?php echo esc_url( $listing_url ); ?>">
				<label class="search-field">
					<?php echo fc_icon( 'search' ); ?>
					<input type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="Cari pelatihan atau kompetensi..." aria-label="Cari pelatihan">
				</label>
				<button class="btn btn-primary btn-pill" type="submit">Cari Pelatihan</button>
			</form>

			<div class="filter-row">
				<label class="filter">
					<select aria-label="Kategori"><option>Kategori</option><option>K3 &amp; Safety</option><option>Konstruksi</option><option>Manajemen</option></select>
					<?php echo fc_icon( 'chevron-down' ); ?>
				</label>
				<label class="filter">
					<select aria-label="Metode"><option>Metode</option><option>Online</option><option>Tatap Muka</option></select>
					<?php echo fc_icon( 'chevron-down' ); ?>
				</label>
				<label class="filter">
					<select aria-label="Sertifikasi"><option>Sertifikasi</option><option>Bersertifikat</option><option>Non Sertifikasi</option></select>
					<?php echo fc_icon( 'chevron-down' ); ?>
				</label>
				<label class="filter">
					<select aria-label="Lokasi"><option>Lokasi</option><option>Yogyakarta</option><option>Jakarta</option><option>Online</option></select>
					<?php echo fc_icon( 'chevron-down' ); ?>
				</label>
				<label class="filter">
					<select aria-label="Urutkan"><option>Urutkan</option><option>Terbaru</option><option>Terdekat</option></select>
					<?php echo fc_icon( 'chevron-down' ); ?>
				</label>
			</div>
		</div>
	</div>

	<div class="container listing__block" id="sertifikasi">
		<h2>Sertifikasi</h2>

		<?php if ( $sertifikasi->have_posts() ) : ?>
			<div class="training-grid">
				<?php
				while ( $sertifikasi->have_posts() ) :
					$sertifikasi->the_post();
					fc_training_card();
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<?php fc_pagination( $sertifikasi, $listing_url ); ?>
		<?php else : ?>
			<p class="empty-state">Belum ada pelatihan sertifikasi<?php echo $search ? ' untuk pencarian &ldquo;' . esc_html( $search ) . '&rdquo;' : ''; ?>.</p>
		<?php endif; ?>
	</div>
</section>

<section class="listing listing--alt" id="non-sertifikasi">
	<div class="container listing__block">
		<h2>Non Sertifikasi</h2>

		<?php if ( $non_sertifikasi->have_posts() ) : ?>
			<div class="training-grid">
				<?php
				while ( $non_sertifikasi->have_posts() ) :
					$non_sertifikasi->the_post();
					fc_training_card();
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<?php fc_pagination( $non_sertifikasi, $listing_url ); ?>
		<?php else : ?>
			<p class="empty-state">Belum ada pelatihan non sertifikasi.</p>
		<?php endif; ?>
	</div>
</section>
