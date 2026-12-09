import {cpSync,mkdirSync,existsSync} from 'node:fs';
if(!existsSync('node_modules/katex/dist/katex.min.js'))throw new Error('Run npm install katex first, from the project root.');
mkdirSync('public/vendor/katex',{recursive:true});
cpSync('node_modules/katex/dist','public/vendor/katex',{recursive:true});
console.log('Local KaTeX preview assets installed.');
