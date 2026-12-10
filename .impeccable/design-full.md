---
name: PureAura
description: 记录光影、远方与日常的安静片刻
colors:
  bg: "#FAF8F3"
  text: "#2B2A27"
  text-muted: "#6F6B63"
  line: "#E6E2D8"
  accent: "#7E9A80"
  accent-ink: "#526B54"
  accent-hover: "#3F553F"
  accent-soft: "#EDF1EA"
  code-bg: "#F1EEE5"
  white: "#FFFFFF"
typography:
  display:
    fontFamily: 'Georgia, "Nimbus Roman", "Songti SC", "SimSun", "Noto Serif CJK SC", serif'
    fontSize: "clamp(2rem, 5vw, 3.25rem)"
    fontWeight: 400
    lineHeight: 1.2
  headline:
    fontFamily: 'Georgia, "Nimbus Roman", "Songti SC", "SimSun", "Noto Serif CJK SC", serif'
    fontSize: "clamp(1.75rem, 4vw, 2.75rem)"
    fontWeight: 400
    lineHeight: 1.25
  title:
    fontFamily: 'Georgia, "Nimbus Roman", "Songti SC", "SimSun", "Noto Serif CJK SC", serif'
    fontSize: "1.25rem"
    fontWeight: 400
    lineHeight: 1.4
  body:
    fontFamily: 'system-ui, -apple-system, "PingFang SC", "Hiragino Sans GB", "Microsoft YaHei", "Noto Sans CJK SC", sans-serif'
    fontSize: "17px"
    fontWeight: 400
    lineHeight: 1.9
  label:
    fontFamily: 'system-ui, -apple-system, "PingFang SC", "Hiragino Sans GB", "Microsoft YaHei", "Noto Sans CJK SC", sans-serif'
    fontSize: "0.8125rem"
    fontWeight: 400
    lineHeight: 1.2
    letterSpacing: "0.02em"
  nav:
    fontFamily: 'system-ui, -apple-system, "PingFang SC", "Hiragino Sans GB", "Microsoft YaHei", "Noto Sans CJK SC", sans-serif'
    fontSize: "0.9375rem"
    fontWeight: 400
    lineHeight: 1.2
  code:
    fontFamily: 'ui-monospace, "SF Mono", Consolas, "Courier New", monospace'
    fontSize: "0.875rem"
    fontWeight: 400
    lineHeight: 1.7
rounded:
  inline-code: "4px"
  image: "6px"
  code: "8px"
  input: "12px"
  menu: "12px"
  menu-item: "8px"
  pill: "999px"
  circle: "50%"
  square: "0px"
spacing:
  "1": "8px"
  "2": "16px"
  "3": "24px"
  "4": "32px"
  "5": "40px"
  "6": "48px"
  "7": "56px"
  "8": "64px"
  "10": "80px"
  "12": "96px"
  "14": "112px"
  intro-bottom: "72px"
components:
  button-submit:
    backgroundColor: "transparent"
    textColor: "{colors.accent-ink}"
    typography: "{typography.body}"
    rounded: "{rounded.pill}"
    padding: "0px 24px"
    height: "48px"
  button-submit-hover:
    backgroundColor: "{colors.accent-soft}"
    textColor: "{colors.accent-hover}"
    typography: "{typography.body}"
    rounded: "{rounded.pill}"
    padding: "0px 24px"
    height: "48px"
  category-chip:
    backgroundColor: "transparent"
    textColor: "{colors.accent-ink}"
    typography: "{typography.label}"
    rounded: "{rounded.pill}"
    padding: "8px 24px"
    height: "24px"
  category-chip-hover:
    backgroundColor: "{colors.accent-soft}"
    textColor: "{colors.accent-hover}"
    typography: "{typography.label}"
    rounded: "{rounded.pill}"
    padding: "8px 24px"
    height: "24px"
  input-text:
    backgroundColor: "transparent"
    textColor: "{colors.text}"
    typography: "{typography.body}"
    rounded: "{rounded.input}"
    cornerShape: "squircle"
    padding: "8px"
    height: "48px"
    width: "100%"
  textarea:
    backgroundColor: "transparent"
    textColor: "{colors.text}"
    typography: "{typography.body}"
    rounded: "{rounded.input}"
    cornerShape: "squircle"
    padding: "8px"
    height: "192px"
    width: "100%"
  nav-link:
    backgroundColor: "transparent"
    textColor: "{colors.text}"
    typography: "{typography.nav}"
    rounded: "{rounded.square}"
    padding: "8px 0"
  post-list-item:
    backgroundColor: "transparent"
    textColor: "{colors.text}"
    rounded: "{rounded.square}"
    padding: "32px 0"
    width: "100%"
  pagination-current:
    backgroundColor: "{colors.accent}"
    textColor: "{colors.white}"
    typography: "{typography.label}"
    rounded: "{rounded.pill}"
    padding: "0 8px"
    height: "40px"
    width: "40px"
  back-to-top:
    backgroundColor: "{colors.bg}"
    textColor: "{colors.text}"
    rounded: "{rounded.circle}"
    padding: "0"
    height: "44px"
    width: "44px"
  comment:
    backgroundColor: "transparent"
    textColor: "{colors.text}"
    rounded: "{rounded.square}"
    padding: "32px 0"
    width: "100%"
---

# Design System: PureAura

## Overview

**Creative North Star: "静谧杂志页"**

PureAura 像一页排版克制的杂志：暖米白纸张承载深灰文字，宋体标题建立节奏，茶绿只出现在少量标签、图标和细线上。页面不靠卡片、阴影或装饰吸引注意，而靠留白、图片和清晰的内容层次让读者自然向下阅读。

整体气质安静、浅色、疏松且不喧哗。首页与文章页保持单栏，正文宽度受控，移动端优先保证可读性和可操作性。全站不使用玻璃或模糊，层级只靠纸色、细线、留白和一处菜单投影表达。

**Key Characteristics:**
- 暖米白底、深灰字、少量茶绿点缀。
- 宋体标题配系统无衬线正文，标题字重保持 400–500。
- 大留白、单栏阅读、细线分隔、无卡片。
- 桌面下拉子菜单，手机汉堡按钮展开整列菜单。
- 全站不使用玻璃或模糊，浮层一律使用暖米白实底。

## Colors

**The Quiet Accent Rule.** 茶绿只用于标签、图标、当前分页和少量状态反馈；不铺大色块，不做渐变。

### Primary
- **茶绿** (`accent`)：标签描边、导航下划线、当前分页底和回到顶部悬停。
- **深茶绿** (`accent-ink`)：正文链接、分类文字、焦点轮廓和控件选中色。
- **深茶绿悬停** (`accent-hover`)：链接与控件悬停时进一步加深。
- **淡茶绿** (`accent-soft`)：图片占位、分类悬停底、按钮悬停底。
- **选中茶绿** (`selection`)：选中文字的底色，比淡茶绿深一点，好认出选到哪一行，又不抢正文。

### Neutral
- **暖米白** (`bg`)：全站页面底、滚动后的顶栏、下拉菜单面板和回到顶部按钮底。
- **深灰** (`text`)：标题与正文。
- **暖灰** (`text-muted`)：日期、摘要、图注和表单标签。
- **细线灰** (`line`)：分隔线、输入框和表格横线。
- **代码米色** (`code-bg`)：行内代码与代码块底。
- **纯白** (`white`)：当前分页文字。

### Named Rules
**The Warm Paper Rule.** 页面底始终使用暖米白，不使用纯白页面或纯黑正文。

## Typography

**Display Font:** 宋体风格系统栈，以 Georgia 与中文宋体回退。
**Body Font:** 系统无衬线字体栈，以 system-ui 与中文系统字体回退。
**Label/Mono Font:** 标签使用正文无衬线栈；代码使用 ui-monospace 系统等宽栈。

**Character:** 标题有书页感但不厚重，正文以系统字体保证中文清晰度。所有标题限制在 400–500 字重，避免粗黑破坏安静气质。

### Hierarchy
- **Display**（400，`clamp(2rem, 5vw, 3.25rem)`，1.2）：首页招呼语。
- **Headline**（400，`clamp(1.75rem, 4vw, 2.75rem)`，1.25）：文章标题与 404 主句。
- **Title**（400，1.25rem，1.4）：文章列表标题；640px 以下为 1.125rem。
- **Body**（400，17px，1.9）：文章正文，最大宽度 680px。
- **Label**（400，0.8125rem，1.2，字距 0.02em）：日期、分类、元信息和表单标签。
- **Code**（400，0.875rem，1.7）：行内代码与代码块。

### Named Rules
**The Serif Restraint Rule.** 标题只使用宋体栈与 400–500 字重，不使用粗黑、渐变文字或装饰性字体。

## Layout

页面容器最大宽度 1120px，两侧至少留 24px；文章、独立页和评论正文最大宽度 680px 并居中。首页介绍和文章列表（含分类、标签、作者、日期归档与搜索结果）同样是这个 680px 居中列，列里的文字仍靠左读，子页标题上方留 64px；站点介绍只在首页显示，子页不显示。首页招呼语上方留 112px、下方留 72px，副标题与标题间距 24px。文章列表每项上下各 32px，条目之间只用 1px 细线分隔。

列表采用“左图右文”网格：桌面缩略图 160px、间距 32px；1023px 以下缩略图 128px；639px 以下缩略图 88px、间距 16px并隐藏摘要。任何宽度都不允许页面横向滚动；代码、表格和手机导航只在自身内部滚动。

主导航在 719px 以下收进顶栏右侧的汉堡按钮，点击后在顶栏下方展开整列菜单，子菜单在面板内点击展开；任何宽度都不需要横向滑动菜单。子菜单在桌面悬停或键盘聚焦时下拉。减少动画偏好下关闭平滑滚动和过渡。

页面底部垫着一层茶绿色海浪，浪面上压着一个沿底边裁开的巨大 PureAura 字样（宽过 1440px 时高 320px，窄于 1440px 时按波浪图的宽高比例同比变矮，所以手机上同样扁平，比例和桌面一致）；海浪层定死在视口底部、正文纸层盖在它上面，纸层后面留一块等高空位，滚动到页面末尾时纸层上滑，海浪和字样从下面慢慢露出来；滑过头弹性往上拖时只拉动纸层，波浪仍贴着底边不动，海浪露出来时回到顶部按钮跟着纸层下边往上抬，停在海浪上方不遮挡图案。这一层只是装饰，没有版权文字和 RSS 入口。

## Elevation & Depth

**The Flat-By-Default Rule.** 所有内容默认无阴影、无卡片。层级由留白、1px 细线、文字大小和少量底色表达。

全站不使用玻璃或模糊。顶部导航滚动超过 40px 后换成暖米白纸色底并显示 1px 底部细线；回到顶部按钮同样在滚动超过 40px 后淡入，使用暖米白实底与 1px 细线描边。阴影只允许一处：桌面子菜单面板用它把自己从页面上托起来。

## Shapes

图片圆角 6px，代码块圆角 8px，行内代码圆角 4px，桌面子菜单面板圆角 12px、菜单项圆角 8px，标签与按钮圆角 999px，回到顶部、评论头像与作者头像为圆形。图片、代码、输入框、下拉面板这类方圆角统一采用连续曲率（超椭圆 squircle），过渡顺滑、整体仍保持方形；胶囊按钮和圆形头像保持普通圆弧；不支持的浏览器回退为普通圆角。分隔线和其余容器保持直角。引用块只用左侧 2px 茶绿竖线，不使用斜体。

## Components

### Buttons
- **Shape:** 胶囊形（999px），无阴影。
- **Primary:** 透明底、深茶绿文字、茶绿 1px 描边，内边距 8px 24px。
- **Hover / Focus:** 悬停填充淡茶绿并加深文字；焦点使用 2px 深茶绿轮廓。

### 正文插入内容
- **按钮与文件下载:** 编辑器插入的按钮块和文件下载按钮与评论提交按钮同款，透明底、茶绿 1px 描边、胶囊形，悬停填充淡茶绿；作者自己选了颜色的按钮保留所选颜色，只统一形状与点击区域。
- **代码:** 代码块保持代码米色底与 8px 圆角，上下留白比左右略小以抵消行高空隙、四边视觉一样宽，被引用包住的代码块不显示引用竖线；选中文字在代码里和普通正文共用选中茶绿底；右上角是两个方块叠在一起的灰色复制图标本身，没有圆圈背景和边框，它浮进代码块占掉右上角一个角、不给它额外留空位，代码碰到按钮就绕到下一行（长代码行在装了按钮的块里折行收在块里）（无文字，说明在标签与悬停提示里），复制成功后短暂换成对勾图标，剪贴板接口不可用时走临时文本框兜底；诗句和预格式化文字不是代码，不加这个按钮。
- **其余插入内容:** 列表标记为深茶绿，大引用用上下细线与居中衬线字，表格表头用淡茶绿、斑马纹用代码米色，图库与图文图片不重复留空，视频与嵌入框与图片同圆角；折叠内容标题右侧是自绘小箭头，展开收起时内容平滑变高，分隔线照旧用细线；搜索框和顶部搜索层合并选择器共用同一套输入框与胶囊按钮样式（改一处两边都变，系统给外壳的白底去掉）；下拉选择由脚本换成主题自己的按钮加选项面板（纸色底、菜单同款圆角与阴影、展开时轻轻落下淡入，悬停/键盘停留项走淡茶绿底（选项行四边内边距一致、圆角带连续曲率，按钮点中或展开时边框跟输入框一样加深）、选中项只用深绿字加小对勾不铺底色），原生下拉藏起来只管存值和发改动通知，无脚本时回退到自绘箭头的原生下拉；最新文章标题与小号灰日期同行，日期占固定宽的列上下对齐；联系表单的输入框和提交按钮套用主题既有的细线边框、12px 输入框圆角与胶囊按钮，勾选框与评论区同为 16px；文章内分页与列表分页共用同一套页码标记并由同一取法决定显示（上一页、下一页、首尾与当前页附近页码加省略号）。

### Chips
- **Style:** 透明底、深茶绿文字、茶绿 1px 描边，胶囊形。
- **State:** 悬停填充淡茶绿；只用于分类标签，不做装饰贴纸。

### Cards / Containers
- **Corner Style:** 直角。
- **Background:** 内容容器透明；图片占位与代码块使用指定浅底。
- **Shadow Strategy:** 无阴影。
- **Border:** 只用 1px 分隔线，不用完整卡片边框。
- **Internal Padding:** 遵循 8px 间距节奏。

### Inputs / Fields
- **Style:** 透明底、1px 细线灰描边、圆角 12px 且为连续曲率（超椭圆 squircle），最小高度 48px；文本域最小高度 192px。
- **Focus:** 描边变为茶绿，不再显示额外焦点轮廓。
- **Checkbox:** 16px 方形，与标签首行垂直居中，使用深茶绿选中色。

### Comments
- **Layout:** 左边圆形头像，右边一列从上到下依次放名称、内容和底部一行操作；头像与右列间隔 16px，桌面头像 48px、手机 40px。子回复在父评论下方缩进（桌面 24px、手机 16px），套用同一摆法。
- **Text:** 名称 15px、稍粗、深灰，有网址时可点击，悬停变深茶绿；待审核提示放在名称和内容之间，用暖灰小字。内容 15px、行高 1.7。底部一行是时间和回复：时间按“年-月-日 时:分”显示，与回复同为 13px 暖灰，悬停变深茶绿；能编辑时“编辑”也跟在这一行。每条评论之间用 1px 细线分隔。
- **引用类评论:** 引用和追踪引用没有头像和回复按钮，整行用暖灰小字显示来源与引用内容，不占头像那一列。
- **Don't:** 不放点赞、踩或身份徽章一类博客里没有的数据和假按钮；颜色保持主题原色，不照搬其它站点的名称粉色。

### Navigation
- **Style:** 左侧站点名称或图片标识，右侧后台菜单加一个搜索按钮，手机端再加一个汉堡按钮；链接 15px，悬停变深茶绿并出现 1px 茶绿下划线。
- **Submenu:** 桌面为纸色浮层面板，左缘与父项文字左缘对齐，面板内每项悬停显示淡茶绿圆角底；父项带方向箭头，可继续展开多级：默认向右弹出，右侧空间不够时翻到左边，箭头跟着方向指向右或左；面板之间留 5px 间隙并用透明区域接住鼠标，移入子面板时不会误收起。子菜单宽度随内容收紧，左右内边距一致。手机端改为汉堡按钮展开的整列面板，菜单项之间不加横线；子菜单缩进并带一道竖向细线，文字用暖灰，点击父项时整段平滑推开（0.2s ease），收起时高度归零，且只折叠该项以下层级、保留上级展开；支持鼠标、键盘、触屏与 Escape 关闭。
- **Active / Current:** 保持文字色，不增加药丸底或粗体。

### Signature Components
- **文章列表行:** 首页、各归档与搜索结果共用同一份排法。左正方形图片和右标题可以进文章，底部一行左边时间只是文字、右边的头像加作者可以进作者页；右边整列在图片高度里上下居中，标题下是按这一列实际宽度排满的两行摘要，摘要与底部一行之间留 24px。无底色、无边框、无阴影。
- **文章编辑入口:** 文章页标题下的信息行末尾，用「·」接一个「编辑」链接，样式与评论下方的编辑按钮一致；由 WordPress 按当前用户的编辑权限决定是否输出，普通访客完全看不到，点进去直接到后台编辑这篇文章。
- **作者页标题:** “作者：”后面紧跟 48px 圆形头像，再接作者名字，三者排在同一行并垂直居中，头像两侧间隔 16px；手机上头像为 40px。
- **回到顶部:** 44px 圆形纸色按钮，1px 细线描边，内联 SVG 上箭头，悬停描边变茶绿。
- **搜索层:** 菜单右侧放大镜按钮打开整屏暖米白层，560px 单行搜索框与胶囊提交按钮在页面中间水平和垂直居中，淡入并轻微上移；打开时不锁页面滚动，滚动条和顶栏保持原样不动；Esc 或点击搜索框以外的空白处退出。

## Do's and Don'ts

### Do:
- **Do** 用 8px 间距节奏组织页面，招呼语和正文保留充足留白。
- **Do** 保持正文 680px、页面容器 1120px、两侧至少 24px。
- **Do** 用细线和留白分隔内容，用系统字体与内联 SVG 保证零外部资源。
- **Do** 让菜单来自 WordPress 后台，并同时支持桌面与手机子菜单。
- **Do** 将所有界面文字放入翻译函数，并转义文本、属性、网址和富文本。

### Don't:
- **Don't** 使用卡片、卡片套卡片、渐变、大色块、侧边栏、轮播、弹窗、公告或悬浮广告。
- **Don't** 给标题使用 600 以上字重，或把茶绿铺成大面积背景。
- **Don't** 使用玻璃、模糊，或在桌面子菜单之外使用阴影。
- **Don't** 加载 Google Fonts、CDN、图标字体、jQuery、Bootstrap 或其他外部前端资源。
- **Don't** 写死菜单项，或让菜单在任何宽度下需要横向滑动。
