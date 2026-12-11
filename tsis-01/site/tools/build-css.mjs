import { copyFileSync, mkdirSync } from 'node:fs';
mkdirSync(new URL('../public/assets/css/',import.meta.url),{recursive:true});
copyFileSync(new URL('../src/site.css',import.meta.url),new URL('../public/assets/css/site.css',import.meta.url));
console.log('Built public/assets/css/site.css');
