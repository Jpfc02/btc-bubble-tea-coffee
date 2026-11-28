# btc-bubble-tea-coffee
# Modelo de Análisis de Procesos BTC Bubble Tea Coffee

Sistema web para la gestión de pedidos personalizados, control de inventario, registro y fidelización de clientes, facturación y administración de usuarios del negocio BTC Restaurante y Bubble Tea Coffee 

Proyecto del curso SC-603 Análisis y Modelado de Requerimientos, Universidad Fidélitas, Grupo 7.

## Integrantes
- Isaac Montero Martínez imontero20975@ufide.ac.cr
- José Pablo Fernández Castillo jfernandez40963@ufide.ac.cr
- Kaby Francinny Feng Fang francinnyf4@gmail.com

## Stack tecnológico
- PHP 8.2 o superior
- Laravel 12
- MySQL 8.4 LTS
- Blade + Tailwind CSS + JavaScript (Vite)
- Ubuntu Server 22.04 LTS + Nginx

## Módulos
1. Gestión de pedidos y personalización (RF1)
2. Control de inventario (RF2)
3. Registro y fidelización de clientes (RF3)
4. Gestión de facturación (RF4)
5. Administración de usuarios (RF5)

## Requisitos para ejecutar localmente
- PHP 8.2+, Composer, Node.js y npm
- MySQL 8.4 (o XAMPP / Laragon)

## Instalación
```bash
git clone (enlace del repositorio)
cd btc-bubble-tea-coffee
composer install
cp .env.example .env
php artisan key:generate
npm install && npm run dev
php artisan migrate
```

## Estrategia de ramas
- `main`: versiones estables
- `dev`: trabajo en curso
- `feature/nombre-modulo`: funcionalidades nuevas

## Documentación
Los documentos del proyecto están en la carpeta `/docs`.
