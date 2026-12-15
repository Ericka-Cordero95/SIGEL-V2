# SIGEL V2

Sistema de Gestión de Préstamos de Equipos de Laboratorio.

- Proyecto Programado 2 - ISW-613
- Programación en Ambiente Web I
- Universidad Técnica Nacional
- Ingeniería del Software

## Integrantes

- Ericka Cordero
- Erick Durán

## Descripción

SIGEL V2 es una aplicación web que permite administrar los equipos
de laboratorio y controlar los préstamos realizados por los usuarios.

El proyecto fue desarrollado utilizando Laravel y el patrón MVC,
separando los modelos, las vistas, los controladores y los servicios
para mantener el código organizado.

Esta segunda versión incorpora mejoras en la seguridad, las
validaciones, la disponibilidad de equipos y la administración
de la información.

## Tecnologías utilizadas

- PHP 8.2.
- Laravel 12.
- MariaDB 10.4.
- HTML y CSS.
- Blade.
- Bootstrap 4.5.2.
- Composer.
- Git y GitHub.
- XAMPP.

## Funcionalidades

- Inicio y cierre de sesión.
- Opción Recordarme.
- Bloqueo temporal después de cinco intentos fallidos de inicio de sesión.
- Control de acceso según el rol del usuario.
- Administración de usuarios.
- Administración de proveedores.
- Administración de categorías.
- Administración de equipos.
- Administración de imágenes de equipos.
- Almacenamiento privado de imágenes.
- Préstamos de uno o varios equipos.
- Validación de disponibilidad y duración máxima de préstamos.
- Calendario semanal de disponibilidad.
- Reporte de equipos de mayor uso.
- Reporte de dispositivos reservados por usuario.
- Filtros, paginación, impresión y exportación CSV de reportes.
- Búsqueda de registros.
- Preferencias de paginación mediante cookies.
- Consulta de equipos recientes.
- Eliminación lógica de usuarios.
- Registro de auditoría.
- Revisión programada de préstamos vencidos.

## Organización del proyecto

El proyecto utiliza la estructura MVC de Laravel.

- `app/Models`: modelos y relaciones de la base de datos.
- `app/Http/Controllers`: controladores de la aplicación.
- `app/Http/Requests`: validaciones de los formularios.
- `app/Http/Middleware`: control de acceso y preferencias.
- `app/Services`: servicios que contienen reglas de negocio.
- `app/Observers`: observadores para el registro de auditoría.
- `app/Events`: eventos del sistema.
- `app/Listeners`: acciones ejecutadas al producirse eventos.
- `resources/views`: vistas y formularios.
- `routes`: rutas de la aplicación.
- `database/migrations`: estructura de la base de datos.
- `database/seeders`: datos iniciales.
- `tests`: pruebas automatizadas.

## Requisitos

Antes de instalar el proyecto se necesita contar con:

- PHP 8.2 o una versión compatible con Laravel 12.
- MariaDB 10.4.
- Composer.
- Git.
- XAMPP.

PHP debe tener habilitadas las extensiones necesarias para Laravel
y la conexión con MariaDB, incluyendo PDO MySQL, OpenSSL, Mbstring
y ZIP.

## Instalación

### 1. Clonar el repositorio

Abrir una terminal y ejecutar:

```powershell
git clone https://github.com/Ericka-Cordero95/SIGEL-V2.git
cd SIGEL-V2
composer install
```

### 2. Crear el archivo de configuración

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

### 3. Crear la base de datos

Iniciar MySQL desde el panel de XAMPP.

Si se utiliza phpMyAdmin, iniciar también Apache e ingresar a:

http://localhost/phpmyadmin

Crear una base de datos llamada:

```text
sigel_v2
```

### 4. Configurar el archivo .env

Abrir el archivo `.env` y configurar los siguientes valores
para el ambiente de desarrollo local:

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

SESSION_DRIVER=database
SESSION_LIFETIME=120

QUEUE_CONNECTION=database
```

Si la instalación de MariaDB utiliza otra contraseña o puerto,
se deben ajustar los valores correspondientes.

### 5. Ejecutar las migraciones

```powershell
php artisan config:clear
php artisan migrate
```

Las migraciones crean las tablas necesarias para el funcionamiento
del sistema.

### 6. Cargar los datos iniciales

```powershell
php artisan db:seed
```

Los seeders crean la configuración inicial y los usuarios de prueba
correspondientes a los tres roles.

### 7. Iniciar la aplicación

```powershell
php artisan serve
```

Ingresar desde el navegador a:

http://127.0.0.1:8000

## Usuarios de prueba

| Rol | Correo | Contraseña |
| --- | --- | --- |
| Administrador | administrador@sigel.local | Admin123! |
| Operador | operador@sigel.local | Operador123! |
| Profesor | profesor@sigel.local | Profesor123! |

Estas cuentas se crean al ejecutar los seeders y están destinadas
únicamente a pruebas en el ambiente de desarrollo local.

Para comenzar a registrar equipos en una instalación nueva,
primero se debe registrar una categoría.

## Roles y permisos

El sistema cuenta con tres roles:

### Administrador

Puede administrar usuarios, proveedores, categorías, equipos
y préstamos. También puede consultar el calendario y los reportes.

### Operador

Puede consultar categorías, equipos y proveedores, gestionar
préstamos y consultar el calendario, según los permisos establecidos.

### Profesor

Puede consultar categorías, equipos, préstamos y el calendario,
según los permisos establecidos para su rol.

Los permisos se comprueban desde el sistema y no solamente
ocultando las opciones en las vistas.

## Reglas de negocio individuales

### Regla 3: duración máxima de los préstamos

Se comprueba que la duración solicitada para un préstamo
respete los límites establecidos por el sistema.

La validación se encuentra separada en un servicio para evitar
repetir la misma lógica en diferentes partes de la aplicación.

### Regla 25: validación de correos electrónicos

Al registrar o actualizar un usuario, el sistema comprueba
que el correo electrónico tenga un formato válido, pertenezca
a un dominio permitido y no esté registrado anteriormente.

Los dominios permitidos se consultan desde la configuración
almacenada en la base de datos.

Los correos se convierten a minúsculas para evitar registros
duplicados por diferencias entre mayúsculas y minúsculas.

La validación se encuentra centralizada en el servicio
`CorreoService`.

## Seguridad

Para proteger la información y controlar el acceso al sistema
se utilizaron las herramientas proporcionadas por Laravel.

Entre las medidas implementadas se encuentran:

- Autenticación mediante sesiones.
- Contraseñas almacenadas mediante hash.
- Regeneración de sesión después del inicio de sesión.
- Invalidación de sesión al cerrar sesión.
- Protección CSRF en los formularios.
- Control de acceso por roles.
- Validaciones centralizadas mediante Form Request.
- Mensajes de validación en español.
- Protección contra intentos fallidos de autenticación.
- Protección de información sensible.
- Acceso autorizado a las imágenes de los equipos.
- Validación de los valores utilizados en las cookies.

El archivo `.env` no se incluye en el repositorio.

La configuración presentada en este README corresponde al
ambiente local de desarrollo. Para una instalación de producción
se deben utilizar credenciales propias, HTTPS y desactivar
`APP_DEBUG`.

## Auditoría

El sistema registra las acciones de creación, actualización
y eliminación mediante observadores de Laravel.

Los registros permiten identificar el usuario responsable
y los cambios realizados en los módulos que cuentan con auditoría.

Las contraseñas y los tokens sensibles no se almacenan en
los registros de auditoría.

## Cookies

Se utilizan cookies para conservar preferencias del usuario,
como la cantidad de registros que desea visualizar por página.

Las cantidades permitidas son 5, 10, 25 y 50 registros.
Si no existe una preferencia válida, se utiliza un valor de 10.

También se conserva una lista de equipos consultados recientemente.

## Eventos y tareas programadas

El sistema realiza una revisión diaria de los préstamos vencidos
a las 8:00 a. m., hora de Costa Rica.

La revisión utiliza un evento y un listener encolado.

Los resultados se registran en:

```text
storage/logs/laravel.log
```

### Ejecutar el programador

Abrir una terminal adicional en la carpeta del proyecto:

```powershell
php artisan schedule:work
```

### Procesar la cola

Abrir otra terminal en la carpeta del proyecto:

```powershell
php artisan queue:work
```

### Consultar las tareas programadas

```powershell
php artisan schedule:list
```

### Probar manualmente la revisión

Con el procesamiento de la cola activo, ejecutar:

```powershell
php artisan schedule:test --name=revision-prestamos-vencidos
```

Las terminales del programador y del procesamiento de la cola
deben mantenerse abiertas durante las pruebas correspondientes.

## Pruebas automatizadas

Para ejecutar todas las pruebas del proyecto:

```powershell
php artisan test
```

Resultado obtenido durante la revisión de la versión integrada:

- 82 pruebas aprobadas.
- 294 aserciones.
- 0 pruebas fallidas.

También se pueden ejecutar pruebas específicas.

### Autenticación

```powershell
php artisan test --filter=AutenticacionTest
```

### Usuarios

```powershell
php artisan test --filter=UsuarioTest
```

### Proveedores

```powershell
php artisan test --filter=ProveedorTest
```

### Regla de negocio 25

```powershell
php artisan test --filter=CorreoServiceTest
```

### Auditoría

```powershell
php artisan test --filter=AuditoriaTest
```

### Preferencias de paginación

```powershell
php artisan test --filter=PreferenciasPaginacionTest
```

### Permisos por roles

```powershell
php artisan test --filter=VerificarRolTest
```

### Seeders de usuarios

```powershell
php artisan test --filter=UsuarioSeederTest
```

## Pruebas funcionales

Durante el desarrollo también se realizaron comprobaciones
manuales relacionadas con:

- Inicio de sesión con los tres roles.
- Registro, modificación y eliminación de registros.
- Control de acceso.
- Préstamos múltiples.
- Disponibilidad de equipos.
- Duración máxima de préstamos.
- Calendario semanal.
- Reportes.
- Imágenes de equipos.
- Auditoría.
- Eventos y tareas programadas.

## Control de versiones

El proyecto se desarrolló mediante Git y GitHub.

Se utilizaron ramas individuales y ramas por funcionalidad
para organizar el trabajo de ambos integrantes y realizar
las integraciones de manera ordenada.

El historial conserva los commits realizados durante el desarrollo.

El archivo `.env` y los respaldos locales de la base de datos
no se incluyen en el repositorio.