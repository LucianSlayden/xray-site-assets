<?php
/**
 * Legal pages: Privacy Policy (/privacy-policy/) and Terms of Service
 * (/terms-of-service/).
 *
 * The full text lives in inc/legal/*.html, converted from the company's
 * distribution .docx files without rewording. Each WordPress page is an
 * empty page with the matching slug; this file renders the nav, the text
 * and the footer, the same way the other pages do.
 *
 * To update a document: replace the matching .html file (keep the
 * "<!-- title: ... -->" first line) and change the date below if the
 * effective date changes.
 */

function xray_legal_docs() {
	return array(
		'privacy-policy'   => array(
			'file'      => 'privacy-policy.html',
			'label'     => 'Privacy Policy',
			'effective' => 'December 3, 2026',
		),
		'terms-of-service' => array(
			'file'      => 'terms-of-service.html',
			'label'     => 'Terms of Service',
			'effective' => 'December 3, 2026',
		),
	);
}

function xray_current_legal_doc() {
	foreach ( xray_legal_docs() as $slug => $doc ) {
		if ( is_page( $slug ) ) {
			return $slug;
		}
	}
	return null;
}

// Hide the GeneratePress header and footer, like the other custom pages.
add_action( 'wp', function () {
	if ( ! xray_current_legal_doc() ) {
		return;
	}
	remove_action( 'generate_header', 'generate_construct_header' );
	remove_action( 'generate_footer', 'generate_construct_footer' );
} );

// No sidebar and no GeneratePress page title; the page prints its own heading.
add_filter( 'generate_sidebar_layout', function ( $layout ) {
	return xray_current_legal_doc() ? 'no-sidebar' : $layout;
} );
add_filter( 'generate_show_title', function ( $show ) {
	return xray_current_legal_doc() ? false : $show;
} );

add_filter( 'body_class', function ( $classes ) {
	if ( xray_current_legal_doc() ) {
		$classes[] = 'xr-legal-page';
	}
	return $classes;
} );

add_action( 'generate_before_content', function () {
	$slug = xray_current_legal_doc();
	if ( ! $slug ) {
		return;
	}
	$docs = xray_legal_docs();
	$doc  = $docs[ $slug ];
	$path = get_stylesheet_directory() . '/inc/legal/' . $doc['file'];
	$html = file_exists( $path ) ? file_get_contents( $path ) : '';

	$title = $doc['label'];
	if ( preg_match( '/^<!-- title: (.*?) -->\s*/', $html, $m ) ) {
		$title = $m[1];
		$html  = substr( $html, strlen( $m[0] ) );
	}
	$html = strtr( $html, array(
		'{{EFFECTIVE_DATE}}' => esc_html( $doc['effective'] ),
		'{{PRIVACY_URL}}'    => esc_url( home_url( '/privacy-policy/' ) ),
		'{{TERMS_URL}}'      => esc_url( home_url( '/terms-of-service/' ) ),
	) );
	?>
<style>
#content,
#content .inside-site-content,
#content .grid-container,
#content .grid-parent,
#primary, .content-area, .grid-item,
#main, .site-main,
article, .inside-article, .entry-content {
	max-width: none !important; width: 100% !important;
	padding: 0 !important; margin: 0 !important;
	background: transparent !important; border: none !important;
	box-shadow: none !important; overflow: visible !important; float: none !important;
}
.entry-header, .page-header-image { display: none !important; }
.site, .site-wrap, .site-inner, .site-content,
.inside-site-content, .container, .inside-container { background: transparent !important; }
body { background: #0E141B !important; }
</style>
<?php xray_site_nav(); ?>

<section class="xr-page-hero xr-legal-hero">
  <div class="xr-container">
    <h1><?php echo esc_html( $title ); ?></h1>
    <p class="xr-lede">X-Ray Geoanalytics, Inc.</p>
  </div>
</section>

<section class="xr-legal">
  <div class="xr-container">
    <div class="xr-legal-body">
<?php echo $html; // Static file shipped with the theme. ?>
    </div>
  </div>
</section>

<?php xray_site_footer(); ?>
	<?php
} );
