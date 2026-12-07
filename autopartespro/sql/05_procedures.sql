
USE autopartes_pro;

DROP PROCEDURE IF EXISTS sp_reporte_ventas_periodo;

DELIMITER //

CREATE PROCEDURE sp_reporte_ventas_periodo(
    IN p_fecha_inicio DATE,
    IN p_fecha_fin DATE
)
BEGIN
    IF p_fecha_inicio IS NULL OR p_fecha_fin IS NULL
       OR p_fecha_inicio > p_fecha_fin THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'El rango de fechas no es valido';
    END IF;

    SELECT
        v.id_venta,
        v.fecha,
        COALESCE(c.nombre, 'Venta de mostrador') AS cliente,
        u.nombre AS vendedor,
        v.metodo_pago,
        v.total
    FROM ventas v
    LEFT JOIN clientes c
        ON v.id_cliente = c.id_cliente
    INNER JOIN usuarios u
        ON v.id_usuario = u.id_usuario
    WHERE DATE(v.fecha) BETWEEN p_fecha_inicio AND p_fecha_fin
      AND v.estado = 'completada'
    ORDER BY v.fecha DESC;
END //

DELIMITER ;

DROP PROCEDURE IF EXISTS sp_reporte_top_autopartes;

DELIMITER //

CREATE PROCEDURE sp_reporte_top_autopartes(
    IN p_limite INT
)
BEGIN
    IF p_limite <= 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'El limite debe ser mayor que cero';
    END IF;

    SELECT
        p.codigo,
        p.nombre AS autoparte,
        SUM(dv.cantidad) AS unidades_vendidas,
        SUM(dv.subtotal) AS total_vendido
    FROM detalle_ventas dv
    INNER JOIN ventas v
        ON dv.id_venta = v.id_venta
    INNER JOIN piezas p
        ON dv.id_pieza = p.id_pieza
    WHERE v.estado = 'completada'
    GROUP BY p.id_pieza, p.codigo, p.nombre
    ORDER BY unidades_vendidas DESC
    LIMIT p_limite;
END //

DELIMITER ;

DROP PROCEDURE IF EXISTS sp_reporte_stock_bajo;

DELIMITER //

CREATE PROCEDURE sp_reporte_stock_bajo()
BEGIN
    SELECT
        p.codigo,
        p.nombre AS autoparte,
        c.nombre AS categoria,
        p.stock AS existencias,
        p.stock_minimo,
        (p.stock_minimo - p.stock) AS unidades_faltantes
    FROM piezas p
    INNER JOIN categorias c
        ON p.id_categoria = c.id_categoria
    WHERE p.activo = 1
      AND p.stock <= p.stock_minimo
    ORDER BY p.stock ASC;
END //

DELIMITER ;

DROP PROCEDURE IF EXISTS sp_reporte_ventas_categoria;

DELIMITER //

CREATE PROCEDURE sp_reporte_ventas_categoria()
BEGIN
    SELECT
        c.nombre AS categoria,
        SUM(dv.cantidad) AS unidades_vendidas,
        SUM(dv.subtotal) AS ingresos_totales
    FROM detalle_ventas dv
    INNER JOIN ventas v
        ON dv.id_venta = v.id_venta
    INNER JOIN piezas p
        ON dv.id_pieza = p.id_pieza
    INNER JOIN categorias c
        ON p.id_categoria = c.id_categoria
    WHERE v.estado = 'completada'
    GROUP BY c.id_categoria, c.nombre
    ORDER BY ingresos_totales DESC;
END //

DELIMITER ;

DROP PROCEDURE IF EXISTS sp_reporte_clientes_top;

DELIMITER //

CREATE PROCEDURE sp_reporte_clientes_top(
    IN p_limite INT
)
BEGIN
    IF p_limite <= 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'El limite debe ser mayor que cero';
    END IF;

    SELECT
        c.id_cliente,
        c.nombre AS cliente,
        COUNT(DISTINCT v.id_venta) AS numero_compras,
        SUM(v.total) AS total_gastado
    FROM ventas v
    INNER JOIN clientes c
        ON v.id_cliente = c.id_cliente
    WHERE v.estado = 'completada'
    GROUP BY c.id_cliente, c.nombre
    ORDER BY total_gastado DESC
    LIMIT p_limite;
END //

DELIMITER ;

DROP PROCEDURE IF EXISTS sp_reporte_ventas_usuario;

DELIMITER //

CREATE PROCEDURE sp_reporte_ventas_usuario()
BEGIN
    SELECT
        u.id_usuario,
        u.nombre AS vendedor,
        COUNT(v.id_venta) AS ventas_realizadas,
        COALESCE(SUM(v.total), 0) AS total_vendido
    FROM usuarios u
    LEFT JOIN ventas v
        ON u.id_usuario = v.id_usuario
        AND v.estado = 'completada'
    GROUP BY u.id_usuario, u.nombre
    ORDER BY total_vendido DESC;
END //

DELIMITER ;

DROP PROCEDURE IF EXISTS sp_reporte_autopartes_sin_ventas;

DELIMITER //

CREATE PROCEDURE sp_reporte_autopartes_sin_ventas()
BEGIN
    SELECT
        p.codigo,
        p.nombre AS autoparte,
        c.nombre AS categoria,
        p.stock,
        p.precio_venta
    FROM piezas p
    INNER JOIN categorias c
        ON p.id_categoria = c.id_categoria
    WHERE p.activo = 1
      AND NOT EXISTS (
          SELECT 1
          FROM detalle_ventas dv
          INNER JOIN ventas v
              ON dv.id_venta = v.id_venta
          WHERE dv.id_pieza = p.id_pieza
            AND v.estado = 'completada'
      )
    ORDER BY p.nombre;
END //

DELIMITER ;

DROP PROCEDURE IF EXISTS sp_reporte_clientes_sin_compras;

DELIMITER //

CREATE PROCEDURE sp_reporte_clientes_sin_compras()
BEGIN
    SELECT
        c.id_cliente,
        c.nombre AS cliente,
        c.telefono,
        c.correo,
        c.fecha_registro
    FROM clientes c
    WHERE c.activo = 1
      AND NOT EXISTS (
          SELECT 1
          FROM ventas v
          WHERE v.id_cliente = c.id_cliente
            AND v.estado = 'completada'
      )
    ORDER BY c.nombre;
END //

DELIMITER ;

DROP PROCEDURE IF EXISTS sp_reporte_ventas_mensuales;

DELIMITER //

CREATE PROCEDURE sp_reporte_ventas_mensuales(
    IN p_anio INT
)
BEGIN
    IF p_anio < 2000 OR p_anio > 2100 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'El anio no es valido';
    END IF;

    SELECT
        MONTH(v.fecha) AS numero_mes,
        MONTHNAME(v.fecha) AS mes,
        COUNT(DISTINCT v.id_venta) AS ventas_realizadas,
        SUM(dv.cantidad) AS unidades_vendidas,
        SUM(v.total) AS ingresos_totales
    FROM ventas v
    INNER JOIN detalle_ventas dv
        ON v.id_venta = dv.id_venta
    WHERE YEAR(v.fecha) = p_anio
      AND v.estado = 'completada'
    GROUP BY MONTH(v.fecha), MONTHNAME(v.fecha)
    ORDER BY numero_mes;
END //

DELIMITER ;

DROP PROCEDURE IF EXISTS sp_reporte_resumen_general;

DELIMITER //

CREATE PROCEDURE sp_reporte_resumen_general()
BEGIN
    SELECT
        (SELECT COUNT(*)
         FROM piezas
         WHERE activo = 1) AS total_autopartes,

        (SELECT COUNT(*)
         FROM clientes
         WHERE activo = 1) AS total_clientes,

        (SELECT COUNT(*)
         FROM proveedores
         WHERE activo = 1) AS total_proveedores,

        (SELECT COUNT(*)
         FROM ventas
         WHERE estado = 'completada') AS ventas_completadas,

        (SELECT COALESCE(SUM(total), 0)
         FROM ventas
         WHERE estado = 'completada') AS ingresos_ventas,

        (SELECT COUNT(*)
         FROM compras
         WHERE estado = 'recibida') AS compras_recibidas,

        (SELECT COALESCE(SUM(total), 0)
         FROM compras
         WHERE estado = 'recibida') AS total_compras,

        (SELECT COUNT(*)
         FROM piezas
         WHERE activo = 1
           AND stock <= stock_minimo) AS autopartes_stock_bajo;
END //

DELIMITER ;
