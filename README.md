# 🛒 SuperMarket - Sistema de Gestión

Grupo 5

Sistema de gestión para la cadena de supermercados **Abuelita Serafina SuperMarket Bolivia S.A.**

## 📋 Descripción

Arquitectura de microservicios para la gestión completa de supermercados, incluyendo:

- ✅ Gestión de productos, categorías y marcas
- ✅ Control de inventario por sucursal
- ✅ Registro de ventas y facturación
- ✅ Programa de fidelización de clientes
- ✅ Notificaciones automáticas
- ✅ Autenticación JWT


## 🚀 Tecnologías

- **Laravel 13.16.1**
- **PHP 8.3.0**
- **MySQL**
- **JWT** (Autenticación)
- **DomPDF** (Facturación)
- **Bootstrap 5** (Frontend)
- **Font Awesome** (Iconos)

## 📦 Módulos

| Módulo | Descripción |
|--------|-------------|
| **Auth Service** | Autenticación y autorización JWT |
| **Company Service** | Gestión de compañías y sucursales |
| **Product Service** | Productos, categorías y marcas |
| **Inventory Service** | Stock, movimientos y kardex |
| **Sales Service** | Ventas, pagos y facturación |
| **Customer Service** | Clientes, puntos y fidelización |
| **Notification Service** | Notificaciones automáticas |

## 🚀 Instalación

### Requisitos previos

- PHP 8.3+
- Composer
- MySQL
- Git

### Backend

```bash
cd backend
composer install
cp .env.example .env
# Configurar base de datos en .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate
php artisan serve --port=8000

### Backend

cd frontend
composer install
cp .env.example .env
# Configurar API_BASE_URL=http://localhost:8000/api
php artisan key:generate
php artisan serve --port=8001