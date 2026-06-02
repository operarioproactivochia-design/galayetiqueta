# Proyecto: Aplicación CRUD con XAMPP + Visual Studio Code (PHP + MySQL)

## Resumen
Proyecto ejemplo que implementa: registro/inicio de sesión de usuarios, gestión de clientes, proveedores, ventas y stock.
Se incluye código PHP (mysqli), HTML, CSS y un archivo `db.sql` para crear la base de datos.

## Requisitos
- XAMPP instalado (Apache + MySQL)
- Visual Studio Code
- Navegador web

## Paso a paso: conectar Visual Studio Code con XAMPP / MySQL
1. Coloca la carpeta del proyecto dentro del directorio `htdocs` de XAMPP.
   - Por ejemplo: `C:\xampp\htdocs\mi_proyecto` (Windows) o `/opt/lampp/htdocs/mi_proyecto` (Linux).
2. Abre Visual Studio Code y selecciona "Open Folder..." apuntando a la carpeta del proyecto dentro de `htdocs`.
3. Inicia XAMPP Control Panel y ejecuta Apache y MySQL.
4. Abre phpMyAdmin (`http://localhost/phpmyadmin`) y crea una base de datos:
   - Nombre sugerido: `tienda_db`
5. Importa el archivo `db.sql` incluido en este zip desde phpMyAdmin -> Import.
6. Configura la conexión en `config.php` si tu usuario/contraseña de MySQL difiere (por defecto usuario: `root`, contraseña: ``).
7. Abre en el navegador `http://localhost/visual_xampp_xampp_project/index.html` (ajusta el path según dónde colocaste la carpeta).

## Archivos clave
- `db.sql` -> crea la base de datos y tablas.
- `config.php` -> configuración de conexión a la base de datos.
- `index.html` -> página de inicio con botones Registro / Iniciar sesión.
- `register.php`, `login.php` -> manejo de registro y autenticación.
- `dashboard.php` -> pantalla principal del usuario (clientes, proveedores, stock, ventas).
- Carpeta `css/` -> estilos modernos.
- Carpeta `modules/` -> módulos para clientes, proveedores, ventas y stock (registro/búsqueda/editar/eliminar).
- `README.md` -> (este archivo).

## Nota
- Todo el código está comentado para que puedas comprender paso a paso.
- Las contraseñas se guardan con `password_hash()` y se verifican con `password_verify()`.
- Si quieres que lo adapte a PDO o añada validaciones extra (js), dímelo.

¡Listo! Descomprime y sigue los pasos del README para probar en XAMPP.
