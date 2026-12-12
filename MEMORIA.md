# Memoria del proyecto MyBook

**Alumnos:** Christian De La Cruz Pérez y David González Moreno  
**Ciclo:** DAW — Aplicación web en PHP (MVC) y MySQL

## 1. Reparto del trabajo
Dividimos el proyecto por bloques en dos sprints en Jira:
- **Christian:** creación del repositorio y carpetas (`SCRUM-4`), diseño de la base de datos en `database.sql` (`SCRUM-5`), conexión PDO en `config.php` (`SCRUM-6`), `LibroModel` y toda la parte de libros y estadísticas (`SCRUM-11` a `SCRUM-15`, `SCRUM-19`), pruebas con dos cuentas (`SCRUM-20`) y esta documentación (`SCRUM-23`).
- **David:** controlador frontal `public/index.php` (`SCRUM-7`), `UsuarioModel`, `UsuarioController` y sesiones (`SCRUM-8`, `SCRUM-9`, `SCRUM-10`), estilos con Pico.css en las vistas (`SCRUM-16`), revisión de validaciones y redirecciones (`SCRUM-17`), pruebas finales, despliegue y demo (`SCRUM-18`, `SCRUM-21`, `SCRUM-22`, `SCRUM-24`).

## 2. Arquitectura MVC
La aplicación sigue el patrón Modelo-Vista-Controlador pasando siempre por `public/index.php`:
- **Entrada (`public/index.php`):** arranca la sesión, conecta por PDO con `config.php`, lee `?accion=` (`login` por defecto), comprueba el acceso y carga la vista correspondiente.
- **Modelos (`modelo/`):** `UsuarioModel` y `LibroModel` hacen las consultas a MySQL con sentencias preparadas (`prepare` y `bindParam`), sin mezclar HTML.
- **Controladores (`controlador/`):** `UsuarioController` lleva registro, login, logout y acceso; `BibliotecaController` lleva añadir, cambiar estado, eliminar libros y calcular las estadísticas (evitando dividir entre 0 si no hay libros).
- **Vistas (`vista/`):** `registroview.php`, `loginview.php` y `bibliotecaview.php`, hechas con Pico.css v2 y escapando textos en biblioteca con `htmlspecialchars()`.

## 3. Sesiones y control de acceso
- Al registrarse guardamos la contraseña cifrada con `password_hash()` y en el login la validamos con `password_verify()`.
- Si el login es correcto guardamos `$_SESSION['usuario_id']` y `$_SESSION['usuario_nombre']`. Al salir vaciamos `$_SESSION` y hacemos `session_destroy()`.
- `comprobarAcceso()` bloquea el paso a `biblioteca`, `añadir`, `cambiar` y `eliminar` si no hay sesión, devolviendo al login.
- Después de cada `POST` redirigimos con `header('Location: ...')` y `exit` para que al recargar la página no se repita la acción.

## 4. Relación entre usuarios y libros
En `database.sql` (`mybook_clase`) hay una relación **1:N**: un usuario puede tener varios libros y cada libro pertenece a un usuario mediante la clave foránea `usuario_id` (`fk_libros_usuario` hacia `usuarios.id`).
En `LibroModel`, todas las consultas (`SELECT`, `UPDATE` y `DELETE`) filtran por `usuario_id = :usuario_id`, así ningún usuario puede ver, modificar ni borrar libros de otro aunque toque el `id` del formulario.

## 5. Dificultades encontradas
- **Carpetas y Git:** al principio tuvimos que reordenar la estructura MVC y acostumbrarnos a trabajar con ramas y *Pull Requests* para no pisarnos archivos entre los dos.
- **Separación de controladores:** la idea inicial era usar un único controlador, pero vimos más claro separar usuarios (`UsuarioController`) y libros (`BibliotecaController`).
- **Conexión y formularios:** tuvimos que ajustar el `host` de `config.php` (`db` o `mysql` según el Docker) y evitar reenvíos al recargar usando redirecciones. También limitamos el título a 150 caracteres en la vista (`maxlength="150"`), PHP y MySQL.

## 6. Pruebas y capturas
- **Autenticación y acceso (`PA-01` a `PA-06`):** comprobadas en `SCRUM-10` (registro válido, correo repetido, campos/contraseñas, clave errónea, recarga con sesión y bloqueo sin sesión).
- **Biblioteca y estadísticas (`PA-07` a `PA-10`):** alta, cambio de estado y borrado probados en `SCRUM-12`, `SCRUM-14` y `SCRUM-15` (el repaso completo CRUD y biblioteca vacía está en `SCRUM-18`).
- **Seguridad entre cuentas (`PA-11` a `PA-14`):** comprobado en `SCRUM-20` con dos usuarios distintos que cada uno solo ve y modifica sus libros.
- **Pasada final (`PA-01` a `PA-14`):** pendiente de la revisión final completa de David (`SCRUM-21`).

![Registro](capturas/01-registro.png)
![Login](capturas/02-login.png)
![Biblioteca con libros y estadísticas](capturas/03-biblioteca.png)
