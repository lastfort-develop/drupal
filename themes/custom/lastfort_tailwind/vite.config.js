import { defineConfig } from 'vite';
import tailwindcss from '@tailwindcss/vite';

// Drupal は完成した CSS/JS しか読まないため、出力名は libraries.yml に合わせて固定する。
// 入口は main.js ひとつ（中で main.css を import）にして、余分な JS チャンクを作らない。
export default defineConfig({
  plugins: [tailwindcss()],
  build: {
    outDir: 'assets/dist',
    emptyOutDir: true,
    cssCodeSplit: false,
    rollupOptions: {
      input: {
        main: 'src/js/main.js',
      },
      output: {
        entryFileNames: 'main.js',
        assetFileNames: (info) => {
          const name = info.names?.[0] ?? info.name ?? '';
          return name.endsWith('.css') ? 'style.css' : '[name][extname]';
        },
      },
    },
  },
});
