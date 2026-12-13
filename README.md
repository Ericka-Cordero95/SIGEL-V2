
# SIGEL V2

**Sistema de Gestión de Préstamos de Equipos de Laboratorio**

Proyecto desarrollado con Laravel para administrar equipos de laboratorio, usuarios, categorías, proveedores y préstamos.

## Descripción del proyecto

SIGEL V2 es una aplicación web que permite administrar los equipos de laboratorio y controlar las solicitudes, entregas y devoluciones de préstamos.

El sistema utiliza Laravel y el patrón de arquitectura MVC (Modelo-Vista-Controlador), MariaDB para el almacenamiento de datos y Blade con Bootstrap para las interfaces.

Esta segunda versión continúa el trabajo realizado en SIGEL 1 e incorpora mejoras en la administración, validación de préstamos, disponibilidad de equipos, reportes y auditoría de operaciones.

## Integrantes

- Ericka Cordero.
- Erick Durán.

## Herramientas utilizadas

| Herramienta | Versión |
| --- | --- |
| PHP | 8.2.12 |
| Composer | 2.11.3 |
| Git | 2.56.0 |
| Laravel | 12.75.0 |
| MariaDB | 10.4.32 |
| XAMPP | Entorno local |
| Visual Studio Code | Editor de código |

Las versiones corresponden al entorno utilizado durante el desarrollo.

## Funcionalidades implementadas

### Inicio de sesión y roles

El sistema permite iniciar y cerrar sesión.

Se utilizan tres roles principales:

- **Administrador:** administra las funciones del sistema según los permisos establecidos.
- **Operador:** participa en la gestión de equipos y préstamos según sus permisos.
- **Profesor:** accede a las opciones autorizadas para su rol.

El acceso a las funcionalidades se controla mediante validaciones de permisos.

### Gestión de categorías

El sistema permite:

- Registrar categorías.
- Consultar categorías.
- Editar categorías.
- Eliminar categorías según las restricciones del sistema.
- Buscar categorías.
- Consultar registros mediante paginación.
- Configurar límites de duración de préstamos por categoría.

### Gestión de equipos

El sistema permite:

- Registrar equipos.
- Consultar equipos.
- Editar equipos.
- Eliminar equipos según las restricciones del sistema.
- Asociar equipos con categorías.
- Buscar equipos por código o nombre.
- Consultar registros mediante paginación.

### Gestión de proveedores

Permite registrar, consultar, editar y eliminar proveedores, de acuerdo con los permisos configurados.

### Gestión de usuarios

Permite administrar los usuarios y sus roles, según los permisos establecidos en el sistema.

### Auditoría de operaciones

El sistema cuenta con un mecanismo de auditoría implementado mediante observadores de Laravel.

Actualmente registra las siguientes operaciones sobre usuarios y proveedores:

- Creación de registros.
- Actualización de registros.
- Eliminación de registros.

Cada registro de auditoría almacena:

- Usuario responsable, cuando existe una sesión autenticada.
- Acción realizada.
- Modelo afectado.
- Identificador del registro.
- Datos anteriores, cuando corresponda.
- Datos nuevos, cuando corresponda.
- Fecha y hora del registro.

El observador excluye los campos `password`, `remember_token` y `password_confirmation` para evitar almacenar contraseñas y tokens en los registros de auditoría.

La auditoría cuenta con ocho pruebas automatizadas aprobadas y un total de 22 verificaciones.

### Gestión de préstamos

SIGEL V2 permite registrar préstamos que incluyan uno o varios equipos.

Los préstamos utilizan los siguientes estados:

1. `solicitado`
2. `aprobado`
3. `entregado`
4. `devuelto`
5. `cancelado`

El sistema permite realizar las transiciones correspondientes entre estos estados.

La relación entre préstamos y equipos se administra mediante la tabla `prestamo_equipos`, permitiendo asociar varios equipos a una misma solicitud.

También se comprueba la disponibilidad de cada equipo para evitar préstamos con fechas superpuestas.

### Validación de duración máxima

El sistema verifica que la duración solicitada cumpla dos restricciones:

- El límite general establecido en la configuración del sistema.
- El límite particular establecido para la categoría de cada equipo.

Se utiliza el menor de ambos valores como duración máxima permitida.

Cuando una solicitud incluye varios equipos, la validación se realiza para cada uno de ellos.

Si la duración supera el límite permitido para alguno de los equipos, el sistema rechaza la solicitud.

### Calendario de disponibilidad

El sistema dispone de un calendario semanal para consultar la disponibilidad de los equipos.

El calendario permite:

- Consultar equipos y fechas.
- Avanzar o retroceder entre semanas.
- Filtrar por equipo.
- Identificar los días ocupados y disponibles según los préstamos registrados.

### Reportes

El sistema incluye dos reportes principales:

**Equipos de mayor uso**

Muestra los equipos y la cantidad de préstamos registrados para cada uno.

Permite consultar resultados, aplicar filtros por fechas, imprimir y exportar información en formato CSV.

**Dispositivos reservados por usuario**

Muestra información sobre los usuarios, equipos, fechas y estados de los préstamos.

Contempla las solicitudes que incluyen varios equipos, mostrando los equipos asociados a cada préstamo.

Incluye opciones para consultar, filtrar, imprimir y exportar resultados en formato CSV.

### Otras validaciones

Entre las validaciones implementadas se encuentran:

- Comprobación de disponibilidad de equipos.
- Prevención de solicitudes con fechas superpuestas.
- Validación de duración máxima de préstamos.
- Validaciones relacionadas con los correos electrónicos de los usuarios.
- Control de acceso según el rol.
- Validación de datos obligatorios en los formularios.

## Instalación local en Windows

### 1. Requisitos previos

Se necesita tener instalados:

- PHP.
- Composer.
- Git.
- XAMPP con MariaDB.
- Un navegador web.

### 2. Descargar el proyecto

Abrir PowerShell y ejecutar:

```powershell
cd C:\xampp\htdocs
git clone https://github.com/Ericka-Cordero95/SIGEL-V2.git
cd SIGEL-V2
composer install
```

Si el proyecto ya está descargado, únicamente se debe abrir su carpeta y ejecutar `composer install` cuando sea necesario.

### 3. Configurar el archivo .env

Si todavía no existe un archivo `.env`, crear una copia del archivo de ejemplo:

```powershell
Copy-Item .env.example .env
```

Configurar los siguientes valores según el entorno local:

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

El usuario y la contraseña de la base de datos deben ajustarse a la configuración local de MariaDB.

Generar la clave de Laravel:

```powershell
php artisan key:generate
```

### 4. Preparar la base de datos

Abrir XAMPP e iniciar MySQL.

Ingresar a:

http://localhost/phpmyadmin/

Crear la base de datos mediante la siguiente instrucción SQL:

```sql
CREATE DATABASE IF NOT EXISTS sigel_v2
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

La estructura de las tablas se administra mediante las migraciones de Laravel.

### 5. Ejecutar las migraciones

Desde la carpeta del proyecto ejecutar:

```powershell
php artisan config:clear
php artisan migrate
php artisan migrate:status
```

El comando `migrate:status` permite comprobar las migraciones ejecutadas.

Entre las tablas utilizadas se encuentran:

- `users`
- `categorias`
- `equipos`
- `proveedores`
- `prestamos`
- `prestamo_equipos`
- `configuracion`
- `auditorias`
- `migrations`

Laravel también utiliza tablas para caché, trabajos en cola y otros servicios internos.

**Importante:** en una base de datos con información existente no se deben ejecutar comandos como `migrate:fresh` o `migrate:reset` sin contar con un respaldo y comprender sus consecuencias.

### 6. Iniciar la aplicación

Con MySQL funcionando en XAMPP, ejecutar:

```powershell
php artisan serve
```

Abrir en el navegador:

http://127.0.0.1:8000

La terminal debe permanecer abierta mientras se utiliza el servidor de Laravel.

Para detenerlo se puede utilizar `Ctrl + C`.

## Uso básico del sistema

1. Iniciar sesión con un usuario registrado.
2. Acceder a las opciones disponibles según el rol.
3. Administrar categorías, equipos, usuarios o proveedores, según los permisos.
4. Consultar la disponibilidad de equipos.
5. Registrar solicitudes de préstamos con uno o varios equipos.
6. Aprobar solicitudes cuando corresponda.
7. Registrar la entrega de equipos.
8. Registrar devoluciones o cancelaciones.
9. Consultar el calendario.
10. Consultar, filtrar, imprimir o exportar reportes.

## Pruebas realizadas

Durante el desarrollo se realizaron pruebas manuales y automatizadas para comprobar diferentes funcionalidades.

### Pruebas manuales

Se verificaron:

- Registro y consulta de equipos y categorías.
- Búsqueda y paginación de equipos.
- Registro de préstamos con varios equipos.
- Aprobación de préstamos.
- Registro de entregas.
- Registro de devoluciones.
- Cancelación de préstamos.
- Rechazo de solicitudes con fechas superpuestas.
- Disponibilidad de equipos después de su devolución o cancelación.
- Rechazo de préstamos que superan la duración máxima de su categoría.
- Visualización semanal de disponibilidad en el calendario.
- Visualización de préstamos múltiples en los reportes.
- Aplicación de filtros por fechas en el reporte de equipos de mayor uso.
- Descarga y apertura en Excel del reporte CSV de equipos de mayor uso.
- Comprobación de migraciones y conexión con MariaDB.

### Pruebas automatizadas de auditoría

Se ejecutaron las pruebas del archivo:

`tests/Feature/AuditoriaTest.php`

Las pruebas verificaron:

1. Registro de creación de usuarios.
2. Registro de actualización de usuarios.
3. Registro de eliminación de usuarios.
4. Registro de creación de proveedores.
5. Registro de actualización de proveedores.
6. Registro de eliminación de proveedores.
7. Exclusión de contraseñas y tokens.
8. Identificación del usuario responsable.

El resultado fue:

```text
Tests: 8 passed (22 assertions)
Duration: 2.40s
```

Estas pruebas se ejecutaron con SQLite en memoria para evitar modificar los datos de la base de datos principal.

También se adaptó la migración de préstamos múltiples para omitir las instrucciones SQL específicas de MariaDB durante la ejecución de pruebas con SQLite.

## Comandos de comprobación

### Consultar las rutas

```powershell
php artisan route:list --except-vendor
```

### Consultar las migraciones

```powershell
php artisan migrate:status
```

### Ejecutar las pruebas de auditoría

```powershell
php artisan test --filter=AuditoriaTest
```

### Ejecutar todas las pruebas disponibles

```powershell
php artisan test
```

### Revisar la sintaxis de un archivo PHP

```powershell
php -l routes/web.php
```

## Estructura del proyecto

| Carpeta o archivo | Descripción |
| --- | --- |
| `app/Http/Controllers/` | Controladores del sistema. |
| `app/Models/` | Modelos y relaciones con la base de datos. |
| `app/Observers/` | Observadores de auditoría. |
| `app/Services/` | Servicios de validación. |
| `app/Providers/` | Registro de servicios y observadores. |
| `app/Http/Middleware/` | Validaciones de acceso y permisos. |
| `database/migrations/` | Estructura y modificaciones de las tablas. |
| `database/seeders/` | Datos iniciales del sistema. |
| `resources/views/` | Interfaces desarrolladas con Blade. |
| `routes/` | Definición de rutas del sistema. |
| `config/` | Configuración de Laravel. |
| `public/` | Archivos públicos y punto de entrada web. |
| `storage/` | Archivos y registros generados por la aplicación. |
| `tests/` | Pruebas automatizadas. |
| `.env.example` | Ejemplo de configuración local. |
| `composer.json` | Dependencias del proyecto. |
| `composer.lock` | Versiones de dependencias registradas. |
| `artisan` | Herramienta de comandos de Laravel. |

## Trabajo en equipo y control de versiones

El desarrollo se realizó mediante Git y GitHub.

Repositorio del proyecto:

https://github.com/Ericka-Cordero95/SIGEL-V2

Cada integrante trabajó en una rama para organizar sus modificaciones.

Se utilizaron commits para registrar avances y posteriormente se integraron los cambios de ambas ramas.

La integración incorporó el mecanismo de auditoría desarrollado por Ericka y las funcionalidades de préstamos, calendario y reportes desarrolladas en la rama de Erick.

Después de la integración se verificaron las pruebas automatizadas de auditoría y se corrigió una incompatibilidad de la migración de préstamos con SQLite.

## Archivos locales

Los siguientes archivos y carpetas no deben subirse al repositorio:

- `.env`
- `vendor/`
- `node_modules/`
- Archivos temporales y registros locales.
- Respaldos personales de bases de datos.

El archivo `.env.example` se utiliza como referencia para configurar el sistema en otra computadora.

## Consideraciones finales

SIGEL V2 permite administrar información relacionada con equipos de laboratorio y controlar distintas etapas de sus préstamos.

El sistema incluye gestión de usuarios, roles, categorías, equipos y proveedores, así como préstamos múltiples, validación de duración máxima, calendario, reportes y auditoría de operaciones.

Se integraron los cambios disponibles de ambos integrantes y se verificaron las ocho pruebas automatizadas de auditoría.

Antes de la entrega final corresponde revisar los requisitos del enunciado, confirmar los permisos de cada rol y realizar una comprobación general de la aplicación.
