// Pruebas de extremo a extremo: recorren la aplicación con un navegador real.
import assert from 'node:assert/strict';
import { mkdirSync } from 'node:fs';
import { after, before, test } from 'node:test';
import { chromium } from 'playwright';

const URL_BASE = process.env.URL_BASE ?? 'http://127.0.0.1:8080';
const CLAVE = 'demo-fortafyt';
let navegador;
let pagina;

const ir = (ruta) => pagina.goto(URL_BASE + ruta);
const aviso = () => pagina.locator('.aviso').innerText();
const captura = (nombre) => pagina.screenshot({ path: `capturas/${nombre}.png` });

async function entrar(email) {
  await ir('/login');
  await pagina.fill('[name=email]', email);
  await pagina.fill('[name=contrasena]', CLAVE);
  await pagina.click('main .boton');
}

before(async () => {
  mkdirSync('capturas', { recursive: true });
  navegador = await chromium.launch();
  pagina = await navegador.newPage({ viewport: { width: 1440, height: 900 } });
  pagina.on('dialog', (dialogo) => dialogo.accept());
});
after(() => navegador.close());

test('sin sesión se redirige al login', async () => {
  await ir('/tienda');
  assert.match(pagina.url(), /\/login$/);
});

test('registro con contraseña hasheada e inicio de sesión', async () => {
  const email = `nuevo${Date.now()}@example.com`;
  await ir('/registro');
  await pagina.fill('[name=nombre]', '<b>Ana</b>');
  await pagina.fill('[name=email]', email);
  await pagina.fill('[name=contrasena]', CLAVE);
  await pagina.click('main .boton');
  assert.match(await aviso(), /Cuenta creada/);
  await entrar(email);
  assert.equal(new URL(pagina.url()).pathname, '/');
  await pagina.click('form[action="/salir"] button');
});

test('rechaza una contraseña incorrecta', async () => {
  await ir('/login');
  await pagina.fill('[name=email]', 'socio@example.com');
  await pagina.fill('[name=contrasena]', 'no-es-esta');
  await pagina.click('main .boton');
  assert.match(await aviso(), /incorrectos/);
});

test('compra: añadir, cambiar cantidad y pagar', async () => {
  await entrar('socio@example.com');
  await ir('/tienda');
  await captura('tienda');
  await pagina.locator('.producto .boton').nth(0).click();
  await pagina.locator('.producto .boton').nth(1).click();
  await ir('/carrito');
  assert.equal(await pagina.locator('.total').innerText(), '49,98 €');
  await pagina.locator('[aria-label="Añadir uno"]').first().click();
  assert.equal(await pagina.locator('.total').innerText(), '69,97 €');
  await captura('carrito');
  await pagina.click('form[action="/carrito/comprar"] button');
  assert.match(await aviso(), /Pedido registrado/);
});

test('reservas: crear, evitar duplicados y cancelar', async () => {
  const manana = new Date(Date.now() + 2 * 86400000).toISOString().slice(0, 10);
  const reservar = async () => {
    await ir('/');
    await pagina.selectOption('[name=id_sala]', { label: 'Yoga' });
    await pagina.fill('[name=fecha]', manana);
    await pagina.fill('[name=hora]', '18:00');
    await pagina.click('form[action="/reservas"] .boton');
  };
  await reservar();
  assert.match(await aviso(), /Clase reservada/);
  await captura('reservas');
  await reservar();
  assert.match(await aviso(), /Ya tenías/);
  await pagina.click('form[action="/reservas/cancelar"] button');
  assert.match(await aviso(), /cancelada/);
});

test('el IMC se calcula y se guarda', async () => {
  await ir('/perfil');
  await pagina.fill('[name=peso]', '70');
  await pagina.fill('[name=altura]', '1.75');
  await pagina.click('form[action="/perfil/medidas"] .boton');
  assert.match(await pagina.locator('.imc').innerText(), /22\.9\s+Saludable/);
});

test('un socio no entra en administración', async () => {
  assert.equal((await ir('/admin')).status(), 403);
});

test('un POST sin token CSRF se rechaza', async () => {
  const respuesta = await pagina.request.post(`${URL_BASE}/carrito/vaciar`);
  assert.equal(respuesta.status(), 419);
});

test('el administrador gestiona salas y los nombres salen escapados', async () => {
  await pagina.click('form[action="/salir"] button');
  await entrar('admin@example.com');
  await ir('/admin');
  assert.equal(await pagina.locator('td b').count(), 0);
  await pagina.fill('[name=nombre]', 'Zumba');
  await pagina.click('form[action="/admin/salas"] .boton');
  assert.equal(await pagina.getByRole('cell', { name: 'Zumba' }).count(), 1);
  await pagina.locator('tr', { hasText: 'Zumba' }).getByRole('button').click();
  assert.equal(await pagina.getByRole('cell', { name: 'Zumba' }).count(), 0);
});

test('cambia de idioma', async () => {
  await pagina.click('form[action="/idioma"] button');
  assert.equal(await pagina.locator('h1').innerText(), 'Book a class');
});
