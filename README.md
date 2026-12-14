
# SIGEL V2

Sistema de Gestión de Préstamos de Equipos de Laboratorio.

Proyecto Programado 2 - ISW-613  
Universidad Técnica Nacional.

## Integrantes

- Ericka Cordero
- Erick Durán

## Descripción

Aplicación web desarrollada con Laravel bajo el patrón MVC para gestionar equipos de laboratorio y sus préstamos.

## Funcionalidades

- Inicio de sesión y control de acceso por roles.
- Gestión de usuarios, categorías, equipos y proveedores.
- Préstamos de uno o varios equipos.
- Validación de disponibilidad y duración máxima.
- Calendario semanal de disponibilidad.
- Reportes con filtros, impresión y exportación CSV.
- Auditoría de usuarios y proveedores.
- Revisión programada de préstamos vencidos.

## Requisitos

- PHP 8.2
- Laravel 12
- MariaDB 10.4
- Composer
- Git
- XAMPP

## Instalación

1. Clonar el repositorio e instalar las dependencias:

```powershell
git clone https://github.com/Ericka-Cordero95/SIGEL-V2.git
cd SIGEL-V2
composer install
```

2. Crear el archivo de configuración:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

3. Iniciar Apache y MySQL desde XAMPP y crear la base de datos `sigel_v2` desde phpMyAdmin.

4. Configurar la conexión en el archivo `.env`:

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
QUEUE_CONNECTION=database
```

5. Ejecutar las migraciones:

```powershell
php artisan config:clear
php artisan migrate
```

6. Cargar los datos semilla:

```powershell
php artisan db:seed
```

7. Iniciar la aplicación:

```powershell
php artisan serve
```

Ingresar a http://127.0.0.1:8000

## Usuarios de prueba

| Rol | Correo | Contraseña |
| --- | --- | --- |
| Administrador | Pendiente | Pendiente |
| Operador | Pendiente | Pendiente |
| Profesor | Pendiente | Pendiente |

## Eventos y tareas programadas

El sistema realiza una revisión diaria de los préstamos vencidos a las 8:00 a. m., hora de Costa Rica.

La revisión utiliza un evento y un listener encolado. Los resultados se registran en `storage/logs/laravel.log`.

Para iniciar el programador, ejecutar en una terminal adicional:

```powershell
php artisan schedule:work
```

Para procesar la cola, ejecutar en otra terminal:

```powershell
php artisan queue:work
```

Para probar manualmente la tarea:

```powershell
php artisan schedule:test --name=revision-prestamos-vencidos
```

## Pruebas

Ejecutar las pruebas de auditoría:

```powershell
php artisan test --filter=AuditoriaTest
```

Resultado obtenido: 8 pruebas aprobadas y 22 verificaciones.

También se realizaron pruebas manuales de préstamos múltiples, disponibilidad, duración máxima, calendario, reportes y ejecución de tareas programadas.

## Control de versiones

El proyecto se desarrolló mediante Git y GitHub, utilizando ramas individuales para organizar el trabajo de ambos integrantes.

El archivo `.env` y los respaldos locales de la base de datos no se incluyen en el repositorio.
