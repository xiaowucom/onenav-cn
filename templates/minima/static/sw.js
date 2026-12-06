// 小吾导航·极简主题 Service Worker
const CACHE_NAME = 'xiaowu-nav-minima-v1.1.0';
const urlsToCache = [
    '/templates/minima/static/style.css',
    '/templates/minima/static/embed.js',
    '/favicon.svg'
];

// 安装：逐个缓存，单个文件失败（如 favicon.svg 暂未部署）不影响其余文件
self.addEventListener('install', function(event) {
    event.waitUntil(
        caches.open(CACHE_NAME).then(function(cache) {
            return Promise.all(urlsToCache.map(function(url) {
                return cache.add(url).catch(function() {
                    // 忽略单个缓存失败
                });
            }));
        })
    );
});

// 请求：缓存优先， miss 则走网络
self.addEventListener('fetch', function(event) {
    event.respondWith(
        caches.match(event.request).then(function(response) {
            return response || fetch(event.request);
        })
    );
});

// 激活：清理旧版本缓存
self.addEventListener('activate', function(event) {
    event.waitUntil(
        caches.keys().then(function(cacheNames) {
            return Promise.all(
                cacheNames.map(function(cacheName) {
                    if (cacheName !== CACHE_NAME) {
                        return caches.delete(cacheName);
                    }
                })
            );
        })
    );
});
