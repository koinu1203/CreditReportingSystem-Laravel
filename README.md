<!-- <p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p> -->

# Sistema de Reportes de Crédito

Sistema de exportación de reportes crediticios que consolida información de tarjetas de crédito, préstamos y otras deudas en un archivo Excel descargable.

## Requisitos Previos

- PHP >= 8.2
- Composer
- Node.js y NPM
- Extensiones PHP: `gd`, `zip`

## Instalación y Configuración

### 1. Clonar el Repositorio

```bash
git clone <url-del-repositorio>
cd laravel-test-1
```

### 2. Configurar Variables de Entorno

Copiar el archivo de ejemplo de configuración:

```bash
cp .env.example .env
```

### 3. Configurar Base de Datos

Abrir el archivo `.env` y configurar la conexión a SQLite:

```dotenv
DB_CONNECTION=sqlite
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Instalar Dependencias

```bash
composer install
npm install
```

### 5. Generar Clave de Aplicación

```bash
php artisan key:generate
```

### 6. Crear y Migrar Base de Datos

```bash
# Crear archivo de base de datos SQLite
touch database/database.sqlite

# Ejecutar migraciones
php artisan migrate
```

### 7. Importar Datos Iniciales

Si existe un archivo SQL con datos de prueba, importarlo:

```bash
# Para MySQL
mysql -u root -p nombre_base_datos < SQL/database.sql

# Para SQLite
sqlite3 database/database.sqlite < SQL/database.sql
```

### 8. Iniciar el Servidor

```bash
php artisan serve
```

El servidor estará disponible en: `http://localhost:8000`

## Uso del Sistema

### Exportación de Reportes

**Ruta de Interfaz:** `http://localhost:8000/reports`

1. Accede a la ruta de reportes
2. Selecciona el rango de fechas (inicio y fin)
3. Haz clic en "Exportar a Excel"
4. El archivo `reportes_deudas.xlsx` se descargará automáticamente


## Estructura de Datos Exportados

El archivo Excel incluye las siguientes columnas:

- ID
- Nombre Completo
- Documento
- Email
- Teléfono
- Compañía
- Tipo de Deuda (Tarjeta de Crédito, Préstamo, Otra Deuda)
- Situación
- Días de Expiración
- Tipo de Entidad
- Monto Total
- Línea Total
- Línea Usada
- Fecha de Reporte

## Testing

Ejecutar la suite de pruebas:

```bash
# Todas las pruebas
php artisan test

# Solo pruebas unitarias
php artisan test --testsuite=Unit

# Solo pruebas de características
php artisan test --testsuite=Feature
```

## Características Principales

- ✅ Exportación consolidada de deudas a Excel
- ✅ Filtrado por rango de fechas
- ✅ Validación de fechas en frontend y backend
- ✅ Uso eficiente de subqueries para optimización de consultas
- ✅ Interfaz de usuario moderna y responsive
- ✅ Suite completa de tests automatizados

## Tecnologías Utilizadas

- **Laravel 12**: Framework PHP
- **Laravel Excel**: Exportación de archivos Excel
- **SQLite**: Base de datos (configurable a MySQL)
- **Blade**: Motor de plantillas
- **PHPUnit**: Testing

---

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
