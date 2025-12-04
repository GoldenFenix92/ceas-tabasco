# 🎯 Guía Rápida: Gestor de Entornos

## 📝 Scripts Disponibles

### 1. `gestor-entornos.bat` - **Principal** (Menú Interactivo)

Ejecutar:
```batch
gestor-entornos.bat
```

**Opciones del menú:**
- `1` - Cambiar a DESARROLLO
- `2` - Cambiar a PRODUCCIÓN
- `3` - Cambiar a TESTING
- `4` - Guardar configuración actual con nombre personalizado
- `5` - Restaurar desde backup (lista todos los disponibles)
- `0` - Salir

### 2. `guardar-produccion.bat` - **Backup Rápido**

Ejecutar antes de hacer cambios:
```batch
guardar-produccion.bat
```

Guarda tu configuración de producción actual con timestamp.

---

## 🚀 Cómo Usar (Paso a Paso)

### Escenario 1: Cambiar de Producción a Desarrollo

#### Paso 1: Guardar Producción
```batch
guardar-produccion.bat
```
Presiona `S` para confirmar.

Resultado: Se crea `.env.PRODUCCION.backup_20251204_1215` (con fecha/hora actual)

#### Paso 2: Cambiar a Desarrollo
```batch
gestor-entornos.bat
```

1. El script detecta que estás en "PRODUCCION"
2. Selecciona opción `1` (DESARROLLO)
3. Te preguntará si quieres guardar producción (ya lo hiciste, así que `N`)
4. Confirma con `S`
5. ✅ Se cambia a desarrollo automáticamente

#### Paso 3: Configurar Desarrollo
1. Edita `.env` y ajusta credenciales si es necesario
2. Crea base de datos: `submsap_domcca_dev`
3. Ejecuta:
```bash
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

### Escenario 2: Volver a Producción

```batch
gestor-entornos.bat
```

1. Selecciona opción `5` (RESTAURAR desde backup)
2. Verás lista de backups disponibles
3. Selecciona el backup de producción (ej: opción `1`)
4. Confirma con `S`
5. ✅ Producción restaurada

---

## 💡 Características del Script

### Detección Automática
- ✅ Sabe en qué entorno estás actualmente
- ✅ Muestra advertencia si estás en producción

### Backups Automáticos
- ✅ Cada cambio crea backup con timestamp
- ✅ Nunca perderás tu configuración

### Limpieza Automática
- ✅ Limpia cache de Laravel después de cada cambio
- ✅ No necesitas hacerlo manualmente

### Instrucciones Contextuales
- ✅ Muestra pasos específicos para cada entorno
- ✅ Te guía sobre qué hacer después

---

## 📊 Archivos Generados

Cuando uses los scripts, se crearán archivos como:

```
.env                                    ← Actual (en uso)
.env.backup.20251204_1200              ← Backup automático
.env.backup_produccion_20251204_1215   ← Guardado manual
.env.PRODUCCION.backup_20251204_1220   ← Desde guardar-produccion.bat
.env.backup_config_estable_20251204    ← Backup con nombre personalizado
```

**Todos son archivos .env válidos** que puedes restaurar en cualquier momento.

---

## ⚠️ Importante

### NUNCA hagas commit de archivos .env
Todos los `.env*` (excepto `.example`) están en `.gitignore`

### Verifica tu entorno
Antes de ejecutar comandos destructivos como `migrate:fresh`, verifica:
```bash
php artisan env
```

### Backup de producción
**SIEMPRE** guarda tu producción antes de cambiar:
```batch
guardar-produccion.bat
```

---

## 🎯 Comandos Útiles

### Ver todos los backups
```batch
dir .env.backup* /b
```

### Restaurar manualmente un backup
```batch
copy .env.PRODUCCION.backup_20251204_1215 .env
php artisan config:clear
```

### Ver entorno actual
```batch
findstr "APP_ENV" .env
```

---

## ✅ Tu Situación Actual

Según la última ejecución:
- **Entorno actual**: DESARROLLO
- **Script funcionando**: ✅ Correctamente
- **Listo para usar**: ✅ Sí

Ahora puedes cambiar entre entornos de forma segura con el menú interactivo.

---

**¿Necesitas ayuda?** Consulta:
- [WORKFLOW_GIT.md](WORKFLOW_GIT.md) - Estrategia de branching
- [ENTORNOS.md](ENTORNOS.md) - Configuración detallada de entornos
