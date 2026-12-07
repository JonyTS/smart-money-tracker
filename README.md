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

---

## Documentación de Funciones y Métodos

### 1. Controlador de Autenticación (`app/Http/Controllers/AuthController.php`)

| Función | Descripción |
| :--- | :--- |
| `showLogin()` | Muestra la vista de inicio de sesión (`auth.login`). Si el usuario ya está autenticado, lo redirige automáticamente al dashboard. |
| `login(Request $request)` | Valida el correo y contraseña, autentica al usuario mediante `Auth::attempt()`, regenera el ID de sesión para seguridad y verifica que la cuenta tenga estado `ACTIVE` en MySQL. |
| `logout(Request $request)` | Cierra la sesión activa (`Auth::logout()`), invalida la sesión actual, regenera el token CSRF y redirige a la pantalla de login. |
| `showRegister()` | Muestra el formulario de registro de nuevos traders (`auth.register`). |
| `register(Request $request)` | Valida los datos del nuevo usuario, encripta la contraseña con `Hash::make()`, crea el registro con rol inicial `EVAL` y lo autentica automáticamente. |

---

### 2. Controlador Principal (`app/Http/Controllers/TradingController.php`)

| Función | Descripción |
| :--- | :--- |
| `index(Request $request)` | Carga el dashboard principal. Obtiene los trades (con filtro opcional por rango de fechas), calcula métricas en vivo (Total Equity, Net Profit y Win Rate), consulta los parámetros de riesgo, el historial de auditoría (`AuditLog`), la lista de usuarios (para `ADMIN`) y los eventos del calendario económico desde caché o API. |
| `storeTrade(Request $request)` | Valida y guarda una nueva operación en MySQL, almacena opcionalmente la captura de imagen en `storage/app/public/trades` y registra el evento en `AuditLog`. Responde en formato JSON para actualizar la bitácora por AJAX sin recargar la página. |
| `updateTrade(Request $request, Trade $trade)` | Verifica permisos mediante `TradePolicy`, valida los cambios, reemplaza la imagen si se subió una nueva, actualiza el registro en MySQL y registra la edición en `AuditLog`. Devuelve JSON para reflejar los cambios en vivo. |
| `destroyTrade(Request $request, Trade $trade)` | Verifica permisos de eliminación, borra la imagen asociada del almacenamiento si existe, elimina el trade de MySQL y guarda el evento en `AuditLog`. Responde en JSON para quitar la fila sin recargar. |
| `updateRisk(Request $request)` | Exclusiva de `ADMIN`. Actualiza los límites de `Max Loss Limit` y `Profit Target` en la tabla `risk_settings`, registra el cambio en `AuditLog` y responde en JSON para actualizar la interfaz al instante. |
| `refreshCalendar()` | Limpia la caché del calendario macroeconómico (`Cache::forget`) para forzar una nueva consulta en tiempo real a la API REST de ForexFactory. |
| `exportTrades()` | Genera y descarga un archivo compatible con Excel (`.csv` / `.xls`) con el historial completo de operaciones registradas en MySQL. |
| `storeUser(Request $request)` | Exclusiva de `ADMIN`. Da de alta un nuevo trader en la tabla `users` con su rol (`EVAL`, `FUNDED` o `ADMIN`), balance inicial, lote máximo y contraseña encriptada. |
| `toggleUser(User $user)` | Exclusiva de `ADMIN`. Alterna el estado de un usuario entre `ACTIVE` y `BLOCKED` para permitir o restringir su acceso al sistema. |
| `resetDemo()` | Exclusiva de `ADMIN`. Restaura los datos iniciales de prueba ejecutando el seeder de la base de datos. |

---

### 3. Políticas de Autorización RBAC (`app/Policies/TradePolicy.php`)

| Función | Descripción |
| :--- | :--- |
| `create(User $user)` | Permite registrar nuevos trades a cualquier usuario autenticado con cuenta activa. |
| `update(User $user, Trade $trade)` | Autoriza la edición de una operación si el usuario es `ADMIN` o si es el propietario del registro. |
| `delete(User $user, Trade $trade)` | Restringe la eliminación de operaciones según el rol y permisos configurados (controlado por RBAC). |
| `manageAdmin(User $user)` | Valida si el usuario tiene rol `ADMIN` para habilitar el panel de Gestión de Traders, el ajuste rápido de Risk Management y la restauración de datos. |

---

### 4. Funciones Frontend y AJAX (`resources/views/trading/dashboard.blade.php`)

| Función | Descripción |
| :--- | :--- |
| `switchTab(tabId, btnElement)` | Cambia entre las 6 pestañas del dashboard sin recargar la página, guarda la pestaña activa en `localStorage` y dispara `initCharts()` la primera vez que se abre la pestaña de gráficas. |
| `animateValue(id, decimals)` | Anima progresivamente los contadores numéricos de Total Equity, Net Profit y Win Rate al cargar el resumen. |
| `showToast(msg, icon)` | Muestra notificaciones emergentes estilizadas con SweetAlert2 en la esquina superior derecha. |
| `buildTradeCellsHtml(data)` | Construye dinámicamente las celdas HTML de una fila `<tr>` (incluyendo badge de setup, formato de moneda, miniatura de imagen y botones de acción) al crear o editar un trade por AJAX. |
| `initCharts()` | Renderiza con Chart.js la gráfica lineal de crecimiento de capital (*Equity Curve*) y la gráfica de dona con la distribución por setup (`SMC`, `CRT`, `FVG`, `BRK`, `MT5`). |
| **Manejadores `fetch` (AJAX)** | Interceptan los eventos `submit` y `click` de *Crear Trade*, *Editar Trade*, *Eliminar Trade* y *Actualizar Risk Management* para comunicarse con Laravel mediante `FormData` y JSON sin recargar la página completa. |

## Instalación y Configuración del Entorno

1. **Clonar el repositorio o descomprimir el archivo `.ZIP`:**
   ```bash
   git clone <URL_DEL_REPOSITORIO>
   cd smart-money-laravel