
<?php
/**
 * Default single layout.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$post_id   = get_the_ID();
$post_type = get_post_type();

/**
 * Reading time.
 */
$pv_content       = strip_shortcodes( get_post_field( 'post_content', $post_id ) );
$pv_word_count    = PV_Reading_Time::count_words( wp_strip_all_tags( $pv_content ) );
$pv_reading_time  = max( 1, (int) ceil( $pv_word_count / PV_Reading_Time::speed() ) );

/**
 * Post categories.
 */
$pv_categories = get_the_category( $post_id );

/**
 * Social sharing URLs.
 */
$pv_permalink = get_permalink( $post_id );
$pv_title     = get_the_title( $post_id );

$pv_share_url   = rawurlencode( $pv_permalink );
$pv_share_title = rawurlencode( $pv_title );

/**
 * Related posts.
 * First try the deity taxonomy, then fall back to the same post type.
 */
$pv_related_args = array(
	'post_type'           => $post_type,
	'post_status'         => 'publish',
	'posts_per_page'      => 3,
	'post__not_in'        => array( $post_id ),
	'ignore_sticky_posts' => true,
);

$pv_deity_terms = get_the_terms( $post_id, 'deity' );

if ( $pv_deity_terms && ! is_wp_error( $pv_deity_terms ) ) {
	$pv_related_args['tax_query'] = array(
		array(
			'taxonomy' => 'deity',
			'field'    => 'term_id',
			'terms'    => wp_list_pluck( $pv_deity_terms, 'term_id' ),
		),
	);
}

$pv_related_query = new WP_Query( $pv_related_args );

if ( ! $pv_related_query->have_posts() && isset( $pv_related_args['tax_query'] ) ) {
	unset( $pv_related_args['tax_query'] );
	$pv_related_query = new WP_Query( $pv_related_args );
}
?>

<div class="pv-single-page">
	<div class="container">
		<div class="row g-4 g-lg-5">

			<!-- Main article -->
			<div class="col-lg-8">
				<article
					id="post-<?php the_ID(); ?>"
					<?php post_class( 'pv-article' ); ?>
				>

					<!-- Post information -->
					<div class="pv-post-meta">
						<span class="pv-meta-item">
							<i class="bi bi-calendar3" aria-hidden="true"></i>
							<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
								<?php echo esc_html( get_the_date() ); ?>
							</time>
						</span>

						<span class="pv-meta-item">
							<i class="bi bi-person" aria-hidden="true"></i>
							<?php
							printf(
								/* translators: %s: author name. */
								esc_html__( 'By %s', 'pooja-vidhi' ),
								esc_html( get_the_author() )
							);
							?>
						</span>

						<span class="pv-meta-item">
							<i class="bi bi-clock" aria-hidden="true"></i>
							<?php
							printf(
								/* translators: %d: estimated reading time in minutes. */
								esc_html( _n( '%d min read', '%d min read', $pv_reading_time, 'pooja-vidhi' ) ),
								(int) $pv_reading_time
							);
							?>
						</span>
					</div>

					<?php if ( ! empty( $pv_categories ) && ! is_wp_error( $pv_categories ) ) : ?>
						<div class="pv-post-categories">
							<?php foreach ( $pv_categories as $pv_category ) : ?>
								<a
									class="pv-category-badge"
									href="<?php echo esc_url( get_category_link( $pv_category->term_id ) ); ?>"
								>
									<?php echo esc_html( $pv_category->name ); ?>
								</a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<!-- Featured image -->
					<?php //if ( has_post_thumbnail() ) : ?>
						<!-- <figure class="pv-featured-image"> -->
							<?php
							// the_post_thumbnail(
							// 	'large',
							// 	array(
							// 		'class'    => 'img-fluid',
							// 		'loading'  => 'eager',
							// 		'decoding' => 'async',
							// 	)
							// );
							?>
						<!-- </figure> -->
					<?php //endif; ?>

					<!-- Article content -->
					<div class="pv-article-content entry-content">
						<?php
						the_content();

						wp_link_pages(
							array(
								'before' => '<nav class="pv-page-links" aria-label="' .
									esc_attr__( 'Post pages', 'pooja-vidhi' ) . '"><span>' .
									esc_html__( 'Pages:', 'pooja-vidhi' ) . '</span>',
								'after'  => '</nav>',
							)
						);
						?>
					</div>

					<!-- Deity taxonomy -->
					<?php
					$pv_terms = get_the_term_list(
						$post_id,
						'deity',
						'<div class="pv-post-tags"><span class="pv-tags-label">' .
							esc_html__( 'Deity:', 'pooja-vidhi' ) . '</span>',
						'',
						'</div>'
					);

					if ( $pv_terms && ! is_wp_error( $pv_terms ) ) {
						echo wp_kses_post( $pv_terms );
					}
					?>

					<!-- Social sharing -->
					<section class="pv-share-section" aria-label="<?php esc_attr_e( 'Share this post', 'pooja-vidhi' ); ?>">
						<div class="pv-share-heading">
							<h2><?php esc_html_e( 'Share This Post', 'pooja-vidhi' ); ?></h2>
							<p><?php esc_html_e( 'Share these devotional details with family and friends.', 'pooja-vidhi' ); ?></p>
						</div>

						<div class="pv-share-buttons">
							<a
								class="pv-share-btn pv-share-whatsapp"
								href="<?php echo esc_url( 'https://api.whatsapp.com/send?text=' . $pv_share_title . '%20' . $pv_share_url ); ?>"
								target="_blank"
								rel="noopener noreferrer"
								aria-label="<?php esc_attr_e( 'Share on WhatsApp', 'pooja-vidhi' ); ?>"
							>
								<i class="bi bi-whatsapp" aria-hidden="true"></i>
								<span>WhatsApp</span>
							</a>

							<a
								class="pv-share-btn pv-share-facebook"
								href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $pv_share_url ); ?>"
								target="_blank"
								rel="noopener noreferrer"
								aria-label="<?php esc_attr_e( 'Share on Facebook', 'pooja-vidhi' ); ?>"
							>
								<i class="bi bi-facebook" aria-hidden="true"></i>
								<span>Facebook</span>
							</a>

							<a
								class="pv-share-btn pv-share-x"
								href="<?php echo esc_url( 'https://twitter.com/intent/tweet?text=' . $pv_share_title . '&url=' . $pv_share_url ); ?>"
								target="_blank"
								rel="noopener noreferrer"
								aria-label="<?php esc_attr_e( 'Share on X', 'pooja-vidhi' ); ?>"
							>
								<i class="bi bi-twitter-x" aria-hidden="true"></i>
								<span>X</span>
							</a>

							<a
								class="pv-share-btn pv-share-pinterest"
								href="<?php echo esc_url( 'https://pinterest.com/pin/create/button/?url=' . $pv_share_url . '&description=' . $pv_share_title ); ?>"
								target="_blank"
								rel="noopener noreferrer"
								aria-label="<?php esc_attr_e( 'Share on Pinterest', 'pooja-vidhi' ); ?>"
							>
								<i class="bi bi-pinterest" aria-hidden="true"></i>
								<span>Pinterest</span>
							</a>

							<button
								type="button"
								class="pv-share-btn pv-share-copy"
								data-copy-url="<?php echo esc_url( $pv_permalink ); ?>"
							>
								<i class="bi bi-link-45deg" aria-hidden="true"></i>
								<span><?php esc_html_e( 'Copy Link', 'pooja-vidhi' ); ?></span>
							</button>
						</div>
						<p class="pv-copy-feedback" aria-live="polite"></p>
					</section>

					<!-- Previous / next posts -->
					<nav class="pv-post-navigation" aria-label="<?php esc_attr_e( 'Post navigation', 'pooja-vidhi' ); ?>">
						<div class="pv-navigation-item pv-navigation-previous">
							<span><?php esc_html_e( 'Previous Post', 'pooja-vidhi' ); ?></span>
							<?php previous_post_link( '%link', '&larr; %title' ); ?>
						</div>

						<div class="pv-navigation-item pv-navigation-next">
							<span><?php esc_html_e( 'Next Post', 'pooja-vidhi' ); ?></span>
							<?php next_post_link( '%link', '%title &rarr;' ); ?>
						</div>
					</nav>

				</article>

				<!-- Comments -->
				<section class="pv-comments-section" id="comments">
					<?php comments_template(); ?>
				</section>

			</div>

			<!-- Sidebar -->
			<aside class="col-lg-4 pv-single-sidebar">
				<div class="pv-sidebar-card">
					<h2><?php esc_html_e( 'About This Article', 'pooja-vidhi' ); ?></h2>
					<p>
						<?php
						echo esc_html(
							wp_trim_words(
								get_the_excerpt() ? get_the_excerpt() : wp_strip_all_tags( $pv_content ),
								35
							)
						);
						?>
					</p>

					<div class="pv-sidebar-detail">
						<i class="bi bi-calendar-check" aria-hidden="true"></i>
						<span>
							<strong><?php esc_html_e( 'Published', 'pooja-vidhi' ); ?></strong>
							<?php echo esc_html( get_the_date() ); ?>
						</span>
					</div>

					<div class="pv-sidebar-detail">
						<i class="bi bi-book" aria-hidden="true"></i>
						<span>
							<strong><?php esc_html_e( 'Reading time', 'pooja-vidhi' ); ?></strong>
							<?php
							printf(
								esc_html( _n( '%d minute', '%d minutes', $pv_reading_time, 'pooja-vidhi' ) ),
								(int) $pv_reading_time
							);
							?>
						</span>
					</div>
				</div>

				<!-- Related posts -->
				<div class="pv-related-section">
					<h2><?php esc_html_e( 'Related Posts', 'pooja-vidhi' ); ?></h2>

					<?php if ( $pv_related_query->have_posts() ) : ?>
						<div class="pv-related-list">
							<?php
							while ( $pv_related_query->have_posts() ) :
								$pv_related_query->the_post();
								?>
								<article class="pv-related-card">
									<a
										class="pv-related-image"
										href="<?php the_permalink(); ?>"
										aria-label="<?php echo esc_attr( get_the_title() ); ?>"
									>
										<?php if ( has_post_thumbnail() ) : ?>
											<?php
											the_post_thumbnail(
												'medium',
												array(
													'class'   => 'img-fluid',
													'loading' => 'lazy',
												)
											);
											?>
										<?php else : ?>
											<span class="pv-related-placeholder" aria-hidden="true">
												<i class="bi bi-flower1"></i>
											</span>
										<?php endif; ?>
									</a>

									<div class="pv-related-content">
										<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
											<?php echo esc_html( get_the_date() ); ?>
										</time>
										<h3>
											<a href="<?php the_permalink(); ?>">
												<?php the_title(); ?>
											</a>
										</h3>
										<p>
											<?php echo esc_html( wp_trim_words( get_the_excerpt(), 15 ) ); ?>
										</p>
									</div>
								</article>
							<?php endwhile; ?>
						</div>
					<?php else : ?>
						<p><?php esc_html_e( 'No related posts found yet.', 'pooja-vidhi' ); ?></p>
					<?php endif; ?>

					<?php wp_reset_postdata(); ?>
				</div>
			</aside>

		</div>
	</div>
</div>
