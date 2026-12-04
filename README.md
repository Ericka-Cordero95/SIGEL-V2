# SIGEL v2

Sistema de Gestión de Préstamos de Equipos de Laboratorio.

Proyecto desarrollado con Laravel para organizar el inventario y la gestión de préstamos de equipos de laboratorio.

## Estado actual

La preparación inicial incluye:

- Proyecto base de Laravel instalado.
- Repositorio compartido en GitHub.
- Conexión local a MySQL/MariaDB mediante XAMPP.
- Migraciones iniciales ejecutadas en la base de datos `sigel_v2`.
- Página de bienvenida funcionando.
- Dos pruebas de ejemplo de Laravel ejecutadas correctamente.

Los módulos propios de SIGEL todavía están pendientes de implementación. Las pruebas actuales corresponden a la plantilla del framework.

## Integrantes

- Ericka Cordero.
- Erick Durán.

## Herramientas utilizadas

Versiones comprobadas durante la preparación del entorno de Ericka:

| Herramienta | Versión |
| --- | --- |
| PHP | 8.2.12 |
| Composer | 2.11.3 |
| Git | 2.56.0 |
| Laravel | 12.75.0 |

Se utiliza XAMPP para el servicio de MySQL/MariaDB y phpMyAdmin.

El archivo `composer.lock` registra las versiones de las dependencias. Después de clonar el repositorio se ejecuta `composer install` para instalar esas versiones.

## Instalación local en Windows

### 1. Descargar el proyecto

Desde PowerShell:

```powershell
cd C:\xampp\htdocs
git clone https://github.com/Ericka-Cordero95/SIGEL-V2.git
cd SIGEL-V2
composer install
```

Estos pasos corresponden a una instalación nueva. Si el repositorio ya está descargado, se trabaja en la carpeta existente.

### 2. Crear la configuración local

Copiar el archivo de ejemplo:

```powershell
Copy-Item .env.example .env
```

Este comando se utiliza únicamente cuando todavía no existe un archivo `.env`.

Editar las propiedades correspondientes dentro de `.env`:

```dotenv
APP_NAME=SIGEL
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sigel_v2
DB_USERNAME=root
DB_PASSWORD=
```

Las credenciales indicadas corresponden a una instalación local de XAMPP con el usuario `root` sin contraseña. Cada integrante debe ajustarlas a su computadora.

Generar la clave de la aplicación para la instalación nueva:

```powershell
php artisan key:generate
```

### 3. Crear la base de datos

Iniciar Apache y MySQL desde el panel de XAMPP.

Abrir http://localhost/phpmyadmin/ y ejecutar en la pestaña SQL:

```sql
CREATE DATABASE IF NOT EXISTS sigel_v2
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

No se importa el esquema SQL de SIGEL 1. La estructura de esta versión se administra mediante migraciones de Laravel.

### 4. Ejecutar las migraciones

Desde la carpeta del proyecto:

```powershell
php artisan config:clear
php artisan migrate
php artisan migrate:status
```

Las migraciones ejecutadas deben aparecer con el estado `Ran`.

La configuración inicial crea las siguientes tablas:

- `migrations`
- `users`
- `password_reset_tokens`
- `sessions`
- `cache`
- `cache_locks`
- `jobs`
- `job_batches`
- `failed_jobs`

### 5. Ejecutar la aplicación

Mantener MySQL iniciado y ejecutar:

```powershell
php artisan serve
```

Abrir http://127.0.0.1:8000.

La terminal debe permanecer abierta mientras se utiliza la aplicación. Para detener el servidor, presionar `Ctrl + C`.

## Comprobaciones

Ejecutar las pruebas de la plantilla:

```powershell
php artisan test
```

Consultar el estado de las migraciones:

```powershell
php artisan migrate:status
```

Comprobar la conexión seleccionada y el nombre de la base de datos:

```powershell
php artisan tinker --execute="dump(config('database.default')); dump(DB::connection()->getDatabaseName());"
```

Con la configuración local indicada, los valores esperados son `mysql` y `sigel_v2`.

## Estructura del proyecto

| Ubicación | Contenido |
| --- | --- |
| `app/` | Modelos, controladores y lógica de la aplicación. |
| `bootstrap/` | Inicialización de Laravel. |
| `config/` | Archivos de configuración. |
| `database/` | Migraciones, fábricas y datos iniciales. |
| `public/` | Punto de entrada web y archivos públicos. |
| `resources/` | Vistas y archivos fuente de estilos y JavaScript. |
| `routes/` | Definición de rutas. |
| `storage/` | Registros, caché y archivos generados. |
| `tests/` | Pruebas automatizadas. |
| `vendor/` | Dependencias instaladas por Composer. |
| `.env.example` | Plantilla de configuración compartida. |
| `composer.json` | Declaración de dependencias PHP. |
| `composer.lock` | Versiones registradas de las dependencias. |
| `artisan` | Herramienta de comandos de Laravel. |

Los nombres de carpetas, archivos y comandos se conservan como los genera Laravel.

## Trabajo compartido

Repositorio oficial:

https://github.com/Ericka-Cordero95/SIGEL-V2

Cada integrante mantiene su propia configuración `.env` y su propia base de datos local.

Antes de comenzar una tarea, con los cambios locales guardados, actualizar el repositorio:

```powershell
git pull --ff-only origin main
```

Después de recibir cambios en las dependencias o migraciones:

```powershell
composer install
php artisan migrate
```

Los cambios se registran mediante commits con mensajes descriptivos.

## Archivos locales

No se incluyen en Git:

- `.env`
- `vendor/`
- `node_modules/`
- Registros y otros archivos temporales ignorados por el proyecto.

El archivo `.env.example` se comparte sin contraseñas reales y con `APP_KEY` vacío. Cada instalación genera su propia clave en `.env`.

## Referencias de SIGEL 1

Las versiones anteriores se conservan fuera del repositorio oficial:

| Carpeta local | Uso |
| --- | --- |
| `C:\xampp\htdocs\SIGEL-LAB\SIGEL1-Ericka` | Referencia de la primera versión de Ericka. |
| `C:\xampp\htdocs\SIGEL-LAB\SIGEL1-Erick` | Referencia de la primera versión de Erick. |
| `C:\xampp\htdocs\SIGEL-V2` | Proyecto oficial desarrollado con Laravel. |

Las copias anteriores sirven como consulta. Su código no se incorpora directamente a la plantilla nueva.