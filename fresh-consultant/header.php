<?php
/**
 * Header.
 *
 * @package fresh-consultant
 */

$fc_home = home_url( '/' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" id="siteHeader">
	<div class="container header-inner">
		<a class="brand" href="<?php echo esc_url( $fc_home ); ?>" aria-label="FRESH Consultant">
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-header.png' ) ); ?>" alt="FRESH Consultant" width="150" height="67">
		</a>

		<nav class="main-nav" id="mainNav" aria-label="Menu utama">
			<ul>
				<li><a href="<?php echo esc_url( $fc_home ); ?>" class="<?php echo is_front_page() ? 'is-active' : ''; ?>">Beranda</a></li>
				<li><a href="<?php echo esc_url( home_url( '/tentang-kami/' ) ); ?>" class="<?php echo is_page( 'tentang-kami' ) ? 'is-active' : ''; ?>">Tentang Kami</a></li>
				<li class="has-sub">
					<a href="<?php echo esc_url( home_url( '/pelatihan/' ) ); ?>" class="<?php echo ( is_page( 'pelatihan' ) || is_singular( 'pelatihan' ) ) ? 'is-active' : ''; ?>">
						Pelatihan <?php echo fc_icon( 'chevron-down', 'ico-xs' ); ?>
					</a>
					<ul class="sub-menu">
						<li><a href="<?php echo esc_url( home_url( '/pelatihan/' ) ); ?>">Semua Pelatihan</a></li>
						<li><a href="<?php echo esc_url( home_url( '/pelatihan/#sertifikasi' ) ); ?>">Sertifikasi</a></li>
						<li><a href="<?php echo esc_url( home_url( '/pelatihan/#non-sertifikasi' ) ); ?>">Non Sertifikasi</a></li>
						<li><a href="<?php echo esc_url( home_url( '/pendaftaran/' ) ); ?>">Pendaftaran</a></li>
					</ul>
				</li>
				<li><a href="<?php echo esc_url( home_url( '/artikel/' ) ); ?>" class="<?php echo is_page( 'artikel' ) ? 'is-active' : ''; ?>">Artikel</a></li>
				<li><a href="<?php echo esc_url( home_url( '/aktivitas/' ) ); ?>" class="<?php echo is_page( 'aktivitas' ) ? 'is-active' : ''; ?>">Aktivitas</a></li>
				<li><a href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>" class="<?php echo is_page( 'kontak' ) ? 'is-active' : ''; ?>">Kontak</a></li>
			</ul>
		</nav>

		<div class="header-actions">
			<button class="icon-btn" type="button" id="searchToggle" aria-label="Cari pelatihan" aria-expanded="false">
				<?php echo fc_icon( 'search' ); ?>
			</button>
			<a class="btn btn-primary btn-pill header-cta" href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>">Hubungi Kami</a>
			<button class="nav-toggle" type="button" id="navToggle" aria-label="Buka menu" aria-expanded="false">
				<span></span><span></span><span></span>
			</button>
		</div>
	</div>

	<div class="search-drawer" id="searchDrawer" hidden>
		<div class="container">
			<form role="search" method="get" action="<?php echo esc_url( home_url( '/pelatihan/' ) ); ?>" class="search-drawer__form">
				<?php echo fc_icon( 'search' ); ?>
				<input type="search" name="s" placeholder="Cari pelatihan atau kompetensi..." value="<?php echo esc_attr( get_search_query() ); ?>" aria-label="Cari pelatihan">
				<button class="btn btn-primary btn-pill" type="submit">Cari</button>
			</form>
		</div>
	</div>
</header>

<main id="content">
