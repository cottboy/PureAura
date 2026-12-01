<!-- impeccable:product-schema 1 -->

# Product

## Platform

web

## Stack

WordPress 6.3+ 主题，PHP 7.4+，HTML/CSS，原生 JavaScript。样式集中在 `style.css`，脚本为 `assets/main.js`，不依赖前端框架或外部资源。

## Product Purpose

PureAura 是一个以阅读为核心的 WordPress 中文博客主题。它提供首页、文章页、独立页面、搜索、归档、分类、标签、评论和 404 页面，用安静、克制的单栏界面呈现文章。

## Positioning

PureAura 的差异不在于复杂功能，而在于低干扰的阅读体验：暖米白底色、衬线标题、充分留白、细线分隔和有限的茶绿点缀。博客的受众定位、内容定位和运营方向暂未确定。

## Operating Context

项目是自建 WordPress 博客，当前使用中文界面。现有内容分类包括影像笔记、旅行见闻、生活随笔和阅读思考；这些是当前站点内容，不代表已经确定的长期内容策略。

## Capabilities and Constraints

- 不加载 Google Fonts、CDN、Font Awesome、Bootstrap、jQuery 或其他外部前端资源。
- 字体使用系统字体栈，图标使用手写内联 SVG。
- 顶部导航必须使用 WordPress 后台菜单，支持子菜单；手机端保持横向滚动，不使用汉堡抽屉。
- 首页和文章页均为单栏，全站无侧边栏。
- 文章列表不使用卡片；内容之间主要用留白和 1px 细线分隔。
- 文章正文最大宽度为 680px，页面容器最大宽度为 1120px，两侧至少保留 24px。
- 特色图使用 `pureaura-thumb`，登记尺寸为 480×480 正方形裁剪。
- 评论使用 WordPress 原生评论。
- 所有主题界面文字使用 `pureaura` 文字域名和翻译函数，原文为简体中文；保留语言包加载机制和空白模板，后续可直接增加其它语言。
- 动态输出按文本、属性、网址和富文本分别转义。
- 玻璃效果只允许出现在滚动后的顶部导航和回到顶部按钮。
- 动画仅使用 0.2s ease 的颜色或透明度过渡，并尊重系统的减少动画设置。

## Brand Commitments

- 主题显示名和目录名均为 PureAura。
- 当前站点副标题为“记录光影、远方与日常的安静片刻”。
- 视觉必须保持简约、小清新、杂志感、浅色、留白多、安静且不喧哗。
- 不使用渐变、大色块、装饰性贴纸、插图、轮播、弹窗、公告条或悬浮广告。

## Evidence on Hand

- 已实现的 WordPress 主题文件与多语言空白模板。
- 可运行的本地 WordPress 测试站。
- 已通过 PHP 语法检查、JavaScript 语法检查和桌面/手机浏览器实测。
- 已确认评论、404、搜索、分类、RSS 和导航等界面显示中文。

## Open Decisions

- 主要读者：未确定，用户明确表示暂不讨论。
- 读者希望获得的收获：未确定。
- 长期内容原则、更新频率和运营目标：未确定。
