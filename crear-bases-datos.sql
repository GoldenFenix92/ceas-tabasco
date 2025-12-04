-- =====================================================
-- Crear SOLO la base de datos de DESARROLLO
-- =====================================================
-- Tu base de datos de producción (submsap_domcca) YA EXISTE
-- Solo necesitas crear esta para desarrollo:
-- =====================================================

-- Base de datos de DESARROLLO (nueva, para trabajar sin afectar producción)
CREATE DATABASE IF NOT EXISTS submsap_domcca_dev 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Verificar que ambas existen:
SHOW DATABASES LIKE 'submsap_domcca%';

-- Deberías ver:
-- submsap_domcca      <- PRODUCCIÓN (ya existe con tus datos)
-- submsap_domcca_dev  <- DESARROLLO (recién creada, vacía)

-- =====================================================
-- IMPORTANTE:
-- =====================================================
-- - submsap_domcca     = PRODUCCIÓN (NO TOCAR, tiene datos reales)
-- - submsap_domcca_dev = DESARROLLO (para probar cambios)
