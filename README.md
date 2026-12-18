# Parcial 2
Sistema de Gestión de Ventas en PHP y MySQL que permite:
- listar las ventas
- registrar una nueva venta con varios productos
- ver el detalle de una venta
- anular una venta realizada
- mantenimiento de clientes y productos. 
En la carpeta [img/](img/) hay capturas de pantalla de ejemplo.

## Configuración
- Tras descargar el fuente, ejecutar `docker compose up -d` o sino `docker-compose up -d` para configurar la libería PDO y luego levantar el servidor apache en el puerto **8080**
## Ejecución
- El proyecto se ejecuta en http://localhost:8080
- MySQL se ejectua en el puerto **3306**
- Adminer (UI para mysql) se ejecuta en http://localhost:8081

En caso de error, revisar la configuración en el archivo `compose.yml`

