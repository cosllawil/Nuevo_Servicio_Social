# Nuevo Servicio Social
Proyecto MVC en PHP basado en arquitectura limpia,
- PHP 8.0+
- Apache 
- SQL Server 

## Rutas
- Inicio: `http://localhost/Nuevo_Servicio_Social/`
- Home (post-login): `http://localhost/Nuevo_Servicio_Social/home`

## Login MVC seguro (AJAX)
El login se carga desde `app/views/auth/login.php (via /login-fragment)`, pero la validación ya es MVC:
`POST /auth/validar` (controlador `AuthController@validar`).
Responde `200` (ok) o `400` (incorrecto) para mantener tus Toast/alerts.

## Roles (Administrador/Usuario)
Tu tabla actual no incluye rol. Ejecuta la migración:
`database/001_add_rol_and_secure_password.sql`
Esto agrega `usr_Rol` con valor por defecto `'Usuario'`.

## Contraseña más segura
El login MVC soporta:
- clave en texto plano (compatibilidad)
- clave en hash (`password_hash`) (recomendado)

Para pasar a hash:
1) Genera hash:
   `php tools/generate_hash.php "TuClaveSuperSegura"`
2) Actualiza en SQL Server:
   `UPDATE Usuario SET usr_Clave='<PEGAR_HASH>' WHERE usr_Login='admin';`
