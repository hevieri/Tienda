# Tienda Online — PHP & MySQL

Proyecto final de tienda online con catálogo de productos, panel de administración y autenticación de usuarios.

## Tecnologías

- PHP
- MySQL
- HTML5 / CSS3
- Bootstrap 5.3
- Bootstrap Icons

## Funcionalidades

- Catálogo público con búsqueda por nombre, marca y categoría
- Panel de administración protegido con autenticación
- CRUD completo de marcas, categorías y productos
- Gestión de usuarios y roles
- Subida de imágenes de productos
- Cambio de contraseña

## Instalación

1. Clonar el repositorio en `htdocs` (XAMPP) o `www` (WAMP)
2. Importar `db.sql` desde phpMyAdmin o línea de comandos:
   ```
   mysql -u root -p < db.sql
   ```
3. Configurar conexión en `funciones/conexion.php` (user/password)
4. Acceder desde http://localhost/tiendaphp

## Usuarios por defecto

Para acceder al panel de administración, debe registrarse un usuario con rol Administrador (idRol = 1) directamente en la base de datos.
