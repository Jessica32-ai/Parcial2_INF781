# Respuesta teórica

Spatie cachea los permisos para mejorar el rendimiento del sistema, evitando consultar la base de datos en cada petición.  
Si después de cambiar permisos en producción no se limpia la caché, un usuario podría seguir teniendo permisos antiguos o no recibir permisos nuevos.  
Esto puede causar problemas de seguridad, como permitir acciones que ya fueron revocadas, o problemas de consistencia, porque el sistema no reflejaría los cambios reales.  
Por eso, después de crear, editar o quitar permisos, se debe ejecutar forgetCachedPermissions().