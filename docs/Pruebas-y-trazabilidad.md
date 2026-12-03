# Trazabilidad SRS y protocolo de pruebas

Los siguientes casos son pruebas propuestas para ejecutar en XAMPP/Firebase; la existencia del código no equivale a una prueba de aceptación superada.

| Requisito | Implementación | Prueba propuesta |
| --- | --- | --- |
| RF-01 | Login local y adaptador Firebase; roles PHP | Entrar con ambos roles y negar rutas y POST administrativos al cajero; repetir con Firebase real |
| RF-02 | Ficha y catálogo | Alta, edición, código duplicado, desactivación lógica |
| RF-03 | Categorías y proveedores | Registrar y editar; no hay eliminación física |
| RF-04 | Búsqueda AJAX y catálogo | Buscar nombre parcial y código exacto |
| RF-05 | Escáner HTML5 y lector HID | Leer EAN-13 y UPC-A reales, desconocidos no se agregan |
| RF-06 | QR JS y lectura caja/inventario | Crear código interno, descargar PNG y escanear |
| RF-07 | Entrada de mercancía | Registrar 10 unidades con proveedor y fecha; stock aumenta y kardex conserva entrada |
| RF-08 | Ajuste justificado | Intentar ajuste sin motivo o negativo; ajustar a 3; revisar saldo y responsable |
| RF-09 | Venta atómica | Venta multirenglón con stock insuficiente revierte todo; comprobar dos cajeros simultáneos |
| RF-10 | Historial y detalle | Filtrar ventas por periodo y movimientos por producto, tipo y fecha |
| RF-11 | MySQL y espejo Firestore | Cruzar umbral mínimo y reponer; observar actualización en dos sesiones Firebase |
| RF-12 | Gráficas | Comparar importes diarios y unidades vendidas contra SQL |
| RF-13 | PDF servidor | Exportar periodo y bajo stock, comprobar contenido y CSV |
| RF-14 | Video y voz | Reproducir MP4 y lectura de guía en un navegador compatible |
| RF-15 | Guía bilingüe fija | Alternar español/inglés y comprobar que catálogo no cambia |
| RNF-01 | Autorización servidor, CSRF, PDO | POST sin token, cajero modifica producto, acceso a venta ajena |
| RNF-02 | CHECK, transacciones y bloqueo | Intentar vender más de lo disponible, ajuste negativo, acceso concurrente |
| RNF-03 | Confirmación servidor | Interrumpir red antes de confirmar; revisar historial antes de repetir |
| RNF-04 | CSS adaptable | Probar 360 px Android y escritorio Chrome/Edge |
| RNF-05 | Búsqueda manual | Denegar cámara y desconectar USB; completar venta por nombre |
| RNF-06 | CSV con bloqueo de escritura | Revisar registro de operación, reporte y excepción |

## Casos de uso preliminares

CU-01: iniciar sesión → verificar identidad y rol → dashboard. Alternativa: credenciales o perfil inválidos, acceso denegado.
CU-02: administrar catálogo → alta o edición con código único → persistir. Alternativa: duplicado o datos inválidos, rechazo.
CU-03: actualizar inventario → validar permiso, producto, cantidad y motivo/proveedor → bloquear y actualizar saldo + movimiento → sincronizar alerta. Alternativa: datos inválidos o fallo SQL, reversión.
CU-04: registrar venta → escanear/buscar → agregar → confirmar → bloquear productos y validar saldos → insertar venta, detalles y salidas → commit → actualizar alerta. Alternativa: falta de stock, reversión integral.
CU-05: reportes → seleccionar periodo → visualizar métricas → exportar PDF y registrar bitácora. Alternativa: fecha inválida o fallo de generación, informar error.

## Relaciones principales

- categorias 1:N productos
- proveedores 1:N productos (opcional), proveedores 1:N movimientos_inventario (entrada)
- productos 1:N detalles_venta y 1:N movimientos_inventario
- ventas 1:N detalles_venta y 1:N movimientos_inventario (salidas)
- usuarios referenciados por UID Firebase o identificador demo; las credenciales no se guardan en MySQL

Las seis tablas usan InnoDB. Los nombres y códigos vendidos se conservan en el detalle para que una edición posterior del catálogo no cambie los comprobantes históricos. Los ajustes establecen saldo final, no una diferencia arbitraria. No se permite eliminar físicamente el catálogo desde la aplicación. Las bitácoras CSV no sustituyen registros transaccionales; si falla una escritura de auditoría, la venta confirmada no se revierte, se informa la advertencia. Pendiente: política de respaldo y recuperación, reintentos automáticos de sincronización, pruebas de carga y documentación exhaustiva línea por línea.
