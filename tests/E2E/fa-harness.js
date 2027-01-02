const { execFileSync } = require('child_process');
const fs = require('fs');
const path = require('path');

const DEFAULT_BASE_URL = process.env.FA_BASE_URL || 'http://localhost:8090';
const DEFAULT_USER = process.env.FA_USER || 'opencode';
const DEFAULT_PASS = process.env.FA_PASS || 'opencode';
const DEFAULT_COMPANY = process.env.FA_COMPANY || '0';
const DEFAULT_COMPANY_PATH = process.env.FA_COMPANY_PATH || '/home/kevin/Documents/ksf_Infrastructure/FA/ksfii_app/company/0';

function tsId(prefix = 'E2E') {
  return `${prefix}-${Date.now()}`;
}

async function faLogin(page, opts = {}) {
  const baseURL = opts.baseURL || DEFAULT_BASE_URL;
  const user = opts.user || DEFAULT_USER;
  const pass = opts.pass || DEFAULT_PASS;
  const company = opts.company || DEFAULT_COMPANY;
  await page.goto(baseURL + '/');
  await page.waitForSelector('input[name="user_name_entry_field"]', { timeout: 10000 });
  await page.fill('input[name="user_name_entry_field"]', user);
  await page.fill('input[name="password"]', pass);
  const companySel = page.locator('select[name="company_login_name"]');
  if (await companySel.count()) {
    await companySel.selectOption(String(company));
  }
  await Promise.all([
    page.waitForNavigation({ timeout: 15000 }).catch(() => null),
    page.click('input[type="submit"], button[type="submit"]'),
  ]);
  await page.waitForSelector('a:has-text("Logout")', { timeout: 15000 });
  return { baseURL, user, company };
}

function podmanExec(container, args, opts = {}) {
  return execFileSync('sudo', ['-n', 'podman', 'exec', container, ...args], {
    encoding: 'utf8',
    stdio: ['ignore', 'pipe', 'pipe'],
    timeout: opts.timeout || 60000,
  });
}

function ensureDbSetupHelper(container = process.env.FA_CONTAINER || 'ksfii_app-fa') {
  const local = path.resolve(__dirname, 'fa-setup-item.php');
  const remote = '/tmp/fa_setup_item.php';
  execFileSync('sudo', ['-n', 'podman', 'cp', local, `${container}:${remote}`], { stdio: 'pipe', timeout: 30000 });
  return remote;
}

function dbSetup(container, action, args = []) {
  const remote = ensureDbSetupHelper(container);
  const out = podmanExec(container, ['php', remote, '/var/www/html', '0', action, ...args.map(String)]);
  const line = out.trim().split('\n').filter(Boolean).pop() || '{}';
  return JSON.parse(line);
}

async function createStockItem(page, opts) {
  // Reliable DB-backed creation (FA UI insert is ajax/longpoll-flaky under Playwright).
  const stockId = opts.stockId;
  const description = opts.description || stockId;
  const longDescription = opts.longDescription || description;
  const category = opts.category || 1;
  const taxType = opts.taxType || 1;
  const units = opts.units || 'each';
  const mbFlag = opts.mbFlag || 'B';
  const container = opts.container || process.env.FA_CONTAINER || 'ksfii_app-fa';
  const res = dbSetup(container, 'create_item', [stockId, description, longDescription, category, taxType, units, mbFlag]);
  return { stockId, ok: !!res.ok, ...res };
}

async function setSalesPrice(page, opts) {
  const stockId = opts.stockId;
  const price = String(opts.price ?? '9.99');
  const currency = opts.currency || 'USD';
  const salesType = opts.salesType || '1';
  const container = opts.container || process.env.FA_CONTAINER || 'ksfii_app-fa';
  const res = dbSetup(container, 'set_price', [stockId, salesType, currency, price]);
  return { ok: !!res.ok, price, currency, ...res };
}

async function receiveInventoryAdjustment(page, opts) {
  const stockId = opts.stockId;
  const quantity = String(opts.quantity ?? '1');
  const stdCost = String(opts.stdCost ?? '1.00');
  const location = opts.location || 'DEF';
  const reference = opts.reference || ('E2E' + Date.now());
  const container = opts.container || process.env.FA_CONTAINER || 'ksfii_app-fa';
  const res = dbSetup(container, 'receive', [stockId, quantity, stdCost, location, reference]);
  return { ok: !!res.ok, reference, ...res };
}

function generatePngWithText(text, outPath) {
  fs.mkdirSync(path.dirname(outPath), { recursive: true });
  execFileSync('convert', [
    '-size', '640x200', 'xc:white',
    '-fill', 'black', '-pointsize', '28', '-gravity', 'center',
    '-annotate', '+0+0', text,
    outPath,
  ]);
  return outPath;
}

function installCompanyImage(stockId, text, opts = {}) {
  const companyPath = opts.companyPath || DEFAULT_COMPANY_PATH;
  const dir = path.join(companyPath, 'images');
  fs.mkdirSync(dir, { recursive: true });
  const outPath = path.join(dir, `${stockId}.jpg`);
  generatePngWithText(text, outPath);
  return outPath;
}

async function addProductAttribute(page, opts) {
  const stockId = opts.stockId;
  const categoryCode = opts.categoryCode || ('e2e_' + Date.now());
  const categoryLabel = opts.categoryLabel || 'E2E Attribute';
  const value = opts.value || 'yes';
  const container = opts.container || process.env.FA_CONTAINER || 'ksfii_app-fa';
  const res = dbSetup(container, 'add_pa_attribute', [stockId, categoryCode, categoryLabel, value]);
  return { ok: !!res.ok, ...res };
}

module.exports = {
  DEFAULT_BASE_URL,
  tsId,
  faLogin,
  createStockItem,
  setSalesPrice,
  receiveInventoryAdjustment,
  addProductAttribute,
  generatePngWithText,
  installCompanyImage,
  dbSetup,
};
