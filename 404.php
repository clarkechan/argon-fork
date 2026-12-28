<?php
/**
 * 404 template for clarke-theme.
 *
 * Keeps the standard site chrome so missing URLs still feel like part of the blog.
 *
 * @package clarke-theme
 */

status_header( 404 );
nocache_headers();
get_header();
wp_enqueue_script( 'mrcxy-404-lottie-player', 'https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js', array(), null, true );

$recent_posts = get_posts(
	array(
		'numberposts' => 4,
		'post_status' => 'publish',
		'post_type'   => 'post',
	)
);
?>

<div class="page-information-card-container"></div>

<?php get_sidebar(); ?>

<div id="primary" class="content-area mrcxy-error-area">
	<main id="main" class="site-main mrcxy-error-main" role="main">
		<article class="mrcxy-error-card post card shadow-sm border-0" aria-labelledby="mrcxy-error-title">
			<div class="mrcxy-error-layout">
				<div class="mrcxy-error-content">
					<div class="mrcxy-error-eyebrow">404 / Not found</div>
					<h1 id="mrcxy-error-title" class="mrcxy-error-title">这页走丢了</h1>
					<p class="mrcxy-error-copy">可能是链接改了、文章被移动了，或者地址里混进了一个多余的字符。可以直接搜索，也可以从下面几个入口重新进来。</p>

					<form class="mrcxy-error-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
						<label class="sr-only" for="mrcxy-404-search">搜索站内文章</label>
						<div class="mrcxy-error-search-row">
							<span class="mrcxy-error-search-icon" aria-hidden="true"><i class="fa fa-search"></i></span>
							<input id="mrcxy-404-search" name="s" type="search" placeholder="搜索文章、关键词或专题" autocomplete="off">
							<button type="submit">搜索</button>
						</div>
					</form>

					<nav class="mrcxy-error-actions" aria-label="404 页面导航">
						<a class="mrcxy-error-action mrcxy-error-action-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><i class="fa fa-home" aria-hidden="true"></i><span>回到首页</span></a>
						<a class="mrcxy-error-action" href="<?php echo esc_url( home_url( '/time/' ) ); ?>"><i class="fa fa-clock-o" aria-hidden="true"></i><span>时间轴</span></a>
						<a class="mrcxy-error-action" href="<?php echo esc_url( home_url( '/idea/' ) ); ?>"><i class="fa fa-commenting-o" aria-hidden="true"></i><span>脑电波</span></a>
						<a class="mrcxy-error-action" href="<?php echo esc_url( home_url( '/category/ai/' ) ); ?>"><i class="fa fa-folder-open-o" aria-hidden="true"></i><span>AI 专题</span></a>
					</nav>
				</div>

				<div class="mrcxy-error-visual" aria-hidden="true">
					<lottie-player src="https://assets10.lottiefiles.com/packages/lf20_unlZRC.json" background="transparent" speed="1" loop autoplay></lottie-player>
					<div class="mrcxy-error-watermark">404</div>
				</div>
			</div>

			<?php if ( $recent_posts ) : ?>
				<section class="mrcxy-error-recent" aria-labelledby="mrcxy-error-recent-title">
					<h2 id="mrcxy-error-recent-title">最近文章</h2>
					<ul>
						<?php foreach ( $recent_posts as $recent_post ) : ?>
							<li><a href="<?php echo esc_url( get_permalink( $recent_post ) ); ?>"><?php echo esc_html( get_the_title( $recent_post ) ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endif; ?>
		</article>

<?php get_footer();
