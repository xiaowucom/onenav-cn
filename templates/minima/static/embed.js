/* 小吾导航·极简主题交互：原生 JS，无 jQuery 依赖 */
(function () {
    'use strict';

    var THEME_KEY = 'xiaowu-nav-theme';

    function $(sel, ctx) {
        return (ctx || document).querySelector(sel);
    }

    function $$(sel, ctx) {
        return Array.prototype.slice.call((ctx || document).querySelectorAll(sel));
    }

    /* ---------------- 暗色模式 ---------------- */
    function initTheme() {
        var btn = $('#themeToggle');
        if (!btn) return;
        btn.addEventListener('click', function () {
            var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            applyTheme(next);
            try {
                localStorage.setItem(THEME_KEY, next);
            } catch (e) { /* 忽略存储失败 */ }
        });
    }

    function applyTheme(mode) {
        if (mode === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
        } else {
            document.documentElement.removeAttribute('data-theme');
        }
    }

    /* ---------------- Toast ---------------- */
    var toastTimer = null;

    function showToast(message, isError) {
        var toast = $('#toast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'toast';
            toast.className = 'toast';
            toast.setAttribute('role', 'status');
            document.body.appendChild(toast);
        }
        toast.textContent = message;
        toast.classList.toggle('error', !!isError);
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () {
            toast.classList.remove('show');
        }, 2000);
    }

    /* ---------------- 搜索建议 ---------------- */
    function initSearch() {
        var input = $('#searchInput');
        var box = $('#searchSuggestions');
        var clearBtn = $('#clearSearch');
        if (!input || !box) return;

        var timer = null;
        var activeIndex = -1;

        function allCards() {
            return $$('.bookmark-card').filter(function (card) {
                return !card.classList.contains('more-card');
            });
        }

        function score(query, title, url, desc) {
            var s = 0;
            var q = query.toLowerCase();
            var t = title.toLowerCase();
            var u = url.toLowerCase();
            var d = desc.toLowerCase();
            if (t.indexOf(q) !== -1) {
                s += 10;
                if (t.indexOf(q) === 0) s += 5;
            }
            if (u.indexOf(q) !== -1) s += 5;
            if (d.indexOf(q) !== -1) s += 2;
            return s;
        }

        function escapeRegex(str) {
            return str.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        }

        function escapeHtml(str) {
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function highlight(text, query) {
            if (!query) return escapeHtml(text);
            var re = new RegExp('(' + escapeRegex(query) + ')', 'gi');
            return escapeHtml(text).replace(re, '<span class="search-highlight">$1</span>');
        }

        function domainOf(url) {
            try {
                return new URL(url).hostname;
            } catch (e) {
                return url;
            }
        }

        function render(matches, query) {
            activeIndex = -1;
            if (!matches.length) {
                box.innerHTML = '<div class="search-suggestion-item empty">没有找到匹配的书签</div>';
                box.classList.add('open');
                return;
            }
            var html = '';
            matches.slice(0, 8).forEach(function (m) {
                html += '<div class="search-suggestion-item" data-url="' + escapeHtml(m.url) + '" title="' + escapeHtml(m.title) + '">' +
                    '<div class="ss-icon"><img loading="lazy" src="/index.php?c=ico&text=' + encodeURIComponent(m.title) + '" width="24" height="24" alt=""></div>' +
                    '<div class="ss-meta"><div class="ss-title">' + highlight(m.title, query) + '</div>' +
                    '<div class="ss-domain">' + escapeHtml(domainOf(m.url)) + '</div></div></div>';
            });
            box.innerHTML = html;
            box.classList.add('open');
        }

        function doSearch(query) {
            if (!query) {
                hideSuggestions();
                return;
            }
            var q = query.toLowerCase();
            var matches = [];
            allCards().forEach(function (card) {
                var title = card.getAttribute('data-title') || '';
                var url = card.getAttribute('data-url') || '';
                var desc = card.getAttribute('data-description') || '';
                if ((title + ' ' + url + ' ' + desc).toLowerCase().indexOf(q) !== -1) {
                    matches.push({
                        title: title,
                        url: url,
                        desc: desc,
                        score: score(q, title, url, desc)
                    });
                }
            });
            matches.sort(function (a, b) { return b.score - a.score; });
            render(matches, query);
        }

        function hideSuggestions() {
            box.classList.remove('open');
            box.innerHTML = '';
            activeIndex = -1;
        }

        function clearSearch() {
            input.value = '';
            hideSuggestions();
            if (clearBtn) clearBtn.classList.remove('visible');
        }

        input.addEventListener('input', function () {
            var q = input.value.trim();
            if (clearBtn) clearBtn.classList.toggle('visible', q.length > 0);
            clearTimeout(timer);
            timer = setTimeout(function () {
                doSearch(q);
            }, 200);
        });

        input.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                clearSearch();
                input.blur();
                return;
            }
            var items = $$('.search-suggestion-item', box).filter(function (el) {
                return !el.classList.contains('empty');
            });
            if (!items.length) return;
            if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                e.preventDefault();
                items.forEach(function (el) { el.classList.remove('active'); });
                if (e.key === 'ArrowDown') {
                    activeIndex = Math.min(activeIndex + 1, items.length - 1);
                } else {
                    activeIndex = Math.max(activeIndex - 1, 0);
                }
                items[activeIndex].classList.add('active');
            } else if (e.key === 'Enter' && activeIndex >= 0 && items[activeIndex]) {
                e.preventDefault();
                var url = items[activeIndex].getAttribute('data-url');
                if (url) window.open(url, '_blank', 'noopener');
            }
        });

        input.addEventListener('focus', function () {
            var q = input.value.trim();
            if (q) doSearch(q);
        });

        if (clearBtn) {
            clearBtn.addEventListener('click', function () {
                clearSearch();
                input.focus();
            });
        }

        box.addEventListener('click', function (e) {
            var item = e.target.closest('.search-suggestion-item');
            if (!item || item.classList.contains('empty')) return;
            var url = item.getAttribute('data-url');
            if (url) window.open(url, '_blank', 'noopener');
        });

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.search-container')) hideSuggestions();
        });

        document.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                input.focus();
                input.select();
            }
        });
    }

    /* ---------------- 分类 Tab ---------------- */
    function initCategoryNav() {
        var tabs = $$('#categoryTabs .nav-link');
        if (!tabs.length) return;
        var inner = $('#catScrollInner');
        var recent = $('#recentSection');

        function centerTab(tab) {
            if (!inner) return;
            var cRect = inner.getBoundingClientRect();
            var tRect = tab.getBoundingClientRect();
            var offset = (tRect.left - cRect.left) - (cRect.width / 2 - tRect.width / 2);
            inner.scrollBy({ left: offset, behavior: 'smooth' });
        }

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function (e) {
                e.preventDefault();
                var cat = tab.getAttribute('data-category');
                tabs.forEach(function (t) { t.classList.remove('active'); });
                tab.classList.add('active');

                if (cat === 'all') {
                    $$('.category-section').forEach(function (s) { s.style.display = ''; });
                    if (recent) recent.style.display = '';
                } else {
                    $$('.category-section').forEach(function (s) { s.style.display = 'none'; });
                    var target = $('#category-' + cat);
                    if (target) target.style.display = '';
                    if (recent) recent.style.display = 'none';
                }
                centerTab(tab);
            });
        });

        /* 左右滚动按钮 */
        var wrap = $('#catTabsScrollWrap');
        var prev = $('#catScrollPrev');
        var next = $('#catScrollNext');
        if (wrap && inner && prev && next) {
            var stepSize = function () {
                return Math.max(120, Math.round(inner.clientWidth * 0.55));
            };
            var update = function () {
                var max = inner.scrollWidth - inner.clientWidth;
                prev.disabled = inner.scrollLeft <= 2;
                next.disabled = inner.scrollLeft >= max - 2 || max <= 0;
                var show = max > 0;
                prev.style.visibility = show ? '' : 'hidden';
                next.style.visibility = show ? '' : 'hidden';
            };
            prev.addEventListener('click', function () {
                inner.scrollBy({ left: -stepSize(), behavior: 'smooth' });
            });
            next.addEventListener('click', function () {
                inner.scrollBy({ left: stepSize(), behavior: 'smooth' });
            });
            inner.addEventListener('scroll', update, { passive: true });
            window.addEventListener('resize', update);
            update();
        }
    }

    /* ---------------- 复制链接 ---------------- */
    function copyText(text, done) {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(function () {
                done(true);
            }).catch(function () {
                fallbackCopy(text, done);
            });
        } else {
            fallbackCopy(text, done);
        }
    }

    function fallbackCopy(text, done) {
        var ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.left = '-9999px';
        ta.style.top = '0';
        ta.setAttribute('readonly', '');
        document.body.appendChild(ta);
        ta.select();
        var ok = false;
        try {
            ok = document.execCommand('copy');
        } catch (e) {
            ok = false;
        }
        document.body.removeChild(ta);
        done(ok);
    }

    /* ---------------- 二维码弹窗 ---------------- */
    var qrModal = null;

    function openQr(url) {
        if (!qrModal) return;
        var box = $('#qrcode');
        var urlEl = $('#qrUrl');
        if (box) box.innerHTML = '';
        if (urlEl) urlEl.textContent = url;
        try {
            if (typeof QRCode !== 'undefined' && box) {
                new QRCode(box, {
                    text: url,
                    width: 180,
                    height: 180,
                    colorDark: '#1B1B18',
                    colorLight: '#ffffff',
                    correctLevel: QRCode.CorrectLevel.H
                });
            } else if (box) {
                box.innerHTML = '<p style="color:var(--text-soft)">二维码生成失败</p>';
            }
        } catch (e) {
            if (box) box.innerHTML = '<p style="color:var(--text-soft)">二维码生成失败</p>';
        }
        qrModal.classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeQr() {
        if (!qrModal) return;
        qrModal.classList.remove('open');
        document.body.style.overflow = '';
    }

    function initQrModal() {
        qrModal = $('#qrModal');
        if (!qrModal) return;
        var closeBtn = $('.qr-close', qrModal);
        var backdrop = $('.qr-backdrop', qrModal);
        if (closeBtn) closeBtn.addEventListener('click', closeQr);
        if (backdrop) backdrop.addEventListener('click', closeQr);
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && qrModal.classList.contains('open')) closeQr();
        });
    }

    /* ---------------- 书签操作 ---------------- */
    function initBookmarks() {
        document.addEventListener('click', function (e) {
            var copyBtn = e.target.closest('.copy-link');
            if (copyBtn) {
                e.preventDefault();
                e.stopPropagation();
                var url = copyBtn.getAttribute('data-url') || '';
                copyText(url, function (ok) {
                    showToast(ok ? '链接已复制' : '复制失败，请手动复制', !ok);
                });
                return;
            }
            var qrBtn = e.target.closest('.qr-code');
            if (qrBtn) {
                e.preventDefault();
                e.stopPropagation();
                openQr(qrBtn.getAttribute('data-url') || '');
            }
        });

        var addBtn = $('#addLinkBtn');
        if (addBtn) {
            addBtn.addEventListener('click', function () {
                window.open('/index.php?c=admin&page=add_link', '_blank', 'noopener');
            });
        }
    }

    /* ---------------- 随机逛逛 ---------------- */
    function initRandom() {
        var btn = $('#randomBtn');
        if (!btn) return;
        btn.addEventListener('click', function () {
            var visible = $$('.bookmark-card').filter(function (card) {
                return !card.classList.contains('more-card') && card.offsetParent !== null;
            });
            if (!visible.length) {
                showToast('当前没有可打开的书签', true);
                return;
            }
            var pick = visible[Math.floor(Math.random() * visible.length)];
            var url = pick.getAttribute('data-url');
            if (url) window.open(url, '_blank', 'noopener');
        });
    }

    /* ---------------- 返回顶部 ---------------- */
    function initScroll() {
        var btn = $('#backToTop');
        if (!btn) return;
        var onScroll = function () {
            if (window.scrollY > 300) {
                btn.classList.add('show');
            } else {
                btn.classList.remove('show');
            }
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        btn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        onScroll();
    }

    /* ---------------- 启动 ---------------- */
    function init() {
        initTheme();
        initSearch();
        initBookmarks();
        initQrModal();
        initScroll();
        initCategoryNav();
        initRandom();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
