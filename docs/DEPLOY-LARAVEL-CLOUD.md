# Despliegue GMC Motor's en Laravel Cloud

Repositorio: **https://github.com/betitopr/GMC-MOTOR-S-.git**

Este documento continúa tras la **Fase A** (fixes en código). Las fases B en adelante las ejecutas tú; los comandos están listos para copiar.

---

## ¿GitHub, GitLab o Bitbucket?

Laravel Cloud acepta **cualquiera de los tres**. No necesitas Bitbucket ni un “tipo especial” de repo: un repositorio normal de **GitHub** es válido. En tu caso conecta directamente `betitopr/GMC-MOTOR-S-`.

---

## Checklist de archivos en el repositorio (PASO 1)

| Archivo / carpeta | Estado en GMC Motor's |
|-------------------|------------------------|
| `.env.example` | Actualizado (sin secretos ni datos reales de producción) |
| `composer.json` / `composer.lock` | Sí — subir ambos |
| `package.json` / `package-lock.json` | Sí — subir ambos |
| `vite.config.js` | Sí (incluye tema Filament + `app.css` + `app.js`) |
| `database/migrations/` | Sí — **sin** `_from_existing_db` (archivado en `database/_archive/`) |
| `config/permission.php` | Sí (Spatie / Filament Shield) |
| `.gitignore` | Excluye `.env`, `/vendor`, `/node_modules`, `/public/build` |

**Nunca subir:** `.env`, `vendor/`, `node_modules/`, `public/build/`, `public/hot`.

---

## Fase B — Preparación local (antes del push)

### B.1 Verificar Laravel

```bash
cd d:\Herd\gmc_motors
composer update laravel/framework --with-all-dependencies
php artisan --version
```

Requisito Cloud: Laravel 9+ (este proyecto usa **Laravel 12**).

### B.2 Limpiar cachés locales

```bash
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
```

### B.3 Probar migraciones (MySQL recomendado)

Las vistas `vw_*` usan sintaxis **MySQL**. En Cloud crea base de datos **MySQL**, no PostgreSQL.

```bash
# Con .env apuntando a MySQL local o temporal:
php artisan migrate:fresh --force
# Sin datos demo (producción-like):
# no ejecutar --seed, o dejar GMC_SEED_DEMO_ENABLED=false
```

Demo solo en local:

```bash
# En .env local:
# GMC_SEED_DEMO_ENABLED=true
# GMC_SEED_DEMO_PASSWORD=tu-clave-local-segura
php artisan gmc:refresh
```

### B.4 Build de assets (verificar antes de Cloud)

```bash
npm ci
npm run build
```

Entradas Vite del proyecto (`vite.config.js`):

- `resources/css/app.css`
- `resources/css/filament/admin/theme.css`
- `resources/js/app.js`

Filament carga el tema vía `->viteTheme()` en `AdminPanelProvider`. No uses `<link href="/css/...">` fijos para assets compilados.

### B.5 Generar APP_KEY para el dashboard

```bash
php artisan key:generate --show
```

Copia el valor en variables de Laravel Cloud (`APP_KEY`).

### B.6 Subir a GitHub

```bash
git status
git add .
git commit -m "Fase A: preparación deploy Laravel Cloud"
git push origin main
```

---

## Fase C — Laravel Cloud (navegador)

1. Entra a [cloud.laravel.com](https://cloud.laravel.com).
2. **New application** → conecta GitHub → repo `betitopr/GMC-MOTOR-S-`.
3. Branch de producción: `main`.
4. **PHP:** 8.3 u 8.4.
5. **Node:** 22 o 24.
6. **Resource → Database → MySQL** y vincúlala al environment.

### Variables de entorno (ajustadas a este proyecto)

Cloud inyecta `DB_*` al vincular la DB. Configura manualmente:

```env
APP_NAME=GMC Motor's
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...generado en B.5...
APP_URL=https://tu-dominio.laravel.cloud

APP_LOCALE=es
APP_FALLBACK_LOCALE=es

SESSION_DRIVER=database
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true

CACHE_STORE=database
QUEUE_CONNECTION=sync

LOG_CHANNEL=stack
LOG_LEVEL=warning

GMC_RUC=
GMC_BUSINESS_NAME=
GMC_TRADE_NAME=
GMC_TAGLINE=
GMC_ADDRESS=
GMC_PHONE=
GMC_EMAIL=

GMC_SEED_DEMO_ENABLED=false
```

Opcional más adelante: Redis (KV Store) para `CACHE_STORE=redis` si quieres más rendimiento.

**No uses** `SESSION_DRIVER=cookie` en este proyecto: el POS y Filament dependen de sesión en servidor (`database`).

### Build commands (Deployments)

Ajuste respecto a documentación genérica: `config:cache` / `route:cache` / `view:cache` van en **build**, no en deploy. **No** uses `php artisan storage:link` en deploy (Cloud: el enlace no persiste; usa Object Storage si subes archivos).

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Deploy commands

```bash
php artisan migrate --force
```

**No ejecutar en producción:**

- `php artisan db:seed` / `gmc:refresh` / `migrate:fresh`
- `php artisan optimize:clear`
- `php artisan storage:link`

### Push to deploy

Con Push to Deploy activo, cada `git push` a `main` dispara un deploy.

---

## Fase D — Tras el primer deploy exitoso

### D.1 Crear administrador (Commands → Tinker o one-shot)

El modelo `User` requiere columna `role` = `ADMIN` y acceso Filament vía `canAccessPanel`. Con Filament Shield, asigna `super_admin`:

```php
$user = \App\Models\User::create([
    'name' => 'Administrador',
    'email' => 'admin@tudominio.com',
    'password' => bcrypt('contraseña-segura'),
    'role' => \App\Models\User::ROLE_ADMIN,
]);

$role = \Spatie\Permission\Models\Role::firstOrCreate(
    ['name' => 'super_admin', 'guard_name' => 'web']
);
$user->assignRole($role);
```

Luego (una vez por environment):

```bash
php artisan shield:generate --all
```

### D.2 Pruebas funcionales

| URL | Quién |
|-----|--------|
| `/login` | Todos |
| `/pos` | Vendedor / admin |
| `/admin` | Solo admin (`role=ADMIN`) |
| PDF `/invoices/{id}/pdf` | Autenticado |

Verifica widgets del dashboard (consultan vistas `vw_*` en MySQL).

### D.3 Impresión térmica

En Cloud **no** hay impresora Windows. El POS usa PDF / vista `pos.receipt` + impresión del navegador.

---

## Resumen de fases

| Fase | Contenido | Responsable |
|------|-----------|-------------|
| **A** | Migraciones archivadas, `.env.example`, seeder seguro, `gmc:refresh`, `permission.php`, esta guía | ✅ Completada (código) |
| **B** | Verificar build/migrate local, `APP_KEY`, push a GitHub | Tú |
| **C** | App en Cloud, MySQL, env vars, build/deploy commands | Tú (navegador) |
| **D** | Admin, Shield, pruebas POS/Admin | Tú |

---

## Referencias

- [Laravel Cloud — Environments](https://cloud.laravel.com/docs/environments)
- [Laravel Cloud — Domains](https://cloud.laravel.com/docs/domains)
