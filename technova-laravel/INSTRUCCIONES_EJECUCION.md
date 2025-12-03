# Instrucciones para Ejecutar TECHNOVA Laravel

## Pasos Manuales (Recomendado)

1. **Abrir PowerShell en el directorio del proyecto:**
   ```powershell
   cd "E:\Ing Sistemas\Univalle\Semestre 6\Interfacez de Usuario\technova-laravel-final\technova-laravel"
   ```

2. **Instalar dependencias:**
   ```powershell
   composer install
   ```

3. **Configurar .env:**
   ```powershell
   # Si no existe .env, copiar desde .env.example
   if (-not (Test-Path ".env")) {
       if (Test-Path ".env.example") {
           Copy-Item ".env.example" ".env"
       }
       php artisan key:generate
   }
   ```

4. **Configurar base de datos SQLite:**
   ```powershell
   # Crear directorio database si no existe
   if (-not (Test-Path "database")) {
       New-Item -ItemType Directory -Path "database"
   }
   
   # Crear archivo database.sqlite
   if (-not (Test-Path "database\database.sqlite")) {
       New-Item -ItemType File -Path "database\database.sqlite"
   }
   ```

5. **Actualizar .env para usar SQLite:**
   ```
   DB_CONNECTION=sqlite
   DB_DATABASE=E:\Ing Sistemas\Univalle\Semestre 6\Interfacez de Usuario\technova-laravel-final\technova-laravel\database\database.sqlite
   ```

6. **Ejecutar migraciones:**
   ```powershell
   php artisan migrate:fresh --seed
   ```

7. **Registrar middleware (si es Laravel 11):**
   
   Si existe `bootstrap/app.php`, agregar:
   ```php
   ->withMiddleware(function (Middleware $middleware) {
       $middleware->alias([
           'is_admin' => \App\Http\Middleware\IsAdmin::class,
       ]);
   })
   ```
   
   Si existe `app/Http/Kernel.php` (Laravel 10), agregar en `$middlewareAliases`:
   ```php
   'is_admin' => \App\Http\Middleware\IsAdmin::class,
   ```

8. **Iniciar servidor:**
   ```powershell
   php artisan serve
   ```

## Credenciales

- **Admin**: admin@technova.test / password
- **Usuario**: julian@test.com / 12345678

## URL

http://127.0.0.1:8000

