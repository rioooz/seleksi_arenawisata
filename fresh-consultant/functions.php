<?php
/**
 * Fresh Consultant theme bootstrap.
 *
 * @package fresh-consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FC_VERSION', '1.0.0' );

require_once get_template_directory() . '/inc/icons.php';

/* -------------------------------------------------------------------------
 * Theme setup
 * ---------------------------------------------------------------------- */
function fc_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => 'Menu Utama',
			'footer'  => 'Menu Footer',
		)
	);

	add_image_size( 'fc-card', 240, 240, true );
}
add_action( 'after_setup_theme', 'fc_setup' );

/* -------------------------------------------------------------------------
 * Assets
 * ---------------------------------------------------------------------- */
function fc_assets() {
	wp_enqueue_style(
		'fc-fonts',
		'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'fc-main', get_theme_file_uri( 'assets/css/main.css' ), array(), FC_VERSION );
	wp_enqueue_script( 'fc-main', get_theme_file_uri( 'assets/js/main.js' ), array(), FC_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'fc_assets' );

/* -------------------------------------------------------------------------
 * Content types
 * ---------------------------------------------------------------------- */
function fc_register_types() {
	register_post_type(
		'pelatihan',
		array(
			'labels'          => array(
				'name'          => 'Pelatihan',
				'singular_name' => 'Pelatihan',
				'add_new_item'  => 'Tambah Pelatihan',
				'edit_item'     => 'Edit Pelatihan',
				'menu_name'     => 'Pelatihan',
			),
			'public'          => true,
			'has_archive'     => false,
			'menu_icon'       => 'dashicons-welcome-learn-more',
			'rewrite'         => array( 'slug' => 'pelatihan-detail' ),
			'supports'        => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest'    => true,
			'capability_type' => 'post',
		)
	);

	register_post_type(
		'aktivitas',
		array(
			'labels'          => array(
				'name'          => 'Aktivitas',
				'singular_name' => 'Aktivitas',
				'add_new_item'  => 'Tambah Aktivitas',
				'edit_item'     => 'Edit Aktivitas',
				'menu_name'     => 'Aktivitas',
			),
			'public'          => true,
			'has_archive'     => false,
			'menu_icon'       => 'dashicons-calendar-alt',
			'rewrite'         => array( 'slug' => 'aktivitas-detail' ),
			'supports'        => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest'    => true,
			'capability_type' => 'post',
		)
	);

	register_post_type(
		'pendaftaran',
		array(
			'labels'       => array(
				'name'          => 'Pendaftaran',
				'singular_name' => 'Pendaftaran',
				'menu_name'     => 'Pendaftaran',
			),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-clipboard',
			'supports'     => array( 'title', 'editor' ),
			'map_meta_cap' => true,
		)
	);

	register_taxonomy(
		'kategori_pelatihan',
		'pelatihan',
		array(
			'labels'            => array( 'name' => 'Kategori Pelatihan' ),
			'hierarchical'      => true,
			'public'            => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'kategori-pelatihan' ),
		)
	);
}
add_action( 'init', 'fc_register_types' );

/* -------------------------------------------------------------------------
 * Meta boxes
 * ---------------------------------------------------------------------- */
function fc_add_meta_boxes() {
	add_meta_box( 'fc_pelatihan_meta', 'Detail Pelatihan', 'fc_pelatihan_meta_box', 'pelatihan', 'normal', 'high' );
	add_meta_box( 'fc_aktivitas_meta', 'Detail Aktivitas', 'fc_aktivitas_meta_box', 'aktivitas', 'normal', 'high' );
}

function fc_aktivitas_meta_box( $post ) {
	wp_nonce_field( 'fc_save_aktivitas', 'fc_aktivitas_nonce' );

	$kategori_options = array(
		'pelatihan'   => 'Pelatihan',
		'sertifikasi' => 'Sertifikasi',
		'sosialisasi' => 'Sosialisasi',
		'in-house'    => 'In-house Training',
	);
	$foto_options     = array(
		''  => 'Gambar unggulan / otomatis',
		'1' => 'Foto kegiatan 1',
		'2' => 'Foto kegiatan 2',
		'3' => 'Foto kegiatan 3',
		'4' => 'Foto kegiatan 4',
		'5' => 'Foto kegiatan 5',
		'6' => 'Foto kegiatan 6',
	);

	$fields = array(
		'_fc_akt_tanggal'  => array( 'label' => 'Tanggal kegiatan (mis. 2 - 4 September 2026)', 'options' => null ),
		'_fc_akt_lokasi'   => array( 'label' => 'Lokasi (mis. Yogyakarta)', 'options' => null ),
		'_fc_akt_kategori' => array( 'label' => 'Kategori kegiatan', 'options' => $kategori_options ),
		'_fc_akt_foto'     => array( 'label' => 'Foto tema bawaan', 'options' => $foto_options ),
	);

	echo '<table class="form-table">';
	foreach ( $fields as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		echo '<tr><th><label for="' . esc_attr( $key ) . '">' . esc_html( $field['label'] ) . '</label></th><td>';
		if ( $field['options'] ) {
			echo '<select id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">';
			foreach ( $field['options'] as $opt_value => $opt_label ) {
				printf(
					'<option value="%s"%s>%s</option>',
					esc_attr( $opt_value ),
					selected( $value, $opt_value, false ),
					esc_html( $opt_label )
				);
			}
			echo '</select>';
		} else {
			printf(
				'<input type="text" class="regular-text" id="%1$s" name="%1$s" value="%2$s">',
				esc_attr( $key ),
				esc_attr( $value )
			);
		}
		echo '</td></tr>';
	}
	echo '</table>';
}

function fc_save_aktivitas_meta( $post_id ) {
	if ( ! isset( $_POST['fc_aktivitas_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fc_aktivitas_nonce'] ) ), 'fc_save_aktivitas' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( array( '_fc_akt_tanggal', '_fc_akt_lokasi', '_fc_akt_kategori', '_fc_akt_foto' ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_aktivitas', 'fc_save_aktivitas_meta' );
add_action( 'add_meta_boxes', 'fc_add_meta_boxes' );

function fc_pelatihan_meta_box( $post ) {
	wp_nonce_field( 'fc_save_pelatihan', 'fc_pelatihan_nonce' );

	$fields = array(
		'_fc_grup'     => array( 'label' => 'Grup tampilan', 'type' => 'select', 'options' => array( 'sertifikasi' => 'Sertifikasi', 'non-sertifikasi' => 'Non Sertifikasi' ) ),
		'_fc_badge'    => array( 'label' => 'Badge (mis. Online)', 'type' => 'text' ),
		'_fc_kategori' => array( 'label' => 'Kategori (mis. K3 & Safety)', 'type' => 'text' ),
		'_fc_kota'     => array( 'label' => 'Kota (mis. Yogyakarta)', 'type' => 'text' ),
		'_fc_tanggal'  => array( 'label' => 'Tanggal (mis. 12 September 2026)', 'type' => 'text' ),
	);

	echo '<table class="form-table">';
	foreach ( $fields as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		echo '<tr><th><label for="' . esc_attr( $key ) . '">' . esc_html( $field['label'] ) . '</label></th><td>';
		if ( 'select' === $field['type'] ) {
			echo '<select id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">';
			foreach ( $field['options'] as $opt_value => $opt_label ) {
				printf(
					'<option value="%s"%s>%s</option>',
					esc_attr( $opt_value ),
					selected( $value, $opt_value, false ),
					esc_html( $opt_label )
				);
			}
			echo '</select>';
		} else {
			printf(
				'<input type="text" class="regular-text" id="%1$s" name="%1$s" value="%2$s">',
				esc_attr( $key ),
				esc_attr( $value )
			);
		}
		echo '</td></tr>';
	}
	echo '</table>';
}

function fc_save_pelatihan_meta( $post_id ) {
	if ( ! isset( $_POST['fc_pelatihan_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fc_pelatihan_nonce'] ) ), 'fc_save_pelatihan' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$keys = array( '_fc_grup', '_fc_badge', '_fc_kategori', '_fc_kota', '_fc_tanggal' );
	foreach ( $keys as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_pelatihan', 'fc_save_pelatihan_meta' );

/* -------------------------------------------------------------------------
 * Helpers
 * ---------------------------------------------------------------------- */
function fc_meta( $key, $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	return get_post_meta( $post_id, $key, true );
}

/**
 * Activity categories (slug => label).
 */
function fc_activity_categories() {
	return array(
		'pelatihan'   => 'Pelatihan',
		'sertifikasi' => 'Sertifikasi',
		'sosialisasi' => 'Sosialisasi',
		'in-house'    => 'In-house Training',
	);
}

/**
 * Activity image: featured image wins, then the chosen theme photo,
 * then a rotating theme photo.
 *
 * @param int $post_id Post ID.
 * @param int $index   Fallback rotation index.
 */
function fc_activity_image( $post_id = null, $index = 1 ) {
	$post_id = $post_id ? $post_id : get_the_ID();

	$thumb = get_the_post_thumbnail_url( $post_id, 'large' );
	if ( $thumb ) {
		return $thumb;
	}

	$foto = get_post_meta( $post_id, '_fc_akt_foto', true );
	if ( ! $foto ) {
		$foto = ( ( (int) $index - 1 ) % 6 ) + 1;
	}

	return get_theme_file_uri( 'assets/img/aktivitas/aktivitas-' . $foto . '.jpg' );
}

/**
 * Query pelatihan for the listing.
 *
 * @param string $grup  sertifikasi|non-sertifikasi.
 * @param int    $paged Page number.
 * @param string $s     Search term.
 */
function fc_pelatihan_query( $grup = 'sertifikasi', $paged = 1, $s = '' ) {
	$args = array(
		'post_type'      => 'pelatihan',
		'posts_per_page' => 12,
		'paged'          => max( 1, (int) $paged ),
		'orderby'        => 'date',
		'order'          => 'ASC',
		'meta_key'       => '_fc_grup',
		'meta_value'     => $grup,
	);

	if ( $s ) {
		$args['s'] = $s;
	}

	return new WP_Query( $args );
}

function fc_pagination( $query, $base ) {
	$links = paginate_links(
		array(
			'base'      => trailingslashit( $base ) . '?hal=%#%',
			'format'    => '',
			'total'     => $query->max_num_pages,
			'current'   => max( 1, get_query_var( 'paged' ) ),
			'type'      => 'array',
			'prev_text' => fc_icon( 'arrow-left' ),
			'next_text' => fc_icon( 'arrow-right' ),
		)
	);

	if ( empty( $links ) ) {
		return;
	}

	echo '<nav class="pagination" aria-label="Navigasi halaman">';
	foreach ( $links as $link ) {
		echo $link; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</nav>';
}

/**
 * Render a listing card.
 */
function fc_training_card( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$thumb   = get_the_post_thumbnail_url( $post_id, 'medium' );
	if ( ! $thumb ) {
		$thumb = get_theme_file_uri( 'assets/img/thumb.jpg' );
	}
	$badge    = fc_meta( '_fc_badge', $post_id );
	$kategori = fc_meta( '_fc_kategori', $post_id );
	$kota     = fc_meta( '_fc_kota', $post_id );
	$tanggal  = fc_meta( '_fc_tanggal', $post_id );
	?>
	<article class="training-card">
		<?php if ( $badge ) : ?>
			<span class="badge-online"><?php echo esc_html( $badge ); ?></span>
		<?php endif; ?>
		<a class="training-card__link" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>">
			<img class="training-card__thumb" src="<?php echo esc_url( $thumb ); ?>" alt="" loading="lazy">
			<div class="training-card__body">
				<h3><?php echo esc_html( get_the_title( $post_id ) ); ?></h3>
				<p class="training-card__meta">
					<?php if ( $kategori ) : ?><span><?php echo esc_html( $kategori ); ?></span><?php endif; ?>
					<?php if ( $kategori && $kota ) : ?><span class="dot"></span><?php endif; ?>
					<?php if ( $kota ) : ?><span><?php echo esc_html( $kota ); ?></span><?php endif; ?>
				</p>
				<?php if ( $tanggal ) : ?>
					<p class="training-card__date"><?php echo fc_icon( 'calendar' ); ?><span><?php echo esc_html( $tanggal ); ?></span></p>
				<?php endif; ?>
			</div>
		</a>
	</article>
	<?php
}

/* -------------------------------------------------------------------------
 * Article helpers
 * ---------------------------------------------------------------------- */

/**
 * Estimated reading time in minutes.
 *
 * @param int $post_id Post ID.
 */
function fc_reading_time( $post_id = null ) {
	$post_id  = $post_id ? $post_id : get_the_ID();
	$content  = get_post_field( 'post_content', $post_id );
	$words    = str_word_count( wp_strip_all_tags( $content ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * Author display name, mapped to the corporate author.
 *
 * @param int $post_id Post ID.
 */
function fc_author_name( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$name    = get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $post_id ) );

	if ( ! $name || 'admin' === strtolower( $name ) ) {
		return 'Tim FRESH Consultant';
	}

	return $name;
}

/**
 * Article image: featured image wins, then rotating theme photo.
 *
 * @param int $post_id Post ID.
 * @param int $index   Fallback rotation index.
 */
function fc_article_image( $post_id = null, $index = 1 ) {
	$post_id = $post_id ? $post_id : get_the_ID();

	$thumb = get_the_post_thumbnail_url( $post_id, 'large' );
	if ( $thumb ) {
		return $thumb;
	}

	$photos = array(
		'assets/img/aktivitas/aktivitas-2.jpg',
		'assets/img/aktivitas/aktivitas-3.jpg',
		'assets/img/artikel/artikel-ketinggian.jpg',
		'assets/img/aktivitas/aktivitas-6.jpg',
		'assets/img/aktivitas/aktivitas-4.jpg',
		'assets/img/hero.jpg',
		'assets/img/aktivitas/aktivitas-5.jpg',
		'assets/img/artikel/artikel-sdm.jpg',
		'assets/img/artikel/artikel-audit.jpg',
	);

	$file = $photos[ ( (int) $index - 1 ) % count( $photos ) ];
	return get_theme_file_uri( $file );
}

/**
 * Meta description + Open Graph tags for singular posts/pages.
 */
function fc_meta_tags() {
	if ( ! is_singular() ) {
		return;
	}

	$post_id     = get_the_ID();
	$excerpt     = get_the_excerpt( $post_id );
	$description = wp_trim_words( wp_strip_all_tags( $excerpt ), 26, '' );
	$image       = get_the_post_thumbnail_url( $post_id, 'large' );
	$title       = wp_strip_all_tags( get_the_title( $post_id ) );

	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	}

	echo '<meta property="og:type" content="article">' . "\n";
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	if ( $description ) {
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
	}
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( get_permalink( $post_id ) ) );
	if ( $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
	}
}
add_action( 'wp_head', 'fc_meta_tags', 5 );

/* -------------------------------------------------------------------------
 * Registration handler
 * ---------------------------------------------------------------------- */
function fc_handle_registration() {
	if ( ! isset( $_POST['fc_reg_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fc_reg_nonce'] ) ), 'fc_register' ) ) {
		wp_safe_redirect( add_query_arg( 'status', 'error', wp_get_referer() ? wp_get_referer() : home_url( '/pendaftaran/' ) ) );
		exit;
	}

	$data = array(
		'judul'      => sanitize_text_field( wp_unslash( $_POST['judul_pelatihan'] ?? '' ) ),
		'peserta'    => sanitize_text_field( wp_unslash( $_POST['jumlah_peserta'] ?? '' ) ),
		'perusahaan' => sanitize_text_field( wp_unslash( $_POST['nama_perusahaan'] ?? '' ) ),
		'nama'       => sanitize_text_field( wp_unslash( $_POST['nama_lengkap'] ?? '' ) ),
		'email'      => sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ),
		'hp'         => sanitize_text_field( wp_unslash( $_POST['no_hp'] ?? '' ) ),
		'catatan'    => sanitize_textarea_field( wp_unslash( $_POST['pesan'] ?? '' ) ),
	);

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'pendaftaran',
			'post_status' => 'publish',
			'post_title'  => sprintf( '%s — %s', $data['judul'] ? $data['judul'] : 'Pendaftaran baru', $data['perusahaan'] ),
			'post_content' => wp_json_encode( $data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE ),
		)
	);

	if ( $post_id ) {
		foreach ( $data as $key => $value ) {
			update_post_meta( $post_id, '_fc_reg_' . $key, $value );
		}
	}

	$redirect = add_query_arg( 'status', $post_id ? 'sukses' : 'error', home_url( '/pendaftaran/' ) );
	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'admin_post_fc_register', 'fc_handle_registration' );
add_action( 'admin_post_nopriv_fc_register', 'fc_handle_registration' );

/* -------------------------------------------------------------------------
 * Misc
 * ---------------------------------------------------------------------- */
function fc_body_classes( $classes ) {
	if ( is_singular( 'pelatihan' ) ) {
		$classes[] = 'is-pelatihan-detail';
	}
	return $classes;
}
add_filter( 'body_class', 'fc_body_classes' );

function fc_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'fc_excerpt_more' );

/**
 * Tabs used on the detail page.
 */
function fc_detail_tabs() {
	return array(
		'overview'         => 'Overview',
		'kurikulum'        => 'Kurikulum',
		'persyaratan'      => 'Persyaratan',
		'fasilitas'        => 'Fasilitas',
		'training-method'  => 'Training Method',
		'jadwal'           => 'Jadwal',
	);
}
