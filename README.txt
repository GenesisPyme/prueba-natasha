# NatashaModels (estructura lista para backend PHP + MySQL)

## Estructura
- view/ : páginas HTML
- api/  : endpoints PHP (JSON)
- uploads/staff : fotos subidas desde el admin

## Ejecutar en local (XAMPP)
1) Copiar esta carpeta a: C:\xampp\htdocs\NatashaModels
2) Iniciar Apache y MySQL
3) Crear DB en phpMyAdmin e importar `database.sql`
4) Editar `api/config.php` con credenciales
5) Abrir:
   - http://localhost/NatashaModels/view/admin.html
   - http://localhost/NatashaModels/view/micurso.html

## Nota
El admin está protegido por una llave simple en `api/auth.php` (CAMBIAR_ESTA_LLAVE_LARGA).
Luego se puede migrar a login real con sesiones.
