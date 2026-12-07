
USE autopartes_pro;

DELIMITER $$

CREATE TRIGGER tr_ventas_validar_stock
BEFORE INSERT ON detalle_ventas
FOR EACH ROW
BEGIN
    DECLARE v_stock INT;

    IF NEW.cantidad <= 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La cantidad debe ser mayor a cero.';
    END IF;

    SELECT stock INTO v_stock
    FROM piezas
    WHERE id_pieza = NEW.id_pieza
    FOR UPDATE;

    IF v_stock IS NULL OR v_stock < NEW.cantidad THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'No hay suficientes existencias.';
    END IF;
END$$

CREATE TRIGGER tr_ventas_descontar_stock
AFTER INSERT ON detalle_ventas
FOR EACH ROW
BEGIN
    UPDATE piezas
    SET stock = stock - NEW.cantidad
    WHERE id_pieza = NEW.id_pieza;

    INSERT INTO auditoria (id_usuario, accion, descripcion, fecha)
    SELECT v.id_usuario, 'VENTA',
           CONCAT('Venta #', NEW.id_venta,
                  '. Autoparte ID: ', NEW.id_pieza,
                  '. Cantidad: ', NEW.cantidad),
           NOW()
    FROM ventas v
    WHERE v.id_venta = NEW.id_venta;
END$$

CREATE TRIGGER tr_compras_aumentar_stock
AFTER INSERT ON detalle_compras
FOR EACH ROW
BEGIN
    UPDATE piezas
    SET stock = stock + NEW.cantidad,
        precio_compra = NEW.precio_unitario
    WHERE id_pieza = NEW.id_pieza;

    INSERT INTO auditoria (id_usuario, accion, descripcion, fecha)
    SELECT c.id_usuario, 'COMPRA',
           CONCAT('Compra #', NEW.id_compra,
                  '. Autoparte ID: ', NEW.id_pieza,
                  '. Cantidad: ', NEW.cantidad),
           NOW()
    FROM compras c
    WHERE c.id_compra = NEW.id_compra;
END$$

CREATE TRIGGER tr_ventas_devolver_stock
AFTER UPDATE ON ventas
FOR EACH ROW
BEGIN
    IF OLD.estado <> 'cancelada' AND NEW.estado = 'cancelada' THEN

        UPDATE piezas p
        INNER JOIN detalle_ventas dv
            ON p.id_pieza = dv.id_pieza
        SET p.stock = p.stock + dv.cantidad
        WHERE dv.id_venta = NEW.id_venta;

        INSERT INTO auditoria (id_usuario, accion, descripcion, fecha)
        VALUES (
            NEW.id_usuario,
            'CANCELACION',
            CONCAT('Se canceló la venta #', NEW.id_venta,
                   ' y se devolvieron las existencias.'),
            NOW()
        );

    END IF;
END$$

DELIMITER ;
