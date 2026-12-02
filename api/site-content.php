<?php
require_once __DIR__ . '/../config/conexao.php';
header('Content-Type: application/javascript; charset=utf-8');
header('Cache-Control: no-cache');
$settings = [];
try { foreach (database()->query('SELECT * FROM site_settings') as $row) $settings[$row['setting_key']] = json_decode($row['setting_value'], true); } catch (PDOException $e) { error_log($e->getMessage()); }
echo '(() => { const settings = ' . json_encode($settings, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . ';';
?>
const apply = () => {
    const storefront = typeof solidStorefront === 'object' ? solidStorefront : null;
    const path = location.pathname;
    const name = Object.keys(storefront?.pages ?? {}).find(key => storefront.pages[key] === path);
    const legacy = path.split('/').pop();
    let page = name ? `${name}.php` : legacy || 'index.php';
    if (legacy === 'shop') page = 'shop.php';
    if (/\/[a-z0-9-]+\/p\/[a-f0-9]{16}$/i.test(path)) page = 'product.php';

    const contentUrl = value => {
        if (!storefront) return value;
        const relative = value.replace(/^(?:\.\.\/|\/(?!\/))/, '');
        const absolute = /^https:\/\//i.test(value) || value.startsWith(storefront.root);
        const url = new URL(absolute ? value : storefront.root + relative, location.origin);
        if (url.origin !== location.origin || !url.pathname.startsWith(storefront.root)) return value;
        const oldPath = /^pages\/([a-z]+)\.(?:php|html)$/.exec(url.pathname.slice(storefront.root.length));
        if (oldPath && Object.hasOwn(storefront.pages, oldPath[1])) url.pathname = storefront.pages[oldPath[1]];
        return url.pathname + url.search + url.hash;
    };
    for (const change of settings.content || []) {
        if (change.page !== page && change.page !== '*') continue;
        try { document.querySelectorAll(change.selector).forEach(el => {
            if (el.closest('form, [data-account-link], [data-admin-link]') || ['SCRIPT','STYLE','INPUT','TEXTAREA'].includes(el.tagName)) return;
            if(change.type === 'text') el.textContent = change.value;
            else if(change.type === 'image' && el.tagName === 'IMG') el.src = contentUrl(change.value);
            else if(change.type === 'link' && el.tagName === 'A') el.href = contentUrl(change.value);
        }); } catch {}
    }
    if(settings.announcement) {
        let banner = document.getElementById('site-announcement');
        if(!banner) { banner = document.createElement('div'); banner.id = 'site-announcement'; banner.setAttribute('role','status'); banner.style.cssText='position:fixed;bottom:16px;left:16px;right:16px;z-index:900;background:#f0e8db;color:#191919;padding:16px 48px 16px 20px;border-radius:12px;box-shadow:0 4px 24px #0005'; document.body.append(banner); }
        banner.textContent = settings.announcement;
        const close = document.createElement('button');close.type='button';close.textContent='×';close.setAttribute('aria-label','Fechar aviso');close.style.cssText='position:absolute;right:14px;top:10px;border:0;background:none;font-size:24px;cursor:pointer';close.onclick=()=>banner.remove();banner.append(close);
    }
};
if(document.readyState === 'loading') document.addEventListener('DOMContentLoaded', apply); else apply();
})();
