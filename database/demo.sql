USE papeleria;
INSERT IGNORE INTO categorias(nombre,descripcion) VALUES ('Escritura','Lápices, plumas y marcadores'),('Cuadernos','Libretas y hojas'),('Arte','Material creativo'),('Oficina','Accesorios de escritorio');
INSERT IGNORE INTO proveedores(nombre,telefono,correo) VALUES ('Distribuidora Escolar','7470000000','demo@example.test');
-- Existencias iniciales en cero: registrar entradas desde Inventario para conservar kardex.
INSERT IGNORE INTO productos(codigo,nombre,categoria_id,proveedor_id,precio,stock_minimo) SELECT 'INT-LAPIZ','Lápiz HB',c.id,p.id,8.50,5 FROM categorias c,proveedores p WHERE c.nombre='Escritura' AND p.nombre='Distribuidora Escolar';
INSERT IGNORE INTO productos(codigo,nombre,categoria_id,proveedor_id,precio,stock_minimo) SELECT 'INT-LIBRETA','Libreta profesional',c.id,p.id,42.00,5 FROM categorias c,proveedores p WHERE c.nombre='Cuadernos' AND p.nombre='Distribuidora Escolar';
INSERT IGNORE INTO productos(codigo,nombre,categoria_id,proveedor_id,precio,stock_minimo) SELECT 'INT-MARCADOR','Marcador negro',c.id,p.id,19.90,3 FROM categorias c,proveedores p WHERE c.nombre='Escritura' AND p.nombre='Distribuidora Escolar';
