# Clarke Theme

一个在 [Argon](https://github.com/solstice23/argon-theme) 基础上二次开发的 WordPress 主题，当前用于 [www.mrcxy.com](https://www.mrcxy.com/)。Argon 原项目已停止更新，本仓库是独立维护的个人分支。

![screenshot](screenshot.png)

## 主要特性

- **日间 / 夜间双配色**：按时间（22:00–7:00）自动切换，也可跟随系统或默认固定；前台按钮可随时手动切换
- **PJAX 无刷新导航**：页面切换、侧栏、目录、评论、搜索状态都会同步更新
- **阅读体验**：文章目录、代码高亮与全屏、图片灯箱、数学公式、评论表情与验证码
- **搜索**：`Ctrl + K` / `Ctrl + F` 呼出搜索面板
- **主题设置页**：后台「Clarke Theme」菜单可配置主题色、卡片圆角与阴影、布局、夜间模式、页头页尾内容等
- **GitHub 更新**：通过 GitHub Releases 检查新版本，并接入 WordPress 主题自动更新
  - 后台「检测更新源」显示为 GitHub Releases；“关闭上游更新检查”仅指 Argon 原始上游，不会关闭 Clarke Theme 的 GitHub 更新

## 环境要求

- WordPress 7.x（开发环境 7.2）
- PHP 8.2+（开发环境 8.3）
- 不依赖额外插件，样式与脚本均从主题目录加载

## 安装

**方式一：上传主题包**

下载 [Releases](https://github.com/clarkechan/argon-fork/releases/latest) 中的 `clarke-theme.zip`，在 WordPress 后台「外观 → 主题 → 上传主题」安装并启用。

**方式二：Git 部署**

```bash
cd wp-content/themes
git clone https://github.com/clarkechan/argon-fork.git clarke-theme
```

## 更新

主题通过 GitHub Releases 检查更新：

1. 在 `style.css` 头部更新 `Version`
2. 推送 `vX.Y.Z` 标签，GitHub Actions 会自动打包并发布 `clarke-theme.zip`
3. WordPress 定时检查更新并自动安装新版本

也可以在后台「外观 → 主题」中手动点击「立即更新」。更新包根目录为 `clarke-theme/`，版本号取自 `style.css` 的 `Version` 字段。

## 目录结构

```
├── assets/                 # 样式、脚本、字体、图片等静态资源
├── gutenberg/              # 区块编辑器相关
├── languages/              # 翻译文件
├── stickers/               # 表情贴纸
├── template-parts/         # 文章列表 / 文章内容等模板片段
├── theme-update-checker/   # 旧版更新检查库（当前更新由 inc/github-update.php 处理）
├── functions.php           # 主题核心函数与钩子入口
├── settings.php            # 「Clarke Theme」后台设置页
├── style.css               # 主样式表与主题头信息
└── README.md
```

## 开发

- 主题使用 PJAX，JS 改动需同时兼容直接访问和 PJAX 跳转两种进入方式
- 修改 PHP 后检查语法，例如：

  ```bash
  php -l functions.php
  ```

- 提交前保持现有选项的 key 不变（`mrcxy_*` 与 `argon_*` 兼容层），避免已有站点设置丢失

## 致谢与许可

- 基于 [Argon Theme](https://github.com/solstice23/argon-theme)（作者 solstice23）开发
- 随附的 `theme-update-checker` 为 [Plugin Update Checker](https://github.com/YahnisElsts/plugin-update-checker)（MIT）
- 本项目以 GNU General Public License v3.0 发布，详见 [LICENSE](LICENSE)
