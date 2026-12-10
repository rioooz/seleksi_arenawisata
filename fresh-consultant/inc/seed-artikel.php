<?php
/**
 * One-time artikel seeder. Run with:
 * wp eval-file wp-content/themes/fresh-consultant/inc/seed-artikel.php
 *
 * @package fresh-consultant
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit( 'Run through WP-CLI only.' );
}

function fc_seed_attach_image( $post_id, $source_rel, $title ) {
	if ( has_post_thumbnail( $post_id ) ) {
		return;
	}

	$theme_dir = get_template_directory();
	$source    = $theme_dir . '/' . $source_rel;
	if ( ! file_exists( $source ) ) {
		return;
	}

	$upload = wp_upload_dir();
	$subdir = $upload['basedir'] . '/2026/12';
	if ( ! file_exists( $subdir ) ) {
		wp_mkdir_p( $subdir );
	}

	$filename = sanitize_file_name( 'artikel-' . $post_id . '-' . basename( $source_rel ) );
	$target   = $subdir . '/' . $filename;
	if ( ! file_exists( $target ) ) {
		copy( $source, $target );
	}

	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/jpeg',
			'post_title'     => $title,
			'post_status'    => 'inherit',
		),
		$target,
		$post_id
	);

	if ( $attachment_id && ! is_wp_error( $attachment_id ) ) {
		require_once ABSPATH . 'wp-admin/includes/image.php';
		wp_generate_attachment_metadata( $attachment_id, $target );
		if ( 'png' === strtolower( pathinfo( $source_rel, PATHINFO_EXTENSION ) ) ) {
			wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $target ) );
		}
		set_post_thumbnail( $post_id, $attachment_id );
	}
}

$categories = array(
	'k3-safety'        => 'K3 & Safety',
	'konstruksi'       => 'Konstruksi',
	'smk3'             => 'SMK3',
	'apd-peralatan'    => 'APD & Peralatan',
	'sertifikasi'      => 'Sertifikasi',
	'pengembangan-sdm' => 'Pengembangan SDM',
);

$cat_ids = array();
foreach ( $categories as $slug => $name ) {
	$term = get_term_by( 'slug', $slug, 'category' );
	if ( ! $term ) {
		$term_id = wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
		if ( is_wp_error( $term_id ) ) {
			$cat_ids[ $slug ] = 0;
		} elseif ( is_array( $term_id ) ) {
			$cat_ids[ $slug ] = (int) $term_id['term_id'];
		} else {
			$cat_ids[ $slug ] = (int) $term_id;
		}
	} else {
		$cat_ids[ $slug ] = (int) $term->term_id;
	}
}

$articles = array(
	array(
		'slug'     => 'mengenal-smk3-panduan-lengkap',
		'title'    => 'Mengenal SMK3: Panduan Lengkap Sistem Manajemen Keselamatan dan Kesehatan Kerja',
		'cat'      => 'smk3',
		'date'     => '2026-12-08 09:00:00',
		'image'    => 'assets/img/artikel/artikel-audit.jpg',
		'excerpt'  => 'SMK3 bukan sekadar dokumen kepatuhan, melainkan sistem manajemen yang melindungi pekerja sekaligus meningkatkan kinerja perusahaan. Berikut panduan lengkapnya, dari dasar hukum hingga langkah penerapannya.',
		'tags'     => array( 'SMK3', 'K3', 'Manajemen K3' ),
		'content'  => '<p>Sistem Manajemen Keselamatan dan Kesehatan Kerja (SMK3) adalah bagian dari sistem manajemen perusahaan yang mengatur perencanaan, pelaksanaan, serta evaluasi program K3 secara terstruktur dan berkelanjutan. Berbeda dengan sekadar memakai APD atau memasang rambu keselamatan, SMK3 menempatkan keselamatan sebagai proses manajemen yang terukur — sama seriusnya dengan manajemen mutu dan keuangan.</p><h2>Dasar Hukum SMK3 di Indonesia</h2><p>Kewajiban penerapan SMK3 diatur dalam Peraturan Pemerintah Nomor 50 Tahun 2012. Perusahaan dengan jumlah tenaga kerja 100 orang atau lebih, atau perusahaan dengan tingkat risiko kecelakaan kerja tinggi, wajib menerapkan SMK3. Perusahaan konstruksi — dengan karakteristik pekerjaan berisiko tinggi seperti bekerja di ketinggian, penggunaan alat berat, dan pekerjaan listrik — hampir selalu masuk kategori ini.</p><h3>Siapa yang wajib menerapkan SMK3?</h3><ul><li>Perusahaan dengan pekerja 100 orang atau lebih.</li><li>Perusahaan dengan potensi bahaya tinggi (konstruksi, pertambangan, manufaktur kimia, dan sejenisnya).</li><li>Perusahaan yang mengikuti tender proyek pemerintah atau BUMN yang mensyaratkan SMK3.</li></ul><h2>12 Elemen SMK3 yang Wajib Dipahami</h2><p>PP 50/2012 membagi SMK3 ke dalam 12 elemen utama, mulai dari penetapan kebijakan K3, perencanaan K3, pengendalian desain dan rekayasa, pengendalian pengadaan, pemantauan standar kinerja, hingga program promosi kesehatan. Inti dari seluruh elemen tersebut adalah siklus Plan–Do–Check–Act: tetapkan tujuan dan rencana, laksanakan, periksa hasilnya melalui audit dan inspeksi, lalu tindak lanjuti perbaikan secara berkelanjutan.</p><blockquote><strong>Tips praktis:</strong> Mulailah dari pemetaan risiko (HIRADC) di setiap aktivitas kerja. Dokumen yang hidup dan diperbarui mengikuti perubahan pekerjaan jauh lebih bernilai daripada dokumen tebal yang tidak pernah dibuka.</blockquote><h2>Manfaat Nyata Penerapan SMK3</h2><p>Perusahaan yang menerapkan SMK3 dengan konsisten umumnya menuai manfaat yang terukur: angka kecelakaan menurun, biaya klaim dan kompensasi berkurang, produktivitas meningkat karena pekerjaan berjalan tanpa interupsi, dan citra perusahaan membaik di mata klien maupun regulator. Lebih jauh, SMK3 yang tersertifikasi menjadi nilai tambah dalam tender proyek dan audit rantai pasok perusahaan besar.</p><h2>Kesimpulan</h2><p>SMK3 adalah investasi jangka panjang: melindungi manusia, menjaga keberlangsungan operasi, dan memperkuat daya saing perusahaan. Penerapannya membutuhkan komitmen manajemen, sumber daya yang memadai, dan pendampingan yang tepat dari awal — mulai dari penyusunan kebijakan, pelatihan, hingga audit internal.</p>',
	),
	array(
		'slug'     => 'jenis-apd-wajib-pekerja-konstruksi',
		'title'    => '7 Jenis APD Wajib untuk Pekerja Konstruksi dan Cara Memilihnya',
		'cat'      => 'apd-peralatan',
		'date'     => '2026-12-01 09:00:00',
		'image'    => 'assets/img/aktivitas/aktivitas-3.jpg',
		'excerpt'  => 'Helm keselamatan hingga harness bukan sekadar aksesori proyek. Kenali 7 jenis APD wajib beserta fungsi dan cara memilihnya agar perlindungan benar-benar sesuai risiko pekerjaan.',
		'tags'     => array( 'APD', 'Konstruksi', 'K3' ),
		'content'  => '<p>Kecelakaan kerja di konstruksi sering berawal dari hal-hal sepele yang sebenarnya bisa dicegah dengan Alat Pelindung Diri (APD) yang tepat. Namun memilih APD bukan soal asal pakai — APD harus sesuai dengan jenis bahaya di lokasi kerja, memenuhi standar, dan nyaman dipakai agar pekerja benar-benar memakainya sepanjang shift.</p><h2>7 Jenis APD Wajib di Proyek Konstruksi</h2><h3>1. Helm keselamatan (safety helmet)</h3><p>Melindungi kepala dari benturan benda jatuh dan runtuhan. Pilih yang memenuhi standar SNI/ANSI, lengkap dengan tali dagu (chin strap) untuk pekerjaan di ketinggian.</p><h3>2. Rompi keselamatan (safety vest)</h3><p>Rompi reflektif membuat pekerja terlihat jelas oleh operator alat berat dan pengawas. Warna oranye atau hijau terang dengan strip reflektif adalah pilihan standar.</p><h3>3. Sepatu keselamatan (safety shoes)</h3><p>Sepatu berujung baja melindungi kaki dari kejatuhan material dan tusukan benda tajam, dengan sol anti-selip dan anti-paku.</p><h3>4. Sarung tangan kerja</h3><p>Sesuaikan material dengan pekerjaan: sarung tangan kulit untuk pekerjaan panas dan pengelasan, sarung tangan karet untuk pekerjaan basah dan kimia.</p><h3>5. Kacamata keselamatan</h3><p>Melindungi mata dari debu, serpihan, dan percikan. Untuk pengelasan gunakan kacamata las khusus dengan filter yang sesuai.</p><h3>6. Masker atau respirator</h3><p>Proyek penuh debu silika dan semen — masker debu (N95) atau respirator half-face dengan filter yang tepat wajib dipakai, terutama saat pemotongan dan pembongkaran.</p><h3>7. Full body harness untuk pekerjaan ketinggian</h3><p>Untuk pekerjaan di atas 1,8 meter, harness lengkap dengan lanyard dan anchor point yang teruji adalah garis pertahanan terakhir terhadap kecelakaan fatal.</p><blockquote><strong>Tips memilih APD:</strong> Uji kenyamanan sebelum pembelian massal, pastikan tersedia ukuran yang lengkap, dan tetapkan jadwal inspeksi serta penggantian berkala. APD yang rusak jangan menunggu proyek selesai untuk diganti.</blockquote><h2>Kesimpulan</h2><p>APD yang tepat adalah lapisan perlindungan terakhir — setelah rekayasa teknis dan prosedur kerja aman diterapkan. Pemilihan yang cermat, pemakaian yang disiplin, dan inspeksi berkala akan membuat APD benar-benar berfungsi melindungi setiap pekerja di proyek.</p>',
	),
	array(
		'slug'     => 'bekerja-di-ketinggian-risiko-dan-pencegahan',
		'title'    => 'Bekerja di Ketinggian: Risiko, Regulasi, dan Pencegahan Kecelakaan',
		'cat'      => 'k3-safety',
		'date'     => '2026-11-24 09:00:00',
		'image'    => 'assets/img/artikel/artikel-ketinggian.jpg',
		'excerpt'  => 'Jatuh dari ketinggian menyumbang porsi terbesar kecelakaan fatal di konstruksi. Pahami risikonya, regulasinya, dan langkah pencegahannya untuk melindungi setiap pekerja.',
		'tags'     => array( 'Ketinggian', 'TKBT', 'Konstruksi' ),
		'content'  => '<p>Terjatuh dari ketinggian adalah salah satu penyebab kematian paling umum di lokasi konstruksi. Bekerja pada lantai kerja sementara, tepi bangunan, perancah, dan struktur yang belum selesai semuanya menyimpan risiko jatuh yang dapat dicegah dengan perencanaan dan pengendalian yang benar.</p><h2>Mengapa Bekerja di Ketinggian Begitu Berisiko?</h2><p>Kecelakaan ketinggian jarang disebabkan satu faktor tunggal. Kombinasi lantai kerja yang tidak standar, anchor point yang tidak memadai, harness yang tidak dipakai atau salah pasang, kelelahan, dan cuaca ekstrem sering menjadi pemicu. Pekerjaan yang tampak sederhana — seperti mengganti lampu di langit-langit kantor — tetap dapat berakibat fatal bila dilakukan dari tangga yang tidak stabil.</p><h2>Regulasi yang Mengatur</h2><p>Permenaker Nomor 9 Tahun 2016 mengatur pekerjaan pada ketinggian secara rinci, mulai dari kualifikasi pekerja (TKBT Tingkat 1 dan 2), persyaratan alat penahan jatuh, hingga prosedur penyelamatan. Pekerja yang belum memiliki sertifikasi kompetensi tidak seharusnya ditugaskan pada pekerjaan ketinggian berisiko tinggi.</p><h3>Hirarki pengendalian yang benar</h3><ul><li><strong>Eliminasi &amp; substitusi:</strong> kerjakan dari tanah bila memungkinkan.</li><li><strong>Pengendalian rekayasa:</strong> pagar pengaman, lantai kerja tetap, jaring pengaman.</li><li><strong>Pengendalian administratif:</strong> izin kerja ketinggian, pengawasan ketat.</li><li><strong>APD:</strong> full body harness dengan sistem penahan jatuh yang terpasang benar.</li></ul><blockquote><strong>Tips praktis:</strong> Lakukan pemeriksaan harness dan titik jangkar sebelum setiap pekerjaan (pre-use inspection). Satu menit pemeriksaan dapat mencegah kecelakaan seumur hidup.</blockquote><h2>Kesimpulan</h2><p>Kunci keselamatan di ketinggian adalah kompetensi pekerja, peralatan yang terstandar, dan pengawasan yang konsisten. Kombinasi ketiganya — didukung sertifikasi TKBT — menjadikan pekerjaan ketinggian berisiko terkendali dan dapat dikerjakan dengan aman.</p>',
	),
	array(
		'slug'     => 'peran-ahli-k3-umum-di-perusahaan',
		'title'    => 'Peran dan Tanggung Jawab Ahli K3 Umum di Perusahaan',
		'cat'      => 'sertifikasi',
		'date'     => '2026-11-17 09:00:00',
		'image'    => 'assets/img/aktivitas/aktivitas-6.jpg',
		'excerpt'  => 'Ahli K3 Umum adalah ujung tombak penerapan K3 di perusahaan. Apa saja tugas, wewenang, dan keterampilan yang dibutuhkannya? Simak penjelasan lengkapnya.',
		'tags'     => array( 'Ahli K3 Umum', 'Sertifikasi', 'K3' ),
		'content'  => '<p>Ahli K3 Umum adalah tenaga teknis bersertifikat yang bertanggung jawab mengawasi pelaksanaan Keselamatan dan Kesehatan Kerja di perusahaan. Statusnya bukan sekadar pelengkap administrasi — ia adalah penasihat manajemen dalam hal pencegahan kecelakaan dan penyakit akibat kerja.</p><h2>Tugas Pokok Ahli K3 Umum</h2><h3>Pengawasan penerapan K3</h3><p>Ahli K3 Umum mengawasi dan memastikan penerapan peraturan K3 di seluruh area kerja, termasuk inspeksi K3 berkala, identifikasi bahaya, dan pemantauan pemenuhan syarat keselamatan pada peralatan kerja.</p><h3>Penyusunan program dan prosedur</h3><p>Mulai dari penyusunan program K3, prosedur kerja aman, hingga rencana tanggap darurat — semuanya dirumuskan atau dikaji oleh Ahli K3 Umum agar sesuai kondisi nyata perusahaan.</p><h3>Pembinaan dan pelatihan</h3><p>Ahli K3 Umum membina P2K3 (Panitia Pembina Keselamatan dan Kesehatan Kerja), mengedukasi pekerja, dan memastikan pelatihan keselamatan berjalan berkesinambungan.</p><h2>Keterampilan yang Dibutuhkan</h2><ul><li>Pemahaman regulasi K3 dan SMK3.</li><li>Kemampuan identifikasi bahaya dan penilaian risiko (HIRADC).</li><li>Kemampuan investigasi kecelakaan dan analisis penyebab.</li><li>Komunikasi dan kepemimpinan untuk menggerakkan budaya safety.</li></ul><blockquote><strong>Tips karier:</strong> Sertifikasi Ahli K3 Umum dari KEMNAKER RI adalah syarat wajib jabatan ini. Tambahkan pengalaman lapangan dan pemahaman SMK3 untuk memperkuat profil Anda.</blockquote><h2>Kesimpulan</h2><p>Ahli K3 Umum yang kompeten adalah aset strategis perusahaan: ia menjaga pekerja tetap sehat dan pulang dengan selamat, sekaligus melindungi perusahaan dari kerugian akibat kecelakaan kerja.</p>',
	),
	array(
		'slug'     => 'sertifikasi-kompetensi-kemnaker-ri',
		'title'    => 'Pentingnya Sertifikasi Kompetensi KEMNAKER RI bagi Tenaga Kerja Konstruksi',
		'cat'      => 'sertifikasi',
		'date'     => '2026-11-10 09:00:00',
		'image'    => 'assets/img/aktivitas/aktivitas-4.jpg',
		'excerpt'  => 'Sertifikat kompetensi bukan sekadar kertas formalitas. Bagi pekerja konstruksi, sertifikasi KEMNAKER RI adalah pengakuan resmi atas keahlian dan syarat penempatan kerja.',
		'tags'     => array( 'Sertifikasi', 'KEMNAKER', 'Kompetensi' ),
		'content'  => '<p>Di industri konstruksi, keterampilan saja tidak cukup — keterampilan itu harus diakui dan dibuktikan. Sertifikasi kompetensi dari KEMNAKER RI adalah bukti formal bahwa seorang tenaga kerja telah dinilai kompeten oleh asesor berlisensi sesuai standar yang berlaku.</p><h2>Apa Manfaat Sertifikasi Kompetensi?</h2><h3>Pengakuan resmi keahlian</h3><p>Sertifikat dari KEMNAKER RI berlaku nasional dan diakui perusahaan-perusahaan besar, termasuk dalam persyaratan tender proyek pemerintah dan BUMN.</p><h3>Syarat penempatan kerja</h3><p>Banyak posisi K3 dan teknis di proyek mensyaratkan sertifikasi yang masih berlaku — misalnya TKBT untuk pekerjaan ketinggian atau Ahli K3 Umum untuk jabatan pengawas K3. Tanpa sertifikat, pekerja berpotensi tidak dapat ditempatkan.</p><h3>Perlindungan bagi pekerja dan perusahaan</h3><p>Proses sertifikasi memastikan pekerja benar-benar memahami bahaya di pekerjaannya dan cara mengendalikannya, sehingga angka kecelakaan menurun dan perusahaan terlindungi secara hukum.</p><h2>Bagaimana Prosesnya?</h2><p>Umumnya peserta mengikuti pembinaan (pelatihan) yang mencakup teori dan praktik, kemudian mengikuti uji kompetensi atau ujian evaluasi oleh asesor. Peserta yang dinyatakan kompeten menerima Sertifikat Kompetensi KEMNAKER RI dengan masa berlaku tertentu dan dapat diperpanjang.</p><blockquote><strong>Tips praktis:</strong> Periksa masa berlaku sertifikat Anda jauh sebelum kedaluwarsa dan siapkan perpanjangan lebih awal agar tidak mengganggu penempatan kerja di proyek.</blockquote><h2>Kesimpulan</h2><p>Sertifikasi kompetensi adalah investasi karier sekaligus pengendalian risiko bagi perusahaan. Pastikan pekerja Anda tersertifikasi sesuai jenis pekerjaannya — dan pastikan sertifikatnya asli serta masih berlaku.</p>',
	),
	array(
		'slug'     => 'kesalahan-umum-penerapan-k3-proyek',
		'title'    => '5 Kesalahan Umum Penerapan K3 di Proyek Konstruksi dan Cara Menghindarinya',
		'cat'      => 'konstruksi',
		'date'     => '2026-11-03 09:00:00',
		'image'    => 'assets/img/hero.jpg',
		'excerpt'  => 'Banyak proyek menganggap K3 sebagai formalitas. Lima kesalahan klasik berikut paling sering ditemukan di lapangan — beserta cara konkret menghindarinya.',
		'tags'     => array( 'Konstruksi', 'K3', 'Proyek' ),
		'content'  => '<p>Hampir setiap kecelakaan kerja dapat ditelusuri kembali ke akar masalah pengelolaan, bukan semata kelalaian individu. Di proyek konstruksi, pola kesalahannya berulang dari proyek ke proyek. Mengenali pola ini adalah langkah pertama menghindarinya.</p><h2>1. K3 Hanya Urusan di Atas Kertas</h2><p>Dokumen K3 disusun untuk memenuhi syarat tender, lalu disimpan rapi dan tidak pernah dijalankan. Solusinya: turunkan dokumen menjadi rencana kerja nyata — jadwal inspeksi, pembagian tugas, dan indikator kinerja yang dipantau manajemen proyek.</p><h2>2. Pekerja Baru Tanpa Induksi</h2><p>Pekerja yang baru masuk langsung turun ke lapangan tanpa safety induction. Padahal hari-hari pertama adalah periode paling rawan kecelakaan. Wajibkan induksi singkat dan pendampingan (buddy) untuk pekerja baru.</p><h2>3. APD Tersedia, tetapi Tidak Dipakai</h2><p>APD dibagikan sekali lalu rusak atau tidak nyaman sehingga ditinggalkan. Atasi dengan inspeksi harian oleh pengawas, penggantian APD rusak tanpa birokrasi berbelit, dan keteladanan dari atasan.</p><h2>4. Tidak Ada Izin Kerja untuk Pekerjaan Berisiko</h2><p>Pekerjaan panas, ketinggian, dan listrik dikerjakan tanpa permit to work. Sistem izin kerja sederhana — formulir satu halaman yang ditandatangani pengawas — terbukti menekan kecelakaan secara drastis.</p><h2>5. Kecelakaan Kecil Dibiarkan</h2><p>Near-miss dan kecelakaan ringan yang tidak dilaporkan akan berulang menjadi kecelakaan berat. Bangun sistem pelaporan tanpa menyalahkan pelapor, dan tindak lanjuti setiap laporan dengan perbaikan nyata.</p><blockquote><strong>Tips praktis:</strong> Mulai dari toolbox meeting 10 menit setiap pagi. Konsistensi kecil setiap hari mengalahkan inspeksi besar sebulan sekali.</blockquote><h2>Kesimpulan</h2><p>Keselamatan di proyek adalah soal kebiasaan dan sistem, bukan keberuntungan. Perbaiki lima hal di atas secara bertahap dan terukur, dan kinerja K3 proyek akan membaik nyata dalam hitungan bulan.</p>',
	),
	array(
		'slug'     => 'toolbox-meeting-budaya-keselamatan',
		'title'    => 'Toolbox Meeting: Kunci Budaya Keselamatan yang Efektif di Lapangan',
		'cat'      => 'k3-safety',
		'date'     => '2026-10-27 09:00:00',
		'image'    => 'assets/img/aktivitas/aktivitas-5.jpg',
		'excerpt'  => 'Sepuluh menit di pagi hari dapat mencegah kecelakaan seharian penuh. Pelajari cara menjalankan toolbox meeting yang singkat, relevan, dan benar-benar didengar pekerja.',
		'tags'     => array( 'Toolbox Meeting', 'Budaya Safety', 'K3' ),
		'content'  => '<p>Toolbox meeting adalah pertemuan keselamatan singkat di awal shift, biasanya 5–15 menit, yang dipimpin pengawas lapangan bersama tim kerjanya. Meski sederhana, meeting inilah yang paling efektif menanamkan kewaspadaan harian — asalkan dijalankan dengan benar.</p><h2>Kenapa Toolbox Meeting Penting?</h2><p>Kecelakaan jarang terjadi tanpa peringatan. Risiko hari itu — pekerjaan baru, cuaca berubah, area kerja berdekatan dengan aktivitas lain — diketahui paling baik oleh tim yang akan mengerjakannya. Toolbox meeting memastikan risiko tersebut diidentifikasi dan didiskusikan sebelum pekerjaan dimulai, bukan setelah kejadian.</p><h2>Cara Menjalankan Toolbox Meeting yang Efektif</h2><h3>1. Singkat dan terjadwal</h3><p>Lakukan pada awal shift, di lokasi kerja, maksimal 15 menit. Konsistensi waktu lebih penting daripada durasi panjang.</p><h3>2. Satu topik spesifik per hari</h3><p>Ganti topik setiap hari dan kaitkan dengan pekerjaan hari itu: bahaya tersembunyi, penggunaan APD tertentu, atau pelajaran dari near-miss kemarin.</p><h3>3. Dua arah, bukan ceramah</h3><p>Ajak pekerja menyampaikan pengamatan dan kendala mereka. Tanya jawab membuat meeting hidup dan informasi mengalir dari lapangan ke pengawas.</p><h3>4. Catat dan tindak lanjuti</h3><p>Isi lembar kehadiran dan catatan singkat, lalu pastikan temuan (misalnya APD rusak) benar-benar ditindaklanjuti sebelum pekerjaan berlanjut.</p><blockquote><strong>Tips praktis:</strong> Variasikan pembicara — bergiliran antara pengawas, Ahli K3, dan bahkan pekerja senior. Pesan keselamatan lebih membekas bila datang dari sesama pekerja.</blockquote><h2>Kesimpulan</h2><p>Toolbox meeting adalah investasi 10 menit dengan pengembalian keselamatan seharian penuh. Dijalankan konsisten dan dua arah, ia menjadi fondasi budaya keselamatan yang sesungguhnya di lapangan.</p>',
	),
	array(
		'slug'     => 'pengembangan-sdm-melalui-pelatihan-k3',
		'title'    => 'Pengembangan SDM melalui Pelatihan K3: Investasi, Bukan Biaya',
		'cat'      => 'pengembangan-sdm',
		'date'     => '2026-10-20 09:00:00',
		'image'    => 'assets/img/artikel/artikel-sdm.jpg',
		'excerpt'  => 'Pelatihan K3 sering dipandang sebagai beban biaya. Padahal data menunjukkan sebaliknya: perusahaan yang melatih SDM-nya memiliki kecelakaan lebih rendah dan produktivitas lebih tinggi.',
		'tags'     => array( 'Pengembangan SDM', 'Pelatihan', 'K3' ),
		'content'  => '<p>Setiap tahun perusahaan mengeluarkan anggaran besar untuk pelatihan — dan sebagian manajemen masih memandangnya sebagai biaya. Dalam konteks K3, cara pandang seperti itu keliru: pelatihan keselamatan adalah salah satu investasi dengan pengembalian paling nyata.</p><h2>Angka di Balik Pelatihan K3</h2><p>Satu kecelakaan kerja berat dapat menghabiskan biaya langsung (pengobatan, kompensasi, kerusakan) dan tidak langsung (berhentinya pekerjaan, rekrutmen dan pelatihan pekerja pengganti, denda, rusaknya reputasi) yang berlipat-lipat lebih besar daripada anggaran pelatihan setahun penuh. Mencegah jauh lebih murah daripada menanggung akibat.</p><h2>Lebih dari Sekadar Kepatuhan</h2><h3>Produktivitas naik, kecelakaan turun</h3><p>Pekerja yang terlatih bekerja lebih percaya diri, lebih efisien, dan lebih jarang membuat kesalahan. Mereka juga memahami cara melindungi diri dan rekan kerjanya.</p><h3>Retensi dan moral pekerja membaik</h3><p>Perusahaan yang berinvestasi pada pengembangan karyawannya dipandang lebih peduli. Loyalitas meningkat, dan tenaga kerja terampil tidak mudah berpindah ke kompetitor.</p><h3>Syarat tender dan sertifikasi</h3><p>Banyak klien besar mensyaratkan bukti pelatihan dan sertifikasi kompetensi dalam evaluasi vendor. Program pelatihan yang terencana membuka akses ke proyek-proyek bernilai lebih besar.</p><blockquote><strong>Tips menyusun program:</strong> Petakan kebutuhan pelatihan berdasarkan jabatan dan risiko pekerjaan (training needs analysis), jadwalkan tahunan, dan ukur efektivitasnya — bukan sekadar mengumpulkan sertifikat kehadiran.</blockquote><h2>Kesimpulan</h2><p>Pelatihan K3 yang direncanakan dengan baik adalah investasi sumber daya manusia: menurunkan risiko, meningkatkan kompetensi, dan memperkuat daya saing perusahaan dalam jangka panjang.</p>',
	),
	array(
		'slug'     => 'audit-smk3-tahapan-dan-manfaat',
		'title'    => 'Audit SMK3: Tahapan, Manfaat, dan Persiapan Perusahaan',
		'cat'      => 'smk3',
		'date'     => '2026-10-13 09:00:00',
		'image'    => 'assets/img/aktivitas/aktivitas-1.jpg',
		'excerpt'  => 'Audit SMK3 adalah momen pembuktian sekaligus perbaikan. Ketahui tahapan auditnya dan bagaimana perusahaan dapat mempersiapkan diri agar hasilnya maksimal.',
		'tags'     => array( 'Audit SMK3', 'SMK3', 'K3' ),
		'content'  => '<p>Audit SMK3 menilai seberapa baik perusahaan menerapkan Sistem Manajemen Keselamatan dan Kesehatan Kerja sesuai PP Nomor 50 Tahun 2012. Bagi sebagian perusahaan audit terasa seperti ujian mendebarkan — padahal jika dipersiapkan, audit justru menjadi momentum perbaikan yang berharga.</p><h2>Apa yang Dinilai dalam Audit SMK3?</h2><p>Auditor memeriksa tiga hal utama: dokumen sistem (kebijakan, prosedur, program), bukti penerapan di lapangan (inspeksi, pelatihan, penggunaan APD), dan wawancara dengan manajemen serta pekerja. Penilaian dilakukan terhadap 12 elemen SMK3 dengan tingkat pencapaian yang menentukan predikat penerapan.</p><h2>Tahapan Umum Audit</h2><h3>1. Persiapan dan pengumpulan bukti</h3><p>Perusahaan menyiapkan dokumen sistem dan bukti penerapan periode berjalan, menunjuk pendamping internal, dan menyosialisasikan jadwal audit ke seluruh unit.</p><h3>2. Audit lapangan</h3><p>Tim auditor melakukan observasi area kerja, memeriksa peralatan dan APD, serta mewawancarai pekerja dan pengawas untuk memverifikasi bahwa prosedur benar-benar dijalankan.</p><h3>3. Pelaporan dan tindak lanjut</h3><p>Temuan audit dituangkan dalam laporan beserta rekomendasi. Perusahaan menyusun rencana tindak lanjut (corrective action) dengan penanggung jawab dan target waktu yang jelas.</p><blockquote><strong>Tips persiapan:</strong> Lakukan audit internal (pre-audit) 1–2 bulan sebelumnya. Temuan yang diperbaiki lebih dulu akan terasa jauh lebih ringan daripada temuan oleh auditor eksternal.</blockquote><h2>Manfaat yang Didapat Perusahaan</h2><p>Selain predikat penerapan SMK3 yang menjadi syarat tender dan pengakuan kinerja K3, audit memberikan peta perbaikan yang konkret: di elemen mana perusahaan kuat dan di mana celah risikonya. Manfaat jangka panjangnya: kecelakaan menurun, biaya operasional K3 lebih efisien, dan kepercayaan klien meningkat.</p><h2>Kesimpulan</h2><p>Audit SMK3 bukan akhir dari proses, melainkan awal siklus perbaikan berikutnya. Perusahaan yang memandangnya sebagai investasi — bukan beban — akan menuai manfaatnya dalam keselamatan pekerja dan keberlanjutan bisnis.</p>',
	),
);

foreach ( $articles as $article ) {
	$existing = get_page_by_path( $article['slug'], OBJECT, 'post' );

	if ( $existing ) {
		$post_id = $existing->ID;
	} else {
		$post_id = wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_title'    => $article['title'],
				'post_name'     => $article['slug'],
				'post_excerpt'  => $article['excerpt'],
				'post_content'  => $article['content'],
				'post_date'     => $article['date'],
				'post_date_gmt' => $article['date'],
			)
		);
	}

	if ( $post_id && ! is_wp_error( $post_id ) ) {
		if ( ! empty( $cat_ids[ $article['cat'] ] ) ) {
			wp_set_post_categories( $post_id, array( $cat_ids[ $article['cat'] ] ) );
		}
		wp_set_post_tags( $post_id, $article['tags'] );
		fc_seed_attach_image( $post_id, $article['image'], $article['title'] );
	}
}

$artikel_page = get_page_by_path( 'artikel' );
if ( $artikel_page ) {
	update_post_meta( $artikel_page->ID, '_wp_page_template', 'page-artikel.php' );
}

WP_CLI::success( 'Artikel seeded.' );
