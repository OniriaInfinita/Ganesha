# Ganesha · Pruebas de funcionamiento

Este documento recoge las pruebas manuales realizadas durante el desarrollo del proyecto Ganesha, organizadas según las fases de trabajo.

El objetivo es comprobar el funcionamiento de los servicios, las operaciones CRUD, la conexión a la base de datos, la autenticación, el control de permisos y la gestión de imágenes.

## Índice

- [Fase 0. Preparación del entorno](#fase-0-preparación-del-entorno)
- [Fase 1. Modelos y servicios base](#fase-1-modelos-y-servicios-base)
- [Fase 2. CRUD de productos: primera parte](#fase-2-crud-de-productos-primera-parte)
- [Fase 3. CRUD de productos: segunda parte](#fase-3-crud-de-productos-segunda-parte)
- [Fase 4. Seguridad y gestión de sesiones](#fase-4-seguridad-y-gestión-de-sesiones)
- [Fase 5. Gestión de imágenes](#fase-5-gestión-de-imágenes)

---

## Fase 0. Preparación del entorno

### 1. Comprobación de los contenedores Docker

Comprobación de que los contenedores de PHP, PostgreSQL y Adminer están activos.

![Contenedores activos](capturas/fase0/01_Docker_contenedores_activos.png)

### 2. Instalación de dependencias con Composer

Instalación de las dependencias necesarias para el funcionamiento del proyecto.

![Instalación de dependencias](capturas/fase0/02_Composer_instalacion_dependencias.png)

Comprobación de la estructura del proyecto después de ejecutar Composer.

![Estructura después de Composer](capturas/fase0/03_Estructura_despues_de_Composer.png)

### 3. Comprobación de la base de datos

Verificación desde Adminer de la creación de las tablas mediante el archivo `init.sql`.

![Estructura de la base de datos](capturas/fase0/04_Adminer_estructura_BBDD.png)

Comprobación de los registros iniciales de la tabla productos.

![Registros iniciales](capturas/fase0/05_Adminer_registros_productos.png)

---

## Fase 1. Modelos y servicios base

### 1. Comprobación de la conexión PDO

Se utiliza un archivo PHP temporal para comprobar que la clase `Config`, mediante el patrón Singleton, permite establecer la conexión con PostgreSQL.

**Código de la prueba:**

![Código conexión PDO](capturas/fase1/01_Comprobacion_PDO_codigo.png)

**Resultado:**

![Resultado conexión PDO](capturas/fase1/02_Comprobacion_PDO_resultado.png)

### 2. Prueba del método findAll()

Se comprueba que el método `findAll()` de `CategoriasService.php` recupera todas las categorías de la base de datos.

**Código de la prueba:**

![Código findAll](capturas/fase1/03_findAll_codigo.png)

**Resultado:**

![Resultado findAll](capturas/fase1/04_findAll_resultado.png)

### 3. Prueba del método findByName()

Se comprueba la búsqueda de una categoría por su nombre mediante el método `findByName()`.

**Código de la prueba:**

![Código findByName](capturas/fase1/05_findByName_codigo.png)

**Resultado:**

![Resultado findByName](capturas/fase1/06_findByName_resultado.png)

---

## Fase 2. CRUD de productos: primera parte

### 1. Prueba del método findAllWithCategoryName()

Se comprueba el funcionamiento del método en dos situaciones:

- Sin parámetro de búsqueda: recupera todos los productos junto con el nombre de su categoría.
- Con parámetro de búsqueda: recupera los productos que coinciden con el término introducido por marca o modelo.

**Resultado del listado completo:**

![Listado de productos](capturas/fase2/01_findAllWithCategoryName_listado.png)

**Código de la prueba con el término de búsqueda "nike":**

![Código búsqueda](capturas/fase2/02_findAllWithCategoryName_busqueda_codigo.png)

**Resultado de la búsqueda:**

![Resultado búsqueda](capturas/fase2/03_findAllWithCategoryName_busqueda_resultado.png)

### 2. Prueba del método findById()

Se comprueba la búsqueda de un producto mediante su identificador.

**Código de la prueba:**

![Código findById](capturas/fase2/04_findById_codigo.png)

**Resultado con un identificador existente:**

![Producto encontrado](capturas/fase2/05_findById_resultado.png)

**Resultado con un identificador inexistente:**

![Producto no encontrado](capturas/fase2/06_findById_no_encontrado.png)

### 3. Prueba del método save()

Se comprueba la creación de un nuevo producto mediante el método `save()` de `ProductosService.php`.

**Código de la prueba:**

![Código save](capturas/fase2/07_save_codigo.png)

**Resultado:**

![Resultado save](capturas/fase2/08_save_resultado.png)

**Comprobación en la base de datos mediante Adminer:**

![Comprobación de la inserción](capturas/fase2/09_save_comprobacion_Adminer.png)

---

## Fase 3. CRUD de productos: segunda parte

### 1. Prueba del método update()

Se comprueba la modificación de los datos de un producto existente mediante el método `update()`.

**Código de la prueba:**

![Código update](capturas/fase3/01_update_codigo.png)

**Resultado:**

![Resultado update](capturas/fase3/02_update_resultado.png)

**Comprobación del producto actualizado en Ganesha:**

![Producto actualizado](capturas/fase3/03_update_comprobacion.png)

### 2. Prueba del método deleteById()

Se comprueba la eliminación de un producto mediante su identificador.

**Estado anterior a la eliminación:**

![Antes de eliminar](capturas/fase3/04_deleteById_antes.png)

**Código de la prueba:**

![Código deleteById](capturas/fase3/05_deleteById_codigo.png)

**Resultado:**

![Resultado deleteById](capturas/fase3/06_deleteById_resultado.png)

**Comprobación posterior a la eliminación:**

![Después de eliminar](capturas/fase3/07_deleteById_despues.png)

### 3. Validaciones y mensajes de error

Se comprueba la validación de los datos introducidos en el formulario de edición de productos.

Cuando los datos no son válidos, se muestran mensajes de error asociados a los campos correspondientes y no se realiza la actualización.

![Validaciones de edición](capturas/fase3/08_update_validaciones.png)

---

## Fase 4. Seguridad y gestión de sesiones

### 1. Prueba del método authenticate()

Se comprueba el funcionamiento del método `authenticate()` de `UsersService.php`, encargado de autenticar a los usuarios.

**Código de la prueba:**

![Código autenticación](capturas/fase4/01_authenticate_codigo.png)

**Resultado:**

![Resultado autenticación](capturas/fase4/02_authenticate_resultado.png)

### 2. Validación del inicio de sesión

Se comprueba que la aplicación muestra un mensaje de error cuando las credenciales introducidas no son correctas.

![Login incorrecto](capturas/fase4/03_login_incorrecto.png)

### 3. Control de permisos

Se comprueba que las operaciones de administración están restringidas según los permisos del usuario.

Aunque los botones de administración están visibles en el listado, el servidor comprueba los permisos antes de permitir la operación.

**Usuario autenticado sin permisos de administración:**

![USER sin permisos](capturas/fase4/04_USER_acceso_denegado.png)

**Usuario administrador con permisos para crear productos:**

![ADMIN con permisos](capturas/fase4/05_ADMIN_acceso_permitido.png)

---

## Fase 5. Gestión de imágenes

### 1. Actualización de la imagen de un producto

Se comprueba la actualización de la imagen asociada a un producto.

**Resultado de la actualización:**

![Imagen actualizada](capturas/fase5/01_imagen_actualizada.png)

**Comprobación del archivo almacenado en la carpeta uploads:**

![Imagen guardada en uploads](capturas/fase5/02_imagen_guardada_uploads.png)

**Comprobación de la URL de la imagen almacenada en PostgreSQL:**

![URL de la imagen](capturas/fase5/03_imagen_url_postgresql.png)

### 2. Validación y control de permisos

Se comprueba la gestión de errores durante la actualización de imágenes.

![Error de actualización](capturas/fase5/04_imagen_error_validacion.png)

También se comprueba que un usuario invitado no tiene permisos para modificar la imagen de un producto.

![Acceso denegado](capturas/fase5/05_imagen_acceso_denegado.png)

### 3. Eliminación del producto y de su imagen

Se comprueba que, al eliminar un producto con una imagen personalizada, también se elimina el archivo correspondiente de la carpeta `uploads/`.

**Producto temporal con imagen:**

![Producto temporal](capturas/fase5/06_producto_temporal_con_imagen.png)

**Contenido de uploads antes de eliminar el producto:**

![Uploads antes de eliminar](capturas/fase5/07_uploads_antes_eliminar.png)

**Comprobación del producto eliminado:**

![Producto eliminado](capturas/fase5/08_producto_temporal_eliminado.png)

**Contenido de uploads después de eliminar el producto:**

![Uploads después de eliminar](capturas/fase5/09_uploads_despues_eliminar.png)

---

## Resumen de las pruebas

| Fase | Comprobaciones | Capturas |
|---|---|---:|
| 0 | Entorno Docker, Composer y base de datos | 5 |
| 1 | Conexión PDO y servicio de categorías | 6 |
| 2 | Listado, búsqueda y creación de productos | 9 |
| 3 | Actualización, eliminación y validaciones | 8 |
| 4 | Autenticación y control de permisos | 5 |
| 5 | Actualización, almacenamiento y eliminación de imágenes | 9 |
| **Total** | | **42** |

Las pruebas recogidas en este documento son pruebas manuales realizadas durante las distintas fases del desarrollo. Las capturas permiten documentar las comprobaciones efectuadas y sus resultados.

Los archivos PHP temporales utilizados para comprobar los métodos de los servicios se eliminaron una vez finalizadas las pruebas.

---

## Autoría

Davinia Ródenas Laprada

2.º DAW · Desarrollo Web en Entorno Servidor

Repositorio: [Ganesha](https://github.com/OniriaInfinita/Ganesha)

[Volver al README principal](../README.md)