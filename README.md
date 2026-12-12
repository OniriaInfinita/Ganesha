# Ganesha · Yoga y meditación

## 1. Descripción del proyecto

Ganesha es una tienda online de productos de yoga y meditación.

El objetivo es desarrollar una aplicación web en PHP que permita gestionar un catálogo de productos mediante operaciones CRUD y controlar el acceso mediante usuarios y roles.

## 2. Tecnologías utilizadas

- PHP 8.2.36
- Apache
- PostgreSQL 12
- Docker y Docker Compose
- Adminer
- Composer
- Git y GitHub
- Visual Studio Code

### Librerías

- vlucas/phpdotenv: 5.8.1
- ramsey/uuid: 4.10.0
- PHPUnit: 9.6.39

## 3. Estructura del proyecto

- public/: páginas públicas de la aplicación.
- public/uploads/: imágenes de productos subidas desde la aplicación.
- src/config/: configuración de la aplicación.
- src/models/: clases modelo.
- src/services/: servicios de la aplicación.
- database/init.sql: creación de tablas y datos iniciales.
- tests/: pruebas automatizadas.
- vendor/: dependencias generadas por Composer.
- .env: variables de entorno.
- .gitignore: archivos excluidos del repositorio.
- composer.json: configuración de dependencias.
- composer.lock: versiones instaladas de las dependencias.
- Dockerfile: configuración de la imagen PHP y Apache.
- docker-compose.yml: configuración de los servicios Docker.

## 4. Desarrollo del proyecto

### Fase 0. Preparación del entorno

1. Creación de la estructura de carpetas y archivos del proyecto.
2. Configuración de .gitignore para excluir las dependencias, las imágenes subidas y las credenciales.
3. Preparación de los archivos de configuración del entorno y las dependencias (.env, composer.json y Dockerfile).
4. Configuración de los servicios Docker y personalización de los nombres de los contenedores para evitar conflictos con otros proyectos.
5. Preparación del archivo init.sql con la estructura de la base de datos y los datos de ejemplo.

### Fase 1. Modelos, servicios y conexión a la base de datos

1. Creación de las clases modelo `Categoria.php`, `Producto.php` y `User.php`, con sus atributos, constructores y métodos mágicos de acceso.
2. Implementación de `CategoriasService.php` y preparación de la estructura inicial de `ProductosService.php`, `UsersService.php` y `SessionService.php`.
3. Configuración de la clase `Config.php` mediante el patrón Singleton, utilizando Dotenv para cargar las variables de entorno y PDO para establecer la conexión con PostgreSQL.
4. Comprobación satisfactoria de la conexión a la base de datos mediante un archivo PHP temporal, eliminado una vez finalizadas las pruebas.

### Fase 2. CRUD de productos: listado, búsqueda y creación

1. Implementación de los métodos `findAllWithCategoryName()`, `findById()` y `save()` en `ProductosService.php`.
2. Creación de los archivos reutilizables `header.php` y `footer.php`, utilizando Bootstrap y personalizando el diseño de Ganesha.
3. Implementación de `index.php` para mostrar el listado de productos y realizar búsquedas por marca o modelo.
4. Implementación de `create.php` para crear nuevos productos mediante un formulario con categorías obtenidas de la base de datos.
5. Comprobación satisfactoria del listado, la búsqueda y la inserción de productos en PostgreSQL.

### Fase 3. CRUD de productos: detalles, edición y eliminación

1. Implementación de los métodos `update()` y `deleteById()` en `ProductosService.php`.
2. Creación de `details.php` para consultar la información de un producto.
3. Implementación de `update.php` con un formulario prerrellenado, validación de datos y mensajes de error individuales.
4. Implementación de `delete.php` para eliminar productos mediante peticiones POST.
5. Incorporación de los botones de detalles, edición y eliminación en `index.php`.
6. Implementación de mensajes de confirmación y error para las operaciones de actualización y eliminación.
7. Comprobación satisfactoria del funcionamiento del CRUD de productos en PostgreSQL.

### Fase 4. Autenticación, sesiones y control de permisos

1. Implementación de `UsersService.php` mediante el patrón Singleton.
2. Autenticación de usuarios mediante `password_verify()` y recuperación de sus roles.
3. Implementación de `SessionService.php` mediante el patrón Singleton.
4. Gestión de sesiones y caducidad tras una hora de inactividad.
5. Creación de `login.php` y `logout.php`.
6. Adaptación de `header.php` para mostrar el usuario y las opciones de Login y Logout.
7. Adaptación de `index.php` para mostrar la bienvenida, el número de visitas y la fecha del último login.
8. Protección de `create.php`, `update.php` y `delete.php` mediante el rol `ADMIN`.
9. Comprobación de la autenticación y las restricciones de acceso según los permisos del usuario.

### Configuración de Docker

Construcción de la imagen y arranque de los contenedores:

```bash
docker compose up -d --build
```

Contenedores del proyecto:

- ganesha_php_app
- ganesha_postgres_db
- ganesha_adminer

Comprobación de los contenedores activos:

```bash
docker compose ps
```

### Instalación de dependencias

```bash
docker exec -it ganesha_php_app composer install
```

Composer genera automáticamente la carpeta vendor y el archivo composer.lock.

### Comprobación de la base de datos

Acceso a Adminer desde http://localhost:8081 y comprobación de la conexión con PostgreSQL.

La base de datos ganesha contiene cuatro tablas:

- productos
- categorias
- usuarios
- user_roles

Se ha comprobado la creación de las tablas, las secuencias y los registros de ejemplo de productos.

### Comprobación de PHP

```bash
docker exec -it ganesha_php_app php -v
```

Versión instalada: PHP 8.2.36.

## 5. Autoría

Davinia Ródenas Laprada

GitHub: [OniriaInfinita](https://github.com/OniriaInfinita)

Repositorio: [Ganesha](https://github.com/OniriaInfinita/Ganesha)

## 6. Licencia

Uso educativo.
