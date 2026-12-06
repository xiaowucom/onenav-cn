<?php
/**
 * 小吾导航·极简主题
 * 现代简约风中文导航首页：暖纸白 / 墨色 / 松绿，手机优先。
 * 仅改展示层；分类查询、登录判断、直链模式等业务逻辑均在 controller/index.php。
 */

/* ---------- 内联 SVG 图标（替代 Font Awesome） ---------- */
function minima_svg_icons() {
    return [
        'bookmark' => '<path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/>',
        'star' => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
        'book' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>',
        'wrench' => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
        'folder' => '<path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>',
        'home' => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
        'globe' => '<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
        'link' => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
        'heart' => '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>',
        'code' => '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>',
        'music' => '<path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>',
        'film' => '<rect x="2" y="2" width="20" height="20" rx="2.18"/><line x1="7" y1="2" x2="7" y2="22"/><line x1="17" y1="2" x2="17" y2="22"/><line x1="2" y1="12" x2="22" y2="12"/><line x1="2" y1="7" x2="7" y2="7"/><line x1="2" y1="17" x2="7" y2="17"/><line x1="17" y1="17" x2="22" y2="17"/><line x1="17" y1="7" x2="22" y2="7"/>',
        'cart' => '<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>',
        'cap' => '<path d="M22 10L12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>',
        'newspaper' => '<path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-4 0V9"/><path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8"/>',
        'cloud' => '<path d="M18 10h-1.26A8 8 0 1 0 9 20h9a5 5 0 0 0 0-10z"/>',
        'sliders' => '<line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/>',
        'user' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'image' => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/>',
        'clock' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        'search' => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
        'x' => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
        'copy' => '<rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>',
        'qr' => '<g fill="currentColor" stroke="none"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="3" height="3"/><rect x="18" y="14" width="3" height="3"/><rect x="14" y="18" width="3" height="3"/><rect x="18" y="18" width="3" height="3"/></g>',
        'shuffle' => '<polyline points="16 3 21 3 21 8"/><line x1="4" y1="20" x2="21" y2="3"/><polyline points="21 16 21 21 16 21"/><line x1="15" y1="15" x2="21" y2="21"/><line x1="4" y1="4" x2="9" y2="9"/>',
        'sun' => '<circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>',
        'moon' => '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>',
        'lock' => '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
        'arrow-up' => '<line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/>',
        'arrow-left' => '<line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>',
        'plus' => '<line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>',
        'chevron-left' => '<polyline points="15 18 9 12 15 6"/>',
        'chevron-right' => '<polyline points="9 18 15 12 9 6"/>',
        'compass' => '<circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>',
        'tag' => '<path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/>',
        'download' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>',
        'rss' => '<path d="M4 11a9 9 0 0 1 9 9"/><path d="M4 4a16 16 0 0 1 16 16"/><circle cx="5" cy="19" r="1"/>',
        'file' => '<path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><polyline points="13 2 13 9 20 9"/>',
        'eye' => '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
        'check' => '<polyline points="20 6 9 17 4 12"/>',
        'info' => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>',
        'external' => '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>',
        'gamepad' => '<line x1="6" y1="12" x2="10" y2="12"/><line x1="8" y1="10" x2="8" y2="14"/><line x1="15" y1="13" x2="15.01" y2="13"/><line x1="18" y1="11" x2="18.01" y2="11"/><path d="M17.32 5H6.68a4 4 0 0 0-3.98 3.59C2.6 9.86 2 14.24 2 16a3 3 0 0 0 3 3c1 0 1.5-.5 2-1l1.41-1.41A2 2 0 0 1 9.83 16h4.34a2 2 0 0 1 1.41.59L17 18c.5.5 1 1 2 1a3 3 0 0 0 3-3c0-1.76-.6-6.14-.7-7.41A4 4 0 0 0 17.32 5z"/>',
        'coffee' => '<path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/>',
        'terminal' => '<polyline points="4 17 10 13 4 9"/><line x1="12" y1="19" x2="20" y2="19"/>',
        'rocket' => '<path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="M12 15l-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/><path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"/><path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"/>',
        'database' => '<ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/>',
        'video' => '<polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/>',
        'mail' => '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>',
        'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
        'settings' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>',
    ];
}

function minima_svg($name, $size = 18) {
    $icons = minima_svg_icons();
    $inner = isset($icons[$name]) ? $icons[$name] : $icons['folder'];
    $size = intval($size);
    return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $inner . '</svg>';
}

/* 旧分类图标是 'fa fa-*' 格式，按名称映射到内联 SVG，映射不到用默认文件夹图标 */
function minima_fa_icon($fa_class, $size = 18) {
    $map = [
        'star' => 'star', 'star-o' => 'star',
        'book' => 'book', 'bookmark' => 'bookmark', 'bookmark-o' => 'bookmark',
        'wrench' => 'wrench', 'folder' => 'folder', 'folder-o' => 'folder',
        'home' => 'home', 'globe' => 'globe', 'link' => 'link',
        'heart' => 'heart', 'heart-o' => 'heart',
        'code' => 'code', 'music' => 'music',
        'film' => 'film', 'video-camera' => 'video', 'tv' => 'video',
        'shopping-cart' => 'cart', 'graduation-cap' => 'cap',
        'newspaper-o' => 'newspaper', 'cloud' => 'cloud',
        'cog' => 'settings', 'cogs' => 'settings', 'sliders' => 'sliders',
        'user' => 'user', 'users' => 'user',
        'image' => 'image', 'picture-o' => 'image', 'photo' => 'image',
        'clock-o' => 'clock', 'compass' => 'compass',
        'tag' => 'tag', 'tags' => 'tag',
        'download' => 'download', 'rss' => 'rss',
        'file' => 'file', 'file-o' => 'file', 'file-text' => 'file',
        'eye' => 'eye', 'gamepad' => 'gamepad', 'coffee' => 'coffee',
        'terminal' => 'terminal', 'rocket' => 'rocket', 'database' => 'database',
        'mail' => 'mail', 'envelope' => 'mail', 'envelope-o' => 'mail',
        'calendar' => 'calendar', 'lock' => 'lock',
        'search' => 'search', 'check' => 'check', 'info' => 'info',
        'external-link' => 'external', 'plus' => 'plus',
    ];
    $key = strtolower(trim((string) $fa_class));
    $key = preg_replace('/^fa\s+fa-/', '', $key);
    $key = preg_replace('/^fa-/', '', $key);
    $name = isset($map[$key]) ? $map[$key] : 'folder';
    return minima_svg($name, $size);
}

/* 渲染一张书签卡片（分类列表与「最近添加」共用） */
function minima_render_card($link, $site, $theme_config, $is_recent = false) {
    $link['description'] = empty($link['description']) ? '作者很懒，没有填写描述。' : $link['description'];
    $title = (string) $link['title'];
    $esc_title = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $esc_desc = htmlspecialchars($link['description'], ENT_QUOTES, 'UTF-8');
    $esc_url = htmlspecialchars($link['url'], ENT_QUOTES, 'UTF-8');

    // 直链模式 / 跳转模式
    if ( ($site['link_model'] ?? 'jump') === 'direct' ) {
        $url = $link['url'];
    } else {
        $url = '/index.php?c=click&id=' . intval($link['id']);
    }
    $esc_href = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');

    // 图标：自定义图标优先；否则用本地字母图标（不请求任何外部 favicon 服务）
    if ( !empty($link['font_icon']) ) {
        $icon_url = $link['font_icon'];
    } else {
        $icon_url = '/index.php?c=ico&text=' . urlencode($title);
    }
    $esc_icon = htmlspecialchars($icon_url, ENT_QUOTES, 'UTF-8');

    $host = parse_url($link['url'], PHP_URL_HOST);
    $host = $host ? $host : $link['url'];
    $click = intval($link['click'] ?? 0);
    $is_private = intval($link['property'] ?? 0) === 1;
?>
    <div class="bookmark-card" data-title="<?php echo $esc_title; ?>"
         data-url="<?php echo $esc_url; ?>" data-description="<?php echo $esc_desc; ?>">
        <?php if ($is_private) { ?>
        <div class="private-badge" title="该链接是私有的，仅登录后可见！"><?php echo minima_svg('lock', 11); ?></div>
        <?php } ?>
        <a href="<?php echo $esc_href; ?>" target="_blank" rel="noopener" class="bookmark-link">
            <div class="bookmark-header">
                <div class="bookmark-favicon">
                    <img loading="lazy" src="<?php echo $esc_icon; ?>" width="24" height="24" alt="">
                </div>
                <div class="bookmark-title" title="<?php echo $esc_title; ?>"><?php echo $esc_title; ?></div>
            </div>
            <div class="bookmark-description"><?php echo $esc_desc; ?></div>
            <div class="bookmark-meta">
                <?php if ($is_recent) { ?>
                <span class="recent-meta">
                    <span class="recent-cat"><?php echo htmlspecialchars($link['category_name'] ?? '默认分类', ENT_QUOTES, 'UTF-8'); ?></span>
                    <span class="dot">·</span>
                    <span><?php echo !empty($link['add_time']) ? date('Y-m-d', intval($link['add_time'])) : ''; ?></span>
                </span>
                <?php } else { ?>
                <span class="bookmark-url"><?php echo htmlspecialchars($host, ENT_QUOTES, 'UTF-8'); ?></span>
                <?php } ?>
                <?php if ($click > 0) { ?>
                <span class="bookmark-clicks">点击 <?php echo $click; ?> 次</span>
                <?php } ?>
            </div>
        </a>
        <div class="bookmark-actions">
            <button class="btn-action copy-link" type="button" data-url="<?php echo $esc_url; ?>" title="复制链接" aria-label="复制链接"><?php echo minima_svg('copy', 15); ?></button>
            <button class="btn-action qr-code" type="button" data-url="<?php echo $esc_url; ?>" title="二维码" aria-label="显示二维码"><?php echo minima_svg('qr', 15); ?></button>
        </div>
    </div>
<?php
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($site['title'], ENT_QUOTES, 'UTF-8'); ?><?php if (!empty($site['subtitle'])) { echo ' - ' . htmlspecialchars($site['subtitle'], ENT_QUOTES, 'UTF-8'); } ?></title>
    <meta name="keywords" content="<?php echo htmlspecialchars($site['keywords'], ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="description" content="<?php echo htmlspecialchars($site['description'], ENT_QUOTES, 'UTF-8'); ?>">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="templates/<?php echo $template; ?>/static/style.css?v=<?php echo $version; ?>">
    <script>
    /* 尽早恢复暗色模式，避免闪白 */
    (function () {
        try {
            if (localStorage.getItem('xiaowu-nav-theme') === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        } catch (e) {}
    })();
    </script>
    <?php echo $site['custom_header']; ?>
    <style>
    <?php if ( ($theme_config->link_description ?? 'show') === 'hide' ) { ?>
        .bookmark-description {
            display: none;
        }
    <?php } ?>
    </style>
</head>
<body>
    <!-- 顶栏 -->
    <header class="topbar">
        <div class="container topbar-inner">
            <a class="brand" href="/" title="<?php echo htmlspecialchars($site['description'], ENT_QUOTES, 'UTF-8'); ?>">
                <?php echo minima_svg('bookmark', 20); ?>
                <?php echo htmlspecialchars($site['title'], ENT_QUOTES, 'UTF-8'); ?>
            </a>
            <div class="topbar-spacer"></div>
            <button class="topbar-btn" id="randomBtn" type="button" title="随机打开一个书签">
                <?php echo minima_svg('shuffle', 15); ?><span class="btn-label">随机逛逛</span>
            </button>
            <button class="topbar-btn icon-only" id="themeToggle" type="button" title="切换深色 / 浅色" aria-label="切换深色模式">
                <span class="icon-sun"><?php echo minima_svg('sun', 17); ?></span>
                <span class="icon-moon"><?php echo minima_svg('moon', 17); ?></span>
            </button>
            <?php if ( is_login() ) { ?>
            <a class="topbar-link" href="/index.php?c=admin" target="_blank" title="后台管理">
                <?php echo minima_svg('settings', 15); ?><span>管理后台</span>
            </a>
            <?php } else { ?>
            <a class="topbar-link" href="/index.php?c=login" target="_blank" title="登录">
                <?php echo minima_svg('user', 15); ?><span>登录</span>
            </a>
            <?php } ?>
        </div>
    </header>

    <!-- 主体 -->
    <main class="main-content">
        <div class="container">
            <!-- 搜索 -->
            <section class="search-section">
                <div class="search-wrap">
                    <div class="search-container">
                        <div class="search-box">
                            <span class="search-icon"><?php echo minima_svg('search', 18); ?></span>
                            <input type="text" class="search-input" id="searchInput" placeholder="搜索书签…" autocomplete="off" aria-label="搜索书签">
                            <button class="search-clear" id="clearSearch" type="button" title="清除" aria-label="清除搜索"><?php echo minima_svg('x', 15); ?></button>
                        </div>
                        <div class="search-suggestions" id="searchSuggestions"></div>
                    </div>
                    <p class="search-hint"><kbd>Ctrl</kbd> + <kbd>K</kbd> 快速搜索</p>
                </div>
            </section>

            <!-- 最近添加 -->
            <?php if ( !isset($_GET['cid']) && !empty($recent_links) ) { ?>
            <section class="recent-section" id="recentSection">
                <div class="section-head">
                    <h2><?php echo minima_svg('clock', 18); ?>最近添加</h2>
                    <span class="section-note">最新 <?php echo count($recent_links); ?> 条</span>
                </div>
                <div class="bookmarks-grid">
                    <?php foreach ($recent_links as $link) {
                        minima_render_card($link, $site, $theme_config, true);
                    } ?>
                </div>
            </section>
            <?php } ?>

            <!-- 分类 Tab -->
            <?php if ( !isset($_GET['cid']) ) { ?>
            <section class="categories-nav">
                <div class="category-tabs-scroll" id="catTabsScrollWrap">
                    <button class="cat-scroll-btn prev" id="catScrollPrev" type="button" aria-label="向左滚动分类"><?php echo minima_svg('chevron-left', 16); ?></button>
                    <div class="cat-scroll-inner" id="catScrollInner">
                        <ul class="category-tabs" id="categoryTabs">
                            <li>
                                <a class="nav-link active" href="javascript:void(0);" data-category="all">
                                    <?php echo minima_svg('home', 15); ?>全部
                                </a>
                            </li>
                            <?php foreach ($categorys as $category) { ?>
                            <li>
                                <a class="nav-link" href="javascript:void(0);" data-category="<?php echo intval($category['id']); ?>">
                                    <?php echo minima_fa_icon($category['font_icon'] ?? '', 15); ?>
                                    <?php echo htmlspecialchars_decode($category['name']); ?>
                                </a>
                            </li>
                            <?php } ?>
                        </ul>
                    </div>
                    <button class="cat-scroll-btn next" id="catScrollNext" type="button" aria-label="向右滚动分类"><?php echo minima_svg('chevron-right', 16); ?></button>
                </div>
            </section>
            <?php } ?>

            <!-- 分类单页返回按钮 -->
            <?php if ( isset($_GET['cid']) ) { ?>
            <section class="back-section">
                <a href="javascript:history.back()" class="btn-back">
                    <?php echo minima_svg('arrow-left', 15); ?>返回
                </a>
            </section>
            <?php } ?>

            <!-- 书签列表 -->
            <section class="bookmarks-section">
                <?php foreach ($categorys as $category) {
                    $fid = $category['id'];
                    $links = $get_links($fid);
                    if ( !is_array($links) ) {
                        $links = [];
                    }
                    $is_private_cat = intval($category['property'] ?? 0) === 1;
                ?>
                <div class="category-section" id="category-<?php echo intval($category['id']); ?>" data-category="<?php echo intval($category['id']); ?>">
                    <div class="section-head">
                        <h2 class="category-title">
                            <?php echo minima_fa_icon($category['font_icon'] ?? '', 18); ?>
                            <?php echo htmlspecialchars_decode($category['name']); ?>
                            <?php if ($is_private_cat) { ?>
                            <span class="lock-icon" title="该分类是私有的，仅登录后可见！"><?php echo minima_svg('lock', 14); ?></span>
                            <?php } ?>
                            <span class="count-badge"><?php echo count($links); ?></span>
                        </h2>
                    </div>

                    <div class="bookmarks-grid">
                        <?php foreach ($links as $link) {
                            minima_render_card($link, $site, $theme_config);
                        } ?>

                        <!-- 查看更多 -->
                        <?php if ( !isset($_GET['cid']) && get_links_number($fid) > $link_num ) { ?>
                            <div class="bookmark-card more-card">
                                <a href="/index.php?cid=<?php echo intval($category['id']); ?>" class="more-link" aria-label="查看更多分类 <?php echo htmlspecialchars(htmlspecialchars_decode($category['name']), ENT_QUOTES, 'UTF-8'); ?> 的链接">
                                    <div class="more-text">查看更多</div>
                                    <div class="more-count">还有 <?php echo get_links_number($fid) - $link_num; ?> 个链接</div>
                                </a>
                            </div>
                        <?php } ?>
                    </div>
                </div>
                <?php } ?>
            </section>
        </div>
    </main>

    <!-- 页脚 -->
    <footer class="site-footer">
        <div class="container">
            <?php if ( empty($site['custom_footer']) ) { ?>
            <p>&copy; <?php echo date('Y'); ?> 小吾导航</p>
            <?php } else {
                echo $site['custom_footer'];
            } ?>
        </div>
    </footer>

    <!-- 悬浮按钮 -->
    <div class="floating-actions">
        <?php if ( is_login() ) { ?>
            <button class="fab fab-add" id="addLinkBtn" type="button" title="快速添加链接" aria-label="快速添加链接">
                <?php echo minima_svg('plus', 20); ?>
            </button>
        <?php } ?>
        <button class="fab fab-top" id="backToTop" type="button" title="返回顶部" aria-label="返回顶部">
            <?php echo minima_svg('arrow-up', 20); ?>
        </button>
    </div>

    <!-- 二维码弹窗 -->
    <div class="qr-modal" id="qrModal" role="dialog" aria-modal="true" aria-label="二维码">
        <div class="qr-backdrop"></div>
        <div class="qr-dialog">
            <button class="qr-close" type="button" title="关闭" aria-label="关闭"><?php echo minima_svg('x', 16); ?></button>
            <h3>二维码</h3>
            <div id="qrcode"></div>
            <p id="qrUrl"></p>
        </div>
    </div>

    <!-- 脚本：仅保留二维码库与主题脚本，无第三方 UI 框架依赖 -->
    <script src="static/js/qrcode.min.js"></script>
    <script src="templates/<?php echo $template; ?>/static/embed.js?v=<?php echo $version; ?>"></script>
</body>
</html>
