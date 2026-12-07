
USE autopartes_pro;

INSERT INTO roles (nombre, descripcion) VALUES
('Administrador', 'Acceso completo al sistema'),
('Vendedor', 'Registro y consulta de ventas'),
('Almacenista', 'Control de inventario y compras');

INSERT INTO usuarios (id_rol, nombre, usuario, password) VALUES
(1, 'Administrador General', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.');

INSERT INTO categorias (nombre, descripcion) VALUES
('Motor', 'Partes y componentes del motor'),
('Frenos', 'Sistemas de frenado'),
('Suspension', 'Componentes de suspension'),
('Electricidad', 'Partes electricas'),
('Filtros', 'Filtros de aceite, aire y gasolina');

INSERT INTO marcas (nombre) VALUES
('Bosch'),
('Denso'),
('Brembo'),
('NGK'),
('Mann Filter');

INSERT INTO proveedores (nombre, telefono, correo, direccion) VALUES
('Refacciones del Centro', '4491234567', 'ventas@refaccionescentro.com', 'Aguascalientes'),
('Distribuidora Automotriz', '4499876543', 'contacto@distribuidora.com', 'Aguascalientes');

INSERT INTO clientes (nombre, telefono, correo, direccion) VALUES
('Juan Perez', '4491112233', 'juan@email.com', 'Aguascalientes'),
('Maria Lopez', '4492223344', 'maria@email.com', 'Aguascalientes');

INSERT INTO piezas
(id_categoria, id_marca, codigo, nombre, descripcion, precio_compra, precio_venta, stock, stock_minimo)
VALUES
(1, 1, 'MOT001', 'Bujia Bosch', 'Bujia para motor de gasolina', 65.00, 95.00, 30, 5),
(2, 3, 'FRE001', 'Balatas Brembo', 'Juego de balatas delanteras', 350.00, 520.00, 15, 4),
(3, 1, 'SUS001', 'Amortiguador Bosch', 'Amortiguador delantero', 850.00, 1200.00, 8, 3),
(4, 2, 'ELE001', 'Alternador Denso', 'Alternador automotriz', 1800.00, 2400.00, 5, 2),
(5, 5, 'FIL001', 'Filtro de aceite Mann', 'Filtro de aceite para motor', 90.00, 140.00, 25, 5);
