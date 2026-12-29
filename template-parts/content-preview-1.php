<article class="post card bg-white shadow-sm border-0 <?php if (mrcxy_get_theme_option('enable_into_article_animation') == 'true'){echo 'post-preview';} ?>" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="post-header text-center<?php if (argon_has_post_thumbnail()){echo " post-header-with-thumbnail";}?>">
		<?php
			if (argon_has_post_thumbnail()){
				$thumbnail_url = argon_get_post_thumbnail();
				if (mrcxy_get_theme_option('enable_lazyload') != 'false'){
					echo "<img class='post-thumbnail lazyload' src='data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAABBJREFUeNpi+P//PwNAgAEACPwC/tuiTRYAAAAASUVORK5CYII=' data-original='" . $thumbnail_url . "' alt='thumbnail' style='opacity: 0;'></img>";
				}else{
					echo "<img class='post-thumbnail' src='" . $thumbnail_url . "'></img>";
				}				
				echo "<div class='post-header-text-container'>";
			}
		?>
		<?php if (is_home()) : ?>
			<h2 class="mrcxy-entry-heading"><a class="post-title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<div class="post-meta mrcxy-byline">
				<?php
				global $post;
				$fields = explode('|', mrcxy_get_theme_option('article_meta', 'time|views|comments|categories'));
				if (is_sticky() && !is_paged()) { echo get_article_meta('sticky'); }
				if (post_password_required()) { echo get_article_meta('needpassword'); }
				if (in_array('categories', $fields, true) && get_the_category()) { echo get_article_meta('categories'); }
				if (!post_password_required() && mrcxy_get_theme_option('show_readingtime') != 'false' && !is_readingtime_meta_hidden()) {
					$full_text = apply_filters('the_content', preg_replace('/<!--more(.*?)-->/', '', $post->post_content));
					$minutes = get_reading_time(get_article_words(apply_filters('argon_html_before_wordcount', $full_text)));
					echo '<span class="post-meta-detail">' . esc_html($minutes) . '</span>';
				}
				if (in_array('time', $fields, true)) {
					echo '<time class="post-meta-detail" datetime="' . esc_attr(get_the_time('c')) . '">' . esc_html(get_the_time('Y-m-d')) . '</time>';
				}
				?>
			</div>
		<?php else : ?>
		<a class="post-title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		<div class="post-meta">
			<?php
				$metaList = explode('|', mrcxy_get_theme_option('article_meta', 'time|views|comments|categories'));
				if (is_sticky() && is_home() && ! is_paged()){
					array_unshift($metaList, "sticky");
				}
				if (post_password_required()){
					array_unshift($metaList, "needpassword");
				}
				for ($i = 0; $i < count($metaList); $i++){
					if ($i > 0){
						echo ' <div class="post-meta-devide">|</div> ';
					}
					echo get_article_meta($metaList[$i]);
				}
			?>
			<?php
				global $post;
				$post_content_full = apply_filters('the_content', preg_replace( '<!--more(.*?)-->', '', $post -> post_content));
				$post_content_with_more = apply_filters('the_content', $post -> post_content);
			?>
			<?php if (!post_password_required() && mrcxy_get_theme_option('show_readingtime') != "false" && is_readingtime_meta_hidden() == False) {
				echo get_article_reading_time_meta($post_content_full);
			} ?>
		</div>
		<?php endif; ?>
		<?php
			if (has_post_thumbnail()){
				echo "</div>";
			}
		?>
	</header>

	<?php
		$trim_words_count = mrcxy_get_theme_option('trim_words_count', 175);
	?>
	<?php if ($trim_words_count > 0){ ?>
		<div class="post-content" onclick="if (!event.target.closest('a, button, input, textarea, select, label') && !window.getSelection().toString()) pjaxNavigate('<?php the_permalink(); ?>')" style="cursor: pointer">
			<?php
				if (mrcxy_get_theme_option('hide_shortcode_in_preview') == 'true'){
					$preview = wp_trim_words(do_shortcode(get_the_content('...')), $trim_words_count);
				}else{
					$preview = wp_trim_words(get_the_content('...'), $trim_words_count);
				}
				if (post_password_required()){
					$preview = __("这篇文章受密码保护，输入密码才能阅读", 'argon');
				}
				if ($preview == ""){
					$preview = __("这篇文章没有摘要", 'argon');
				}
				if ($post -> post_excerpt){
					$preview = $post -> post_excerpt;
				}
				echo $preview;
			?>
		</div>
	<?php
		}
	?>

	<?php if (!is_home() && has_tag()) { ?>
		<div class="post-tags">
			<i class="fa fa-tags" aria-hidden="true"></i>
			<?php
				$tags = get_the_tags();
				foreach ($tags as $tag) {
					echo "<a href='" . get_category_link($tag -> term_id) . "' target='_self' class='tag badge badge-secondary post-meta-detail-tag'>" . $tag -> name . "</a>";
				}
			?>
		</div>
	<?php } ?>
</article>