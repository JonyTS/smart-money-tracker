# Smart Money Tracker

Aplicación web interactiva desarrollada en **Laravel** con **MySQL** para la gestión integral de una bitácora de trading (Trading Journal), análisis de rendimiento mediante métricas y gráficas, control institucional de riesgo, consumo de calendario macroeconómico en vivo (API REST) y exportación de reportes en Excel y PDF.

## Objetivo del Proyecto

Integrar los fundamentos del desarrollo web moderno bajo la arquitectura MVC utilizando Laravel, aplicando buenas prácticas de organización de código, diseño responsivo, persistencia de datos con Eloquent ORM, autenticación de sesiones, autorización basada en roles y políticas (RBAC), consumo de APIs externas y generación de reportes descargables.

---

## Tecnologías, Frameworks y Herramientas Utilizadas

* **Backend:** PHP 8.2+, Laravel 11/13, Eloquent ORM.
* **Base de Datos:** MySQL 8.0 (administrada con MySQL Workbench).
* **Frontend:** Motor de plantillas Blade (Layouts y Componentes), Bootstrap 4.6, Bootstrap Icons, CSS personalizado.
* **Librerías JavaScript:** Chart.js 4.4 (gráficas de Equity Curve y distribución por Setup), SweetAlert2 (alertas y confirmaciones), Vanilla Tilt, jQuery 3.5.
* **Integraciones:** Cliente HTTP de Laravel (`Http`) para consumo de la API REST de ForexFactory y endpoint JSON para sincronización con MetaTrader 5 (Python).
* **Herramientas de Desarrollo:** Composer, Artisan CLI, Git / GitHub, Visual Studio Code.

---

## Requisitos para la Instalación y Ejecución

Antes de instalar el proyecto en un entorno local, verifica contar con:

* **PHP >= 8.2** con las extensiones `pdo_mysql`, `mbstring`, `openssl`, `fileinfo` y `curl` habilitadas en `php.ini`.
* **Composer** (gestor de dependencias de PHP).
* **MySQL Server 8.0+** (o XAMPP / Laragon / MySQL Workbench).
* **Git** (opcional, para clonar el repositorio).

---

## Instalación y Configuración del Entorno

1. **Clonar el repositorio o descomprimir el archivo `.ZIP`:**
   ```bash
   git clone <URL_DEL_REPOSITORIO>
   cd smart-money-laravel