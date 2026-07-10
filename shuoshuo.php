<?php
/*
Template Name: 说说
*/
// 使用 WP_Query 替代过时的 query_posts()
$shuoshuo_query = new WP_Query(array(
	'post_type' => 'shuoshuo',
	'post_status' => 'publish',
	'posts_per_page' => -1
));
?>

<?php get_header(); ?>

<div class="page-information-card-container">
	<div class="page-information-card card bg-gradient-secondary shadow-lg border-0">
		<div class="card-body">
			<h3 class="text-black"><?php _e('脑电波', 'argon');?></h3>
			<?php if (the_archive_description() != ''){ ?>
				<p class="text-black mt-3">
					<?php the_archive_description(); ?>
				</p>
			<?php } ?>
			<p class="text-black mt-3 mb-0 opacity-8">
				<i class="fa fa-bolt"></i>
				<?php echo wp_count_posts('shuoshuo','') -> publish; ?> <?php _e('条脑电波', 'argon');?>
			</p>
		</div>
	</div>
</div>

<?php get_sidebar(); ?>

<div id="primary" class="content-area">
	<main id="main" class="site-main" role="main">
	<?php if ( $shuoshuo_query->have_posts() ) : ?>
		<?php
			while ( $shuoshuo_query->have_posts() ) :
				$shuoshuo_query->the_post();
				get_template_part( 'template-parts/content', 'shuoshuo' );
			endwhile;
			wp_reset_postdata();
		?>
		<?php
			echo get_argon_formatted_paginate_links_for_all_platforms();
		?>
		<?php
	else :
		get_template_part( 'template-parts/content', 'none-tag' );
	endif;
	?>

<?php get_footer(); ?>
