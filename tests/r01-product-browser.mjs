import { chromium, expect } from '@playwright/test';
import { execFileSync } from 'node:child_process';

let input = '';
for await (const chunk of process.stdin) input += chunk;
const { base, admin, operator, branch, phase, moduleNames, screenshotDir } = JSON.parse(input);
const product = '/admin/product-configuration';
const browser = await chromium.launch({ channel: 'chrome', headless: true });
const csrf = page => page.locator('form[action="/admin/logout"] input[name="_token"]').inputValue();
const login = async credentials => {
  const page = await browser.newPage();
  await page.goto(base + '/admin/login');
  await page.getByLabel('Correo electrónico').fill(credentials.email);
  await page.getByLabel('Contraseña', { exact: true }).fill(credentials.password);
  await page.getByRole('button', { name: 'Iniciar sesión' }).click();
  await expect(page).not.toHaveURL(base + '/admin/login');
  return page;
};
const post = (page, path, form) => page.request.post(base + path, { form, maxRedirects: 0 });
const visit = async (page, path, status = 200) => {
  const response = await page.goto(base + path);
  expect(response.status()).toBe(status);
};
const banner = (page, text) => expect(page.locator('main [role="status"]').first()).toContainText(text);
const reportUrls = ['/admin/reports', '/admin/reports/export?format=pdf', '/admin/reports/export?format=xlsx'];

try {
  const guest = await browser.newPage();
  expect((await guest.request.get(base + product, { maxRedirects: 0 })).status()).toBe(303);
  await guest.close();

  const staff = await login(operator);
  if (phase === 'modules') {
    const superadmin = await login(admin);
    await visit(superadmin, product);
    const token = await csrf(superadmin);
    const inventory = superadmin.getByRole('article', { name: 'Inventario', exact: true });
    await expect(inventory.getByText(/Primero deshabilita.*Compras.*Cotizaciones/)).toBeVisible();
    await expect(inventory.getByRole('button')).toHaveCount(0);
    const order = [
      ['M14', '/admin/returns', '/admin/returns/action'],
      ['M10', '/admin/deliveries', '/admin/deliveries/action'],
      ['M09', '/admin/transfers', '/admin/transfers/action'],
      ['M08', '/admin/quotes', '/admin/quotes/save'],
      ['M11', '/admin/cms', '/admin/cms/save'],
      ['M04', '/admin/prices', '/admin/taxes/rates/create'],
      ['M07', '/admin/customers', '/admin/customers/update'],
      ['M06', '/admin/purchases', '/admin/purchases/receipts/create'],
      ['M05', '/admin/inventory', '/admin/inventory/adjustments'],
      ['M03', '/admin/products/import', '/admin/products/import/confirm'],
      ['M12', '/admin/notifications', '/admin/notifications/read'],
    ];
    const flip = async (code, enabled, revision) => {
      expect((await post(superadmin, product, { _token: token, code, enabled, revision })).status()).toBe(303);
    };
    for (const [code, getPath, postPath] of order) {
      await flip(code, '0', '0');
      expect((await superadmin.request.get(base + getPath)).status(), code + ' blocks GET').toBe(403);
      expect((await post(superadmin, postPath, { _token: token })).status(), code + ' blocks POST').toBe(403);
    }
    await visit(superadmin, '/', 404);
    await visit(superadmin, product);
    await expect(superadmin.locator('.admin-notification-menu')).toHaveCount(0);
    await expect(superadmin.getByRole('link', { name: 'Catálogo', exact: true })).toHaveCount(0);
    for (const command of ['schedule', 'work']) {
      const output = execFileSync('php', ['bin/jobs.php', command], { encoding: 'utf8' });
      expect(JSON.parse(output).paused).toBe(true);
    }
    const deliveries = superadmin.getByRole('article', { name: 'Entregas', exact: true });
    await expect(deliveries.getByText(/Primero habilita.*Inventario.*Cotizaciones.*Transferencias/)).toBeVisible();
    await flip('M10', '1', '1');
    await visit(superadmin, product);
    await banner(superadmin, 'Primero habilita');
    for (const [code] of order.reverse()) await flip(code, '1', '1');
    await visit(superadmin, product);
    await expect(superadmin.getByText('Deshabilitado', { exact: true })).toHaveCount(0);
    await expect(superadmin.getByRole('link', { name: 'Catálogo', exact: true })).toHaveCount(1);
    await visit(superadmin, '/pagina?slug=r01-integracion');
    console.log('PASS: once módulos adicionales bloquean GET y POST y vuelven a habilitarse.');
  } else if (phase === 'cms-blocked') {
    await visit(staff, '/admin/cms/settings');
    await expect(staff.getByText('Bloqueadas en Configuración del producto')).toBeVisible();
    for (const [target, extra] of [['intake_global', {}], ['intake', { branch_id: branch }]]) {
      expect((await post(staff, '/admin/cms/settings', {
        _token: await csrf(staff), target, enabled: '1', expected: '0', ...extra
      })).status()).toBe(303);
      await visit(staff, '/admin/cms/settings');
      await banner(staff, 'bloqueada por la configuración del producto');
    }
    await visit(staff, '/pagina?slug=r01-integracion');
    await visit(staff, '/');
    await expect(staff.locator('a[href^="/solicitar-cotizacion"]')).toHaveCount(0);
    await visit(staff, '/solicitar-cotizacion', 404);
    console.log('PASS: CMS bloqueado con POST directo y sesiones reales.');
  } else {
    await visit(staff, product, 403);
    expect((await post(staff, product, { _token: await csrf(staff), code: 'M13', enabled: '0', revision: '0' })).status()).toBe(403);
    await expect(staff.getByRole('link', { name: 'Configuración del producto' })).toHaveCount(0);

    const superadmin = await login(admin);
    await expect(superadmin).toHaveURL(base + '/admin');
    const administration = superadmin.locator('[data-admin-nav-group="administration"]');
    await administration.getByRole('link', { name: 'Configuración del producto' }).click();
    await expect(superadmin).toHaveURL(base + product);
    await expect(superadmin.getByRole('heading', { name: 'Configuración del producto' })).toBeVisible();
    for (const name of moduleNames) {
      await expect(superadmin.getByRole('heading', { name, exact: true })).toHaveCount(1);
    }
    await expect(superadmin.getByRole('button', { name: 'Deshabilitar Reportes' })).toHaveCount(1);
    for (const [width, columns] of [[360, 1], [768, 2], [1440, 3], [3360, 6]]) {
      await superadmin.setViewportSize({ width, height: 920 });
      await superadmin.evaluate(() => document.fonts.ready);
      const sidebar = superadmin.locator('#admin-sidebar');
      if (width < 900) {
        const rightEdge = () => sidebar.evaluate(menu => menu.getBoundingClientRect().right);
        await expect.poll(rightEdge).toBeLessThanOrEqual(0);
        await superadmin.getByRole('button', { name: 'Abrir navegación' }).click();
        await expect.poll(rightEdge).toBeGreaterThanOrEqual(247);
        await sidebar.getByRole('button', { name: 'Cerrar navegación' }).click();
        await expect.poll(rightEdge).toBeLessThanOrEqual(0);
      }
      expect(await superadmin.evaluate(() => document.documentElement.scrollWidth <= innerWidth)).toBe(true);
      const grid = superadmin.locator('.product-module-list');
      expect(await grid.evaluate(element => getComputedStyle(element).gridTemplateColumns.split(' ').length)).toBe(columns);
      expect(await grid.evaluate(element => {
        const main = element.closest('main');
        const padding = getComputedStyle(main);
        return Math.abs(main.clientWidth - parseFloat(padding.paddingLeft) - parseFloat(padding.paddingRight)
          - element.getBoundingClientRect().width);
      })).toBeLessThan(2);
      await superadmin.screenshot({ path: screenshotDir + '/product-' + width + '.png', fullPage: true, animations: 'disabled' });
    }

    await visit(staff, reportUrls[0]);
    for (const url of reportUrls.slice(1)) expect((await staff.request.get(base + url)).status()).toBe(200);
    await visit(superadmin, product);
    expect((await post(superadmin, product, { code: 'M13', enabled: '0', revision: '0' })).status()).toBe(419);
    expect((await post(superadmin, product, { _token: await csrf(superadmin), code: 'M00', enabled: '0', revision: '0' })).status()).toBe(303);
    await visit(superadmin, product);
    await banner(superadmin, 'módulo es esencial');

    const act = async (label, expected) => {
      await superadmin.getByRole('button', { name: label + ' Reportes' }).click();
      const dialog = superadmin.getByRole('dialog', { name: label + ' Reportes' });
      await expect(dialog).toBeVisible();
      await dialog.getByRole('button', { name: label, exact: true }).click();
      await expect(superadmin.getByRole('article', { name: 'Reportes' }).getByText(expected, { exact: true })).toBeVisible();
      await banner(superadmin, 'Disponibilidad guardada.');
    };
    await superadmin.getByRole('button', { name: 'Deshabilitar Reportes' }).focus();
    await superadmin.keyboard.press('Enter');
    await expect(superadmin.getByRole('dialog', { name: 'Deshabilitar Reportes' })).toBeVisible();
    await superadmin.keyboard.press('Escape');
    await expect(superadmin.getByRole('button', { name: 'Deshabilitar Reportes' })).toBeVisible();
    await act('Deshabilitar', 'Deshabilitado');

    await visit(staff, '/admin');
    await expect(staff.getByRole('link', { name: 'Reportes', exact: true })).toHaveCount(0);
    for (const url of reportUrls) expect((await staff.request.get(base + url)).status()).toBe(403);
    const reloaded = await login(admin);
    await visit(reloaded, product);
    await expect(reloaded.getByRole('article', { name: 'Reportes' }).getByText('Deshabilitado', { exact: true })).toBeVisible();
    await reloaded.close();

    await act('Habilitar', 'Habilitado');
    await visit(superadmin, reportUrls[0] + '?report=audit');
    await visit(staff, reportUrls[0]);
    await expect(staff.getByRole('link', { name: 'Reportes', exact: true })).toHaveCount(1);
    for (const url of reportUrls.slice(1)) expect((await staff.request.get(base + url)).status()).toBe(200);

    await visit(superadmin, '/admin/cms/settings');
    const changePublication = async (target, enabled, expected) => {
      expect((await post(superadmin, '/admin/cms/settings', { _token: await csrf(superadmin), target, enabled, expected })).status()).toBe(303);
      await visit(superadmin, '/admin/cms/settings');
      await banner(superadmin, 'Configuración guardada.');
    };
    await changePublication('site', '0', '1');
    await visit(superadmin, '/pagina?slug=r01-integracion', 404);
    await visit(superadmin, '/admin/cms/settings');
    await changePublication('site', '1', '0');
    await visit(superadmin, '/pagina?slug=r01-integracion');
    await expect(superadmin.getByRole('heading', { name: 'Página conservada' })).toBeVisible();
    await visit(superadmin, '/admin/cms/settings');
    await changePublication('intake_global', '0', '1');
    await visit(superadmin, '/admin/notifications');
    await visit(superadmin, '/admin/reviews');
    await visit(superadmin, '/admin/branches');
    console.log('PASS: navegador real, acceso del superadmin desde Administración, permisos, CSRF, confirmación por teclado, reportes, CMS y 4 tamaños.');
  }
} finally {
  await browser.close();
}
