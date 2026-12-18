<?php
/**
 * Single case study template.
 *
 * The Gallery and Services (Page Cards) blocks sit below the content card;
 * everything else goes inside it. Related Projects is appended automatically
 * unless the editor placed that block themselves.
 *
 * @package lc-mjp2027
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<nav class="breadcrumbs container" aria-label="Breadcrumb">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> &raquo;
	<a href="<?php echo esc_url( home_url( '/projects/' ) ); ?>">Projects</a> &raquo;
	<span aria-current="page"><?php the_title(); ?></span>
</nav>
<article class="case-study">
	<?php
	while ( have_posts() ) {
		the_post();

		$after_card  = array();
		$has_related = false;
		$below       = array( 'lc-mjp2027/gallery', 'lc-mjp2027/page-cards' );
		?>
		<div class="container">
			<div class="case-study__card">
				<h1><?php the_title(); ?></h1>
				<?php
				foreach ( parse_blocks( get_the_content() ) as $block ) {
					if ( 'lc-mjp2027/related-projects' === $block['blockName'] ) {
						$has_related = true;
					}
					if ( in_array( $block['blockName'], $below, true ) ) {
						$after_card[] = $block;
						continue;
					}
					echo apply_filters( 'the_content', serialize_block( $block ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</div>
		</div>
		<?php
		foreach ( $after_card as $block ) {
			echo render_block( $block ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		if ( ! $has_related ) {
			echo render_block( array( 'blockName' => 'lc-mjp2027/related-projects', 'attrs' => array( 'title' => 'Related projects', 'count' => 3 ), 'innerBlocks' => array(), 'innerHTML' => '', 'innerContent' => array() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}
	?>
</article>
<?php
echo render_block(
	array(
		'blockName'    => 'lc-mjp2027/cta-banner',
		'attrs'        => array(
			'title'    => 'Inspired by our recent projects?',
			'content'  => 'Whether it’s a new build, a rewire or a full commercial fit-out, our team can create a tailored electrical solution for your property.',
			'linkText' => 'Request a Quote',
			'linkUrl'  => '/contact/',
		),
		'innerBlocks'  => array(),
		'innerHTML'    => '',
		'innerContent' => array(),
	)
); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
get_footer();
