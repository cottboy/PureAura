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

<!-- impeccable:design-map -->
Name: PureAura
Colors: primary: accent #7E9A80; neutral: bg #FAF8F3; primary: accent-ink #526B54; primary: accent-hover #3F553F; primary: accent-soft #EDF1EA; neutral: text #2B2A27; neutral: text-muted #6F6B63 (+3 more in the sidecar)
Fonts: Georgia (display, headline, title); system-ui (body, label, nav); ui-monospace (code)
Spacing: 1 8px, 2 16px, 3 24px, 4 32px, 5 40px, 6 48px, 7 56px, 8 64px, 10 80px, 12 96px, 14 112px, intro-bottom 72px
Radius: inline-code 4px, image 6px, code 8px, input 12px, menu 12px, menu-item 8px, pill 999px, circle 50%, square 0px
CornerShape: 图片、代码、输入框、菜单面板等方圆角用连续曲率 squircle；胶囊和圆形保持普通圆弧
North Star: "静谧杂志页"
Rules:
- The Quiet Accent Rule. 茶绿只用于标签、图标、当前分页和少量状态反馈；不铺大色块，不做渐变。
- The Warm Paper Rule. 页面底始终使用暖米白，不使用纯白页面或纯黑正文。
- The Serif Restraint Rule. 标题只使用宋体栈与 400–500 字重，不使用粗黑、渐变文字或装饰性字体。
- The Flat-By-Default Rule. 所有内容默认无阴影、无卡片。层级由留白、1px 细线、文字大小和少量底色表达。
Don't:
- Don't: 不放点赞、踩或身份徽章一类博客里没有的数据和假按钮；颜色保持主题原色，不照搬其它站点的名称粉色。
- Don't 使用卡片、卡片套卡片、渐变、大色块、侧边栏、轮播、弹窗、公告或悬浮广告。
- Don't 给标题使用 600 以上字重，或把茶绿铺成大面积背景。
- Don't 使用玻璃、模糊，或在桌面子菜单之外使用阴影。
- Don't 加载 Google Fonts、CDN、图标字体、jQuery、Bootstrap 或其他外部前端资源。
- Don't 写死菜单项，或让菜单在任何宽度下需要横向滑动。
Do:
- Do 用 8px 间距节奏组织页面，招呼语和正文保留充足留白。
- Do 保持正文、首页介绍和文章列表同为居中 680px 这一列，页面容器 1120px、两侧至少 24px。
- Do 用细线和留白分隔内容，用系统字体与内联 SVG 保证零外部资源。
- Do 图片、代码、输入框、菜单面板这类方圆角统一用连续曲率（corner-shape: squircle）；胶囊按钮和圆形头像保持普通圆弧。
- Do 让菜单来自 WordPress 后台，并同时支持桌面与手机子菜单。
- Do 将所有界面文字放入翻译函数，并转义文本、属性、网址和富文本。
Full: .impeccable/design-full.md (read a section when you need its detail)
