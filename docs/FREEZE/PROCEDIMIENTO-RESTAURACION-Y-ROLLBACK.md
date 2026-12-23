# Procedimiento de restauración y rollback — Senvios v0.5.0

Aplica al respaldo `backups/freeze-v0.5.0-20261223/` y a la etiqueta Git `v0.5.0`.
**Nunca** subas `backups/`, `.env` ni copias de la base de datos a Git.

## 1. Ubicación del respaldo

```
backups/freeze-v0.5.0-20261223/        (ignorado por Git)
  codigo/senvios-core-v0.5.0.bundle    historial Git completo
  codigo/working-tree-v0.5.0.zip       archivos del commit congelado
  base-datos/database.sqlite           base local
  archivos/storage-app.tar.gz          storage/app
  configuracion/env.local.backup       .env local (credenciales: manejarlo con cuidado)
  configuracion/env.keys.txt           nombres de variables
  configuracion/.env.example           plantilla
  SHA256SUMS.txt                       huellas SHA-256
```

Recomendación: copiar esta carpeta a un medio externo (disco o almacenamiento seguro) y guardar `env.local.backup` por separado con acceso restringido.

## 2. Verificar integridad antes de restaurar

```bash
cd backups/freeze-v0.5.0-20261223
sha256sum -c SHA256SUMS.txt
git bundle verify codigo/senvios-core-v0.5.0.bundle
```

Los seis archivos deben decir `OK` y el bundle “records a complete history”.

## 3. Restauración del código

Opción A — desde el remoto (si la etiqueta ya está publicada):

```bash
git clone https://github.com/Teniente33/senvios-core.git senvios-restore
cd senvios-restore
git fetch --tags
git checkout v0.5.0
composer install --no-dev --optimize-autoloader
npm install && npm run build     # opcional si public/build ya viene en el repo
```

Opción B — desde el respaldo, sin red:

```bash
git clone backups/freeze-v0.5.0-20261223/codigo/senvios-core-v0.5.0.bundle senvios-restore
cd senvios-restore
git checkout v0.5.0
# Copiar o enlazar vendor/ desde un entorno válido, o ejecutar composer install
```

Opción C — solo archivos (sin historial):

```bash
unzip backups/freeze-v0.5.0-20261223/codigo/working-tree-v0.5.0.zip -d senvios-restore
```

## 4. Restauración de la configuración

```bash
cp backups/freeze-v0.5.0-20261223/configuracion/env.local.backup senvios-restore/.env
```

- Ajustar `APP_URL` y `DB_DATABASE` al entorno destino.
- Si cambia la `APP_KEY`, los datos cifrados (p. ej. `carrier_accounts.api_key`) dejan de leerse: conserva la misma `APP_KEY` al restaurar datos.
- En producción: `APP_ENV=production`, `APP_DEBUG=false` y credenciales reales de STP, PayPal y Mercado Pago.

## 5. Restauración de la base de datos

1. Detén el servidor web o pon la app en mantenimiento: `php artisan down`.
2. Guarda la BD actual antes de reemplazarla:
   ```bash
   cp database/database.sqlite database/database.sqlite.antes-de-restaurar
   ```
3. Copia la BD del respaldo:
   ```bash
   cp backups/freeze-v0.5.0-20261223/base-datos/database.sqlite database/database.sqlite
   ```
4. Revisa el estado de migraciones (no ejecutes migraciones destructivas):
   ```bash
   php artisan migrate:status
   ```
5. Si hay migraciones pendientes y se decide aplicarlas (son aditivas), hazlo solo tras confirmar que la BD está respaldada:
   ```bash
   php artisan migrate --force
   ```
6. Levanta la app: `php artisan up`.

## 6. Restauración de archivos

```bash
tar -xzf backups/freeze-v0.5.0-20261223/archivos/storage-app.tar.gz
php artisan storage:link       # si falta public/storage
```

## 7. Verificación posterior a la restauración

```bash
php artisan about --only=environment
php artisan route:list --except-vendor | tail -2       # 124 rutas
php artisan test                                      # 70 passed (351 assertions)
php artisan view:cache
```

Comprobar además en el navegador: `/login` (200), inicio de sesión con usuario demo en local, `/dashboard` (200), `/manifest.webmanifest`, `/sw.js` y `/offline.html` (200).

Evidencia de la última verificación aislada: `docs/FREEZE/evidencias/verificacion-restauracion.txt`.

## 8. Rollback de la versión congelada

### 8.1 Volver a la versión anterior en código

Identifica el commit anterior al congelamiento (`b38517e`) y elige una opción:

- **Revertir el commit de congelamiento (recomendado, conserva historial):**
  ```bash
  git checkout main
  git revert <commit-de-congelamiento>
  git push origin main
  ```
- **Volver a la etiqueta anterior (si se requiere una versión previa):**
  ```bash
  git checkout v0.4.0-zr
  # o crear una rama desde esa etiqueta:
  git switch -c rollback/v0.4.0-zr v0.4.0-zr
  ```

El commit de congelamiento solo añade documentación y `.gitignore`; revertirlo no cambia la aplicación.

### 8.2 Rollback de base de datos

1. `php artisan down`.
2. Restaura la copia previa: `database/database.sqlite.antes-de-restaurar` (o la copia de Hostinger previa al cambio).
3. `php artisan up`.

Si el rollback de código baja de versión y la BD ya tenía migraciones nuevas aplicadas, restaura también la BD previa: las migraciones de Senvios no se revierten automáticamente en producción.

### 8.3 Rollback del congelamiento (deshacer etiqueta y rama)

Solo si el equipo decide anular el congelamiento:

```bash
git tag -d v0.5.0
git push origin :refs/tags/v0.5.0      # borra la etiqueta remota
git branch -d develop                  # local
git push origin --delete develop       # remoto
```

No ejecutes estos comandos sin confirmación del responsable del repositorio.

### 8.4 Rollback en Hostinger (sin SSH interactivo)

En la terminal de Hostinger:

```bash
cd /home/u614241854/senvios
git fetch --tags
git checkout <etiqueta-o-commit-anterior>
php artisan view:clear && php artisan view:cache && php artisan optimize:clear
```

Si se restauró la BD, sustituir el archivo de base de datos antes de refrescar cachés.

## 9. Lista rápida de comprobación

- [ ] `sha256sum -c SHA256SUMS.txt` → OK
- [ ] `git describe --tags` → `v0.5.0`
- [ ] `php artisan migrate:status` revisado
- [ ] `php artisan test` → 70 passed
- [ ] `/login`, `/dashboard`, PWA (manifest, sw, offline) responden
- [ ] `backups/` y `.env` siguen fuera de Git
