<?php
/**
 * One-time aktivitas seeder. Run with:
 * wp eval-file wp-content/themes/fresh-consultant/inc/seed-aktivitas.php
 *
 * @package fresh-consultant
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit( 'Run through WP-CLI only.' );
}

$activities = array(
	array(
		'slug'     => 'sertifikasi-tkbt-tingkat-2',
		'title'    => 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2',
		'kategori' => 'sertifikasi',
		'tanggal'  => '2 - 4 September 2026',
		'lokasi'   => 'Yogyakarta',
		'foto'     => '2',
		'content'  => '<p>Kegiatan ini merupakan pembinaan dan sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 yang diselenggarakan oleh FRESH Consultant bekerja sama dengan KEMNAKER RI. Peserta mendapatkan pembekalan teori dan praktik bekerja aman di ketinggian, mulai dari karakteristik lantai kerja tetap dan sementara, alat pencegah dan penahan jatuh kolektif, alat pembatas gerak, hingga teknik menaikkan dan menurunkan barang dengan sistem katrol.</p><p>Selain teori di kelas, peserta mengikuti praktik langsung di lapangan didampingi instruktur bersertifikat, dilanjutkan dengan ujian evaluasi. Peserta yang dinyatakan lulus memperoleh Sertifikat Kompetensi KEMNAKER RI dan berhak menyandang predikat Tenaga Kerja Bangunan Tinggi Tingkat 2.</p>',
	),
	array(
		'slug'     => 'pelatihan-ahli-k3-umum',
		'title'    => 'Pelatihan Ahli K3 Umum bagi Calon Praktisi K3',
		'kategori' => 'pelatihan',
		'tanggal'  => '12 September 2026',
		'lokasi'   => 'Yogyakarta',
		'foto'     => '4',
		'content'  => '<p>Pelatihan Ahli K3 Umum dirancang untuk membekali peserta dengan pemahaman menyeluruh mengenai Keselamatan dan Kesehatan Kerja: peraturan perundang-undangan K3, identifikasi bahaya dan penilaian risiko, dasar-dasar ergonomi, kesehatan kerja, hingga manajemen K3 secara umum.</p><p>Kegiatan dilaksanakan secara tatap muka dengan metode presentasi, diskusi, dan studi kasus dari lapangan. Program ini cocok bagi karyawan, fresh graduate, maupun praktisi yang ingin memulai atau memperkuat karier di bidang K3.</p>',
	),
	array(
		'slug'     => 'praktik-lapangan-ketinggian',
		'title'    => 'Praktik Lapangan Bekerja Aman di Ketinggian di Lokasi Proyek',
		'kategori' => 'pelatihan',
		'tanggal'  => '18 - 19 September 2026',
		'lokasi'   => 'Sleman, Yogyakarta',
		'foto'     => '1',
		'content'  => '<p>Setelah sesi teori, peserta mengikuti praktik lapangan di lokasi proyek untuk menerapkan teknik bekerja aman di ketinggian secara nyata. Materi praktik meliputi pemasangan dan pemeriksaan alat penahan jatuh (full body harness, lanyard, anchor point), teknik bergerak horizontal dan vertikal pada struktur bangunan, serta prosedur penyelamatan (rescue) dalam keadaan darurat.</p><p>Praktik didampingi instruktur dan diawasi ketat dengan standar keselamatan yang berlaku, sehingga peserta tidak hanya paham secara teori tetapi juga terampil dan percaya diri di lapangan.</p>',
	),
	array(
		'slug'     => 'in-house-training-perusahaan-konstruksi',
		'title'    => 'In-house Training K3 untuk Perusahaan Konstruksi',
		'kategori' => 'in-house',
		'tanggal'  => '25 September 2026',
		'lokasi'   => 'In-house, Jakarta',
		'foto'     => '3',
		'content'  => '<p>FRESH Consultant menyelenggarakan in-house training K3 yang disesuaikan dengan kebutuhan dan risiko spesifik perusahaan konstruksi. Program dapat mencakup dasar-dasar K3 konstruksi, safety induction bagi pekerja baru, toolbox meeting, hingga pelatihan penggunaan APD dan peralatan kerja.</p><p>Berbeda dengan pelatihan publik, materi in-house disusun berdasarkan temuan potensi bahaya di lingkungan kerja perusahaan mitra, sehingga manfaatnya langsung terasa dalam penerapan di proyek.</p>',
	),
	array(
		'slug'     => 'sosialisasi-keselamatan-kerja',
		'title'    => 'Sosialisasi Keselamatan Kerja dan Budaya Safety di Tempat Kerja',
		'kategori' => 'sosialisasi',
		'tanggal'  => '3 Oktober 2026',
		'lokasi'   => 'Yogyakarta',
		'foto'     => '5',
		'content'  => '<p>Sosialisasi ini bertujuan menanamkan budaya keselamatan kerja (safety culture) kepada seluruh karyawan, dari level manajemen hingga pekerja lapangan. Materi meliputi pentingnya kepatuhan terhadap prosedur K3, pelaporan near-miss, serta peran setiap individu dalam mencegah kecelakaan kerja.</p><p>Selain paparan materi, kegiatan dikemas interaktif dengan diskusi kelompok dan simulasi singkat, agar pesan keselamatan mudah dipahami dan diterapkan dalam pekerjaan sehari-hari.</p>',
	),
	array(
		'slug'     => 'uji-kompetensi-sertifikasi-kemnaker',
		'title'    => 'Uji Kompetensi dan Evaluasi Sertifikasi KEMNAKER RI',
		'kategori' => 'sertifikasi',
		'tanggal'  => '10 Oktober 2026',
		'lokasi'   => 'Yogyakarta',
		'foto'     => '6',
		'content'  => '<p>Kegiatan ini merupakan tahap akhir dari rangkaian pelatihan sertifikasi, yaitu uji kompetensi dan evaluasi yang dilaksanakan oleh asesor berlisensi. Penilaian mencakup penguasaan teori melalui ujian tertulis serta keterampilan praktik di lapangan.</p><p>Peserta yang lulus evaluasi berhak memperoleh Sertifikat Kompetensi dari KEMNAKER RI sebagai bukti pengakuan kompetensi resmi, yang dapat digunakan untuk memenuhi syarat jabatan K3 di perusahaan.</p>',
	),
);

foreach ( $activities as $activity ) {
	$existing = get_page_by_path( $activity['slug'], OBJECT, 'aktivitas' );

	if ( $existing ) {
		$post_id = $existing->ID;
	} else {
		$post_id = wp_insert_post(
			array(
				'post_type'    => 'aktivitas',
				'post_status'  => 'publish',
				'post_title'   => $activity['title'],
				'post_name'    => $activity['slug'],
				'post_content' => $activity['content'],
			)
		);
	}

	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_fc_akt_tanggal', $activity['tanggal'] );
		update_post_meta( $post_id, '_fc_akt_lokasi', $activity['lokasi'] );
		update_post_meta( $post_id, '_fc_akt_kategori', $activity['kategori'] );
		update_post_meta( $post_id, '_fc_akt_foto', $activity['foto'] );
	}
}

$aktivitas_page = get_page_by_path( 'aktivitas' );
if ( $aktivitas_page ) {
	update_post_meta( $aktivitas_page->ID, '_wp_page_template', 'page-aktivitas.php' );
	wp_update_post(
		array(
			'ID'           => $aktivitas_page->ID,
			'post_content' => 'Dokumentasi kegiatan pelatihan, sertifikasi, dan pendampingan K3 yang diselenggarakan oleh FRESH Consultant, lengkap dengan penjelasan aktivitasnya di setiap kegiatan.',
		)
	);
}

WP_CLI::success( 'Aktivitas seeded.' );
