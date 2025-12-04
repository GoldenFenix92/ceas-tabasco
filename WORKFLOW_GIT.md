# 🔄 Workflow Git - Sistema Gobierno de Tabasco

## 📋 Índice

- [Estrategia de Branching](#estrategia-de-branching)
- [Ramas Principales](#ramas-principales)
- [Ramas Temporales](#ramas-temporales)
- [Flujos de Trabajo](#flujos-de-trabajo)
- [Comandos Comunes](#comandos-comunes)
- [Mejores Prácticas](#mejores-prácticas)

---

## 🌳 Estrategia de Branching

Este proyecto usa **GitFlow Simplificado**, una estrategia que separa claramente el código de producción del código en desarrollo.

```
main (producción)
  ├── hotfix/correccion-urgente
  └── develop (desarrollo)
       ├── feature/nueva-funcionalidad-1
       ├── feature/nueva-funcionalidad-2
       └── bugfix/correccion-bug
```

---

## 🎯 Ramas Principales

### `main` - Producción

- **Propósito**: Código actualmente en producción
- **Protegida**: ✅ Solo merge mediante Pull Request
- **Deploy**: Automático o manual a servidor de producción
- **Nunca**: Hacer commit directo

```bash
# Ver el código de producción
git checkout main
git pull
```

### `develop` - Desarrollo

- **Propósito**: Integración de nuevas funcionalidades
- **Base**: Para todas las ramas feature
- **Estado**: Debe ser siempre funcional
- **Deploy**: A servidor de desarrollo/staging (opcional)

```bash
# Actualizar develop
git checkout develop
git pull
```

---

## 🔧 Ramas Temporales

### `feature/*` - Nuevas Funcionalidades

- **Desde**: `develop`
- **Hacia**: `develop`
- **Duración**: Días/semanas
- **Naming**: `feature/descripcion-corta`

**Ejemplos**:
- `feature/sistema-reportes`
- `feature/importacion-excel`
- `feature/perfil-usuario`

### `bugfix/*` - Corrección de Bugs

- **Desde**: `develop`
- **Hacia**: `develop`
- **Duración**: Horas/días
- **Naming**: `bugfix/descripcion-problema`

**Ejemplos**:
- `bugfix/login-error`
- `bugfix/calculo-combustible`

### `hotfix/*` - Correcciones Urgentes

- **Desde**: `main`
- **Hacia**: `main` Y `develop`
- **Duración**: Horas
- **Naming**: `hotfix/descripcion-urgente`

**Ejemplos**:
- `hotfix/seguridad-critica`
- `hotfix/error-produccion`

---

## 🚀 Flujos de Trabajo

### 1. Desarrollar Nueva Funcionalidad

```bash
# 1. Actualizar develop
git checkout develop
git pull origin develop

# 2. Crear rama feature
git checkout -b feature/nombre-funcionalidad

# 3. Desarrollar (hacer commits frecuentes)
git add .
git commit -m "feat: Descripción del cambio"

# 4. Subir cambios
git push -u origin feature/nombre-funcionalidad

# 5. Crear Pull Request en GitHub
# feature/nombre-funcionalidad -> develop

# 6. Después del merge, actualizar develop local
git checkout develop
git pull origin develop

# 7. Eliminar rama feature (opcional)
git branch -d feature/nombre-funcionalidad
git push origin --delete feature/nombre-funcionalidad
```

### 2. Corregir un Bug (No Urgente)

```bash
# 1. Desde develop
git checkout develop
git pull origin develop

# 2. Crear rama bugfix
git checkout -b bugfix/descripcion-bug

# 3. Corregir y commit
git add .
git commit -m "fix: Descripción de la corrección"

# 4. Push y PR
git push -u origin bugfix/descripcion-bug
# Crear PR: bugfix/descripcion-bug -> develop
```

### 3. Hotfix en Producción (Urgente)

```bash
# 1. Desde main (producción)
git checkout main
git pull origin main

# 2. Crear rama hotfix
git checkout -b hotfix/descripcion-urgente

# 3. Corregir rápidamente
git add .
git commit -m "hotfix: Corrección urgente de..."

# 4. Push
git push -u origin hotfix/descripcion-urgente

# 5. PR a main (URGENTE)
# hotfix/descripcion-urgente -> main

# 6. Después del merge a main, también a develop
git checkout develop
git pull origin develop
git merge hotfix/descripcion-urgente
git push origin develop

# 7. Eliminar rama hotfix
git branch -d hotfix/descripcion-urgente
git push origin --delete hotfix/descripcion-urgente
```

### 4. Preparar Release (De Develop a Producción)

```bash
# 1. Asegurar que develop esté estable
git checkout develop
git pull origin develop
# Ejecutar tests: php artisan test

# 2. Crear Pull Request en GitHub
# develop -> main

# 3. Revisar cambios cuidadosamente

# 4. Después del merge, actualizar main local
git checkout main
git pull origin main

# 5. Etiquetar la versión (opcional)
git tag -a v1.0.0 -m "Versión 1.0.0"
git push origin v1.0.0

# 6. Desplegar a producción
# (Según tu proceso de deployment)
```

---

## 💻 Comandos Comunes

### Ver Estado Actual

```bash
# ¿En qué rama estoy?
git branch

# ¿Qué cambios tengo?
git status

# Ver historial
git log --oneline --graph --all
```

### Cambiar de Rama

```bash
# Cambiar a develop
git checkout develop

# Cambiar a main
git checkout main

# Crear y cambiar a nueva rama
git checkout -b feature/nueva-rama
```

### Actualizar desde Remoto

```bash
# Ver ramas remotas
git branch -r

# Actualizar rama actual
git pull

# Traer cambios sin merge
git fetch origin
```

### Resolver Conflictos

```bash
# Si hay conflictos al hacer merge
# 1. Git marcará los archivos con conflictos
git status

# 2. Editar archivos y resolver conflictos
# Buscar marcadores: <<<<<<<, =======, >>>>>>>

# 3. Marcar como resueltos
git add archivo-resuelto.php

# 4. Completar el merge
git commit -m "Merge: Resueltos conflictos"
```

### Deshacer Cambios

```bash
# Deshacer cambios en archivo (antes de commit)
git checkout -- archivo.php

# Descartar todos los cambios locales
git reset --hard HEAD

# Deshacer último commit (mantener cambios)
git reset --soft HEAD~1

# Deshacer último commit (eliminar cambios)
git reset --hard HEAD~1
```

---

## 💡 Mejores Prácticas

### Commits

✅ **Buenos commits**:
```bash
git commit -m "feat: Agregar validación de formulario de login"
git commit -m "fix: Corregir cálculo de litros de combustible"
git commit -m "docs: Actualizar README con instrucciones de instalación"
git commit -m "refactor: Simplificar lógica de permisos"
```

❌ **Malos commits**:
```bash
git commit -m "cambios"
git commit -m "wip"
git commit -m "fix bug"
git commit -m "asdasd"
```

### Prefijos de Commit

- `feat:` - Nueva funcionalidad
- `fix:` - Corrección de bug
- `docs:` - Cambios en documentación
- `style:` - Formato, sin cambios de código
- `refactor:` - Refactorización de código
- `test:` - Agregar o modificar tests
- `chore:` - Mantenimiento, configuración

### Ramas

✅ **Nombres descriptivos**:
- `feature/sistema-reportes-pdf`
- `bugfix/error-login-admin`
- `hotfix/vulnerabilidad-seguridad`

❌ **Nombres genéricos**:
- `mi-rama`
- `test`
- `nueva-feature`

### Pull Requests

**Buena PR**:
- Título descriptivo
- Descripción de qué cambios incluye
- Por qué se hicieron los cambios
- Screenshots si aplica
- Lista de verificación (checklist)

**Plantilla sugerida**:
```markdown
## Descripción
Breve descripción de los cambios

## Cambios incluidos
- [ ] Funcionalidad X
- [ ] Corrección Y
- [ ] Actualización de documentación

## Screenshots
(Si aplica)

## Notas
Información adicional para el reviewer
```

### Antes de Hacer Merge

- ✅ Tests pasan
- ✅ No hay conflictos
- ✅ Código revisado
- ✅ Documentación actualizada
- ✅ Sin errores de lint/syntax

---

## 🔒 Protección de Ramas

### Configurar en GitHub

1. Ve a: Settings → Branches
2. Add rule para `main`:
   - ✅ Require pull request before merging
   - ✅ Require approvals (1+)
   - ✅ Dismiss stale pull request approvals
   - ✅ Require status checks to pass
   - ✅ Require branches to be up to date

---

## 📊 Diagrama de Flujo Visual

```
┌─────────────┐
│    main     │  ← Producción (estable)
└──────┬──────┘
       │
       ├────────────────► hotfix/* (urgente)
       │                       │
       │                       └──► (merge rápido)
       │
┌──────▼──────┐
│   develop   │  ← Desarrollo (integración)
└──────┬──────┘
       │
       ├────────► feature/* (nueva funcionalidad)
       │                │
       │                └──► (PR después de días/semanas)
       │
       └────────► bugfix/* (corrección de bugs)
                        │
                        └──► (PR después de horas/días)

┌─────────────────────────────────────────────────────┐
│  FLUJO NORMAL:                                      │
│  feature/X → develop → main → PRODUCCIÓN          │
└─────────────────────────────────────────────────────┘
```

---

## 🎓 Recursos Adicionales

- [Git Cheat Sheet](https://education.github.com/git-cheat-sheet-education.pdf)
- [Conventional Commits](https://www.conventionalcommits.org/)
- [GitFlow Original](https://nvie.com/posts/a-successful-git-branching-model/)

---

## ❓ Preguntas Frecuentes

### ¿Puedo hacer commit directo a `main`?
**No.** Siempre usa Pull Requests para proteger producción.

### ¿Cuándo usar `hotfix` vs `bugfix`?
- `hotfix`: Bug **crítico** en producción que requiere corrección **inmediata**
- `bugfix`: Bug **no crítico** que puede esperar el ciclo normal de desarrollo

### ¿Debo eliminar las ramas feature después del merge?
Sí, mantiene el repositorio limpio. GitHub puede hacerlo automáticamente.

### ¿Cómo sincronizo `develop` después de un hotfix?
```bash
git checkout develop
git merge main
git push
```

### ¿Puedo trabajar en múltiples features simultáneamente?
Sí, crea ramas separadas para cada una desde `develop`.

---

**Última actualización**: Diciembre 2024
