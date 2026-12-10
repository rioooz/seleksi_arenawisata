<?php
/**
 * Template Name: Pendaftaran Pelatihan
 *
 * @package fresh-consultant
 */

get_header();

$prefill = '';
if ( isset( $_GET['pelatihan'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
	$slug = sanitize_title( wp_unslash( $_GET['pelatihan'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$item = get_page_by_path( $slug, OBJECT, 'pelatihan' );
	if ( $item ) {
		$prefill = $item->post_title;
	}
}

$status = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification

$steps = array(
	1 => 'Kebutuhan Pelatihan',
	2 => 'Data Peserta',
	3 => 'Konfirmasi',
);
?>
<section class="reg-page">
	<div class="container">
		<?php if ( 'sukses' === $status ) : ?>
			<div class="reg-success">
				<span class="reg-success__icon"><?php echo fc_icon( 'check' ); ?></span>
				<h1>Pendaftaran terkirim</h1>
				<p>Terima kasih, tim FRESH Consultant akan menghubungi Anda melalui email atau telepon dalam 1&times;24 jam kerja.</p>
				<a class="btn btn-primary btn-pill" href="<?php echo esc_url( home_url( '/pelatihan/' ) ); ?>">Lihat Pelatihan Lain</a>
			</div>
		<?php else : ?>
			<div class="reg-card">
				<aside class="reg-visual">
					<div class="reg-visual__pattern" aria-hidden="true"></div>
					<div class="reg-visual__head">
						<h2>Pendaftaran<br>Pelatihan</h2>
						<p>Lengkapi data secara bertahap</p>
					</div>
					<img class="reg-visual__photo" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/reg-photo.png' ) ); ?>" alt="Peserta pelatihan FRESH Consultant">
				</aside>

				<div class="reg-body">
					<form id="regForm" class="reg-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="fc_register">
						<?php wp_nonce_field( 'fc_register', 'fc_reg_nonce' ); ?>

						<h1>Daftarkan kebutuhan pelatihan Anda</h1>

						<div class="steps">
							<div class="steps__bars">
								<i class="is-done"></i><i></i><i></i>
							</div>
							<div class="steps__meta">
								<span id="stepCounter">Langkah 1 dari 3</span>
								<span id="stepLabel"><?php echo esc_html( $steps[1] ); ?></span>
							</div>
						</div>

						<div class="step-panel is-active" data-step="1">
							<h3 class="form-title">Informasi Pelatihan</h3>

							<div class="field-row">
								<label class="field">
									<span>Judul Pelatihan</span>
									<input type="text" name="judul_pelatihan" id="judulPelatihan" value="<?php echo esc_attr( $prefill ); ?>" placeholder="Masukan judul pelatihan" required>
								</label>
								<label class="field">
									<span>Jumlah Peserta</span>
									<input type="text" name="jumlah_peserta" placeholder="Contoh : 10 Peserta">
								</label>
							</div>

							<label class="field">
								<span>Nama Perusahaan <b>*</b></span>
								<input type="text" name="nama_perusahaan" placeholder="Masukan nama perusahaan" required>
							</label>
						</div>

						<div class="step-panel" data-step="2">
							<h3 class="form-title">Data Peserta</h3>

							<div class="field-row">
								<label class="field">
									<span>Nama Lengkap <b>*</b></span>
									<input type="text" name="nama_lengkap" id="namaLengkap" placeholder="Masukan nama lengkap Anda" required>
								</label>
								<label class="field">
									<span>No Hp <b>*</b></span>
									<input type="tel" name="no_hp" id="noHp" placeholder="Masukan nomor HP Anda" required>
								</label>
							</div>

							<label class="field">
								<span>Email <b>*</b></span>
								<input type="email" name="email" id="emailPeserta" placeholder="Masukan email Anda" required>
							</label>

							<label class="field">
								<span>Pesan</span>
								<textarea name="pesan" rows="3" placeholder="Tulis pesan Anda"></textarea>
							</label>
						</div>

						<div class="step-panel" data-step="3">
							<h3 class="form-title">Konfirmasi Data</h3>

							<dl class="review">
								<div><dt>Judul Pelatihan</dt><dd data-review="judul_pelatihan">&mdash;</dd></div>
								<div><dt>Jumlah Peserta</dt><dd data-review="jumlah_peserta">&mdash;</dd></div>
								<div><dt>Nama Perusahaan</dt><dd data-review="nama_perusahaan">&mdash;</dd></div>
								<div><dt>Nama Lengkap</dt><dd data-review="nama_lengkap">&mdash;</dd></div>
								<div><dt>No Hp</dt><dd data-review="no_hp">&mdash;</dd></div>
								<div><dt>Email</dt><dd data-review="email">&mdash;</dd></div>
							</dl>
							<p class="review__note">Dengan mengirim formulir ini, Anda menyetujui data di atas digunakan untuk proses pendaftaran pelatihan.</p>
						</div>

						<div class="reg-actions">
							<button class="btn btn-outline btn-pill" type="button" id="prevStep" hidden>Kembali</button>
							<button class="btn btn-primary btn-pill btn-next" type="button" id="nextStep">Selanjutnya <?php echo fc_icon( 'chevron-right' ); ?></button>
							<button class="btn btn-primary btn-pill btn-next" type="submit" id="submitStep" hidden>Kirim Pendaftaran <?php echo fc_icon( 'chevron-right' ); ?></button>
						</div>
					</form>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
