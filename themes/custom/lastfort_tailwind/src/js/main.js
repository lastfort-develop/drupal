import '../css/main.css';

(function (Drupal, once) {
  'use strict';

  Drupal.behaviors.lastfortTailwind = {
    attach(context) {
      // モバイルメニューの開閉
      once('lf-mobile-menu', '[data-lf-menu-toggle]', context).forEach((button) => {
        const targetId = button.getAttribute('aria-controls');
        const target = targetId ? document.getElementById(targetId) : null;
        if (!target) return;
        button.addEventListener('click', () => {
          const expanded = button.getAttribute('aria-expanded') === 'true';
          button.setAttribute('aria-expanded', String(!expanded));
          target.classList.toggle('hidden', expanded);
        });
      });

      // モバイル時のサブメニュー開閉
      once('lf-submenu', '[data-lf-submenu-toggle]', context).forEach((button) => {
        const submenu = button.closest('li')?.querySelector(':scope > ul');
        if (!submenu) return;
        button.addEventListener('click', () => {
          const expanded = button.getAttribute('aria-expanded') === 'true';
          button.setAttribute('aria-expanded', String(!expanded));
          submenu.classList.toggle('hidden', expanded);
        });
      });

      // Sticky ヘッダーにスクロール時の影を付ける
      once('lf-sticky', '[data-lf-sticky]', context).forEach((header) => {
        const onScroll = () => header.classList.toggle('shadow-lg', window.scrollY > 8);
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
      });
    },
  };
})(Drupal, once);
