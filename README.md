# Fortafyt Gym

Aplicación web para gestionar un gimnasio: reservas de clases, tienda de suplementos, pase QR y panel de administración. Es mi proyecto final de DAW, revisado después de terminar el curso.

![Tienda de Fortafyt](docs/tienda.png)

## Qué hace

- Registro e inicio de sesión con dos roles: socio y administrador.
- Reserva y cancelación de clases, sin duplicados ni fechas pasadas.
- Tienda con carrito en sesión. Los pedidos se guardan en la base de datos.
- Pase QR por socio, calculadora de IMC y foto de perfil.
- Español e inglés, modo claro y oscuro.

## Tecnologías

PHP 8.3 sin framework, MariaDB con PDO, JavaScript, CSS y Docker. Las pruebas usan Playwright y se ejecutan en GitHub Actions.

## Cómo arrancarlo

Necesitas Docker.

```bash
docker compose up -d --build
docker compose exec web php bin/crear-demo.php
```

Abre <http://localhost:8080> y entra con `socio@example.com` o `admin@example.com`. La contraseña de las dos cuentas de prueba es `demo-fortafyt`.

## Estructura

| Carpeta | Contenido |
| --- | --- |
| `public/` | Punto de entrada y archivos estáticos |
| `src/Controladores/` | Reciben la petición y deciden la respuesta |
| `src/Modelos/` | Consultas a la base de datos |
| `vistas/` | Plantillas HTML |
| `tests/` | Pruebas de extremo a extremo |

## Seguridad

- Contraseñas con `password_hash` y consultas siempre preparadas.
- Token CSRF en todos los formularios y cambios de datos solo por POST.
- Las fotos se validan por su contenido real y se guardan con un nombre aleatorio.
- Los datos de conexión se leen de variables de entorno.

## Limitaciones

El pago es simulado y el QR se genera con un servicio externo (`api.qrserver.com`).
