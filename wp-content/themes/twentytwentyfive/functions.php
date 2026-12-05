<?php
/**
 * Twenty Twenty-Five functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_Five
 * @since Twenty Twenty-Five 1.0
 */

if ( ! function_exists( 'twentytwentyfive_post_format_setup' ) ) :
	/**
	 * Adds theme support for post formats.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_post_format_setup() {
		add_theme_support( 'post-formats', array( 'aside', 'audio', 'chat', 'gallery', 'image', 'link', 'quote', 'status', 'video' ) );
	}
endif;
add_action( 'after_setup_theme', 'twentytwentyfive_post_format_setup' );

if ( ! function_exists( 'twentytwentyfive_editor_style' ) ) :
	/**
	 * Enqueues editor-style.css in the editors.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_editor_style() {
		add_editor_style( 'assets/css/editor-style.css' );
	}
endif;
add_action( 'after_setup_theme', 'twentytwentyfive_editor_style' );

if ( ! function_exists( 'twentytwentyfive_enqueue_styles' ) ) :
	/**
	 * Enqueues the theme stylesheet on the front.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_enqueue_styles() {
		$suffix = SCRIPT_DEBUG ? '' : '.min';
		$src    = 'style' . $suffix . '.css';

		wp_enqueue_style(
			'twentytwentyfive-style',
			get_parent_theme_file_uri( $src ),
			array(),
			wp_get_theme()->get( 'Version' )
		);
		wp_style_add_data(
			'twentytwentyfive-style',
			'path',
			get_parent_theme_file_path( $src )
		);
	}
endif;
add_action( 'wp_enqueue_scripts', 'twentytwentyfive_enqueue_styles' );

if ( ! function_exists( 'twentytwentyfive_block_styles' ) ) :
	/**
	 * Registers custom block styles.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_block_styles() {
		register_block_style(
			'core/list',
			array(
				'name'         => 'checkmark-list',
				'label'        => __( 'Checkmark', 'twentytwentyfive' ),
				'inline_style' => '
				ul.is-style-checkmark-list {
					list-style-type: "\2713";
				}

				ul.is-style-checkmark-list li {
					padding-inline-start: 1ch;
				}',
			)
		);
	}
endif;
add_action( 'init', 'twentytwentyfive_block_styles' );

if ( ! function_exists( 'twentytwentyfive_pattern_categories' ) ) :
	/**
	 * Registers pattern categories.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_pattern_categories() {

		register_block_pattern_category(
			'twentytwentyfive_page',
			array(
				'label'       => __( 'Pages', 'twentytwentyfive' ),
				'description' => __( 'A collection of full page layouts.', 'twentytwentyfive' ),
			)
		);

		register_block_pattern_category(
			'twentytwentyfive_post-format',
			array(
				'label'       => __( 'Post formats', 'twentytwentyfive' ),
				'description' => __( 'A collection of post format patterns.', 'twentytwentyfive' ),
			)
		);
	}
endif;
add_action( 'init', 'twentytwentyfive_pattern_categories' );

if ( ! function_exists( 'twentytwentyfive_register_block_bindings' ) ) :
	/**
	 * Registers the post format block binding source.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_register_block_bindings() {
		register_block_bindings_source(
			'twentytwentyfive/format',
			array(
				'label'              => _x( 'Post format name', 'Label for the block binding placeholder in the editor', 'twentytwentyfive' ),
				'get_value_callback' => 'twentytwentyfive_format_binding',
			)
		);
	}
endif;
add_action( 'init', 'twentytwentyfive_register_block_bindings' );

if ( ! function_exists( 'twentytwentyfive_format_binding' ) ) :
	/**
	 * Callback function for the post format name block binding source.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return string|void Post format name, or nothing if the format is 'standard'.
	 */
	function twentytwentyfive_format_binding() {
		$post_format_slug = get_post_format();

		if ( $post_format_slug && 'standard' !== $post_format_slug ) {
			return get_post_format_string( $post_format_slug );
		}
	}
endif;

// Register the Workshop Landing Page as a selectable page template.
add_filter( 'theme_page_templates', function( $templates ) {
	$templates['page-workshop-landing.php'] = 'Workshop Landing Page';
	return $templates;
} );

// Force-load our PHP template even in FSE/block themes.
add_filter( 'template_include', function( $template ) {
	if ( is_page() ) {
		$selected = get_post_meta( get_the_ID(), '_wp_page_template', true );
		if ( 'page-workshop-landing.php' === $selected ) {
			$path = get_theme_file_path( 'page-workshop-landing.php' );
			if ( file_exists( $path ) ) {
				return $path;
			}
		}
	}
	return $template;
}, 99 );

// ── Workshop Landing Page: load Google Fonts in <head> and hide admin bar ──
add_action( 'wp_enqueue_scripts', function() {
	wp_enqueue_style(
		'workshop-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Lato:wght@300;400;700&display=swap',
		[],
		null
	);
} );

// Hide admin bar on the frontend so it doesn't overlap the sticky nav.
add_filter( 'show_admin_bar', '__return_false' );

// Explicitly register Workshop Landing as a block template so it appears in the FSE template picker.
add_action( 'init', function() {
	if ( function_exists( 'register_block_template' ) ) {
		register_block_template(
			'twentytwentyfive//workshop-landing',
			array(
				'title'      => 'Workshop Landing',
				'post_types' => array( 'page' ),
				'content'    => file_get_contents( get_template_directory() . '/templates/workshop-landing.html' ),
			)
		);
	}
} );

// Workshop page: override document title
add_filter( 'document_title_parts', function( $parts ) {
	if ( is_page( 'workshop' ) ) {
		$parts['title']   = 'Stop Overworking. Start Overearning.';
		$parts['site']    = 'Adrienne Evatt Coaching';
		unset( $parts['tagline'] );
	}
	return $parts;
} );

// Workshop page: inject meta description, Open Graph, Twitter Card, and JSON-LD schema
add_action( 'wp_head', function() {
	if ( ! is_page( 'workshop' ) ) {
		return;
	}

	$title       = 'Stop Overworking. Start Overearning. | Adrienne Evatt Coaching';
	$description = 'A 90-minute recorded workshop for business owners ready to earn more, reclaim their time, and build a life they love — without burning out. One-time $49. Instant access.';
	$url         = home_url( '/workshop/' );
	$image       = home_url( '/wp-content/themes/twentytwentyfive/workshop-assets/adrienne-professional.jpg' );
	?>
<meta name="description" content="<?php echo esc_attr( $description ); ?>">
<meta name="robots" content="index, follow">
<link rel="canonical" href="<?php echo esc_url( $url ); ?>">
<meta property="og:type" content="product">
<meta property="og:title" content="<?php echo esc_attr( $title ); ?>">
<meta property="og:description" content="<?php echo esc_attr( $description ); ?>">
<meta property="og:url" content="<?php echo esc_url( $url ); ?>">
<meta property="og:image" content="<?php echo esc_url( $image ); ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:site_name" content="Adrienne Evatt Coaching">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo esc_attr( $title ); ?>">
<meta name="twitter:description" content="<?php echo esc_attr( $description ); ?>">
<meta name="twitter:image" content="<?php echo esc_url( $image ); ?>">
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "The Business Owner's Breakthrough Workshop",
  "description": "<?php echo esc_js( $description ); ?>",
  "url": "<?php echo esc_url( $url ); ?>",
  "image": "<?php echo esc_url( $image ); ?>",
  "provider": {
    "@type": "Person",
    "name": "Adrienne Evatt",
    "url": "https://adrienneevatt.com",
    "jobTitle": "Business Coach"
  },
  "offers": {
    "@type": "Offer",
    "price": "49.00",
    "priceCurrency": "USD",
    "availability": "https://schema.org/InStock",
    "url": "<?php echo esc_url( $url ); ?>"
  },
  "hasCourseInstance": {
    "@type": "CourseInstance",
    "courseMode": "online",
    "courseWorkload": "PT90M"
  }
}
</script>
	<?php
}, 2 );
