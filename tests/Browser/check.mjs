import { createHmac } from 'node:crypto';
import { existsSync, mkdirSync } from 'node:fs';
import { createRequire } from 'node:module';
import { chromium } from 'playwright-core';

const base = process.env.BASE_URL;
const paths = JSON.parse(process.env.PATHS);
const shots = process.env.SCREENSHOTS;
const axe = createRequire(import.meta.url).resolve('axe-core/axe.min.js');
const executablePath = [process.env.CHROME_PATH, '/usr/bin/chromium', '/usr/bin/google-chrome'].find((path) => path && existsSync(path));
const widths = [360, 768, 1280];

const pages = {
    guest: ['/', '/about', '/contact', '/privacy-policy', '/terms', '/login', '/register', '/forgot-password', '/reset-password/x', '/design-system', '/dev/mail', '/missing', '/invitations/x', '/admin/login'],
    unverified: ['/verify-email'],
    student: ['/student/dashboard', '/profile', '/settings/password', '/settings/devices', '/workspaces/organisation/x'],
    empty: ['/workspaces'],
    owner: ['/workspaces', paths.organisation, '/confirm-password', `${paths.organisation}/staff`],
    institution: [paths.institution, `${paths.institution}/staff`],
    admin: ['/admin', '/admin/users', '/admin/audit-log'],
};
const errorPages = { '/missing': 404, '/workspaces/organisation/x': 404, '/invitations/x': 410 };

const problems = [];
let checked = 0;
const report = (where, what) => problems.push(`${where}: ${what}`);

// The sample admin's authenticator code, as an app would show it.
function authenticatorCode(secret = 'JBSWY3DPEHPK3PXPJBSWY3DPEHPK3PXP') {
    const bits = [...secret].map((c) => 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567'.indexOf(c).toString(2).padStart(5, '0')).join('');
    const key = Buffer.from(bits.match(/.{8}/g).map((byte) => parseInt(byte, 2)));
    const counter = Buffer.alloc(8);
    counter.writeBigUInt64BE(BigInt(Math.floor(Date.now() / 30000)));
    const hash = createHmac('sha1', key).update(counter).digest();
    const offset = hash[19] & 15;
    return String((hash.readUInt32BE(offset) & 0x7fffffff) % 1e6).padStart(6, '0');
}

async function signIn(page, person) {
    if (person === 'admin') {
        await page.goto(`${base}/admin/login`);
        await page.fill('input[type=email]', 'admin@example.com');
        await page.fill('input[type=password]', 'password');
        await page.click('button[type=submit]');
        const code = page.locator('input[autocomplete="one-time-code"]').first();
        await code.waitFor();
        await code.click();
        await page.keyboard.type(authenticatorCode());
        // The form submits itself after the last digit.
        await page.waitForURL(`${base}/admin`);
        return;
    }

    await page.goto(`${base}/login`);
    await page.fill('#email', `${person}@example.com`);
    await page.fill('#password', 'password');
    await page.click('main button[type=submit]');
    await page.waitForURL((url) => url.pathname !== '/login');

    if (['owner', 'institution'].includes(person)) {
        await page.goto(`${base}/confirm-password`);
        await page.fill('#password', 'password');
        await page.click('main button[type=submit]');
        await page.waitForURL((url) => url.pathname !== '/confirm-password');
    }
}

async function checkPage(page, person, path, width) {
    const where = `${person} ${path} at ${width}px`;
    const ours = !path.startsWith('/admin');
    await page.setViewportSize({ width, height: 800 });
    const response = await page.goto(base + path, { waitUntil: 'networkidle' });
    const expected = errorPages[path] ?? 200;

    if (response.status() !== expected || new URL(page.url()).pathname !== path) {
        report(where, `got ${response.status()} at ${page.url()}`);
        return;
    }

    const extra = await page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth);
    if (extra > 0) report(where, `scrolls sideways by ${extra}px`);

    await page.addScriptTag({ path: axe });
    const { violations } = await page.evaluate(() => window.axe.run(document, { runOnly: ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'] }));
    for (const violation of violations) {
        // Filament's own filter button: its counter is not part of its label.
        if (!ours && violation.id === 'label-content-name-mismatch') continue;
        report(where, `${violation.id}: ${violation.nodes.map((node) => node.target.join(' ')).slice(0, 3).join(' | ')}`);
    }

    if (ours) {
        // Links inside sentences are exempt, as in WCAG.
        const small = await page.evaluate(() =>
            [...document.querySelectorAll('a, button, select, summary, input:not([type=hidden], [type=checkbox])')]
                .filter((el) => el.checkVisibility() && !el.closest('p, li p, label, .prose-page li') && !el.matches('[href="#main"]'))
                .filter((el) => el.getBoundingClientRect().height < 43.5)
                .map((el) => el.outerHTML.slice(0, 80)),
        );
        if (small.length) report(where, `targets under 44px: ${small.join(' | ')}`);

        await checkKeyboard(page, where);
    }

    if (shots) await page.screenshot({ path: `${shots}/${person}${path.replace(/[0-9a-z]{26}/gi, 'id').replaceAll('/', '_')}-${width}.png`, fullPage: true });
    checked++;
}

// Tab from the top: every control must be reached, and show that it has focus.
async function checkKeyboard(page, where) {
    const total = await page.evaluate(() => {
        document.activeElement?.blur();
        window.scrollTo(0, 0);
        const controls = [...document.querySelectorAll('a[href], button, select, summary, input:not([type=hidden])')].filter((el) => el.checkVisibility() && !el.disabled);
        controls.forEach((el, index) => (el.dataset.tab = index));
        document.body.tabIndex = -1;
        document.body.focus();
        return controls.length;
    });
    const reached = new Set();

    // Date fields have several stops, so allow some spare presses.
    for (let press = 0; press < total + 8 && reached.size < total; press++) {
        await page.keyboard.press('Tab');
        const focus = await page.evaluate(() => {
            const el = document.activeElement;
            const style = getComputedStyle(el);
            return { tab: el.dataset.tab, html: el.outerHTML.slice(0, 80), visible: parseFloat(style.outlineWidth) >= 2 && style.outlineStyle !== 'none' };
        });
        if (focus.tab === undefined) continue;
        if (press === 0 && !focus.html.includes('#main')) report(where, 'the skip link is not first');
        if (!focus.visible) report(where, `no visible focus on ${focus.html}`);
        reached.add(focus.tab);
    }

    if (reached.size < total) report(where, `Tab reached ${reached.size} of ${total} controls`);
}

async function checkBehaviour(browser) {
    const context = await browser.newContext({ viewport: { width: 360, height: 800 } });
    const page = await context.newPage();

    await page.goto(`${base}/`);
    await page.focus('summary');
    await page.keyboard.press('Enter');
    if (!(await page.isVisible('details nav'))) report('menu', 'Enter does not open it');
    await page.keyboard.press('Escape');
    if (await page.isVisible('details nav')) report('menu', 'Escape does not close it');

    await page.goto(`${base}/login`);
    await page.fill('#email', 'typed@example.com');
    await page.fill('#password', 'wrong');
    await context.setOffline(true);
    await page.click('main button');
    await page.waitForSelector('#offline', { timeout: 5000 }).catch(() => report('offline', 'no message'));
    if ((await page.inputValue('#email')) !== 'typed@example.com') report('offline', 'typed text was lost');
    await context.setOffline(false);
    await page.waitForSelector('#offline', { state: 'hidden' });

    // With no internet, a browser can say "offline" while a site on the same PC works.
    const wrong = await browser.newContext();
    await wrong.addInitScript(() => Object.defineProperty(Navigator.prototype, 'onLine', { get: () => false }));
    const local = await wrong.newPage();
    await local.goto(`${base}/login`);
    await local.fill('#email', 'nobody@example.com');
    await local.fill('#password', 'wrong');
    await local.click('main button');
    await local.waitForSelector('#email-error', { timeout: 5000 }).catch(() => report('offline', 'a reachable site refuses to send forms'));
    if (await local.isVisible('#offline')) report('offline', 'the message shows although the site is reachable');
    await wrong.close();

    let posts = 0;
    await page.route('**/login', async (route) => {
        if (route.request().method() === 'POST') {
            posts++;
            await new Promise((resolve) => setTimeout(resolve, 600));
        }
        await route.continue();
    });
    const busy = await page.evaluate(() => {
        const button = document.querySelector('main button');
        button.click();
        button.click();
        return button.getAttribute('aria-busy');
    });
    if (busy !== 'true') report('loading', 'the button does not show it');
    await page.waitForSelector('#email-error');
    if (posts !== 1) report('loading', `the form was sent ${posts} times`);
    if ((await page.evaluate(() => document.activeElement.id)) !== 'email') report('errors', 'focus does not move to the first one');
    await context.close();

    const plain = await browser.newContext({ javaScriptEnabled: false, viewport: { width: 360, height: 800 } });
    const simple = await plain.newPage();
    await simple.goto(`${base}/`);
    await simple.click('summary');
    if (!(await simple.isVisible('details nav'))) report('menu', 'does not open without JavaScript');
    await plain.close();
}

if (shots) mkdirSync(shots, { recursive: true });
const browser = await chromium.launch({ executablePath });

for (const [person, list] of Object.entries(pages)) {
    const context = await browser.newContext();
    const page = await context.newPage();
    page.on('pageerror', (error) => report(person, `script error: ${error.message}`));
    page.on('request', (request) => {
        const url = request.url();
        if (url.startsWith('http') && !url.startsWith(base) && !page.url().includes('/admin')) report(person, `loads from another site: ${url}`);
    });
    if (person !== 'guest') await signIn(page, person);
    for (const path of list) for (const width of widths) await checkPage(page, person, path, width);
    await context.close();
}

await checkBehaviour(browser);
await browser.close();

console.log(`${checked} page checks, ${problems.length} problems`);
problems.forEach((problem) => console.log(`- ${problem}`));
process.exit(problems.length || checked === 0 ? 1 : 0);
