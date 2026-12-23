<?php
/**
 * Search results. Shown while site search is on (Settings → Reading → Site
 * search, inc/site-guard/hardening.php); when it's off, searches get the 404
 * page instead.
 *
 * Same page header as the other pages, then the search box and the results
 * as cards (title and a short excerpt; the whole card is the link).
 */

defined( 'ABSPATH' ) || exit;

get_header();

$annefpugh_query = get_search_query();
?>
<section class="page-article">
	<header class="page-header">
		<div class="container">
			<h1 class="page-header__title">
				<?php
				if ( '' !== $annefpugh_query ) {
					/* translators: %s: the words searched for */
					printf( esc_html__( 'Results for “%s”', 'annefpugh' ), esc_html( $annefpugh_query ) );
				} else {
					esc_html_e( 'Search', 'annefpugh' );
				}
				?>
			</h1>
		</div>
	</header>

	<div class="container search-page">
		<div class="search-again"><?php get_search_form(); ?></div>

		<?php if ( have_posts() ) : ?>
			<p class="search-count">
				<?php
				$annefpugh_total = (int) $GLOBALS['wp_query']->found_posts;
				/* translators: %s: number of results */
				echo esc_html( sprintf( _n( '%s result', '%s results', $annefpugh_total, 'annefpugh' ), number_format_i18n( $annefpugh_total ) ) );
				?>
			</p>
			<ul class="card-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<li>
						<article <?php post_class( 'card' ); ?>>
							<div class="card__body">
								<h2 class="card__title"><a class="card__link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<p class="card__summary"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 28, '…' ) ); ?></p>
							</div>
						</article>
					</li>
				<?php endwhile; ?>
			</ul>
			<?php
			the_posts_pagination(
				array(
					'mid_size'           => 1,
					'prev_text'          => __( 'Previous', 'annefpugh' ),
					'next_text'          => __( 'Next', 'annefpugh' ),
					'screen_reader_text' => __( 'More results', 'annefpugh' ),
				)
			);
			?>
		<?php else : ?>
			<p class="search-count"><?php esc_html_e( 'Nothing matched. Try fewer or different words.', 'annefpugh' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
