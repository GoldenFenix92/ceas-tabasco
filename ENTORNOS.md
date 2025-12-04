# 🌍 Configuración de Entornos - Sistema Gobierno de Tabasco

## 📋 Índice

- [Introducción](#introducción)
- [Entornos Disponibles](#entornos-disponibles)
- [Archivos de Configuración](#archivos-de-configuración)
- [Cambiar entre Entornos](#cambiar-entre-entornos)
- [Variables Importantes](#variables-importantes-por-entorno)
- [Bases de Datos](#bases-de-datos)
- [Deployment](#deployment)

---

## 🎯 Introducción

Este proyecto utiliza **múltiples entornos** para separar el código de desarrollo del código de producción, asegurando que los cambios no afecten el sistema en vivo.

### ¿Por qué múltiples entornos?

- ✅ **Seguridad**: Errores en desarrollo no afectan producción
- ✅ **Testing**: Probar cambios sin riesgo
- ✅ **Datos reales protegidos**: Desarrollo usa datos de prueba
- ✅ **Configuraciones específicas**: Debug en desarrollo, seguridad en producción

---

## 🔧 Entornos Disponibles

### 1. **Development** (Desarrollo Local)

**Propósito**: Desarrollo diario en tu computadora

- `APP_ENV=local`
- `APP_DEBUG=true` (Errores detallados)
- Base de datos: `submsap_domcca_dev`
- Correo: `log` (guarda en archivo)
- Usuario: Tú y tu equipo

**Ubicación**: Tu máquina local

### 2. **Production** (Producción)

**Propósito**: Sistema en vivo, usuarios reales

- `APP_ENV=production`
- `APP_DEBUG=false` (Sin detalles de errores)
- Base de datos: `submsap_domcca_prod`
- Correo: SMTP real
- Usuario: Usuarios finales

**Ubicación**: Servidor de producción

### 3. **Testing** (Pruebas Automatizadas)

**Propósito**: Ejecutar tests automatizados

- `APP_ENV=testing`
- Base de datos: SQLite en memoria
- Todo en memoria (rápido)
- Sin persistencia

**Ubicación**: Donde ejecutas `php artisan test`

---

## 📁 Archivos de Configuración

### Archivos `.env.*`

```
proyecto/
├── .env                          # ❌ NO versionar (actual)
├── .env.backup                   # ❌ NO versionar (backup automático)
├── .env.example                  # ✅ Versionar (plantilla general)
├── .env.development.example      # ✅ Versionar (plantilla desarrollo)
├── .env.production.example       # ✅ Versionar (plantilla producción)
└── .env.testing.example          # ✅ Versionar (plantilla testing)
```

### Flujo de Trabajo

```
.env.development.example (GitHub)
         │
         ├─── (copiar) ───► .env (tu máquina)
         │                     │
         │                     └─── (editar valores)
         │
         └─── (en .gitignore: NUNCA se sube)
```

---

## 🔄 Cambiar entre Entornos

### Método 1: Script Automático (Recomendado)

#### Windows CMD:
```bash
cd scripts
cambiar-entorno.bat development
```

#### PowerShell:
```powershell
cd scripts
.\cambiar-entorno.ps1 development
```

**Opciones**:
- `development` - Desarrollo local
- `production` - Producción
- `testing` - Testing

El script:
1. ✅ Crea backup de `.env` actual
2. ✅ Copia la plantilla correspondiente
3. ✅ Limpia cache de configuración
4. ✅ Muestra instrucciones

### Método 2: Manual

```bash
# 1. Backup del .env actual (opcional)
copy .env .env.backup

# 2. Copiar plantilla deseada
copy .env.development.example .env

# 3. Editar .env y configurar valores

# 4. Limpiar cache
php artisan config:clear
```

---

## ⚙️ Variables Importantes por Entorno

### Development

```env
APP_ENV=local
APP_DEBUG=true                    # Mostrar errores detallados
APP_URL=http://localhost:8000

DB_DATABASE=submsap_domcca_dev    # BD separada
MAIL_MAILER=log                   # Correos a logs/laravel.log

BCRYPT_ROUNDS=10                  # Más rápido para testing
```

### Production

```env
APP_ENV=production
APP_DEBUG=false                   # ⚠️ NUNCA true en producción
APP_URL=https://tu-dominio.com   # URL real con HTTPS

DB_DATABASE=submsap_domcca_prod   # BD de producción
MAIL_MAILER=smtp                  # SMTP real
MAIL_HOST=smtp.tu-servidor.com

BCRYPT_ROUNDS=12                  # Más seguro
SESSION_ENCRYPT=true              # Encriptar sesiones
```

### Testing

```env
APP_ENV=testing
APP_DEBUG=true

DB_CONNECTION=sqlite              # SQLite en memoria
DB_DATABASE=:memory:

MAIL_MAILER=array                 # Correos falsos
CACHE_STORE=array                 # Sin persistencia
SESSION_DRIVER=array              # En memoria
QUEUE_CONNECTION=sync             # Jobs sincrónicos
```

---

## 💾 Bases de Datos

### Recomendación: Bases de Datos Separadas

```
submsap_domcca_dev   ← Desarrollo (datos de prueba)
submsap_domcca_prod  ← Producción (datos reales)
submsap_domcca_test  ← Testing (opcional, SQLite es suficiente)
```

### Crear Base de Datos de Desarrollo

```sql
CREATE DATABASE submsap_domcca_dev 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;
```

### Poblar con Datos de Prueba

```bash
# Asegúrate de estar en desarrollo
php artisan config:clear

# Ver configuración actual
php artisan tinker
>>> config('app.env')
=> "local"
>>> config('database.connections.mysql.database')
=> "submsap_domcca_dev"

# Ejecutar migraciones y seeders
php artisan migrate:fresh --seed
```

### ⚠️ Cuidado con migrate:fresh

```bash
# ❌ NUNCA en producción con .env de producción
php artisan migrate:fresh    # Borra TODAS las tablas

# ✅ En producción, usa:
php artisan migrate           # Solo nuevas migraciones
```

---

## 🚀 Deployment (Despliegue)

### A Desarrollo (Opcional - Servidor Staging)

```bash
# 1. En tu máquina
git checkout develop
git pull
php artisan test              # Verificar tests

# 2. En servidor de desarrollo
git pull origin develop
cp .env.development.example .env
# Editar .env con valores del servidor
php artisan config:cache
php artisan migrate
```

### A Producción

#### Preparación

```bash
# 1. Asegurar que develop esté estable
git checkout develop
php artisan test
# Verificar manualmente

# 2. Merge a main
git checkout main
git merge develop
git push origin main
```

#### En Servidor de Producción

```bash
# 1. Backup de base de datos
mysqldump -u usuario -p submsap_domcca_prod > backup_$(date +%Y%m%d).sql

# 2. Actualizar código
git pull origin main

# 3. Verificar .env
# Asegurar que .env tenga configuración de producción
cat .env | grep APP_ENV
# Debe mostrar: APP_ENV=production

# 4. Instalar dependencias (solo producción)
composer install --optimize-autoloader --no-dev

# 5. Ejecutar migraciones
php artisan migrate --force

# 6. Optimizar
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 7. Build de assets
npm run build

# 8. Reiniciar servicios (si usas supervisor/pm2)
sudo systemctl restart php-fpm
# o
sudo systemctl reload apache2
```

---

## 🔍 Verificar Entorno Actual

### Desde Línea de Comandos

```bash
# Ver entorno actual
php artisan env

# Ver todas las configuraciones
php artisan tinker
>>> config('app.env')
=> "local"
>>> config('app.debug')
=> true
>>> config('database.connections.mysql.database')
=> "submsap_domcca_dev"
```

### En el Código

```php
// En cualquier parte de tu código
if (app()->environment('production')) {
    // Solo en producción
}

if (app()->environment('local', 'testing')) {
    // En desarrollo o testing
}

// Ver entorno
$entorno = app()->environment();
```

---

## ⚙️ Configuración por Archivos de Configuración

Laravel también permite configuraciones específicas por entorno en archivos separados:

```
config/
├── app.php
├── database.php
└── database.local.php        # Solo se carga en local
└── database.production.php   # Solo se carga en production
```

---

## ✅ Checklist de Configuración

### Primera Vez - Development

- [ ] `cp .env.development.example .env`
- [ ] Editar `.env` con tus credenciales
- [ ] `php artisan key:generate`
- [ ] Crear BD: `submsap_domcca_dev`
- [ ] `php artisan migrate:fresh --seed`
- [ ] `npm install && npm run dev`
- [ ] `php artisan serve`

### Primera Vez - Production

- [ ] `cp .env.production.example .env`
- [ ] Editar `.env` con credenciales de producción
- [ ] Verificar `APP_DEBUG=false`
- [ ] Verificar `APP_URL` con HTTPS
- [ ] `php artisan key:generate`
- [ ] Configurar base de datos de producción
- [ ] `php artisan migrate --force`
- [ ] `composer install --no-dev --optimize-autoloader`
- [ ] `npm install && npm run build`
- [ ] `php artisan config:cache`
- [ ] `php artisan route:cache`
- [ ] `php artisan view:cache`
- [ ] Configurar SSL/HTTPS
- [ ] Configurar backups automáticos
- [ ] Configurar firewall

---

## 🔒 Seguridad

### Reglas de Oro

1. ✅ **NUNCA** hagas commit de archivos `.env` reales
2. ✅ **SIEMPRE** ten `APP_DEBUG=false` en producción
3. ✅ **NUNCA** uses la misma base de datos para desarrollo y producción
4. ✅ **SIEMPRE** usa HTTPS en producción
5. ✅ **NUNCA** expongas claves/contraseñas en código

### Verificar que .env NO esté en Git

```bash
# Verificar archivos trackeados
git ls-files | grep "\.env"

# Solo debe aparecer:
# .env.example
# .env.production.example
# .env.development.example
# .env.testing.example

# Si .env aparece (MAL):
git rm --cached .env
git commit -m "Remove .env from repository"
```

---

## 📊 Comparación de Entornos

| Característica | Development | Production | Testing |
|----------------|-------------|------------|---------|
| `APP_ENV` | `local` | `production` | `testing` |
| `APP_DEBUG` | `true` | **`false`** | `true` |
| Base de Datos | `_dev` | `_prod` | `:memory:` |
| Correo | `log` | `smtp` | `array` |
| Cache | `database` | `redis` (recom.) | `array` |
| Logs | `daily` | `daily` | `single` |
| HTTPS | Opcional | **Requerido** | No aplica |
| BCrypt Rounds | `10` | `12` | `4` |

---

## ❓ Preguntas Frecuentes

### ¿Puedo usar la misma BD para desarrollo y producción?

**No recomendado**. Usar bases de datos separadas previene:
- Borrar datos reales accidentalmente
- Mezclar datos de prueba con datos reales
- Ralentizar la BD de producción con queries de desarrollo

### ¿Qué hago si cambié .env pero no se reflejan los cambios?

```bash
# Limpiar cache de configuración
php artisan config:clear

# O reiniciar el servidor de desarrollo
# Ctrl+C y luego:
php artisan serve
```

### ¿Cómo sé en qué entorno estoy?

```bash
php artisan env
```

### ¿Puedo tener más entornos (staging, etc.)?

Sí, crea `.env.staging.example` y agrégalo a `.gitignore`:
```gitignore
.env.staging
```

---

**Última actualización**: Diciembre 2024
