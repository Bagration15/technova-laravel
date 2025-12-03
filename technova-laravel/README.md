# TECHNOVA - Laravel E-commerce

Sistema de e-commerce desarrollado con Laravel 11 para la gestión de productos, carrito de compras, órdenes y panel de administración.

## Características

- ✅ Autenticación de usuarios (Login/Registro)
- ✅ Gestión de productos con categorías
- ✅ Carrito de compras
- ✅ Procesamiento de órdenes
- ✅ Panel de administración completo
- ✅ Gestión de stock
- ✅ Exportación de órdenes a CSV
- ✅ Sistema de descuentos
- ✅ Búsqueda y filtros de productos

## Quick setup

1. Install dependencies:
```bash
composer install
npm install
```

2. Environment:
```bash
cp .env.example .env
php artisan key:generate
# Use SQLite for quick setup:
mkdir -p database
touch database/database.sqlite
# Update .env if needed (DB_CONNECTION=sqlite)
```

3. Migrate & seed:
```bash
php artisan migrate --seed
```

4. Build assets:
```bash
npm run dev
```

5. Serve:
```bash
php artisan serve
```

After that open http://127.0.0.1:8000

## Notes
- This scaffold includes:
  - Basic routes, controllers and blade views for products, cart and simple auth.
  - You must run `composer install` to get the Laravel framework (vendor directory).
  - Password reset uses Laravel's default mail; configure MAIL_* in .env to enable emails.

If you want, I can also guide you through running the setup step-by-step.
