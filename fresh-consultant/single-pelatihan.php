<?php
/**
 * Detail pelatihan.
 *
 * @package fresh-consultant
 */

get_header();

while ( have_posts() ) :
	the_post();

	$judul   = get_the_title();
	$kota    = fc_meta( '_fc_kota' ) ? fc_meta( '_fc_kota' ) : 'Yogyakarta';
	$tanggal = fc_meta( '_fc_tanggal' ) ? fc_meta( '_fc_tanggal' ) : '2 - 4 September 2026';
	$hero    = get_the_post_thumbnail_url( get_the_ID(), 'large' );

	$modul = array(
		array(
			'title' => 'Kelompok Dasar',
			'items' => array( 'Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2 JP)' ),
		),
		array(
			'title' => 'Kelompok Dasar',
			'items' => array(
				'Karakteristik Lantai Kerja Terpadat dan Lantai Kerja Sementara (1 JP)',
				'Alat Penggenggam dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (1 JP)',
				'Prinsip Pemasangan Factor Jatuh (1 JP)',
				'Teori dan Praktek Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan (4 JP)',
				'Teori dan Praktek Teknik Bekerja Aman pada Struktur Bangunan dan Bekerja dengan Posisi Miring dan Struktur Miring (1 JP)',
				'Teori dan Praktek Teknik Menalkkan dan Menurunkan Barang dengan Sistem Katrol (1 JP)',
			),
		),
		array(
			'title' => 'Kelompok Penunjang',
			'items' => array( 'Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (2 JP)' ),
		),
	);

	$persyaratan = array(
		'Berpendidikan sekurang-kurangnya berpendidikan SD',
		'Berbadan sehat',
		'Bersertakan baik',
		'Bekerja penuh di instansi yang bersangkutan',
	);

	$fasilitas = array( 'Training Kit', 'Handout', 'Sertifikat', '1x Makan Siang & 2x Coffee Break', 'Souvenir' );

	$metode = array( 'Pre Test', 'Presentation', 'Discussion', 'Case Study', 'Post Test', 'Evaluation' );
	?>
	<section class="detail-hero">
		<div class="container detail-hero__grid">
			<div class="detail-hero__text">
				<h1><?php echo esc_html( $judul ); ?></h1>
				<span class="pill-note"><?php echo fc_icon( 'check' ); ?> Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)</span>
				<a class="btn btn-primary btn-pill" href="<?php echo esc_url( add_query_arg( 'pelatihan', get_post_field( 'post_name' ), home_url( '/pendaftaran/' ) ) ); ?>">Daftar Pelatihan Sekarang</a>
			</div>
			<figure class="detail-hero__figure">
				<img src="<?php echo esc_url( $hero ? $hero : get_theme_file_uri( 'assets/img/detail-hero.jpg' ) ); ?>" alt="<?php echo esc_attr( $judul ); ?>">
			</figure>
		</div>
	</section>

	<section class="detail-strip">
		<div class="container detail-strip__inner">
			<div class="detail-strip__item"><?php echo fc_icon( 'calendar' ); ?><span><?php echo esc_html( $tanggal ); ?></span></div>
			<div class="detail-strip__item"><?php echo fc_icon( 'clock' ); ?><span>Tatap Muka (Offline)</span></div>
			<div class="detail-strip__item"><?php echo fc_icon( 'pin' ); ?><span><?php echo esc_html( $kota ); ?></span></div>
		</div>
	</section>

	<div class="container detail-wrap">
		<nav class="tabs" aria-label="Navigasi detail pelatihan">
			<?php foreach ( fc_detail_tabs() as $slug => $label ) : ?>
				<button type="button" class="tab<?php echo 'overview' === $slug ? ' is-active' : ''; ?>" data-tab="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $label ); ?></button>
			<?php endforeach; ?>
		</nav>

		<div class="detail-grid">
			<div class="detail-main">
				<div class="detail-section" data-section="overview">
					<h2>Tentang Pelatihan</h2>
					<div class="detail-prose">
						<?php
						if ( get_the_content() ) {
							the_content();
						} else {
							?>
							<p>Tujuan dari kegiatan adalah salah satu penyebab kemalangan paling umum di lokasi konstruksi, tetapi dalam setiap jenis usaha, bekerja di ketinggian adalah kegiatan berisiko tinggi. Bekerja pada lantai yang tidak stabil, di tepi bangunan, atau pada struktur sementara dapat menimbulkan risiko jatuh yang serius.</p>
							<p>Kontennya tentang bekerja pada saat tanggung jawab kerja yang lebih dari mana orang tersebut bekerja, termasuk juga kontrak kerja yang jelas, serta bahaya panjang kerja yang tidak terduga, terutama ketika bekerja di ketinggian dan berhadapan dengan potensi cuaca ekstrem.</p>
							<?php
						}
						?>
					</div>
				</div>

				<div class="detail-section" data-section="kurikulum">
					<h2>Modul yang Dipelajari</h2>
					<div class="accordion">
						<?php foreach ( $modul as $index => $group ) : ?>
							<div class="accordion__item<?php echo 0 === $index ? ' is-open' : ''; ?>">
								<button type="button" class="accordion__head">
									<span><?php echo esc_html( $group['title'] ); ?></span>
									<?php echo fc_icon( 'chevron-down' ); ?>
								</button>
								<div class="accordion__body">
									<ul class="check-list">
										<?php foreach ( $group['items'] as $item ) : ?>
											<li><?php echo fc_icon( 'check' ); ?><span><?php echo esc_html( $item ); ?></span></li>
										<?php endforeach; ?>
									</ul>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="detail-section" data-section="persyaratan">
					<h2>Persyaratan Peserta</h2>
					<ul class="check-list check-list--boxed">
						<?php foreach ( $persyaratan as $item ) : ?>
							<li><?php echo fc_icon( 'check' ); ?><span><?php echo esc_html( $item ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				</div>

				<div class="detail-section" data-section="fasilitas">
					<h2>Fasilitas</h2>
					<ul class="check-list check-list--boxed">
						<?php foreach ( $fasilitas as $item ) : ?>
							<li><?php echo fc_icon( 'check' ); ?><span><?php echo esc_html( $item ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				</div>

				<div class="detail-section" data-section="training-method">
					<h2>Training Method</h2>
					<ul class="check-list check-list--boxed">
						<?php foreach ( $metode as $item ) : ?>
							<li><?php echo fc_icon( 'check' ); ?><span><?php echo esc_html( $item ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				</div>

				<div class="detail-section" data-section="jadwal">
					<h2>Jadwal Pelatihan Tersedia</h2>
					<div class="table-wrap">
						<table class="schedule-table">
							<thead>
								<tr><th>Tanggal</th><th>Tempat</th><th>Kota</th></tr>
							</thead>
							<tbody>
								<tr><td>12 - 16 Agustus 2026</td><td>-</td><td><?php echo esc_html( $kota ); ?></td></tr>
								<tr><td><?php echo esc_html( $tanggal ); ?></td><td>-</td><td><?php echo esc_html( $kota ); ?></td></tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>

			<aside class="detail-aside">
				<form class="lead-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="fc_register">
					<?php wp_nonce_field( 'fc_register', 'fc_reg_nonce' ); ?>

					<label class="field">
						<span>Nama Lengkap <b>*</b></span>
						<input type="text" name="nama_lengkap" placeholder="Masukkan nama lengkap Anda" required>
					</label>
					<label class="field">
						<span>Nama Perusahaan <b>*</b></span>
						<input type="text" name="nama_perusahaan" placeholder="Masukkan nama perusahaan" required>
					</label>
					<label class="field">
						<span>Email <b>*</b></span>
						<input type="email" name="email" placeholder="Masukkan email Anda" required>
					</label>
					<label class="field">
						<span>No Hp <b>*</b></span>
						<input type="tel" name="no_hp" placeholder="Masukkan nomor HP Anda" required>
					</label>
					<label class="field">
						<span>Judul Pelatihan <b>*</b></span>
						<input type="text" name="judul_pelatihan" value="<?php echo esc_attr( $judul ); ?>" required>
					</label>
					<label class="field">
						<span>Pesan</span>
						<textarea name="pesan" rows="3" placeholder="Tulis pesan Anda"></textarea>
					</label>
					<button class="btn btn-primary btn-pill btn-block" type="submit">Daftar Pelatihan Sekarang</button>
				</form>
			</aside>
		</div>
	</div>

	<section class="related">
		<div class="container">
			<h2>Pelatihan yang Mungkin Anda Butuhkan</h2>
			<div class="training-grid">
				<?php
				$related = new WP_Query(
					array(
						'post_type'      => 'pelatihan',
						'posts_per_page' => 3,
						'post__not_in'   => array( get_the_ID() ),
						'orderby'        => 'rand',
					)
				);
				while ( $related->have_posts() ) :
					$related->the_post();
					fc_training_card();
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
