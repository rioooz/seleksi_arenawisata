<?php
/**
 * Article card. Expects to be called inside the loop (or with a post ID).
 *
 * @package fresh-consultant
 */

$fc_post_id = isset( $args['post_id'] ) ? (int) $args['post_id'] : get_the_ID();
$fc_index   = isset( $args['index'] ) ? (int) $args['index'] : 1;

$fc_cats = get_the_category( $fc_post_id );
?>
<article class="article-card">
	<a class="article-card__media" href="<?php echo esc_url( get_permalink( $fc_post_id ) ); ?>">
		<img src="<?php echo esc_url( fc_article_image( $fc_post_id, $fc_index ) ); ?>" alt="<?php echo esc_attr( get_the_title( $fc_post_id ) ); ?>" loading="lazy">
		<?php if ( $fc_cats ) : ?>
			<span class="article-card__pill"><?php echo esc_html( $fc_cats[0]->name ); ?></span>
		<?php endif; ?>
	</a>
	<div class="article-card__body">
		<p class="article-meta">
			<span><?php echo fc_icon( 'calendar' ); ?><?php echo esc_html( get_the_date( 'j F Y', $fc_post_id ) ); ?></span>
			<span><?php echo fc_icon( 'clock' ); ?><?php echo esc_html( fc_reading_time( $fc_post_id ) ); ?> menit baca</span>
		</p>
		<h3><a href="<?php echo esc_url( get_permalink( $fc_post_id ) ); ?>"><?php echo esc_html( get_the_title( $fc_post_id ) ); ?></a></h3>
		<p class="article-card__text"><?php echo esc_html( wp_trim_words( get_the_excerpt( $fc_post_id ), 20 ) ); ?></p>
		<div class="article-card__foot">
			<span class="article-author">
				<span class="avatar"><?php echo esc_html( substr( fc_author_name( $fc_post_id ), 0, 1 ) ); ?></span>
				<?php echo esc_html( fc_author_name( $fc_post_id ) ); ?>
			</span>
			<a class="readmore" href="<?php echo esc_url( get_permalink( $fc_post_id ) ); ?>">Baca <?php echo fc_icon( 'arrow-right' ); ?></a>
		</div>
	</div>
</article>
