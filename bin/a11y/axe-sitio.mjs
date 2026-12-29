/**
 * Revisión de accesibilidad del sitio publicado: axe con las reglas A y AA de WCAG 2.2 y textos alternativos que
 * repiten el nombre del archivo. Solo lectura: bloquea la analítica y todo lo que no sea GET o HEAD.
 *
 *   node bin/a11y/axe-sitio.mjs             termina con 1 si hay fallas y con 2 si no pudo revisar alguna página
 *   node bin/a11y/axe-sitio.mjs --control   agrega fallas a la portada y termina con 0 solo si detecta las dos
 *   PW_CHANNEL=chrome                       usa el Chrome instalado
 */
import { readFileSync } from 'node:fs';
import { createRequire } from 'node:module';
import { chromium } from 'playwright';

const SITE = 'https://flacso.edu.uy';
const PAGES = [
    '/', '/formacion/', '/formacion/maestrias/', '/formacion/maestrias/maestria-en-genero/', '/formacion/seminarios/',
    '/formacion/seminarios/cambio-climatico-y-genero/', '/equipo/', '/equipo/lu-ciccia/', '/categoria/novedades/',
    '/el-parlamento-del-uruguay-y-flacso-uruguay-firman-convenio-de-cooperacion/',
    '/evento/investigar-para-comprender-comprender-para-transformar/', '/contactos/', '/preguntas-frecuentes/',
    '/convenios/', '/sobre-nosotros/', '/about-us/', '/politica-de-privacidad/', '/?s=genero', '/pagina-que-no-existe-a11y/',
];
const NOT_FOUND = '/pagina-que-no-existe-a11y/';
const WIDTHS = [1280, 320];
const TAGS = ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'];
const ANALYTICS = /google-analytics|googletagmanager|doubleclick|facebook\.|clarity|hotjar|mautic/i; // se compara con el dominio
const axeSource = readFileSync(createRequire(import.meta.url).resolve('axe-core/axe.min.js'), 'utf8');
const control = process.argv.includes('--control');

// Rank Math genera «Imagen + archivo»; también se detecta el nombre del archivo pegado tal cual.
const filenameAlts = () => [...document.images].filter((img) => {
    const alt = (img.getAttribute('alt') || '').trim();
    if (!alt) { return false; }
    if (/\.(jpe?g|png|webp|gif|avif)$/i.test(alt)) { return true; }
    const plain = (text) => text.toLowerCase().replace(/[-_\s]+/g, ' ').trim();
    const src = img.dataset.src || img.currentSrc || img.src;
    let name = src.split('/').pop().split('?')[0];
    try { name = decodeURIComponent(name); } catch { /* % mal formado: se compara tal cual */ }
    const file = name.replace(/\.\w+$/, '').replace(/-\d+x\d+$/, '').replace(/-scaled$/, '');
    return plain(alt) === `imagen ${plain(file)}` || (/[-_]/.test(file) && alt === file);
}).map((img) => img.alt);

async function review(browser, path, width) {
    const context = await browser.newContext({ viewport: { width, height: 800 }, locale: 'es-UY' });
    try {
        await context.route('**/*', (route) => {
            const request = route.request();
            return !['GET', 'HEAD'].includes(request.method()) || ANALYTICS.test(new URL(request.url()).hostname) ? route.abort() : route.continue();
        });
        const page = await context.newPage();
        const response = await page.goto(SITE + path, { waitUntil: 'load', timeout: 45000 });
        const expected = path === NOT_FOUND ? 404 : 200;
        if (response?.status() !== expected) { throw new Error(`respondió ${response?.status()} en lugar de ${expected}`); }
        if (new URL(page.url()).pathname !== new URL(SITE + path).pathname) { throw new Error(`redirige a ${page.url()}; actualizar la lista`); }
        await page.waitForTimeout(800);
        if (control) {
            await page.evaluate(() => document.querySelector('main').insertAdjacentHTML('beforeend',
                '<img src="/control-sin-alt.png"><img src="/100%.png" alt="Descuento"><img src="/foto_control-300x200.png" alt="Imagen foto control">'));
        }
        await page.evaluate(axeSource);
        const { violations, doubts } = await page.evaluate(async (tags) => {
            const result = await axe.run(document, { runOnly: { type: 'tag', values: tags } });
            return {
                violations: result.violations.map((v) => `${v.id} (${v.nodes.length}): ${v.nodes.slice(0, 3).map((n) => n.target.join(' ')).join(' | ')}`),
                doubts: result.incomplete.map((v) => `${v.id} (${v.nodes.length})`),
            };
        }, TAGS);
        if (doubts.length) { console.log(`A MANO ${path} a ${width} px: axe no pudo decidir ${doubts.join(', ')}`); }
        const alts = [...new Set(await page.evaluate(filenameAlts))];
        if (alts.length) {
            violations.push(`textos alternativos con el nombre del archivo (${alts.length}): ${alts.slice(0, 5).map((alt) => `«${alt}»`).join(', ')}`);
        }
        return violations;
    } finally {
        await context.close();
    }
}

const browser = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined }).catch((error) => {
    console.log(`SIN REVISAR: no arrancó el navegador: ${error.message.split('\n')[0]}`);
    process.exit(2);
});
const queue = (control ? ['/'] : PAGES).flatMap((path) => WIDTHS.map((width) => [path, width]));
const total = queue.length;
let failures = 0;
let errors = 0;
const detected = new Set();
await Promise.all(Array.from({ length: 4 }, async () => {
    for (let job = queue.shift(); job; job = queue.shift()) {
        const [path, width] = job;
        try {
            const found = await review(browser, path, width);
            failures += found.length;
            if (found.some((text) => text.startsWith('image-alt'))) { detected.add('axe'); }
            if (found.some((text) => text.includes('«Imagen foto control»'))) { detected.add('nombres de archivo'); }
            found.forEach((text) => console.log(`FALLA ${path} a ${width} px: ${text}`));
        } catch (error) {
            errors += 1;
            console.log(`SIN REVISAR ${path} a ${width} px: ${error.message.split('\n')[0]}`);
        }
    }
}));
await browser.close();
console.log(`${total - errors} de ${total} revisiones hechas, ${failures} fallas.`);
process.exitCode = control ? (detected.size === 2 && !errors ? 0 : 1) : failures ? 1 : errors ? 2 : 0;
