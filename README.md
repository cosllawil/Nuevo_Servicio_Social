# Nuevo Servicio Social

Sistema institucional desarrollado bajo arquitectura MVC en PHP, enfocado en seguridad y buenas prácticas.

- PHP 8.0+
- Apache 
- SQL Server 
- AJAX 
- Bootstrap

---

## Rutas

- Inicio: http://localhost/Nuevo_Servicio_Social/
- Home (post-login): http://localhost/Nuevo_Servicio_Social/home

---

## Login MVC seguro (AJAX)

El formulario de login se carga desde:

app/views/auth/login.php (via /login-fragment)

La validación se realiza mediante:

POST /auth/validar  
Controlador: AuthController@validar  

Respuestas:

- 200 → Autenticación correcta  
- 400 → Credenciales incorrectas  

---

## Seguridad de autenticación

El sistema implementa:

- password_hash()
- password_verify()
- Migración automática de contraseñas anteriores al primer inicio de sesión
- session_regenerate_id(true)
- Validación AJAX con códigos HTTP estándar

---

## Roles (Administrador / Usuario)

Ejecuta la migración:

database/001_add_rol_and_secure_password.sql

Esto agrega:

- Campo usr_Rol
- Valor por defecto 'Usuario'

---

## Características principales

- Arquitectura MVC limpia
- Autenticación segura
- Control de roles
- Sistema preparado para entorno institucional
# Nuevo_Servicio_Social
# Nuevo_Servicio_Social
# Nuevo_Servicio_Social
# Nuevo_Servicio_Social
# Nuevo_Servicio_Social
# Nuevo_Servicio_Social
# Nuevo_Servicio_Social
