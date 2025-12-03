# 📚 Guía Completa: Subir Proyecto a GitHub

## 📋 Paso a Paso Detallado

### **PASO 1: Crear un Personal Access Token (IMPORTANTE)**

GitHub ya no acepta contraseñas normales. Necesitas crear un token:

1. **Ve a GitHub:**
   - Abre tu navegador y ve a: https://github.com/settings/tokens
   - O ve a: GitHub → Tu perfil (arriba derecha) → Settings → Developer settings → Personal access tokens → Tokens (classic)

2. **Crear el token:**
   - Haz clic en **"Generate new token"** → **"Generate new token (classic)"**
   - **Note (nombre):** `technova-laravel` (o cualquier nombre que quieras)
   - **Expiration:** Elige cuánto tiempo quieres que dure (90 días, 1 año, etc.)
   - **Select scopes:** Marca la casilla **`repo`** (esto da acceso completo a repositorios)
   - Haz clic en **"Generate token"** (abajo de la página)

3. **COPIAR EL TOKEN:**
   - ⚠️ **IMPORTANTE:** Copia el token AHORA (solo se muestra una vez)
   - Guárdalo en un lugar seguro (notas, bloc de notas, etc.)
   - Se verá algo como: `ghp_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx`

---

### **PASO 2: Abrir PowerShell**

1. Presiona `Windows + X`
2. Selecciona **"Windows PowerShell"** o **"Terminal"**
3. O busca "PowerShell" en el menú de inicio

---

### **PASO 3: Navegar al Proyecto**

Ejecuta este comando en PowerShell:

```powershell
cd "E:\Ing Sistemas\Univalle\Semestre 6\Interfacez de Usuario\technova-laravel-final\technova-laravel"
```

Presiona Enter. Deberías ver que el prompt cambia a esa ruta.

---

### **PASO 4: Verificar que Git está Instalado**

Ejecuta:

```powershell
git --version
```

Si ves algo como `git version 2.x.x`, está bien. Si dice "no se reconoce", instala Git desde: https://git-scm.com/downloads

---

### **PASO 5: Inicializar Git (si no está inicializado)**

Ejecuta:

```powershell
git init
```

Deberías ver: `Initialized empty Git repository...`

---

### **PASO 6: Agregar Todos los Archivos**

Ejecuta:

```powershell
git add .
```

Este comando agrega todos los archivos del proyecto (excepto los que están en .gitignore).

---

### **PASO 7: Hacer el Primer Commit**

Ejecuta:

```powershell
git commit -m "Initial commit: TECHNOVA Laravel e-commerce project"
```

Deberías ver algo como: `[main (root-commit) xxxxx] Initial commit...`

---

### **PASO 8: Cambiar a Branch Main**

Ejecuta:

```powershell
git branch -M main
```

Esto asegura que estás usando la rama "main" (estándar de GitHub).

---

### **PASO 9: Conectar con tu Repositorio de GitHub**

Ejecuta:

```powershell
git remote add origin https://github.com/Bagration15/technova-laravel.git
```

Esto conecta tu proyecto local con el repositorio en GitHub.

---

### **PASO 10: Subir el Proyecto**

Ejecuta:

```powershell
git push -u origin main
```

**Aquí es donde te pedirá credenciales:**

1. **Username:** Escribe `Bagration15` y presiona Enter
2. **Password:** 
   - ⚠️ **NO escribas tu contraseña de GitHub**
   - Pega el **Personal Access Token** que creaste en el Paso 1
   - Presiona Enter

**Nota:** Cuando escribas la contraseña, no verás nada en pantalla (es normal por seguridad).

---

### **PASO 11: Verificar que se Subió**

1. Ve a tu navegador
2. Abre: https://github.com/Bagration15/technova-laravel
3. Deberías ver todos los archivos de tu proyecto

---

## ✅ Resumen de Comandos (Copia y Pega)

Si quieres hacerlo rápido, copia y pega estos comandos uno por uno:

```powershell
cd "E:\Ing Sistemas\Univalle\Semestre 6\Interfacez de Usuario\technova-laravel-final\technova-laravel"
git init
git add .
git commit -m "Initial commit: TECHNOVA Laravel e-commerce project"
git branch -M main
git remote add origin https://github.com/Bagration15/technova-laravel.git
git push -u origin main
```

---

## 🚨 Solución de Problemas

### **Error: "remote origin already exists"**
Si ves este error en el Paso 9, ejecuta primero:
```powershell
git remote remove origin
```
Luego vuelve a ejecutar el Paso 9.

### **Error: "Authentication failed"**
- Verifica que usaste el **Personal Access Token** (no tu contraseña)
- Asegúrate de que el token tenga el scope `repo` marcado
- Crea un nuevo token si es necesario

### **Error: "Repository not found"**
- Verifica que el repositorio existe en GitHub
- Verifica que la URL es correcta: `https://github.com/Bagration15/technova-laravel.git`

### **Error: "Nothing to commit"**
- Esto significa que ya hiciste commit antes
- Puedes saltar al Paso 8 y continuar

---

## 📝 Notas Importantes

- El archivo `.env` NO se subirá (está en .gitignore por seguridad)
- La carpeta `vendor` NO se subirá (se instala con `composer install`)
- La base de datos SQLite NO se subirá

---

## 🎉 ¡Listo!

Una vez completados estos pasos, tu proyecto estará en GitHub y podrás:
- Ver el código desde cualquier lugar
- Compartir el proyecto con otros
- Hacer cambios y actualizarlos con `git push`

