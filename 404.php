<!DOCTYPE html>
<html>
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
	<link href="<?php bloginfo('template_url'); ?>/assets/vendor/nucleo/css/nucleo.css" rel="stylesheet">
	<link href="<?php bloginfo('template_url'); ?>/assets/vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet">
	<link type="text/css" href="<?php bloginfo('template_url'); ?>/assets/css/argon.min.css" rel="stylesheet">
	<script src="<?php bloginfo('template_url'); ?>/assets/vendor/jquery/jquery.min.js"></script>
	<script src="<?php bloginfo('template_url'); ?>/assets/vendor/bootstrap/bootstrap.min.js"></script>
	<script src="<?php bloginfo('template_url'); ?>/assets/js/argon.min.js"></script>
	<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
	<title><?php _e("404 - Page Not Found", "argon"); ?></title>
</head>
<body>
	<div class="position-relative">
		<section class="section section-lg section-shaped" style="height: 100vh; background-color: #ffffff; display: flex; flex-direction: column; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);">
			
			<!-- Lottie 动画，调整大小为 400px -->
			<lottie-player 
				src="https://assets10.lottiefiles.com/packages/lf20_unlZRC.json" 
				background="transparent"  
				speed="1"  
				style="width: 350px; height: 350px;" 
				loop 
				autoplay>
			</lottie-player>

			<!-- 错误提示文字 -->
			<div class="text-center mt-4">
				<h3 style="font-weight: 700; color: #333; font-size: 24px;">无法找到该页面</h3>
				<p style="color: #666; font-size: 16px;">请尝试使用以下选项</p>
			</div>

			<!-- 按钮 -->
			<div class="btn-wrapper mt-4">
				<a href="javascript:window.history.back(-1);" ondragstart="return false;" class="btn btn-info btn-icon mb-3 mb-sm-0" style="padding: 10px 20px; font-size: 16px; border-radius: 8px;">
					<span class="btn-inner--icon"><i class="fa fa-chevron-left"></i></span>
					<span class="btn-inner--text"><?php _e("返回上一页", "argon"); ?></span>
				</a>
				<a href="<?php bloginfo('url'); ?>" class="btn btn-white btn-icon mb-3 mb-sm-0" style="padding: 10px 20px; font-size: 16px; border-radius: 8px; color: #333; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
					<span class="btn-inner--icon"><i class="fa fa-home"></i></span>
					<span class="btn-inner--text"><?php _e("回到首页", "argon"); ?></span>
				</a>
			</div>

		</section>
	</div>
</body>
</html>

<style>
	body {
		overflow: hidden;
		background-color: #ffffff;
	}
	.section-shaped {
		background-color: #ffffff;
		box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); /* 添加整体阴影 */
		padding: 20px;
		border-radius: 12px; /* 轻微圆角效果 */
	}
	.text-center h3 {
		font-weight: 700;
		color: #333;
		margin: 0;
		font-size: 24px;
	}
	.text-center p {
		color: #666;
		margin: 0;
		font-size: 16px;
	}
	.btn-wrapper {
		display: flex;
		gap: 15px;
	}
	.btn {
		box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* 按钮阴影 */
		transition: transform 0.2s, box-shadow 0.2s;
	}
	.btn:hover {
		transform: translateY(-3px); /* 悬停上移效果 */
		box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
	}
	.btn-info {
		background-color: #17a2b8;
		border-color: #17a2b8;
		color: #fff;
	}
	.btn-white {
		background-color: #fff;
		border-color: #ddd;
		color: #333;
	}
</style>
