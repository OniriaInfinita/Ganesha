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
- Bootstrap 5.3.3
- PDO

### Librerías

- vlucas/phpdotenv: 5.8.1
- ramsey/uuid: 4.10.0
- PHPUnit: 9.6.39

PHPUnit está instalado como dependencia de desarrollo. Las pruebas realizadas en esta versión del proyecto son manuales y están documentadas en la carpeta `tests/`.

## 3. Estructura del proyecto

- public/: páginas públicas de la aplicación.
- public/uploads/: imágenes iniciales del catálogo e imágenes subidas desde la aplicación.
- src/config/: configuración de la aplicación.
- src/models/: clases modelo.
- src/services/: servicios de la aplicación.
- database/init.sql: creación de tablas, usuarios y roles de prueba, categorías y productos iniciales de Ganesha.
- `tests/`: pruebas manuales de funcionamiento y capturas organizadas por fases.
- vendor/: dependencias generadas por Composer.
- .env: variables de entorno y credenciales de conexión a la base de datos.
- .gitignore: exclusión de las dependencias de Composer y las credenciales del entorno.
- composer.json: configuración de dependencias.
- composer.lock: versiones instaladas de las dependencias.
- Dockerfile: configuración de la imagen PHP y Apache.
- docker-compose.yml: configuración de los servicios Docker.

## 4. Desarrollo del proyecto

### Fase 0. Preparación del entorno

1. Creación de la estructura de carpetas y archivos del proyecto.
2. Configuración de `.gitignore` para excluir las dependencias y las credenciales, conservando las imágenes del catálogo.
3. Preparación de los archivos `.env`, `composer.json`, `Dockerfile` y `docker-compose.yml`, adaptándolos al proyecto Ganesha.
4. Preparación del archivo `init.sql` con la estructura de la base de datos y los datos de ejemplo.
5. Arranque de los contenedores Docker e instalación de las dependencias mediante `composer install`, generando automáticamente `vendor/` y `composer.lock`.

### Fase 1. Modelos, servicios y conexión a la base de datos

1. Creación de las clases modelo `Categoria.php`, `Producto.php` y `User.php`, con sus atributos, constructores y métodos mágicos de acceso.
2. Implementación de `CategoriasService.php` y preparación de la estructura inicial de `ProductosService.php`, `UsersService.php` y `SessionService.php`.
3. Configuración de la clase `Config.php` mediante el patrón Singleton, utilizando Dotenv para cargar las variables de entorno y PDO para establecer la conexión con PostgreSQL.
4. Comprobación satisfactoria de la conexión a la base de datos mediante un archivo PHP temporal, eliminado una vez finalizadas las pruebas.

### Fase 2. CRUD de productos: listado, búsqueda y creación

1. Implementación de los métodos `findAllWithCategoryName()`, `findById()` y `save()` en `ProductosService.php`.
2. Creación de los archivos reutilizables `header.php` y `footer.php`, utilizando Bootstrap y personalizando el diseño de Ganesha.
3. Creación de `favicon.ico` a partir de `logo.png`, guardado en `public/` y enlazado en `header.php`.
4. Implementación de `index.php` para mostrar el listado de productos y realizar búsquedas por marca o modelo.
5. Implementación de `create.php` para crear nuevos productos mediante un formulario con categorías obtenidas de la base de datos.
6. Comprobación satisfactoria del listado, la búsqueda y la inserción de productos en PostgreSQL.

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

### Fase 5. Gestión de imágenes y personalización del catálogo

1. Creación de `update-image.php` para mostrar el formulario de actualización de la imagen de un producto.
2. Implementación de `update_image_file.php` para procesar la subida de imágenes, validando el tipo MIME y la extensión del archivo.
3. Almacenamiento de las imágenes en `public/uploads/`, utilizando el UUID del producto como nombre del archivo.
4. Adaptación del método `update()` de `ProductosService.php` para actualizar también la imagen del producto.
5. Incorporación del botón Cambiar imagen y de los mensajes de error en `index.php`.
6. Protección de la actualización de imágenes mediante el rol `ADMIN`.
7. Adaptación de `delete.php` para eliminar la imagen personalizada asociada al producto.
8. Personalización del diseño mediante colores pastel, revisión del footer y comprobación del diseño responsive.
9. Personalización del catálogo con siete productos de yoga y meditación y cinco categorías.
10. Actualización de `database/init.sql` con los datos definitivos del catálogo.
11. Modificación de `.gitignore` para incluir las imágenes iniciales de los productos en el repositorio.
12. Comprobación del funcionamiento de la subida y eliminación de imágenes, los permisos de usuario y la sintaxis de los archivos PHP.

### Requisitos previos

- Git.
- Docker y Docker Compose.
- Navegador web.
- Puertos 8080, 8081 y el puerto configurado para PostgreSQL disponibles.

No es necesario instalar PHP, Apache, PostgreSQL ni Composer directamente en el equipo, ya que se ejecutan dentro de los contenedores Docker.

### Descarga y configuración del proyecto

Clonar el repositorio:

```bash
git clone https://github.com/OniriaInfinita/Ganesha.git
cd Ganesha
```

Crear el archivo .env a partir de la plantilla proporcionada:

```bash
cp .env.example .env
```

Editar el archivo .env para configurar las variables de entorno y establecer la contraseña de PostgreSQL.

Mantener POSTGRES_HOST=postgres-db y POSTGRES_PORT=5432, ya que PHP se conecta a PostgreSQL mediante la red interna de Docker.

La aplicación está configurada para utilizar el puerto 8080, Adminer el 8081 y PostgreSQL el 5432. Estos puertos deben estar disponibles en el equipo.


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

Composer genera automáticamente la carpeta vendor utilizando las versiones de las dependencias definidas en composer.lock.

### Inicialización de la base de datos

PostgreSQL ejecuta automáticamente el archivo database/init.sql durante la primera inicialización de la base de datos.

Este archivo crea las cuatro tablas del proyecto:

- productos
- categorias
- usuarios
- user_roles

También incorpora los siete productos iniciales de Ganesha, las cinco categorías y los usuarios y roles de prueba.

### Permisos de escritura de las imágenes

En Linux, configurar los permisos de la carpeta de imágenes para permitir la subida de archivos desde PHP:

```bash
docker exec -u root ganesha_php_app chgrp www-data /var/www/html/public/uploads
docker exec -u root ganesha_php_app chmod 775 /var/www/html/public/uploads
```

### Comprobación de PHP

```bash
docker exec -it ganesha_php_app php -v
```

Versión utilizada durante el desarrollo: PHP 8.2.36.

### Acceso a la aplicación

- Ganesha: http://localhost:8080
- Adminer: http://localhost:8081

Para acceder a PostgreSQL desde Adminer:

- Sistema: PostgreSQL.
- Servidor: postgres-db.
- Usuario: el configurado en POSTGRES_USER.
- Contraseña: la configurada en POSTGRES_PASSWORD.
- Base de datos: ganesha.

### Uso básico de la aplicación

La aplicación permite consultar el catálogo, buscar productos por marca o modelo y visualizar sus detalles.

Los usuarios administradores también pueden crear, editar y eliminar productos, así como actualizar sus imágenes.

Los invitados y los usuarios sin el rol ADMIN únicamente pueden realizar consultas.

### Usuarios de prueba

| Usuario | Contraseña | Permisos |
|---|---|---|
| admin | Admin1 | Administración |
| user | User1 | Consulta |
| test | Test1 | Consulta |
| otro | Otro1 | Sin rol asignado |

Para finalizar la sesión, utilizar la opción Logout del menú de navegación.

### Detener los contenedores

```bash
docker compose down
```

Los datos de PostgreSQL se conservan mediante el volumen db_data.

### Verificación de la instalación

Se ha comprobado la instalación del proyecto desde un repositorio clonado, utilizando contenedores, puertos y un volumen de PostgreSQL independientes.

Se ha verificado correctamente la instalación de las dependencias, la inicialización de la base de datos, la visualización del catálogo con sus imágenes y la autenticación del usuario administrador.

### Pruebas de funcionamiento

Las pruebas manuales realizadas durante las seis fases del proyecto
están documentadas en el siguiente apartado:

[Pruebas de funcionamiento de Ganesha](tests/README.md)

## 5. Autoría

Davinia Ródenas Laprada

GitHub: [OniriaInfinita](https://github.com/OniriaInfinita)

Repositorio: [Ganesha](https://github.com/OniriaInfinita/Ganesha)

## 6. Licencia

Uso educativo.
