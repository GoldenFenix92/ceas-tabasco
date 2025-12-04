# Guía de Configuración para Acceso en Red Local

Esta guía te ayudará a configurar tu proyecto Laravel con XAMPP para que sea accesible desde cualquier dispositivo conectado a tu red local.

## 📋 Requisitos Previos

- XAMPP instalado y funcionando
- Proyecto Laravel funcionando localmente en `http://localhost:8000`
- Dispositivos conectados a la misma red WiFi/LAN

## 🔧 Configuración Paso a Paso

### 1. Obtener tu Dirección IP Local

Abre PowerShell o CMD y ejecuta:

```bash
ipconfig
```

Busca la sección "Adaptador de LAN inalámbrica Wi-Fi" o "Adaptador de Ethernet" y anota la dirección IPv4. Ejemplo:

```
Dirección IPv4: 192.168.1.100
```

### 2. Configurar el Archivo .env de Laravel

Abre el archivo `.env` en la raíz del proyecto y actualiza la variable `APP_URL`:

```env
# Antes
APP_URL=http://localhost:8000

# Después (usa TU dirección IP)
APP_URL=http://192.168.1.100:8000
```

**Nota**: También puedes usar `APP_URL=http://0.0.0.0:8000` para aceptar conexiones desde cualquier IP.

### 3. Iniciar el Servidor de Laravel

En lugar de usar solo `localhost`, inicia el servidor especificando que escuche en todas las interfaces:

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

O puedes crear un script para facilitar el inicio. El proyecto ya incluye archivos de inicio automático.

### 4. Configurar el Firewall de Windows

Para permitir que otros dispositivos se conecten al puerto 8000:

#### Opción A: Permitir puerto específico (Recomendado)

1. Abre **Windows Defender Firewall con seguridad avanzada**
2. Haz clic en **Reglas de entrada** → **Nueva regla**
3. Selecciona **Puerto** → Siguiente
4. Selecciona **TCP** y escribe `8000` en "Puertos locales específicos"
5. Selecciona **Permitir la conexión**
6. Marca todas las opciones (Dominio, Privado, Público)
7. Asígnale un nombre como "Laravel Development Server"
8. Finalizar

#### Opción B: Comando PowerShell (Rápido)

Ejecuta PowerShell como administrador y ejecuta:

```powershell
New-NetFirewallRule -DisplayName "Laravel Dev Server" -Direction Inbound -Protocol TCP -LocalPort 8000 -Action Allow
```

### 5. Configuración Adicional de XAMPP (Opcional)

Si también quieres usar Apache de XAMPP en lugar del servidor de desarrollo de Laravel:

#### Configurar Virtual Host en Apache

1. Abre el archivo `httpd-vhosts.conf`:
   - Ubicación: `C:\xampp\apache\conf\extra\httpd-vhosts.conf`

2. Agrega este bloque al final del archivo:

```apache
<VirtualHost *:80>
    DocumentRoot "G:/Proyectos Eliel/tabasco-project/public"
    ServerName tabasco.local
    <Directory "G:/Proyectos Eliel/tabasco-project/public">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

3. Abre el archivo `httpd.conf`:
   - Ubicación: `C:\xampp\apache\conf\httpd.conf`

4. Busca la línea `Listen 127.0.0.1:80` y cámbiala a:

```apache
Listen 0.0.0.0:80
```

Esto permite que Apache escuche en todas las interfaces de red.

5. Reinicia Apache desde el panel de control de XAMPP

6. Configura el firewall para el puerto 80 (similar al paso 4, pero usando el puerto 80)

### 6. Verificar Configuración PHP en XAMPP

Asegúrate de que las extensiones necesarias estén habilitadas en `php.ini`:

```ini
extension=pdo_mysql
extension=mbstring
extension=openssl
extension=fileinfo
extension=gd
```

## 📱 Acceder desde Otros Dispositivos

### Usando el Servidor de Laravel (Recomendado para Desarrollo)

1. Inicia el servidor con:
   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```

2. Desde cualquier dispositivo en la misma red, abre el navegador y navega a:
   ```
   http://[TU_IP]:8000
   ```
   Ejemplo: `http://192.168.1.100:8000`

### Usando Apache de XAMPP

1. Asegúrate de que Apache esté ejecutándose en XAMPP

2. Desde cualquier dispositivo en la misma red:
   ```
   http://[TU_IP]/
   ```
   Ejemplo: `http://192.168.1.100/`

## 🔒 Consideraciones de Seguridad

> [!WARNING]
> **Importante**: Esta configuración es solo para desarrollo en red local.
> 
> - **NO** uses esto en un servidor de producción
> - **NO** expongas tu servidor a internet sin medidas de seguridad adicionales
> - Revierte los cambios del firewall cuando termines de desarrollar
> - Mantén `APP_DEBUG=false` en producción

## 🧪 Pruebas de Conectividad

### Desde el Servidor (tu PC)

```bash
# Verificar que el servidor esté escuchando
netstat -an | findstr "8000"
```

Deberías ver algo como:
```
TCP    0.0.0.0:8000          0.0.0.0:0              LISTENING
```

### Desde otro Dispositivo

1. Abre el navegador en tu teléfono o tablet
2. Navega a `http://[TU_IP]:8000`
3. Deberías ver la página de login del sistema

## ❌ Solución de Problemas

### No puedo conectarme desde otro dispositivo

1. **Verifica que ambos dispositivos estén en la misma red**
   - Comprueba que estén conectados al mismo WiFi

2. **Verifica que el servidor esté corriendo**
   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```

3. **Revisa el firewall**
   - Desactiva temporalmente el firewall para probar
   - Si funciona, entonces es un problema de configuración del firewall

4. **Verifica tu IP**
   - Tu IP local puede cambiar, vuelve a ejecutar `ipconfig`

5. **Prueba con ping**
   - Desde el otro dispositivo, haz ping a tu IP:
     ```bash
     ping 192.168.1.100
     ```

### Error "This site can't be reached"

- Verifica que el servidor de Laravel esté corriendo
- Asegúrate de incluir el puerto `:8000` en la URL
- Revisa la configuración del firewall

### Página carga pero sin estilos/imágenes

- Actualiza `APP_URL` en `.env` con tu IP real
- Ejecuta `php artisan config:clear`
- Recarga la página con Ctrl+F5

## 🚀 Scripts de Inicio Rápido

El proyecto incluye scripts para iniciar el servidor fácilmente:

### Windows PowerShell
```bash
.\iniciar_servidor.ps1
```

### Windows CMD
```bash
iniciar_servidor.bat
```

Estos scripts ya inician el servidor en modo accesible desde la red.

## 📝 Notas Adicionales

- **IP Dinámica**: Tu IP local puede cambiar cuando te reconectes a la red. Verifica con `ipconfig` si dejas de tener acceso.
- **Rendimiento**: El servidor de desarrollo de Laravel es más lento que Apache/Nginx. Para mejor rendimiento, considera usar XAMPP con Virtual Hosts.
- **Base de Datos**: Asegúrate de que la base de datos MySQL de XAMPP esté corriendo si usas el proyecto.

---

**¿Necesitas más ayuda?** Revisa la documentación oficial de Laravel: https://laravel.com/docs
