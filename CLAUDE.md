# argon 主题维护规则
- WordPress 7.0.1 + PHP 8.2.26，Docker 部署，原作者已停更，本目录是 fork 自维护
- 工作分支 dev，stable 是原版快照，禁止动 stable
- 每个独立改动一个 commit，改完 push 到 origin
- PHP 改完跑 docker exec wordpress_wordpress_1 php -l <容器内文件路径> 检查语法
- 主题用 PJAX，任何 JS 改动必须兼容两种进入方式：直接访问 + PJAX 跳转
- 清缓存：docker exec wordpress_wordpress_1 wp cache flush --allow-root
- 禁止操作：rm -rf、改数据库、动 wp-config.php
