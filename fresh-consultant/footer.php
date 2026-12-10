<?php
/**
 * Footer.
 *
 * @package fresh-consultant
 */
?>
</main>

<footer class="site-footer">
	<div class="container footer-grid">
		<div class="footer-brand">
			<img class="footer-logo" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-footer.png' ) ); ?>" alt="FRESH Consultant" width="150" height="75">
			<p class="footer-company">PT FRESH GALANG MANDIRI</p>
			<p class="footer-address">No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162</p>
			<div class="footer-rule"></div>
			<div class="footer-badges">
				<div class="footer-badge">
					<span>Terdaftar di</span>
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/badge-alp3.png' ) ); ?>" alt="ALP3 Indonesia" height="34">
				</div>
				<div class="footer-badge">
					<span>Tersertifikasi</span>
					<div class="badge-k3">
						<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/badge-k3.png' ) ); ?>" alt="ISO 9001:2015" height="36">
						<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/badge-k3.png' ) ); ?>" alt="ISO 45001:2018" height="36">
					</div>
				</div>
			</div>
		</div>

		<div class="footer-col">
			<h4>Navigasi</h4>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a></li>
				<li><a href="<?php echo esc_url( home_url( '/tentang-kami/' ) ); ?>">Tentang Kami</a></li>
				<li><a href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>">Kontak</a></li>
				<li><a href="<?php echo esc_url( home_url( '/artikel/' ) ); ?>">Artikel</a></li>
				<li><a href="<?php echo esc_url( home_url( '/aktivitas/' ) ); ?>">Aktivitas</a></li>
			</ul>
		</div>

		<div class="footer-col footer-help">
			<h4>Butuh bantuan?</h4>
			<a class="footer-contact" href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>">
				<span class="footer-contact__icon"><?php echo fc_icon( 'phone' ); ?></span>
				<span class="footer-contact__text"><strong>Kontak</strong><small>(0274) 422-1986</small></span>
			</a>
			<a class="footer-contact" href="mailto:fresh_consultant@yahoo.com">
				<span class="footer-contact__icon"><?php echo fc_icon( 'mail' ); ?></span>
				<span class="footer-contact__text"><strong>Email</strong><small>fresh_consultant@yahoo.com</small></span>
			</a>
		</div>
	</div>

	<div class="container footer-bottom">
		<p>Copyright <?php echo esc_html( gmdate( 'Y' ) ); ?>. PT FRESH GALANG MANDIRI</p>
		<ul class="socials">
			<li><a href="#" aria-label="LinkedIn"><?php echo fc_icon( 'linkedin' ); ?></a></li>
			<li><a href="#" aria-label="Instagram"><?php echo fc_icon( 'instagram' ); ?></a></li>
			<li><a href="#" aria-label="Facebook"><?php echo fc_icon( 'facebook' ); ?></a></li>
			<li><a href="#" aria-label="YouTube"><?php echo fc_icon( 'youtube' ); ?></a></li>
			<li><a href="#" aria-label="TikTok"><?php echo fc_icon( 'tiktok' ); ?></a></li>
		</ul>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
