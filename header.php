<!DOCTYPE html>
<?php
	$mrcxy_scheme_preview = isset($_GET["mrcxy_scheme"]) ? sanitize_key($_GET["mrcxy_scheme"]) : "";
	$mrcxy_darkmode_default = mrcxy_get_theme_option('darkmode_autoswitch', 'alwayson');
	$mrcxy_scheme = "night";
	if ($mrcxy_scheme_preview === "day"){
		$mrcxy_scheme = "day";
	}else if ($mrcxy_scheme_preview === "night"){
		$mrcxy_scheme = "night";
	}else if ($mrcxy_darkmode_default === "false"){
		$mrcxy_scheme = "day";
	}else if ($mrcxy_darkmode_default === "time"){
		$hour = (int) current_time('G');
		$mrcxy_scheme = ($hour < 7 || $hour >= 22) ? "night" : "day";
	}
	$htmlclasses = ($mrcxy_scheme === "night" ? "darkmode " : "");
	if (mrcxy_get_theme_option('page_layout') == "single"){
		$htmlclasses .= "single-column ";
	}
	if (mrcxy_get_theme_option('page_layout') == "triple"){
		$htmlclasses .= "triple-column ";
	}
	if (mrcxy_get_theme_option('page_layout') == "double-reverse"){
		$htmlclasses .= "double-column-reverse ";
	}
	if (mrcxy_get_theme_option('enable_immersion_color') == "true"){
		$htmlclasses .= "immersion-color ";
	}
	if (mrcxy_get_theme_option('enable_amoled_dark') == "true"){
		$htmlclasses .= "amoled-dark ";
	}
	if (mrcxy_get_theme_option('card_shadow') == 'big'){
		$htmlclasses .= 'use-big-shadow ';
	}
	if (mrcxy_get_theme_option('font') == 'serif'){
		$htmlclasses .= 'use-serif ';
	}
	if (mrcxy_get_theme_option('disable_codeblock_style') == 'true'){
		$htmlclasses .= 'disable-codeblock-style ';
	}
	if (mrcxy_get_theme_option('enable_headroom') == 'absolute'){
		$htmlclasses .= 'navbar-absolute ';
	}
	$banner_size = mrcxy_get_theme_option('banner_size', 'full');
	if ($banner_size != 'full'){
		if ($banner_size == 'mini'){
			$htmlclasses .= 'banner-mini ';
		}else if ($banner_size == 'hide'){
			$htmlclasses .= 'no-banner ';
		}else if ($banner_size == 'fullscreen'){
			$htmlclasses .= 'banner-as-cover ';
		}
	}
	if (mrcxy_get_theme_option('toolbar_blur', 'false') == 'true'){
		$htmlclasses .= 'toolbar-blur ';
	}
	$htmlclasses .= mrcxy_get_theme_option('article_header_style', 'article-header-style-default') . ' ';
	$user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';
	if(strpos($user_agent, 'Safari') !== false && strpos($user_agent, 'Chrome') === false){
		$htmlclasses .= ' using-safari';
	}
	$htmlclasses .= ' clarke-theme mrcxy-scheme-' . $mrcxy_scheme;
?>
<html <?php language_attributes(); ?> class="no-js <?php echo $htmlclasses;?>">
<?php
	$themecolor = mrcxy_get_theme_option('theme_color', "#5e72e4");
	$themecolor_origin = $themecolor;
	if (isset($_COOKIE["argon_custom_theme_color"])){
		if (checkHEX($_COOKIE["argon_custom_theme_color"]) && mrcxy_get_theme_option('show_customize_theme_color_picker') != 'false'){
			$themecolor = $_COOKIE["argon_custom_theme_color"];
		}
	}
	if (hex2gray($themecolor) < 50){
		echo '<script>document.getElementsByTagName("html")[0].classList.add("themecolor-toodark");</script>';
	}
?>
<?php
	$cardradius = mrcxy_get_theme_option('card_radius');
	if ($cardradius == ""){
		$cardradius = "4";
	}
	$cardradius_origin = $cardradius;
	if (isset($_COOKIE["argon_card_radius"]) && $_COOKIE["argon_card_radius"] != ""){
		$cardradius = $_COOKIE["argon_card_radius"];
	}
?>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<?php if (mrcxy_get_theme_option('enable_mobile_scale') != 'true'){ ?>
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
	<?php }else{ ?>
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
	<?php } ?>
	<meta property="og:title" content="<?php echo wp_get_document_title();?>">
	<meta property="og:type" content="article">
	<meta property="og:url" content="<?php echo home_url(add_query_arg(array(),$wp->request));?>">
	<?php
		$seo_description = get_seo_description();
		if ($seo_description != ''){ ?>
			<meta name="description" content="<?php echo $seo_description?>">
			<meta property="og:description" content="<?php echo $seo_description?>">
	<?php } ?>

	<?php
		$seo_keywords = get_seo_keywords();
		if ($seo_keywords != ''){ ?>
			<meta name="keywords" content="<?php echo get_seo_keywords();?>">
	<?php } ?>

	<?php
		if (is_single() || is_page()){
			$og_image = get_og_image();
			if ($og_image != ''){ ?>
				<meta property="og:image" content="<?php echo $og_image?>" />
	<?php 	}
		} ?>

	<meta name="theme-color" content="<?php echo $themecolor; ?>">
	<meta name="theme-color-rgb" content="<?php echo hex2str($themecolor); ?>">
	<meta name="theme-color-origin" content="<?php echo $themecolor_origin; ?>">
	<meta name="argon-enable-custom-theme-color" content="<?php echo (mrcxy_get_theme_option('show_customize_theme_color_picker') != 'false' ? 'true' : 'false'); ?>">


	<meta name="theme-card-radius" content="<?php echo $cardradius; ?>">
	<meta name="theme-card-radius-origin" content="<?php echo $cardradius_origin; ?>">

	<meta name="theme-version" content="<?php echo $GLOBALS['theme_version']; ?>">

	<link rel="profile" href="http://gmpg.org/xfn/11">
	<link id="mrcxy-rss-feed-autodiscovery" rel="alternate" type="application/rss+xml" title="<?php echo esc_attr(get_bloginfo('name')); ?> RSS Feed" href="<?php echo esc_url(get_feed_link('rss2')); ?>">
	<link rel="alternate" type="application/atom+xml" title="<?php echo esc_attr(get_bloginfo('name')); ?> Atom Feed" href="<?php echo esc_url(get_feed_link('atom')); ?>">
	<?php if ( is_singular() && pings_open( get_queried_object() ) ) : ?>
	<link rel="pingback" href="<?php echo esc_url( get_bloginfo( 'pingback_url' ) ); ?>">
	<?php endif; ?>
	<?php
		wp_enqueue_style("argon_css_merged", $GLOBALS['assets_path'] . "/assets/argon_css_merged.css", null, $GLOBALS['theme_version']);
		wp_enqueue_style("style", $GLOBALS['assets_path'] . "/style.css", null, $GLOBALS['theme_version'] . '.' . filemtime(get_template_directory() . '/style.css'));
		if (mrcxy_get_theme_option('disable_googlefont') != 'true') {wp_enqueue_style("googlefont", "//fonts.googleapis.com/css?family=Open+Sans:300,400,600,700|Noto+Serif+SC:300,600&display=swap");}
		wp_enqueue_script("argon_js_merged", $GLOBALS['assets_path'] . "/assets/argon_js_merged.js", null, $GLOBALS['theme_version']);
		wp_enqueue_script("argonjs", $GLOBALS['assets_path'] . "/assets/js/argon.min.js", null, $GLOBALS['theme_version']);
	?>
	<?php
		// 移除无用的 13.woff2 字体预加载（3.6MB）
		// 主题实际使用 Google Fonts 的 Open Sans 和 Noto Serif SC (第 122 行)
		// 此字体在整个主题中没有 @font-face 定义，从未被使用
	?>
	<?php wp_head(); ?>
	<?php
		$mrcxy_dark_background_preload = apply_filters('argon_page_background_dark_url', mrcxy_get_theme_option('page_background_dark_url'));
		if (!empty($mrcxy_dark_background_preload)) {
	?>
		<link rel="preload" href="<?php echo esc_url($mrcxy_dark_background_preload); ?>" as="image" fetchpriority="low">
		<link rel="prefetch" href="<?php echo esc_url($mrcxy_dark_background_preload); ?>" as="image">
	<?php } ?>
	<link id="mrcxy-13-subset-font-preload" rel="preload" href="<?php echo esc_url(get_template_directory_uri() . '/fonts/13-subset.woff2'); ?>" as="font" type="font/woff2" crossorigin fetchpriority="high">
	<style id="mrcxy-13-font-face">
	/* MRCXY: fast first paint with 13-subset.woff2, fall back to full 13.woff2 for rare glyphs. */
	@font-face {
		font-family: "btfFontSubset";
		src: url("<?php echo esc_url(get_template_directory_uri() . '/fonts/13-subset.woff2'); ?>") format("woff2");
		font-display: swap;
	}
	@font-face {
		font-family: "btfFont";
		src: url("<?php echo esc_url( set_url_scheme( get_template_directory_uri(), 'https' ) . '/fonts/13-part-6530a2e21817.woff2' ); ?>") format("woff2");
		font-display: swap;
		unicode-range: U+4E00-51FF;
	}
	@font-face {
		font-family: "btfFont";
		src: url("<?php echo esc_url( set_url_scheme( get_template_directory_uri(), 'https' ) . '/fonts/13-part-b40e7d5eb36c.woff2' ); ?>") format("woff2");
		font-display: swap;
		unicode-range: U+5200-55FF;
	}
	@font-face {
		font-family: "btfFont";
		src: url("<?php echo esc_url( set_url_scheme( get_template_directory_uri(), 'https' ) . '/fonts/13-part-d833d63b2f03.woff2' ); ?>") format("woff2");
		font-display: swap;
		unicode-range: U+5600-59FF;
	}
	@font-face {
		font-family: "btfFont";
		src: url("<?php echo esc_url( set_url_scheme( get_template_directory_uri(), 'https' ) . '/fonts/13-part-760db640a6dc.woff2' ); ?>") format("woff2");
		font-display: swap;
		unicode-range: U+5A00-5DFF;
	}
	@font-face {
		font-family: "btfFont";
		src: url("<?php echo esc_url( set_url_scheme( get_template_directory_uri(), 'https' ) . '/fonts/13-part-e068e8d2e07a.woff2' ); ?>") format("woff2");
		font-display: swap;
		unicode-range: U+5E00-61FF;
	}
	@font-face {
		font-family: "btfFont";
		src: url("<?php echo esc_url( set_url_scheme( get_template_directory_uri(), 'https' ) . '/fonts/13-part-ad61249e1af4.woff2' ); ?>") format("woff2");
		font-display: swap;
		unicode-range: U+6200-65FF;
	}
	@font-face {
		font-family: "btfFont";
		src: url("<?php echo esc_url( set_url_scheme( get_template_directory_uri(), 'https' ) . '/fonts/13-part-702494687db7.woff2' ); ?>") format("woff2");
		font-display: swap;
		unicode-range: U+6600-69FF;
	}
	@font-face {
		font-family: "btfFont";
		src: url("<?php echo esc_url( set_url_scheme( get_template_directory_uri(), 'https' ) . '/fonts/13-part-88acf778ef85.woff2' ); ?>") format("woff2");
		font-display: swap;
		unicode-range: U+6A00-6DFF;
	}
	@font-face {
		font-family: "btfFont";
		src: url("<?php echo esc_url( set_url_scheme( get_template_directory_uri(), 'https' ) . '/fonts/13-part-0f322192a631.woff2' ); ?>") format("woff2");
		font-display: swap;
		unicode-range: U+6E00-71FF;
	}
	@font-face {
		font-family: "btfFont";
		src: url("<?php echo esc_url( set_url_scheme( get_template_directory_uri(), 'https' ) . '/fonts/13-part-a7b3205c876f.woff2' ); ?>") format("woff2");
		font-display: swap;
		unicode-range: U+7200-75FF;
	}
	@font-face {
		font-family: "btfFont";
		src: url("<?php echo esc_url( set_url_scheme( get_template_directory_uri(), 'https' ) . '/fonts/13-part-a188089b12c1.woff2' ); ?>") format("woff2");
		font-display: swap;
		unicode-range: U+7600-79FF;
	}
	@font-face {
		font-family: "btfFont";
		src: url("<?php echo esc_url( set_url_scheme( get_template_directory_uri(), 'https' ) . '/fonts/13-part-a34632a249a6.woff2' ); ?>") format("woff2");
		font-display: swap;
		unicode-range: U+7A00-7DFF;
	}
	@font-face {
		font-family: "btfFont";
		src: url("<?php echo esc_url( set_url_scheme( get_template_directory_uri(), 'https' ) . '/fonts/13-part-320f9b622062.woff2' ); ?>") format("woff2");
		font-display: swap;
		unicode-range: U+7E00-81FF;
	}
	@font-face {
		font-family: "btfFont";
		src: url("<?php echo esc_url( set_url_scheme( get_template_directory_uri(), 'https' ) . '/fonts/13-part-f4a29af72412.woff2' ); ?>") format("woff2");
		font-display: swap;
		unicode-range: U+8200-85FF;
	}
	@font-face {
		font-family: "btfFont";
		src: url("<?php echo esc_url( set_url_scheme( get_template_directory_uri(), 'https' ) . '/fonts/13-part-f36ae89c17f4.woff2' ); ?>") format("woff2");
		font-display: swap;
		unicode-range: U+8600-89FF;
	}
	@font-face {
		font-family: "btfFont";
		src: url("<?php echo esc_url( set_url_scheme( get_template_directory_uri(), 'https' ) . '/fonts/13-part-76e7951358fb.woff2' ); ?>") format("woff2");
		font-display: swap;
		unicode-range: U+8A00-8DFF;
	}
	@font-face {
		font-family: "btfFont";
		src: url("<?php echo esc_url( set_url_scheme( get_template_directory_uri(), 'https' ) . '/fonts/13-part-372c520948c2.woff2' ); ?>") format("woff2");
		font-display: swap;
		unicode-range: U+8E00-91FF;
	}
	@font-face {
		font-family: "btfFont";
		src: url("<?php echo esc_url( set_url_scheme( get_template_directory_uri(), 'https' ) . '/fonts/13-part-ba936eef4790.woff2' ); ?>") format("woff2");
		font-display: swap;
		unicode-range: U+9200-95FF;
	}
	@font-face {
		font-family: "btfFont";
		src: url("<?php echo esc_url( set_url_scheme( get_template_directory_uri(), 'https' ) . '/fonts/13-part-c3dcf5e83d14.woff2' ); ?>") format("woff2");
		font-display: swap;
		unicode-range: U+9600-99FF;
	}
	@font-face {
		font-family: "btfFont";
		src: url("<?php echo esc_url( set_url_scheme( get_template_directory_uri(), 'https' ) . '/fonts/13-part-a88a0e28cb4c.woff2' ); ?>") format("woff2");
		font-display: swap;
		unicode-range: U+9A00-9DFF;
	}
	@font-face {
		font-family: "btfFont";
		src: url("<?php echo esc_url( set_url_scheme( get_template_directory_uri(), 'https' ) . '/fonts/13-part-8c9e7f620642.woff2' ); ?>") format("woff2");
		font-display: swap;
		unicode-range: U+9E00-9FFF;
	}
	@font-face {
		font-family: "btfFont";
		src: url("<?php echo esc_url( set_url_scheme( get_template_directory_uri(), 'https' ) . '/fonts/13-part-f37cbf506d92.woff2' ); ?>") format("woff2");
		font-display: swap;
		unicode-range: U+0,U+2,U+D,U+20-7E,U+A1-101,U+112-113,U+11A-11B,U+12A-12B,U+131,U+14C-14D,U+152-153,U+160-161,U+16A-16B,U+178,U+17D-17E,U+192,U+1CD-1DC,U+2C6-2C7,U+2C9-2CB,U+2DA,U+2DC,U+3BC,U+2013-2014,U+2018-201A,U+201C-201E,U+2020-2022,U+2025-2026,U+2030,U+2039-203A,U+2044,U+20AC,U+2103,U+2109,U+2116,U+2121-2122,U+2160-216B,U+2170-2179,U+2190-2193,U+2196-2199,U+2212,U+221A,U+221E,U+2248,U+2260,U+2460-2469,U+2474-249B,U+2500-254B,U+2550-2573,U+2581-258F,U+2593-2595,U+25A0-25A1,U+25B2-25B3,U+25BC-25BD,U+25C6-25C7,U+25CB,U+25CE-25CF,U+25E2-25E5,U+2605-2606,U+2609,U+2640,U+2642,U+2FF0-2FFB,U+3000-3002,U+3005,U+3008-3017,U+3220-3229,U+3231,U+32A3,U+338E-338F,U+339C-339E,U+33A1,U+33C4,U+33CE,U+33D1-33D2,U+33D5,U+E78D-E796,U+FB02,U+FE10-FE19,U+FE30-FE31,U+FE33-FE44,U+FE49-FE52,U+FE54-FE57,U+FE59-FE66,U+FE68-FE6B,U+FF01-FF5E,U+FFE0-FFE5;
	}
	@font-face {
		font-family: "btfFont";
		src: url("<?php echo esc_url( set_url_scheme( get_template_directory_uri(), 'https' ) . '/fonts/13-extra-ed614d67dd49.woff2' ); ?>") format("woff2");
		font-display: swap;
		unicode-range: U+D,U+BB,U+4E01,U+4E03,U+4E1C,U+4E32,U+4E34,U+4E4E,U+4E5D,U+4E89,U+4EAE,U+4ED8,U+4F01,U+4F1F,U+4F6C,U+4FC3,U+501F,U+503E,U+5065,U+514B,U+519B-519C,U+51B7,U+51FD,U+5237,U+524A,U+5269,U+52B1,U+5339,U+534E,U+5356,U+5361,U+536B,U+5374,U+538B,U+53CC,U+53D9,U+552E,U+558A,U+5708,U+574F,U+5784,U+57CE,U+5851,U+5951,U+5956,U+5986,U+5996,U+5999,U+5A01,U+5AC1,U+5B88,U+5B97,U+5BBD,U+5C40,U+5D29,U+5DE8,U+5E02,U+5E97,U+5E9C,U+5EB7,U+5F2F,U+5F31,U+5F80-5F81,U+60AC,U+60D5,U+60E0,U+613F,U+6218,U+623F,U+6284,U+6298,U+62A2,U+62BC,U+62CD,U+62E5,U+63D2,U+642C,U+6458,U+6491,U+653B,U+653F,U+655B,U+65E7,U+6635,U+66B4,U+66FE,U+6750,U+6808,U+68AF,U+695A,U+69DB,U+6A59,U+6B3A,U+6B66,U+6B8B,U+6B96,U+6BD2,U+6C14,U+6C7D,U+6CAB,U+6CB3,U+6CBB,U+6CE1,U+6DA8,U+6DB5,U+6DE1,U+6E21,U+6ED1,U+6EE5,U+6FC0,U+70AB,U+70E7,U+70ED,U+7236,U+73BB,U+7483,U+751A,U+76D1,U+76D7,U+76EF,U+76FE,U+77DB,U+7834,U+78B0,U+79D8,U+79DF,U+7A0D,U+7A83-7A84,U+7AD6,U+7ADE,U+7CD5,U+7CDF,U+7D2B,U+7EA2,U+7EA6,U+7EB3,U+7EC7,U+7ED5,U+7EEA,U+7EFF,U+7F13,U+7F6A,U+7F8E,U+80AF,U+80B2,U+8106,U+822A,U+827A,U+82AF,U+836F,U+84B8,U+84DD,U+853D,U+8857,U+888B,U+897F,U+8B66,U+8BA8,U+8BB2,U+8C08,U+8D22,U+8D35,U+8D54,U+8D5E,U+8D76,U+8D8B,U+8DCC,U+8DD1,U+8F85,U+8FC1,U+8FDD-8FDE,U+9006,U+9014,U+91D1,U+94C1,U+9732,U+9759,U+987E,U+997C,U+998F,U+9A97,U+9B54,U+9EC4;
	}
	html body,
	html body .navbar-nav .nav-link,
	html body .navbar-brand,
	html body .post-title,
	html body .post-content,
	html body .post-excerpt,
	html body .banner-title,
	html body .banner-subtitle,
	html body #footer,
	html body .card,
	html body .btn,
	html body input,
	html body textarea {
		font-family: "btfFontSubset", "btfFont", "Noto Sans SC", "PingFang SC", "Microsoft YaHei", system-ui, sans-serif !important;
	}
	</style>
	<?php $GLOBALS['wp_path'] = mrcxy_get_theme_option('wp_path') == '' ? '/' : mrcxy_get_theme_option('wp_path'); ?>
	<script>
		document.documentElement.classList.remove("no-js");
		var argonConfig = {
			wp_path: "<?php echo $GLOBALS['wp_path']; ?>",
			language: "<?php echo argon_get_locate(); ?>",
			dateFormat: "<?php echo mrcxy_get_theme_option('dateformat', 'YMD'); ?>",
			<?php if (mrcxy_get_theme_option('enable_zoomify') == 'true'){ ?>
				zoomify: {
					duration: <?php echo mrcxy_get_theme_option('zoomify_duration', 200); ?>,
					easing: "<?php echo mrcxy_get_theme_option('zoomify_easing', 'cubic-bezier(0.4,0,0,1)'); ?>",
					scale: <?php echo mrcxy_get_theme_option('zoomify_scale', 0.9); ?>
				},
			<?php } else { ?>
				zoomify: false,
			<?php } ?>
			pangu: "<?php echo mrcxy_get_theme_option('enable_pangu', 'false'); ?>",
			<?php if (mrcxy_get_theme_option('enable_lazyload') != 'false'){ ?>
				lazyload: {
					threshold: <?php echo mrcxy_get_theme_option('lazyload_threshold', 800); ?>,
					effect: "<?php echo mrcxy_get_theme_option('lazyload_effect', 'fadeIn'); ?>"
				},
			<?php } else { ?>
				lazyload: false,
			<?php } ?>
			fold_long_comments: <?php echo mrcxy_get_theme_option('fold_long_comments', 'false'); ?>,
			fold_long_shuoshuo: <?php echo mrcxy_get_theme_option('fold_long_shuoshuo', 'false'); ?>,
			disable_pjax: <?php echo mrcxy_get_theme_option('pjax_disabled', 'false'); ?>,
			pjax_animation_durtion: <?php echo (mrcxy_get_theme_option('disable_pjax_animation') == 'true' ? '0' : '600'); ?>,
			headroom: "<?php echo mrcxy_get_theme_option('enable_headroom', 'false'); ?>",
			waterflow_columns: "<?php echo mrcxy_get_theme_option('article_list_waterflow', '1'); ?>",
			comment_upvote_nonce: "<?php echo wp_create_nonce('argon_comment_upvote_nonce'); ?>",
			shuoshuo_upvote_nonce: "<?php echo wp_create_nonce('argon_shuoshuo_upvote_nonce'); ?>",
			edit_comment_nonce: "<?php echo wp_create_nonce('argon_edit_comment_nonce'); ?>",
			pin_comment_nonce: "<?php echo wp_create_nonce('argon_pin_comment_nonce'); ?>",
			comment_edit_history_nonce: "<?php echo wp_create_nonce('argon_comment_edit_history_nonce'); ?>",
			code_highlight: {
				enable: <?php echo mrcxy_get_theme_option('enable_code_highlight', 'false'); ?>,
				hide_linenumber: <?php echo mrcxy_get_theme_option('code_highlight_hide_linenumber', 'false'); ?>,
				transparent_linenumber: <?php echo mrcxy_get_theme_option('code_highlight_transparent_linenumber', 'false'); ?>,
				break_line: <?php echo mrcxy_get_theme_option('code_highlight_break_line', 'false'); ?>
			}
		}
	</script>
	<script>
		var darkmodeAutoSwitch = "<?php echo (mrcxy_get_theme_option('darkmode_autoswitch') == '' ? 'false' : mrcxy_get_theme_option('darkmode_autoswitch'));?>";
		function setDarkmode(enable){
			var html = $("html");
			var nextScheme = enable == true ? "night" : "day";
			var currentScheme = html.hasClass("mrcxy-scheme-day") ? "day" : "night";
			var shouldAnimate = html.hasClass("clarke-theme") && currentScheme !== nextScheme;
			if (shouldAnimate){
				clearTimeout(window.mrcxySchemeTransitionTimer);
				html.addClass("mrcxy-scheme-transitioning");
			}
			if (enable == true){
				html.addClass("darkmode mrcxy-scheme-night").removeClass("mrcxy-scheme-day");
			}else{
				html.removeClass("darkmode mrcxy-scheme-night amoled-dark").addClass("mrcxy-scheme-day");
			}
			if (shouldAnimate){
				window.mrcxySchemeTransitionTimer = setTimeout(function(){
					html.removeClass("mrcxy-scheme-transitioning");
				}, 150);
			}
			$(window).trigger("scroll");
		}
		function toggleDarkmode(){
			if ($("html").hasClass("darkmode")){
				setDarkmode(false);
				sessionStorage.setItem("Argon_Enable_Dark_Mode", "false");
			}else{
				setDarkmode(true);
				sessionStorage.setItem("Argon_Enable_Dark_Mode", "true");
			}
		}
		// MRCXY: URL scheme is preview-only; the floating switch persists user choice.
		var mrcxySchemePreview = new URLSearchParams(window.location.search).get("mrcxy_scheme");
		var mrcxyStoredScheme = sessionStorage.getItem("Argon_Enable_Dark_Mode");
		if (mrcxySchemePreview == "day"){
			setDarkmode(false);
		}else if (mrcxySchemePreview == "night"){
			setDarkmode(true);
		}else if (mrcxyStoredScheme == "false"){
			setDarkmode(false);
		}else if (mrcxyStoredScheme == "true"){
			setDarkmode(true);
		}else if (darkmodeAutoSwitch == "false"){
			setDarkmode(false);
		}else if (darkmodeAutoSwitch == "alwayson"){
			setDarkmode(true);
		}
		function toggleDarkmodeByPrefersColorScheme(media){
			if (sessionStorage.getItem('Argon_Enable_Dark_Mode') == "false" || sessionStorage.getItem('Argon_Enable_Dark_Mode') == "true"){
				return;
			}
			if (media.matches){
				setDarkmode(true);
			}else{
				setDarkmode(false);
			}
		}
		function toggleDarkmodeByTime(){
			if (sessionStorage.getItem('Argon_Enable_Dark_Mode') == "false" || sessionStorage.getItem('Argon_Enable_Dark_Mode') == "true"){
				return;
			}
			let hour = new Date().getHours();
			if (<?php echo apply_filters("argon_darkmode_time_check", "hour < 7 || hour >= 22")?>){
				setDarkmode(true);
			}else{
				setDarkmode(false);
			}
		}
		if (darkmodeAutoSwitch == 'system'){
			var darkmodeMediaQuery = window.matchMedia("(prefers-color-scheme: dark)");
			darkmodeMediaQuery.addListener(toggleDarkmodeByPrefersColorScheme);
			toggleDarkmodeByPrefersColorScheme(darkmodeMediaQuery);
		}
		if (darkmodeAutoSwitch == 'time'){
			toggleDarkmodeByTime();
		}
		if (darkmodeAutoSwitch == 'alwayson'){
			setDarkmode(true);
		}

		function toggleAmoledDarkMode(){
			$("html").toggleClass("amoled-dark");
			if ($("html").hasClass("amoled-dark")){
				localStorage.setItem("Argon_Enable_Amoled_Dark_Mode", "true");
			}else{
				localStorage.setItem("Argon_Enable_Amoled_Dark_Mode", "false");
			}
		}
		if (localStorage.getItem("Argon_Enable_Amoled_Dark_Mode") == "true"){
			$("html").addClass("amoled-dark");
		}else if (localStorage.getItem("Argon_Enable_Amoled_Dark_Mode") == "false"){
			$("html").removeClass("amoled-dark");
		}
	</script>
	<script>
		if (navigator.userAgent.indexOf("Safari") !== -1 && navigator.userAgent.indexOf("Chrome") === -1){
			$("html").addClass("using-safari");
		}
	</script>

	<?php if (mrcxy_get_theme_option('enable_smoothscroll_type') == '2') { /*平滑滚动*/?>
		<script src="<?php echo $GLOBALS['assets_path']; ?>/assets/vendor/smoothscroll/smoothscroll2.js"></script>
	<?php }else if (mrcxy_get_theme_option('enable_smoothscroll_type') == '3'){?>
		<script src="<?php echo $GLOBALS['assets_path']; ?>/assets/vendor/smoothscroll/smoothscroll3.min.js"></script>
	<?php }else if (mrcxy_get_theme_option('enable_smoothscroll_type') == '1_pulse'){?>
		<script src="<?php echo $GLOBALS['assets_path']; ?>/assets/vendor/smoothscroll/smoothscroll1_pulse.js"></script>
	<?php }else if (mrcxy_get_theme_option('enable_smoothscroll_type') != 'disabled'){?>
		<script src="<?php echo $GLOBALS['assets_path']; ?>/assets/vendor/smoothscroll/smoothscroll1.js"></script>
	<?php }?>

	<style id="mrcxy-day-scheme-priority">
	html.clarke-theme.mrcxy-scheme-day body { background: #fff !important; color: rgba(15, 23, 42, 0.92) !important; }
	html.clarke-theme.mrcxy-scheme-day body #content:before,
	html.clarke-theme.mrcxy-scheme-day body #content:after { background: #fff !important; background-image: none !important; opacity: 1 !important; }
	html.clarke-theme.mrcxy-scheme-day body #main article.post.card,
	html.clarke-theme.mrcxy-scheme-day body article.post.card,
	html.clarke-theme.mrcxy-scheme-day body .card,
	html.clarke-theme.mrcxy-scheme-day body .bg-white { background: rgba(255, 255, 255, 0.92) !important; background-color: rgba(255, 255, 255, 0.92) !important; color: rgba(15, 23, 42, 0.92) !important; border-color: rgba(148, 163, 184, 0.24) !important; }
	html.clarke-theme.mrcxy-scheme-day body #navbar-main { background: rgba(255, 255, 255, 0.78) !important; color: rgba(15, 23, 42, 0.88) !important; }
	</style>
</head>

<?php echo mrcxy_get_theme_option('custom_html_head'); ?>

<style id="themecolor_css">
	<?php
		$themecolor_rgbstr = hex2str($themecolor);
		$RGB = hexstr2rgb($themecolor);
		$HSL = rgb2hsl($RGB['R'], $RGB['G'], $RGB['B']);
	?>
	:root{
		--themecolor: <?php echo $themecolor; ?>;
		--themecolor-R: <?php echo $RGB['R']; ?>;
		--themecolor-G: <?php echo $RGB['G']; ?>;
		--themecolor-B: <?php echo $RGB['B']; ?>;
		--themecolor-H: <?php echo $HSL['H']; ?>;
		--themecolor-S: <?php echo $HSL['S']; ?>;
		--themecolor-L: <?php echo $HSL['L']; ?>;
	}
</style>
<style id="theme_cardradius_css">
	:root{
		--card-radius: <?php echo $cardradius; ?>px;
	}
</style>

<body <?php body_class(); ?>>
<?php /*wp_body_open();*/ ?>
<div id="toolbar">
	<header class="header-global">
		<nav id="navbar-main" class="navbar navbar-main navbar-expand-lg navbar-transparent navbar-light bg-primary headroom--not-bottom headroom--not-top headroom--pinned">
			<div class="container">
				<button id="open_sidebar" class="navbar-toggler" type="button" aria-expanded="false" aria-label="Toggle sidebar">
					<span class="navbar-toggler-icon"></span>
				</button>
				<div class="navbar-brand mr-0">
					<?php if (mrcxy_get_theme_option('toolbar_icon') != '') { /*顶栏ICON(如果选项中开启)*/?>
						<a class="navbar-brand navbar-icon mr-lg-5" href="<?php echo mrcxy_get_theme_option('toolbar_icon_link'); ?>">
							<img src="<?php echo mrcxy_get_theme_option('toolbar_icon'); ?>">
						</a>
					<?php }?>
					<?php
						//顶栏标题
						$toolbar_title = mrcxy_get_theme_option('toolbar_title') == '' ? get_bloginfo('name') : mrcxy_get_theme_option('toolbar_title');
						if ($toolbar_title == '--hidden--'){
							$toolbar_title = '';
						}
					?>
					<a class="navbar-brand navbar-title" href="<?php bloginfo('url'); ?>"><?php echo $toolbar_title;?></a>
				</div>
				<div class="navbar-collapse collapse" id="navbar_global">
					<div class="navbar-collapse-header">
						<div class="row" style="display: none;">
							<div class="col-6 collapse-brand"></div>
							<div class="col-6 collapse-close">
								<button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbar_global" aria-controls="navbar_global" aria-expanded="false" aria-label="Toggle navigation">
									<span></span>
									<span></span>
								</button>
							</div>
						</div>
						<div class="input-group input-group-alternative">
							<div class="input-group-prepend">
								<span class="input-group-text"><i class="fa fa-search"></i></span>
							</div>
							<input id="navbar_search_input_mobile" aria-label="搜索" class="form-control" placeholder="搜索什么..." type="text" autocomplete="off">
						</div>
					</div>
					<?php
						/*顶栏菜单*/
						class toolbarMenuWalker extends Walker_Nav_Menu{
							public function start_lvl( &$output, $depth = 0, $args = array() ) {
								$indent = str_repeat("\t", $depth);
								$output .= "\n$indent<div class=\"dropdown-menu\">\n";
							}
							public function end_lvl( &$output, $depth = 0, $args = array() ) {
								$indent = str_repeat("\t", $depth);
								$output .= "\n$indent</div>\n";
							}
							public function start_el( &$output, $object, $depth = 0, $args = array(), $current_object_id = 0 ) {
								if ($depth == 0){
									$classes = empty($object -> classes) ? array() : (array) $object -> classes;
					$classes[] = 'nav-item';
					$classes = array_filter(array_map('sanitize_html_class', $classes));
					$nav_title = preg_replace('/^(\s*<i[^>]*><\/i>\s*)(.*)$/s', '$1<span class="nav-link-wave-text">$2</span>', $object -> title);
					if ($nav_title === $object -> title){
						$nav_title = '<span class="nav-link-wave-text">' . $object -> title . '</span>';
					}
					if ($args -> walker -> has_children == 1){
						$classes[] = 'dropdown';
										$output .= "\n
										<li class='" . esc_attr(implode(' ', array_unique($classes))) . "'>
											<a href='" . $object -> url . "' class='nav-link' data-toggle='dropdown' no-pjax onclick='return false;' title='" . $object -> description . "'>
										  		<i class='ni ni-book-bookmark d-lg-none'></i>
												<span class='nav-link-inner--text'>" . $nav_title . "</span>
										  </a>";
									}else{
										$output .= "\n
										<li class='" . esc_attr(implode(' ', array_unique($classes))) . "'>
											<a href='" . $object -> url . "' class='nav-link' target='" . $object -> target . "' title='" . $object -> description . "'>
										  		<i class='ni ni-book-bookmark d-lg-none'></i>
												<span class='nav-link-inner--text'>" . $nav_title . "</span>
										  </a>";
									}
								}else if ($depth == 1){
									$output .= "<a href='" . $object -> url . "' class='dropdown-item' target='" . $object -> target . "' title='" . $object -> description . "'>" . $object -> title . "</a>";
								}
							}
							public function end_el( &$output, $object, $depth = 0, $args = array(), $current_object_id = 0 ) {
								if ($depth == 0){
									$output .= "\n</li>";
								}
							}
						}
						if ( has_nav_menu('toolbar_menu') ){
							echo "<ul class='navbar-nav navbar-nav-hover align-items-lg-center'>";
							wp_nav_menu( array(
								'container'  => '',
								'theme_location'  => 'toolbar_menu',
								'items_wrap'  => '%3$s',
								'depth' => 0,
								'walker' => new toolbarMenuWalker()
							) );
							echo "</ul>";
						}
					?>
					<ul class="navbar-nav align-items-lg-center ml-lg-auto">
						<li id="navbar_search_container" class="nav-item">
							<button id="mrcxy_search_trigger" type="button" aria-haspopup="dialog" aria-controls="mrcxy_search_overlay" aria-label="<?php esc_attr_e('搜索', 'argon'); ?>">
								<i class="fa fa-search" aria-hidden="true"></i>
							</button>
						</li>
					</ul>
				</div>
				<div id="navbar_menu_mask" data-toggle="collapse" data-target="#navbar_global"></div>
				<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar_global" aria-controls="navbar_global" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon navbar-toggler-searcg-icon"></span>
				</button>
			</div>
		</nav>
	</header>
</div>
<div class="modal fade" id="argon_search_modal" tabindex="-1" role="dialog" aria-labelledby="" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-sm" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title"><?php _e('搜索', 'argon');?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<?php get_search_form(); ?>
			</div>
		</div>
	</div>
</div>
<div id="mrcxy_search_overlay" class="mrcxy-search-overlay" aria-hidden="true" inert>
	<div class="mrcxy-search-backdrop" data-mrcxy-search-close></div>
	<div class="mrcxy-search-panel" role="dialog" aria-modal="true" aria-labelledby="mrcxy_search_title">
		<div class="mrcxy-search-head">
			<div>
				<div id="mrcxy_search_title" class="mrcxy-search-title"><?php _e('搜索', 'argon');?></div>
				<div class="mrcxy-search-subtitle"><?php _e('输入关键词后回车搜索', 'argon');?></div>
			</div>
			<button class="mrcxy-search-close" type="button" data-mrcxy-search-close aria-label="关闭搜索">&times;</button>
		</div>
		<div class="mrcxy-search-box">
			<i class="fa fa-search" aria-hidden="true"></i>
			<input id="mrcxy_search_input" aria-labelledby="mrcxy_search_title" type="search" autocomplete="off" spellcheck="false" placeholder="<?php _e('搜索什么...', 'argon');?>" />
			<kbd>Enter</kbd>
		</div>
		<div class="mrcxy-search-hints">
			<span><kbd>Ctrl</kbd><kbd>K</kbd> / <kbd>⌘</kbd><kbd>K</kbd></span>
			<span><kbd>/</kbd></span>
			<span><kbd>Esc</kbd> <?php _e('关闭', 'argon');?></span>
		</div>
	</div>
</div>
<!--Banner-->
<section id="banner" class="banner section section-lg section-shaped">
	<div class="shape <?php echo mrcxy_get_theme_option('banner_background_hide_shapes') == 'true' ? '' : 'shape-style-1' ?> <?php echo mrcxy_get_theme_option('banner_background_color_type') == '' ? 'shape-primary' : mrcxy_get_theme_option('banner_background_color_type'); ?>">
		<span></span>
		<span></span>
		<span></span>
		<span></span>
		<span></span>
		<span></span>
		<span></span>
		<span></span>
		<span></span>
	</div>

	<?php
		$banner_title = mrcxy_get_theme_option('banner_title') == '' ? get_bloginfo('name') : mrcxy_get_theme_option('banner_title');
		$enable_banner_title_typing_effect = mrcxy_get_theme_option('enable_banner_title_typing_effect') != 'true' ? "false" : mrcxy_get_theme_option('enable_banner_title_typing_effect');
	?>
	<div id="banner_container" class="banner-container container text-center">
		<?php if ($enable_banner_title_typing_effect != "true"){?>
			<div class="banner-title text-white"><span class="banner-title-inner"><?php echo apply_filters('argon_banner_title_html', $banner_title); ?></span>
			<?php echo mrcxy_get_theme_option('banner_subtitle') == '' ? '' : '<span class="banner-subtitle d-block">' . mrcxy_get_theme_option('banner_subtitle') . '</span>'; ?></div>
		<?php } else {?>
			<div class="banner-title text-white" data-interval="<?php echo mrcxy_get_theme_option('banner_typing_effect_interval', 100); ?>"><span data-text="<?php echo $banner_title; ?>" class="banner-title-inner">&nbsp;</span>
			<?php echo mrcxy_get_theme_option('banner_subtitle') == '' ? '' : '<span data-text="' . mrcxy_get_theme_option('banner_subtitle') . '" class="banner-subtitle d-block">&nbsp;</span>'; ?></div>
		<?php }?>
	</div>
	<?php if (mrcxy_get_theme_option('banner_background_url') != '') { ?>
		<style>
			section.banner{
				background-image: url(<?php echo get_banner_background_url(); ?>) !important;
			}
		</style>
	<?php } ?>
	<?php if ($banner_size == 'fullscreen') { ?>
		<div class="cover-scroll-down">
			<i class="fa fa-angle-down" aria-hidden="true"></i>
		</div>
	<?php } ?>
</section>

<?php if (apply_filters('argon_page_background_url', mrcxy_get_theme_option('page_background_url')) != '') { ?>
	<style>
		<?php if (mrcxy_get_theme_option('page_background_banner_style', 'false') == 'transparent') { ?>
			#banner, #banner .shape {
				background: transparent !important;
			}
		<?php } ?>
		#content:before {
			content: '';
			display: block;
			position: fixed;
			left: 0;
			right: 0;
			top: 0;
			bottom: 0;
			z-index: -2;
			background: url(<?php echo apply_filters('argon_page_background_url', mrcxy_get_theme_option('page_background_url'));?>);
			background-position: center;
			background-size: cover;
			background-repeat: no-repeat;
			opacity: <?php echo (mrcxy_get_theme_option('page_background_opacity') == '' ? '1' : mrcxy_get_theme_option('page_background_opacity')); ?>;
			transition: opacity .5s ease;
		}
		html.darkmode #content:before{
			filter: brightness(0.65);
		}
		<?php if (apply_filters('argon_page_background_dark_url', mrcxy_get_theme_option('page_background_dark_url')) != '') { ?>
			#content:after {
				content: '';
				display: block;
				position: fixed;
				left: 0;
				right: 0;
				top: 0;
				bottom: 0;
				z-index: -2;
				background: url(<?php echo apply_filters('argon_page_background_dark_url', mrcxy_get_theme_option('page_background_dark_url'));?>);
				background-position: center;
				background-size: cover;
				background-repeat: no-repeat;
				opacity: 0;
				transition: opacity .5s ease;
			}
			html.darkmode #content:after {
				opacity: <?php echo (mrcxy_get_theme_option('page_background_opacity') == '' ? '1' : mrcxy_get_theme_option('page_background_opacity')); ?>;
			}
			html.darkmode #content:before {
				opacity: 0;
			}
		<?php } ?>
	</style>
<?php } ?>

<?php if (mrcxy_get_theme_option('show_toolbar_mask') == 'true') { ?>
	<style>
		#banner:after {
			content: '';
			width: 100vw;
			position: absolute;
			left: 0;
			top: 0;
			height: 120px;
			background: linear-gradient(180deg, rgba(0,0,0,0.25) 0%, rgba(0,0,0,0.15) 35%, rgba(0,0,0,0) 100%);
			display: block;
			z-index: -1;
		}
		.banner-title {
			text-shadow: 0 5px 15px rgba(0, 0, 0, .2);
		}
	</style>
<?php } ?>

<div id="float_action_buttons" class="float-action-buttons fabtns-unloaded">
	<button id="fabtn_toggle_sides" class="btn btn-icon btn-neutral fabtn shadow-sm" type="button" aria-hidden="true" tooltip-move-to-left="<?php _e('移至左侧', 'argon'); ?>" tooltip-move-to-right="<?php _e('移至右侧', 'argon'); ?>">
		<span class="btn-inner--icon fabtn-show-on-right"><i class="fa fa-caret-left"></i></span>
		<span class="btn-inner--icon fabtn-show-on-left"><i class="fa fa-caret-right"></i></span>
	</button>
	<button id="fabtn_back_to_top" class="btn btn-icon btn-neutral fabtn shadow-sm" type="button" aria-label="Back To Top" tooltip="<?php _e('回到顶部', 'argon'); ?>">
		<span class="btn-inner--icon"><i class="fa fa-angle-up"></i></span>
	</button>
	<button id="fabtn_go_to_comment" class="btn btn-icon btn-neutral fabtn shadow-sm d-none" type="button" <?php if (mrcxy_get_theme_option('fab_show_gotocomment_button') != 'true') echo " style='display: none;'";?> aria-label="Comment" tooltip="<?php _e('评论', 'argon'); ?>">
		<span class="btn-inner--icon"><i class="fa fa-comment-o"></i></span>
	</button>
	<button id="fabtn_toggle_darkmode" class="btn btn-icon btn-neutral fabtn shadow-sm" type="button" <?php if (mrcxy_get_theme_option('fab_show_darkmode_button') != 'true') echo " style='display: none;'";?> aria-label="Toggle Darkmode" tooltip-darkmode="<?php _e('夜间模式', 'argon'); ?>" tooltip-blackmode="<?php _e('暗黑模式', 'argon'); ?>" tooltip-lightmode="<?php _e('日间模式', 'argon'); ?>">
		<span class="btn-inner--icon"><i class="fa fa-moon-o"></i><i class='fa fa-lightbulb-o'></i></span>
	</button>
	<button id="fabtn_toggle_blog_settings_popup" class="btn btn-icon btn-neutral fabtn shadow-sm" type="button" <?php if (mrcxy_get_theme_option('fab_show_settings_button') == 'false') echo " style='display: none;'";?> aria-label="Open Blog Settings Menu" tooltip="<?php _e('设置', 'argon'); ?>">
		<span class="btn-inner--icon"><i class="fa fa-cog"></i></span>
	</button>
	<div id="fabtn_blog_settings_popup" class="card shadow-sm" style="opacity: 0;" aria-hidden="true">
		<div id="close_blog_settings"><i class="fa fa-close"></i></div>
		<div class="blog-setting-item mt-3">
			<div style="transform: translateY(-4px);"><div id="blog_setting_toggle_darkmode_and_amoledarkmode" tooltip-switch-to-darkmode="<?php _e('切换到夜间模式', 'argon'); ?>" tooltip-switch-to-blackmode="<?php _e('切换到暗黑模式', 'argon'); ?>"><span><?php _e('夜间模式', 'argon');?></span><span><?php _e('暗黑模式', 'argon');?></span></div></div>
			<div style="flex: 1;"></div>
			<label id="blog_setting_darkmode_switch" class="custom-toggle">
				<span class="custom-toggle-slider rounded-circle"></span>
			</label>
		</div>
		<div class="blog-setting-item mt-3">
			<div style="flex: 1;"><?php _e('字体', 'argon');?></div>
			<div>
				<button id="blog_setting_font_sans_serif" type="button" class="blog-setting-font btn btn-outline-primary blog-setting-selector-left">Sans Serif</button><button id="blog_setting_font_serif" type="button" class="blog-setting-font btn btn-outline-primary blog-setting-selector-right">Serif</button>
			</div>
		</div>
		<div class="blog-setting-item mt-3">
			<div style="flex: 1;"><?php _e('阴影', 'argon');?></div>
			<div>
				<button id="blog_setting_shadow_small" type="button" class="blog-setting-shadow btn btn-outline-primary blog-setting-selector-left"><?php _e('浅阴影', 'argon');?></button><button id="blog_setting_shadow_big" type="button" class="blog-setting-shadow btn btn-outline-primary blog-setting-selector-right"><?php _e('深阴影', 'argon');?></button>
			</div>
		</div>
		<div class="blog-setting-item mt-3 mb-3">
			<div style="flex: 1;"><?php _e('滤镜', 'argon');?></div>
			<div id="blog_setting_filters" class="ml-3">
				<button id="blog_setting_filter_off" type="button" class="blog-setting-filter-btn ml-0" filter-name="off"><?php _e('关闭', 'argon');?></button>
				<button id="blog_setting_filter_sunset" type="button" class="blog-setting-filter-btn" filter-name="sunset"><?php _e('日落', 'argon');?></button>
				<button id="blog_setting_filter_darkness" type="button" class="blog-setting-filter-btn" filter-name="darkness"><?php _e('暗化', 'argon');?></button>
				<button id="blog_setting_filter_grayscale" type="button" class="blog-setting-filter-btn" filter-name="grayscale"><?php _e('灰度', 'argon');?></button>
			</div>
		</div>
		<div class="blog-setting-item mb-3">
			<div id="blog_setting_card_radius_to_default" style="cursor: pointer;" tooltip="<?php _e('恢复默认', 'argon'); ?>"><?php _e('圆角', 'argon');?></div>
			<div style="flex: 1;margin-left: 20px;margin-right: 8px;transform: translateY(2px);">
				<div id="blog_setting_card_radius"></div>
			</div>
		</div>
		<?php if (mrcxy_get_theme_option('show_customize_theme_color_picker') != 'false') {?>
			<div class="blog-setting-item mt-1 mb-3">
				<div style="flex: 1;"><?php _e('主题色', 'argon');?></div>
				<div id="theme-color-picker" class="ml-3"></div>
			</div>
		<?php }?>
	</div>
	<button id="fabtn_reading_progress" class="btn btn-icon btn-neutral fabtn shadow-sm" type="button" aria-hidden="true" tooltip="<?php _e('阅读进度', 'argon'); ?>">
		<div id="fabtn_reading_progress_bar" style="width: 0%;"></div>
		<span id="fabtn_reading_progress_details">0%</span>
	</button>
</div>

<div id="content" class="site-content">
