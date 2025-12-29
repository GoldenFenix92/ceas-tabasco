# 🌐 GUÍA RÁPIDA: Acceso en Red Local

## ✅ Configuración Completada

Tu proyecto ya está configurado para acceso en red local:

### Tu Configuración
- **IP Local**: `20.20.23.68`
- **Puerto**: `8000`
- **Firewall**: ✅ Configurado (puerto 8000 abierto)

### URL de Acceso
Desde cualquier dispositivo en tu red, accede a:
```
http://20.20.23.68:8000
```

---

## 🚀 Iniciar el Servidor

### Opción 1: Script Automático (Recomendado)

#### Windows CMD:
```batch
iniciar_red_local.bat
```

#### PowerShell:
```powershell
.\iniciar_red_local.ps1
```

Este script:
- ✅ Muestra tu IP automáticamente
- ✅ Inicia el servidor en modo red
- ✅ Muestra la URL para otros dispositivos

### Opción 2: Comando Manual

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

---

## 📱 Conectar Otros Dispositivos

1. **Asegúrate de que el dispositivo esté en la misma red**
   - Conectado al mismo WiFi o red LAN

2. **Abre el navegador en el dispositivo**

3. **Navega a:**
   ```
   http://20.20.23.68:8000
   ```

4. **¡Listo!** Deberías ver la página de login del sistema

---

## ⚠️ Solución de Problemas

### No puedo acceder desde otro dispositivo

1. **Verifica que el servidor esté corriendo**
   ```bash
   netstat -an | findstr "8000"
   ```
   Deberías ver: `TCP    0.0.0.0:8000`
   
   ❌ Si ves: `TCP    127.0.0.1:8000` → El servidor NO está en modo red
   
2. **Verifica tu IP actual**
   ```bash
   ipconfig
   ```
   Busca "Dirección IPv4" en tu adaptador de red activo

3. **Prueba hacer ping desde el otro dispositivo**
   ```bash
   ping 20.20.23.68
   ```

4. **Revisa el firewall**
   - Ve a: Panel de Control → Sistema y seguridad → Firewall de Windows Defender → Configuración avanzada
   - Busca la regla: "Laravel Dev Server Port 8000"
   - Debe estar **Habilitada**

### El servidor muestra error al iniciar

- **Puerto ya en uso**: Cierra cualquier proceso PHP anterior
  ```powershell
  Get-Process php | Stop-Process -Force
  ```

### Página no carga correctamente (sin estilos)

- El archivo `.env` debe tener:
  ```env
  APP_URL=http://20.20.23.68:8000
  ```
- Limpia la caché:
  ```bash
  php artisan config:clear
  ```

---

## 🔒 Notas de Seguridad

> [!WARNING]
> Esta configuración es **SOLO para desarrollo en red local**
> 
> - NO expongas este servidor a Internet
> - Solo dispositivos en tu red local pueden acceder
> - Para producción, usa un servidor web adecuado (Apache, Nginx)

---

## 📊 Verificación

### Desde tu PC (servidor):

```bash
# 1. Ver procesos escuchando en puerto 8000
netstat -an | findstr "8000"

# 2. Resultado esperado:
# TCP    0.0.0.0:8000          0.0.0.0:0              LISTENING

# 3. Verificar firewall
Get-NetFirewallRule -DisplayName "Laravel Dev Server*"
```

### Desde otro dispositivo:

1. Conéctate a la misma red
2. Abre http://20.20.23.68:8000 en el navegador
3. Deberías ver la página de login

---

## 🎯 Cambios Realizados

- ✅ Firewall configurado para puerto 8000
- ✅ Scripts actualizados (`iniciar_servidor.bat` y `.ps1`)
- ✅ Nuevos scripts específicos para red (`iniciar_red_local.bat` y `.ps1`)
- ✅ Servidor configurado para escuchar en todas las interfaces (0.0.0.0)

---

**¿Necesitas más ayuda?** Consulta [INSTRUCCIONES_RED_LOCAL.md](INSTRUCCIONES_RED_LOCAL.md) para documentación completa.
