/*
  MIGRACIÓN 001
  1) Agregar rol a la tabla Usuario
  2) Dejar listo para usar password_hash en usr_Clave

  Ejecuta en SQL Server (SSMS):
*/

-- 1) Agregar columna de rol
IF COL_LENGTH('Usuario','usr_Rol') IS NULL
BEGIN
  ALTER TABLE Usuario ADD usr_Rol NVARCHAR(20) NOT NULL CONSTRAINT DF_Usuario_usr_Rol DEFAULT('Usuario');
END

-- 2) (Opcional) Marcar un usuario como Administrador
-- UPDATE Usuario SET usr_Rol='Administrador' WHERE usr_Login='admin';

/*
  Para cambiar la contraseña a una más segura usando hash (password_hash):

  1) Genera un hash desde PHP:
     php tools/generate_hash.php "TuClaveSuperSegura"

  2) Luego actualiza:
     UPDATE Usuario SET usr_Clave = '<PEGAR_HASH_AQUI>' WHERE usr_Login = 'admin';

  Nota: el login MVC soporta ambos (texto plano legacy y hash).
*/
