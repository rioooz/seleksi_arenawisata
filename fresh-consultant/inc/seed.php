<?php
/**
 * One-time demo content seeder. Run with:
 * wp eval-file wp-content/themes/fresh-consultant/inc/seed.php
 *
 * @package fresh-consultant
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit( 'Run through WP-CLI only.' );
}

$pages = array(
	'beranda'      => array( 'title' => 'Beranda', 'template' => '', 'content' => '' ),
	'pelatihan'    => array( 'title' => 'Pelatihan', 'template' => 'page-pelatihan.php', 'content' => '' ),
	'pendaftaran'  => array( 'title' => 'Pendaftaran', 'template' => 'page-pendaftaran.php', 'content' => '' ),
	'tentang-kami' => array(
		'title'    => 'Tentang Kami',
		'template' => '',
		'content'  => '<p>PT FRESH GALANG MANDIRI adalah perusahaan konsultan yang bergerak di bidang Keselamatan dan Kesehatan Kerja (K3), pelatihan, serta sertifikasi kompetensi tenaga kerja konstruksi.</p><p>Kami berkomitmen meningkatkan kompetensi tenaga kerja Indonesia melalui program pelatihan yang terstruktur, pengajar berpengalaman, dan sertifikasi yang diakui secara nasional.</p>',
	),
	'artikel'      => array(
		'title'    => 'Artikel',
		'template' => '',
		'content'  => '<p>Kumpulan artikel seputar K3, konstruksi, dan pengembangan kompetensi tenaga kerja.</p>',
	),
	'aktivitas'    => array(
		'title'    => 'Aktivitas',
		'template' => '',
		'content'  => '<p>Dokumentasi kegiatan pelatihan dan sertifikasi yang diselenggarakan oleh FRESH Consultant.</p>',
	),
	'kontak'       => array(
		'title'    => 'Kontak',
		'template' => '',
		'content'  => '<p><strong>PT FRESH GALANG MANDIRI</strong><br>No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta 55162</p><p>Telepon: (0274) 422-1986<br>Email: fresh_consultant@yahoo.com</p>',
	),
);

$created = array();

foreach ( $pages as $slug => $data ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		$page_id = $page->ID;
	} else {
		$page_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $data['title'],
				'post_name'    => $slug,
				'post_content' => $data['content'],
			)
		);
	}

	if ( $page_id && ! is_wp_error( $page_id ) ) {
		if ( $data['template'] ) {
			update_post_meta( $page_id, '_wp_page_template', $data['template'] );
		}
		$created[ $slug ] = $page_id;
	}
}

if ( isset( $created['beranda'] ) ) {
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $created['beranda'] );
}
update_option( 'blogname', 'FRESH Consultant' );
update_option( 'blogdescription', 'Pelatihan dan Sertifikasi K3' );

if ( 'yes' !== get_option( 'fc_seeded' ) ) {
	$judul_sertifikasi = array(
		'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi - Tingkat 2 (TKBT) by KEMNAKER RI',
	);

	for ( $i = 1; $i <= 60; $i++ ) {
		$title = ( 1 === $i ) ? $judul_sertifikasi[0] : 'Pelatihan Ahli K3 Umum';
		wp_insert_post(
			array(
				'post_type'    => 'pelatihan',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_content' => 'Program pelatihan dan sertifikasi kompetensi K3 untuk tenaga kerja konstruksi. Pelatihan dilaksanakan secara tatap muka dengan pengajar bersertifikat dan evaluasi akhir.',
				'meta_input'   => array(
					'_fc_grup'     => 'sertifikasi',
					'_fc_badge'    => 'Online',
					'_fc_kategori' => 'K3 & Safety',
					'_fc_kota'     => 'Yogyakarta',
					'_fc_tanggal'  => '12 September 2026',
				),
			)
		);
	}

	for ( $i = 1; $i <= 60; $i++ ) {
		wp_insert_post(
			array(
				'post_type'    => 'pelatihan',
				'post_status'  => 'publish',
				'post_title'   => 'Pelatihan Ahli K3 Umum',
				'post_content' => 'Pelatihan non sertifikasi untuk meningkatkan pemahaman dasar Keselamatan dan Kesehatan Kerja di lingkungan kerja.',
				'meta_input'   => array(
					'_fc_grup'     => 'non-sertifikasi',
					'_fc_badge'    => 'Online',
					'_fc_kategori' => 'K3 & Safety',
					'_fc_kota'     => 'Yogyakarta',
					'_fc_tanggal'  => '12 September 2026',
				),
			)
		);
	}

	update_option( 'fc_seeded', 'yes' );
}

WP_CLI::success( 'Demo content seeded.' );
