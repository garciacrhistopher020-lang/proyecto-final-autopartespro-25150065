# AutoPartes Pro

Sistema web integral para la gestión de una refaccionaria, desarrollado como proyecto académico para la materia de Taller de Bases de Datos.

## Descripción

AutoPartes Pro permite administrar las operaciones principales de una refaccionaria, incluyendo el control de inventario, clientes, proveedores, compras, ventas y reportes.

## Tecnologías utilizadas

- PHP 8
- MySQL 8
- HTML5
- CSS
- JavaScript
- Bootstrap o estilos personalizados
- Laragon
- HeidiSQL
- Visual Studio Code

## Módulos del sistema

- Inicio de sesión.
- Panel principal.
- Gestión de inventario y autopartes.
- Administración de clientes.
- Administración de proveedores.
- Registro de compras.
- Registro y cancelación de ventas.
- Reportes mediante procedimientos almacenados.
- Auditoría de operaciones.

## Base de datos

Nombre: `autopartes_pro`

La base de datos contiene tablas relacionadas con usuarios, roles, categorías, marcas, proveedores, clientes, piezas, compras, ventas, detalles y auditoría.

También incorpora triggers y procedimientos almacenados para automatizar operaciones y generar reportes.

## Instalación

1. Instalar Laragon.
2. Iniciar los servicios de Apache y MySQL.
3. Crear la base de datos `autopartes_pro`.
4. Ejecutar los scripts SQL incluidos en la carpeta `sql`.
5. Configurar la conexión a MySQL en `config/database.php`.
6. Colocar el proyecto en la carpeta `www` de Laragon.
7. Abrir el sistema desde el navegador.

## Autor

Proyecto académico desarrollado en el Instituto Tecnológico de Aguascalientes.

**AutoPartes Pro – Sistema Web para la Gestión de una Refaccionaria.**