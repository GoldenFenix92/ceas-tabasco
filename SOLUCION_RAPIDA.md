# ✅ SOLUCIÓN: Crear Solo Base de Datos de Desarrollo

## 📊 Tu Situación Actual

- **Base de datos de PRODUCCIÓN**: `submsap_domcca` ✅ **YA EXISTE** (con tus datos reales)
- **Base de datos de DESARROLLO**: `submsap_domcca_dev` ❌ **FALTA** (necesitas crearla)

## 🎯 Qué Hacer

### Paso 1: Crear Base de Datos de Desarrollo

Abre **phpMyAdmin** (http://localhost/phpmyadmin) y ejecuta:

```sql
CREATE DATABASE submsap_domcca_dev 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;
```

O simplemente:
1. Click en "Nueva" (izquierda)
2. Nombre: `submsap_domcca_dev`
3. Cotejamiento: `utf8mb4_unicode_ci`
4. Click "Crear"

### Paso 2: Usar el Gestor de Entornos

```batch
gestor-entornos.bat
```

**Opciones:**
- **Opción 1 (DESARROLLO)**: Usa `submsap_domcca_dev` (nueva, vacía)
- **Opción 2 (PRODUCCIÓN)**: Usa `submsap_domcca` (actual, con tus datos)

---

## 🔄 Flujo de Trabajo

### Para Trabajar en Desarrollo

```batch
gestor-entornos.bat
# Selecciona: 1 (DESARROLLO)
```

Luego:
```bash
php artisan migrate:fresh --seed  # Popula la BD de desarrollo
php artisan serve                 # Trabaja aquí sin afectar producción
```

### Para Volver a Producción

```batch
gestor-entornos.bat
# Selecciona: 2 (PRODUCCIÓN)
```

Tu base de datos `submsap_domcca` con todos tus datos reales estará intacta.

---

## 📋 Resumen de Bases de Datos

| Base de Datos | Uso | Estado | Acción |
|---------------|-----|--------|--------|
| `submsap_domcca` | **PRODUCCIÓN** | ✅ Existe | ✅ Mantener (tiene tus datos) |
| `submsap_domcca_dev` | **DESARROLLO** | ❌ No existe | ⚠️ Crear ahora |

---

## ⚠️ Importante

- ✅ **PRODUCCIÓN** (`submsap_domcca`): **NO se toca**, tiene tus datos reales
- ✅ **DESARROLLO** (`submsap_domcca_dev`): Vacía, para probar cambios
- ✅ El gestor de entornos cambia automáticamente entre ambas

**Nunca ejecutes `migrate:fresh` en producción** - solo en desarrollo.

---

## 🚀 Después de Crear la BD

Una vez creada `submsap_domcca_dev`, el gestor funcionará perfectamente:

1. **DESARROLLO**: Cambia a `submsap_domcca_dev` (nueva, para probar)
2. **PRODUCCIÓN**: Cambia a `submsap_domcca` (existente, tus datos reales)

¡Listo! 🎉
