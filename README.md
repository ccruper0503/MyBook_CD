# MyBook

Aplicación web hecha en PHP (MVC) y MySQL para guardar una biblioteca personal de libros y ver estadísticas de lectura.

## Requisitos
- PHP 8.4 con `pdo_mysql`, Apache y MySQL (o el entorno Docker con `compose.yaml`).

## Base de datos (SQL)
1. Abrir phpMyAdmin (`http://localhost:8081`) o MySQL con el usuario `root`.
2. Importar el archivo `database.sql` (crea la base de datos `mybook_clase` y las tablas `usuarios` y `libros`).

## Conexión
Revisar `config.php` con los datos de conexión (`DNS`, `USUARIO` y `CONTRASEÑA`).
Por defecto viene `host=db` (`root` / `root`); si usas el `compose.yaml` de clase en local, cámbialo a `host=mysql`.

## URL de inicio
- En local con Docker: `http://localhost:8080/MyBook_CD/public/index.php` (carga el login por defecto).

## Documentación
- Memoria: [`MEMORIA.md`](MEMORIA.md)
- Capturas: [`capturas/`](capturas/) (`01-registro.png`, `02-login.png`, `03-biblioteca.png`)
