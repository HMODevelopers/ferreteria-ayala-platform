# Manual completo de la plataforma Ferretería Ayala

Versión documental: 1.0

Fecha de revisión: 24 de noviembre de 2026

Alcance: sitio público, administración comercial, inventario, logística, CMS, seguridad y operación técnica implementados en este repositorio.

## Contenido

- [Propósito y límites](#1-propósito-del-manual)
- [Conceptos básicos](#3-conceptos-básicos)
- [Acceso, navegación y perfiles](#4-acceso-al-panel-administrativo)
- [Sitio público](#6-sitio-público)
- [Usuarios, roles y sucursales](#8-usuarios-roles-y-seguridad)
- [Catálogo, precios e inventario](#10-catálogo)
- [Compras, clientes y cotizaciones](#13-compras-y-recepciones)
- [Transferencias, entregas y devoluciones](#16-transferencias-entre-sucursales)
- [CMS y publicación](#19-cms-y-sitio-web)
- [Reportes y auditoría](#20-reportes-y-exportaciones)
- [Procedimientos y solución de problemas](#22-procedimientos-diarios-sugeridos)
- [Administración técnica](#24-administración-técnica)
- [Seguridad y glosario](#25-seguridad-y-privacidad)

## 1. Propósito del manual

Este manual explica cómo utilizar y administrar la plataforma Ferretería Ayala de acuerdo con las funciones que existen en el código actual. Está dirigido a propietarios, administradores, responsables de sucursal, vendedores, personal de almacén, compras, reparto, editores de contenido y personal técnico.

La plataforma combina:

- un sitio público con catálogo, contenido institucional, sucursales, reseñas y solicitud de cotización;
- un panel administrativo protegido por usuario, rol, permiso y sucursal;
- administración de catálogo, precios, inventario, compras, clientes y cotizaciones;
- transferencias, entregas y devoluciones con trazabilidad;
- CMS, biblioteca de medios, documentos legales y controles de publicación;
- reportes, exportaciones e importación controlada de productos;
- auditoría, notificaciones internas y trabajos privados programables.

Las opciones visibles dependen de los permisos asignados al usuario, del alcance por sucursal, de los módulos habilitados y de las migraciones instaladas. Si una opción descrita no aparece, no debe asumirse que existe un error: primero hay que revisar esos cuatro elementos.

## 2. Límites importantes

La plataforma no es un punto de venta, sistema contable ni tienda en línea. Actualmente:

- no procesa pagos, cobros, ventas financieras ni CFDI;
- no envía automáticamente correos, SMS o mensajes de WhatsApp;
- registrar que una cotización fue enviada sólo deja constancia del canal y destinatario;
- no inventa precios, stock, promociones, domicilios, teléfonos o testimonios;
- la publicación del sitio requiere contenido, privacidad y sucursales reales aprobadas;
- los lotes, caducidades y números de serie no tienen todavía un flujo operativo completo;
- no hay GPS continuo, mantenimiento de flotilla ni cuentas para repartidores;
- las notificaciones internas cubren actualmente incidencias de entrega, no todos los eventos de negocio;
- los respaldos y la restauración real del hosting requieren una política y evidencia externa;
- el logo tipográfico actual es provisional.

## 3. Conceptos básicos

### 3.1 Alcance global y por sucursal

Un permiso global permite trabajar con el recurso en toda la instalación cuando la regla del módulo lo admite. Un permiso por sucursal limita la consulta o acción a las sucursales asignadas. Tener acceso al menú no concede automáticamente permiso para crear, editar, aprobar o exportar.

### 3.2 Estados y activación

Muchos registros nuevos se crean inactivos de forma intencional. Crear y publicar son acciones distintas. Antes de usar un producto, categoría, precio, usuario o contenido, compruebe su estado y las dependencias que necesita.

### 3.3 Operaciones físicas y documentales

Guardar o confirmar un documento no siempre mueve inventario:

- una factura de compra no aumenta existencias hasta registrar la recepción física;
- una transferencia aprobada aparta en origen, pero la entrada en destino ocurre al recibir;
- una cotización aceptada puede apartar mercancía, pero una entrega descuenta físicamente al registrar la salida;
- una devolución registrada o autorizada no mueve inventario hasta confirmar su recepción o despacho físico.

### 3.4 Idempotencia y concurrencia

Los formularios operativos usan claves de operación y versiones para evitar duplicados y sobrescrituras. No abra la misma acción en varias pestañas ni reutilice formularios antiguos. Si el sistema informa que el registro cambió, recargue la pantalla y revise el estado antes de intentar de nuevo.

## 4. Acceso al panel administrativo

### 4.1 Iniciar sesión

1. Abra `/admin/login`.
2. Capture el correo de su cuenta y la contraseña.
3. Seleccione **Iniciar sesión**.
4. El sistema lo dirigirá al resumen o al primer módulo autorizado.

Los intentos de acceso están limitados. Las sesiones expiran por inactividad y por tiempo absoluto; también pueden ser revocadas al cambiar una contraseña, desactivar una cuenta o por una acción administrativa.

### 4.2 Cerrar sesión

Use la opción de cierre de sesión del panel. No basta con cerrar la pestaña, especialmente en equipos compartidos.

### 4.3 Navegación

El menú se agrupa en:

| Grupo | Opciones principales |
| --- | --- |
| Comercial | Clientes, Cotizaciones, Condiciones por sucursal, Reportes |
| Inventario y logística | Inventario, Compras y recepciones, Transferencias, Entregas, Devoluciones |
| Catálogo y precios | Catálogo, Precios, Impuestos y reglas |
| Sitio web | Contenido y medios, Reseñas, Carrusel de marcas, Documentos legales, Publicación |
| Administración | Usuarios, Roles y permisos, Sucursales, Auditoría |

En móvil, el menú se abre como panel lateral y puede cerrarse con su botón, tocando el fondo o con `Escape`. El foco por teclado permanece dentro del panel hasta cerrarlo.

### 4.4 Notificaciones

La campana muestra el contador y los avisos recientes. Actualmente se generan avisos internos por incidencias de entrega para usuarios que conservan los permisos requeridos en la sucursal correspondiente.

- Abrir un aviso lleva al recurso autorizado.
- Marcarlo como leído no resuelve ni modifica la entrega.
- El contador se actualiza periódicamente cuando la pestaña está visible.
- Si se revoca el permiso, el aviso deja de ser consultable aunque se haya entregado antes.

## 5. Perfiles de trabajo recomendados

Los roles exactos se configuran en la instalación. Como guía:

| Perfil | Responsabilidades habituales |
| --- | --- |
| Administrador global | Usuarios, roles, configuración, catálogo maestro, publicación, auditoría y soporte |
| Responsable de sucursal | Operación y supervisión de una o más sucursales |
| Vendedor o cotizador | Clientes, solicitudes, cotizaciones, seguimiento y PDF |
| Compras | Proveedores, facturas y recepciones |
| Almacén | Inventario, conteos, transferencias, recepciones y devoluciones |
| Reparto o logística | Preparación, asignación, salida, incidencias y confirmación de entregas |
| Editor de contenido | CMS, medios, reseñas, legales y publicación según autorización |
| Consulta o auditoría | Lectura, historial, reportes y bitácora sin permisos de modificación |

Debe aplicarse el principio de menor privilegio: cada persona recibe únicamente los permisos y sucursales necesarios.

## 6. Sitio público

### 6.1 Página principal y catálogo

La página `/` puede mostrar banners, promociones, eventos, contenido institucional, categorías, productos, marcas, reseñas y sucursales publicados. El catálogo permite buscar por nombre, SKU o categoría y preparar una selección de materiales.

Cuando el sitio opera sólo como demostración, la selección vive en el navegador y puede descargarse como texto; no constituye una solicitud comercial. Cuando el CMS y la recepción pública están habilitados correctamente, los productos publicados pueden llevar al formulario real de solicitud.

### 6.2 Solicitud pública de cotización

Ruta: `/solicitar-cotizacion`.

La recepción sólo queda disponible si se cumplen las condiciones configuradas, entre ellas:

- sitio y recepción global habilitados;
- aviso de privacidad publicado;
- módulo correspondiente disponible;
- al menos una sucursal activa autorizada para recibir solicitudes web;
- catálogo publicable válido.

El visitante captura sus datos, sucursal, materiales y consentimiento. La solicitud se registra como entrada comercial; no crea una venta, un cobro ni una promesa de disponibilidad.

### 6.3 Reseñas públicas

El formulario de reseña recibe información estructurada y queda sujeto a moderación. Una reseña no se publica automáticamente. El equipo autorizado debe revisarla desde **Sitio web → Reseñas de clientes**.

### 6.4 Páginas, legales y mapa

Las páginas CMS se consultan mediante `/pagina`; los documentos legales mediante `/legal`; y las imágenes públicas aprobadas mediante `/media`. El mapa de sucursales usa OpenStreetMap y, durante la búsqueda administrativa, Photon. Abrir o buscar un mapa consulta servicios externos.

## 7. Resumen administrativo

El resumen presenta información dentro del alcance autorizado. Su contenido depende de los módulos y permisos instalados. Úselo como punto de entrada, no como reemplazo de los reportes ni de la bitácora.

Si el resumen no muestra información esperada:

1. verifique la sucursal seleccionada o asignada;
2. confirme que el usuario tenga permiso de lectura del módulo;
3. revise que el módulo y la sucursal estén activos;
4. consulte el listado específico con sus filtros.

## 8. Usuarios, roles y seguridad

### 8.1 Crear un usuario

Ruta: **Administración → Usuarios → Crear usuario**.

1. Capture nombre, correo y contraseña inicial conforme a la política vigente.
2. Guarde la cuenta.
3. Asigne acceso a sucursales.
4. Asigne uno o más roles globales o por sucursal sin superar sus propios permisos.
5. Verifique el estado activo.

No comparta cuentas entre personas. La auditoría identifica al usuario que ejecutó cada operación.

### 8.2 Editar, desactivar o cambiar contraseña

Desde el listado de usuarios puede abrir la edición, cambiar el estado, renovar la contraseña y modificar asignaciones si posee los permisos correspondientes. El cambio de contraseña revoca sesiones existentes.

No se implementó recuperación automática por correo. Si una persona pierde acceso, un administrador autorizado debe establecer una nueva contraseña por el procedimiento interno.

### 8.3 Crear un rol

Ruta: **Administración → Roles y permisos**.

1. Cree un rol con nombre y código claros.
2. Seleccione permisos por área.
3. Revise el indicador de alcance: global, sucursal o ambos.
4. Guarde y asigne el rol a usuarios.

Separaciones recomendadas:

- lectura frente a modificación;
- creación frente a autorización;
- consulta frente a exportación;
- operación de sucursal frente a administración global;
- contenido web frente a información comercial.

### 8.4 Administrador inicial

La primera cuenta global se crea una sola vez desde terminal:

```bash
php bin/create-initial-admin.php
```

El comando pide correo, nombre, contraseña oculta y la confirmación exacta `CREAR ADMINISTRADOR`. Se niega a crear otra cuenta si ya existe un administrador global.

## 9. Sucursales, horarios, servicios y módulos

### 9.1 Crear o editar una sucursal

Ruta: **Administración → Sucursales**.

Registre únicamente datos oficiales: código, nombre, dirección y demás campos disponibles. La ubicación puede elegirse con búsqueda y mapa o capturando latitud y longitud manualmente. Abrir el mapa no guarda coordenadas; debe seleccionar y aplicar la ubicación.

### 9.2 Horarios regulares

En la edición de la sucursal puede agregar intervalos por día. El sistema admite:

- uno o más intervalos en el mismo día;
- horarios que cruzan medianoche;
- evaluación en la zona `America/Hermosillo`.

Evite intervalos superpuestos. Revise el resultado visible antes de publicar.

### 9.3 Horarios especiales

Use una excepción para cerrar una fecha o definir horarios especiales. La excepción de fecha tiene prioridad sobre el horario regular. Puede incluir una nota operativa.

### 9.4 Servicios y recepción web

Los servicios comerciales se habilitan y ordenan por sucursal. La recepción de cotizaciones web también se configura por sucursal y no se vuelve efectiva sólo por activar el interruptor global.

### 9.5 Disponibilidad modular

Un módulo puede estar habilitado globalmente y por sucursal. Las operaciones nuevas de cotizaciones, transferencias y entregas verifican disponibilidad; las lecturas históricas siguen accesibles si el usuario conserva permiso. Deshabilitar un módulo no borra sus datos.

## 10. Catálogo

El catálogo se divide en **Productos, Categorías, Marcas, Unidades y Atributos**. No confunda catálogo con precios o inventario: son módulos separados.

### 10.1 Orden recomendado de configuración

1. Crear y activar unidades.
2. Crear y activar marcas, cuando correspondan.
3. Crear atributos y opciones.
4. Crear categorías y asociar atributos.
5. Crear productos y su primera variante.
6. Agregar variantes, códigos y conversiones.
7. Activar los registros revisados.
8. Configurar precios e inventario por sucursal.

### 10.2 Categorías

Las categorías forman un árbol comercial. Puede crear una categoría padre o subcategoría, asociar atributos e imagen y cambiar su estado. Una categoría nueva permanece inactiva hasta activación explícita.

No active una categoría hasta comprobar nombre, jerarquía, atributos e imagen autorizada.

### 10.3 Marcas

Registre fabricantes o marcas comerciales verificadas. El logotipo se asocia desde la biblioteca de medios y requiere permisos tanto de catálogo como de medios. No cargue logotipos externos sin autorización de uso.

### 10.4 Unidades y conversiones

Las unidades definen la medida base de las variantes. Las conversiones deben ser exactas y coherentes con la precisión configurada, pues compras, inventario, cotizaciones y devoluciones las reutilizan.

### 10.5 Atributos

Los atributos permiten describir variantes, por ejemplo medida, color o presentación. Pueden tener opciones configurables. Desactivar una opción evita su uso nuevo, pero no debe utilizarse para ocultar historia válida.

### 10.6 Productos y variantes

Un producto contiene la descripción comercial; una variante representa la unidad concreta operable. Desde el producto puede:

- editar la ficha descriptiva;
- crear o modificar variantes;
- activar o desactivar producto y variantes;
- agregar o quitar códigos de barras;
- configurar conversiones;
- asignar atributos;
- consultar o generar etiquetas dentro del alcance implementado.

El módulo no asigna automáticamente precio ni existencia. Después de crear una variante debe configurarlos en sus módulos correspondientes.

### 10.7 Importación CSV

Ruta: **Catálogo → Productos → Importar**.

1. Descargue la plantilla oficial.
2. Prepare un CSV UTF-8 de hasta 2 MB y 1,000 filas.
3. Use las columnas `product_code`, `product_name`, `description`, `category_code`, `brand_code`, `sku`, `variant_name` y `unit_code`.
4. Cargue el archivo para vista previa.
5. Corrija columnas, duplicados o referencias inactivas indicadas.
6. Confirme antes de que la vista previa caduque.

La confirmación vuelve a validar el archivo y crea el producto y su primera variante en una transacción. Todos los productos importados quedan inactivos. La importación no crea categorías, marcas, unidades, precios ni existencias.

## 11. Precios, impuestos y reglas comerciales

### 11.1 Precios

Los precios se registran por variante, sucursal y lista, con vigencias e historial. Las vigencias no deben superponerse. El sistema usa aritmética decimal y versión de concurrencia.

Para crear o editar un precio:

1. seleccione variante, sucursal y lista;
2. capture importe y vigencia;
3. revise el cálculo mostrado;
4. guarde;
5. active el precio cuando esté aprobado.

No se calcula margen ni se cambia el precio de venta automáticamente por variaciones del costo de compra.

### 11.2 Impuestos

El módulo administra categorías y tasas fiscales configurables. Sin una tasa efectiva, el cálculo comercial puede quedar incompleto. Los valores deben provenir de la política fiscal autorizada; el sistema no sustituye asesoría contable.

### 11.3 Listas y descuentos

Las listas comerciales y sus reglas son globales; las políticas de descuento pueden limitarse por sucursal. La precedencia implementada utiliza una excepción explícita de lista y, en su ausencia, el precio público de la sucursal menos la regla general vigente.

Los límites de vendedor y aprobaciones deben reflejar la política real del negocio.

## 12. Inventario

### 12.1 Saldos

El inventario distingue:

- **físico**: cantidad registrada físicamente;
- **apartado**: cantidad reservada por operaciones vigentes;
- **disponible**: físico menos apartado;
- **mínimo**: umbral configurado para aviso operativo.

Nunca interprete el disponible como una promesa al cliente sin revisar sucursal, cotización y coberturas.

### 12.2 Movimientos

Los movimientos son inmutables. Las correcciones se registran con un movimiento compensatorio, no editando el historial. Entre los tipos implementados están existencia inicial, ajustes de entrada o salida, diferencias de conteo, merma y correcciones.

### 12.3 Registrar existencia inicial o ajuste

1. Abra **Inventario → Registrar movimiento**.
2. Seleccione sucursal y variante.
3. Elija el tipo autorizado.
4. Capture cantidad y motivo.
5. Revise la unidad y el sentido del movimiento.
6. Confirme una sola vez.

El sistema actualiza saldo y libro en la misma transacción. Si la respuesta es incierta, consulte movimientos antes de repetir.

### 12.4 Mínimos

Configure el mínimo por sucursal y variante. Los reportes de mínimos y agotados usan el saldo actual; no son una fotografía histórica.

### 12.5 Conteos físicos

1. Cree un conteo para la sucursal.
2. Agregue las partidas contadas.
3. Revise diferencias.
4. Complete o cancele el conteo.

Completar genera los movimientos necesarios de ganancia o pérdida de conteo. No complete mientras otra persona esté capturando la misma revisión.

### 12.6 Lotes y series

La interfaz permite consulta de seguimiento, pero las reglas completas de lotes, caducidades, series y retazos siguen pendientes de definición empresarial. No use este apartado como control definitivo hasta aprobar ese procedimiento.

## 13. Compras y recepciones

### 13.1 Proveedores

Ruta: **Compras y recepciones → Proveedores**.

Registre datos oficiales del proveedor y sus contactos. Puede editar y cambiar el estado. Las coincidencias y referencias deben revisarse antes de crear duplicados.

### 13.2 Crear una factura de proveedor

1. Abra **Compras y recepciones → Facturas → Crear**.
2. Seleccione proveedor y sucursal.
3. Capture serie, folio, fecha y totales del documento.
4. Guarde el borrador.
5. Agregue partidas vinculadas a variantes y sus costos/cantidades.
6. Revise subtotal, impuestos y total.
7. Confirme el documento cuando ya no deba editarse como borrador.

Guardar o confirmar la factura no altera inventario.

Estados documentales: borrador, pendiente, parcial, recibida y cancelada.

### 13.3 Registrar recepción física

1. Abra la factura confirmada.
2. Elija **Registrar recepción**.
3. Capture únicamente lo recibido físicamente por partida.
4. Verifique unidad, conversión y cantidad pendiente.
5. Confirme.

La recepción puede ser parcial. El sistema evita recibir más de lo pendiente y compone el movimiento de inventario de forma atómica e idempotente.

El módulo no administra órdenes de compra, pagos, cuentas por pagar, SAT ni contabilidad.

## 14. Clientes

El directorio de clientes es interno y está limitado por sucursal. Admite persona o empresa, código estable, datos fiscales opcionales, contacto, dirección principal y lista comercial opcional.

### 14.1 Crear un cliente

1. Abra **Comercial → Clientes → Crear**.
2. Seleccione persona o empresa.
3. Capture código, nombre o razón social y sucursal.
4. Agregue únicamente datos fiscales declarados y necesarios.
5. Capture contacto y dirección principal.
6. Asigne lista comercial si corresponde.
7. Guarde y revise el estado.

Coincidencias de correo o teléfono generan advertencias, no una deduplicación automática. Revise antes de continuar.

### 14.2 Editar o desactivar

La edición utiliza versión optimista. Si otra persona modificó el registro, recargue y concilie los cambios. Desactivar impide usos nuevos sin borrar historia.

No existe cuenta pública ni portal de clientes.

## 15. Cotizaciones y solicitudes

### 15.1 Bandeja unificada

La bandeja **Cotizaciones** reúne:

- solicitudes del sitio;
- capturas de correo;
- WhatsApp;
- teléfono;
- atención en sucursal;
- captura interna.

El origen describe cómo llegó el pedido; no crea un proceso comercial distinto.

### 15.2 Etapas de seguimiento

| Etapa | Significado |
| --- | --- |
| Recibida | Pendiente de revisión |
| En verificación | Un responsable revisa materiales, condiciones y disponibilidad |
| Pendiente de respuesta | Se esperan datos o confirmación del cliente |
| Verificada | Materiales, cantidades, precios y disponibilidad fueron revisados |
| Lista para enviar | Existe una versión formal emitida |
| Enviada | Se registró que el operador compartió una versión concreta |

Estas etapas son distintas del estado documental de la cotización.

### 15.3 Estados documentales

La cotización puede estar recibida, asignada, en preparación, pendiente de autorización, emitida, aceptada, rechazada, vencida o cancelada. Las transiciones dependen del estado actual, vigencia, permisos y motivo.

### 15.4 Tomar y preparar una solicitud

1. Abra la solicitud desde la bandeja.
2. Use **Tomar** si tiene permiso de asignación.
3. Revise el texto original y las cantidades solicitadas.
4. Relacione cada renglón con una variante real del catálogo.
5. Seleccione o registre el cliente comercial autorizado.
6. Calcule precios, impuestos, entrega y total.
7. Guarde la versión.

La solicitud original permanece conservada. Cambiar materiales solicitados requiere registrar conformidad del cliente, canal y destinatario.

### 15.5 Verificar y emitir

1. Compruebe cliente, sucursal, partidas, unidades, cantidades y vigencia.
2. Revise precio e impuesto efectivos.
3. Verifique disponibilidad local y, si aplica, cobertura aprobada por transferencia.
4. Registre la verificación.
5. Emita la versión formal.
6. Descargue el PDF desde el detalle.

Modificar o revisar el documento invalida la verificación anterior. Preparar, verificar o emitir no mueve inventario por sí mismo.

### 15.6 Autorización, aceptación y reserva

Una cotización puede requerir autorización por reglas comerciales. La aceptación conserva las reglas de apartados y disponibilidad. La cobertura de una transferencia aprobada se mantiene separada del inventario físico: mercancía en tránsito no está disponible para entregar hasta su recepción.

Cancelar, rechazar, vencer o revisar puede invalidar coberturas y liberar cantidades no consumidas, sin revertir movimientos físicos ya ocurridos.

### 15.7 Registrar envío

Al marcar la etapa **Enviada**, capture canal, destinatario y comentario. Esto deja evidencia de que el operador compartió el documento; no envía un correo o WhatsApp automáticamente.

### 15.8 PDF e historial

El PDF representa una versión concreta. El historial conserva acciones y versiones si el usuario tiene `quotes.history`. No sustituya un PDF antiguo por uno nuevo fuera del sistema sin dejar trazabilidad.

## 16. Transferencias entre sucursales

Estados: solicitada, aprobada, preparada, en tránsito, recibida y cancelada.

### 16.1 Crear una transferencia

1. Abra **Inventario y logística → Transferencias → Crear**.
2. Seleccione sucursal origen y destino; deben ser distintas y compartir la fila del formulario.
3. Si aplica, seleccione la cotización relacionada.
4. Capture el motivo en su fila completa.
5. Agregue variantes y cantidades.
6. Guarde la solicitud.

El destino solicita; el origen aprueba y opera la mercancía.

### 16.2 Aprobar

La aprobación valida la necesidad real, permisos, módulos y saldos. La cantidad aprobada se aparta en origen. Una solicitud vinculada a cotización sólo cubre la partida cuando la cobertura queda aprobada y vigente.

### 16.3 Preparar y despachar

- **Preparar** registra la mercancía lista en origen.
- **Despachar** registra la salida física y el estado en tránsito.

No registre despacho antes de la salida física. Una cantidad despachada no puede liberarse como si siguiera en almacén.

### 16.4 Recibir

El destino confirma únicamente la cantidad físicamente recibida. La recepción crea la entrada en destino y puede ser parcial. Si la transferencia cubre una cotización ya aceptada, el apartado de destino se crea al recibir, no antes.

### 16.5 Incidencias y cancelación

Las incidencias documentan diferencias sin alterar saldos por sí mismas. La cancelación se permite antes del despacho conforme al estado. Los movimientos físicos ya confirmados permanecen trazables.

## 17. Entregas

Estados: pendiente, preparando, asignada, en tránsito, entregada, intento fallido y cancelada.

### 17.1 Crear una entrega

1. Abra **Entregas → Crear**.
2. Seleccione una cotización aceptada.
3. Elija recolección o domicilio.
4. Capture dirección o referencia, fecha, receptor y costo cuando corresponda.
5. Seleccione cantidades disponibles por partida.
6. Confirme.

La entrega sólo puede usar mercancía físicamente apartada y disponible. La cobertura aprobada o en tránsito no habilita la entrega.

### 17.2 Flujo operativo

1. **Preparar mercancía**: valida cantidades pendientes.
2. **Asignar salida**: relaciona recursos y programación cuando proceda.
3. **Registrar salida física**: descuenta inventario y cambia a en tránsito.
4. **Confirmar recepción del cliente**: registra cantidades efectivamente recibidas.

Las entregas pueden ser parciales. Nunca confirme cantidades no recibidas.

### 17.3 Intento fallido y reanudación

Use **Registrar intento fallido** con un motivo operativo cuando una entrega en tránsito no pueda completarse. Esto genera la notificación interna implementada. Reanudar vuelve a colocar el proceso en curso conforme a las reglas del estado.

### 17.4 Cancelación

La cancelación sólo procede antes de la salida física. No utilice cancelación para ocultar un viaje, una pérdida o una devolución.

### 17.5 Recursos de entrega

La pantalla de recursos administra vehículos, repartidores sin acceso y rutas manuales. No incluye GPS continuo ni mantenimiento de flotilla.

## 18. Devoluciones

Tipos:

- devolución de cliente;
- devolución a proveedor.

Estados: registrada, autorizada, rechazada, finalizada y cancelada.

Condiciones: apta para reintegración, dañada o no apta, pendiente de inspección y no aplica.

### 18.1 Registrar

1. Abra **Devoluciones → Crear**.
2. Seleccione el tipo y documento autorizado de origen.
3. Elija partidas y cantidades elegibles.
4. Capture motivo y condición.
5. Guarde.

Para clientes, la elegibilidad se basa en cantidades realmente confirmadas en entregas. Para proveedores, se basa en recepciones registradas. Una cotización aceptada o un documento sin movimiento físico no basta.

### 18.2 Autorizar o rechazar

La autorización valida cantidades, estado y permisos, pero todavía no mueve inventario. El rechazo conserva el historial y el motivo.

### 18.3 Confirmar movimiento físico

- En devolución de cliente, **recibir** registra la entrada física.
- En devolución a proveedor, **despachar** registra la salida física.

El material apto puede reintegrarse al disponible conforme a las reglas. Material dañado o pendiente de inspección no aumenta el disponible.

### 18.4 Cancelar

Sólo se cancelan devoluciones sin movimiento físico confirmado. Las correcciones posteriores deben seguir el procedimiento de inventario y auditoría.

## 19. CMS y sitio web

### 19.1 Contenido

Ruta: **Sitio web → Contenido y medios**.

Categorías disponibles:

- banners;
- promociones;
- eventos;
- testimonios;
- páginas;
- presentación e información institucional;
- navegación.

Cada tipo tiene un editor específico. El guardado valida permisos, operación y versión. El historial muestra versiones anteriores con campos legibles.

### 19.2 Publicar contenido

1. Seleccione el tipo.
2. Cree o edite el registro.
3. Capture identificador, texto, imagen, sucursal u orden cuando aplique.
4. Defina estado y periodo de publicación en horario de Hermosillo.
5. Revise la vista pública.
6. Publique sólo contenido aprobado.

Use enlaces locales válidos. No inserte HTML de entrada de usuario.

### 19.3 Imágenes de banners

Recomendación:

- formato horizontal 16:9;
- de 1280 × 720 a 1920 × 1080 px;
- ideal 1920 × 1080 px;
- JPG, PNG o WebP;
- máximo 10 MiB.

Mantenga el motivo centrado y evite texto o logotipos en bordes, porque el recorte cambia en móvil. El mensaje debe capturarse en los campos del banner.

### 19.4 Biblioteca de medios

Los archivos se cargan desde **Contenido y medios** o **Biblioteca de medios**, según la pantalla. Los medios privados y temporales permanecen fuera de `public/`; las imágenes públicas se sirven por una ruta controlada. Use nombres y procedencia claros, y conserve licencias.

### 19.5 Reseñas

Revise contenido, calificación, autor y consentimiento antes de aprobar. Rechace información sensible, ofensiva o no verificable. No invente testimonios.

### 19.6 Carrusel de marcas

El carrusel utiliza marcas y logotipos autorizados. Puede crear relaciones de publicación, cambiar visibilidad y ordenar. La marca del catálogo y su aparición pública son controles distintos.

### 19.7 Documentos legales

Publique versiones oficiales de privacidad u otros documentos. La recepción pública comprueba que exista el aviso requerido. No active formularios públicos con textos provisionales.

### 19.8 Condiciones por sucursal

Las condiciones de cotización se configuran por sucursal. Revise que coincidan con la política comercial aprobada antes de utilizarlas en documentos.

### 19.9 Publicación del sitio

La pantalla **Publicación del sitio** separa:

- sitio público habilitado;
- recepción global de solicitudes;
- aviso de privacidad publicado;
- recepción por sucursal.

Los selectores muestran el estado guardado; el cambio sólo se aplica al pulsar el botón correspondiente. Una activación global no garantiza recepción efectiva si faltan privacidad, catálogo, módulo o sucursal.

## 20. Reportes y exportaciones

Ruta: **Comercial → Reportes**.

Reportes disponibles:

| Reporte | Contenido principal |
| --- | --- |
| Cotizaciones | Estado, canal, sucursal, antigüedad y total documental |
| Inventario | Físico, apartado, disponible y mínimo actual |
| Movimientos | Libro de movimientos de inventario |
| Mínimos y agotados | Variantes bajo mínimo o sin disponible |
| Compras | Proveedor, sucursal, estado y total documentado |
| Transferencias | Origen, destino y estado |
| Entregas | Pendientes, completadas e incidencias |
| Entregas parciales | Cumplimiento por documento y partidas |
| Importaciones | Vistas previas y confirmaciones |
| Auditoría | Operaciones registradas y resultado |

### 20.1 Consultar

1. Seleccione reporte.
2. Defina periodo, con máximo de 731 días.
3. Filtre por sucursal, estado, canal o texto cuando aplique.
4. Consulte los resultados paginados.

El inventario es saldo actual, no fotografía histórica. El total de cotizaciones no representa ingreso, cobro ni utilidad.

### 20.2 Exportar

Con permiso `reports.export`, descargue PDF o XLSX. La exportación admite hasta 10,000 filas; por encima del límite debe reducir filtros o periodo. El PDF se genera en A4 horizontal y el XLSX contiene texto sin macros ni fórmulas activas.

Los reportes de importaciones y auditoría exigen además sus permisos sensibles respectivos.

## 21. Auditoría

Ruta: **Administración → Auditoría**.

La bitácora registra operaciones relevantes con usuario, acción, recurso, sucursal, resultado y contexto limitado. Úsela para investigar:

- cambios de estado;
- altas y ediciones;
- exportaciones;
- accesos denegados o fallos registrados;
- trazabilidad de acciones comerciales y físicas.

La auditoría no sustituye un respaldo ni debe contener contraseñas, tokens o contactos completos. No edite datos directamente en la base para “corregir” historia.

## 22. Procedimientos diarios sugeridos

### 22.1 Apertura

1. Revisar notificaciones e incidencias.
2. Confirmar sucursal y permisos del turno.
3. Revisar solicitudes nuevas y cotizaciones pendientes.
4. Revisar compras por recibir, transferencias en tránsito y entregas programadas.
5. Consultar mínimos y agotados.

### 22.2 Durante la operación

- registrar movimientos cuando ocurren físicamente;
- conservar motivos claros;
- no compartir sesiones;
- consultar antes de reintentar una acción con respuesta incierta;
- no usar datos ficticios en producción;
- mantener separados documento, autorización y movimiento físico.

### 22.3 Cierre

1. Conciliar recepciones, despachos y entregas del día.
2. Revisar transferencias y entregas en estados intermedios.
3. Documentar incidencias.
4. Revisar cotizaciones vencidas o pendientes de respuesta.
5. Ejecutar el respaldo según la política aprobada.

## 23. Solución de problemas para usuarios

### 23.1 No aparece un módulo

Revise:

1. permiso de lectura;
2. asignación de rol;
3. acceso a sucursal;
4. módulo global y de sucursal;
5. estado de la sucursal;
6. migración instalada.

### 23.2 La acción está prohibida

El permiso de lectura no concede permiso de crear, editar, aprobar, despachar o exportar. Solicite al administrador revisar el permiso exacto y su alcance; no intente cambiar la URL.

### 23.3 El registro cambió

Otra operación actualizó la versión. Recargue, compare el estado actual y repita sólo si sigue siendo necesario.

### 23.4 No hay disponibilidad

Revise físico, apartado y disponible de la sucursal. Una transferencia solicitada, aprobada o en tránsito no equivale a existencia recibida en destino.

### 23.5 No se puede publicar el formulario web

Compruebe sitio, recepción global, privacidad, módulo, sucursal receptora y catálogo publicable.

### 23.6 No llega un correo o WhatsApp

La plataforma no realiza esos envíos automáticamente. Revise el historial para confirmar si un operador registró el canal; utilice el medio externo autorizado.

### 23.7 Sesión cerrada

La sesión pudo expirar, ser revocada o quedar invalidada por un cambio de contraseña o estado. Inicie sesión de nuevo; si persiste, contacte a un administrador.

### 23.8 Error con referencia

Anote la referencia y hora mostradas, la ruta y la acción realizada. Entregue esos datos al soporte. No publique el contenido de `storage/logs/` ni datos personales.

## 24. Administración técnica

### 24.1 Requisitos

- PHP 8.2 o superior;
- PDO y `pdo_mysql` para persistencia;
- MariaDB 10.11 o MySQL compatible;
- Apache 2.4 con `mod_rewrite` y `AllowOverride`;
- document root apuntando siempre a `public/`;
- Node.js 22 y npm sólo para desarrollo y compilación;
- extensión `iconv`; GD es necesaria para determinados recorridos de prueba de imágenes.

No exponga `app/`, `config/`, `database/`, `storage/`, `.env` ni `.git` por web.

### 24.2 Instalación local

```bash
npm ci
npm run build
cp .env.example .env
php -S 127.0.0.1:8080 -t public public/router.php
```

Abra `http://127.0.0.1:8080`. El servidor integrado es sólo para desarrollo.

### 24.3 Variables de entorno

Configure, como mínimo, aplicación, URL, zona horaria, base de datos y sesiones según `.env.example`. En producción use variables del entorno de Apache/cPanel. El archivo `.env` nunca se versiona.

Los bootstrap web y CLI cargan el archivo local mediante `EnvironmentFile` y respetan las variables ya exportadas. Use una cuenta de base de datos con privilegios mínimos; nunca `root`.

### 24.4 Migraciones

```bash
php bin/migrations.php status
php bin/migrations.php migrate
php bin/migrations.php rollback
```

En ambientes diferentes de desarrollo y pruebas, `migrate` y `rollback` exigen `--force`. Antes de migrar:

1. confirme ambiente y base exactos;
2. haga respaldo verificable;
3. revise migraciones pendientes;
4. asegure una ventana sin operaciones incompatibles;
5. aplique;
6. verifique estado, rutas y datos esenciales.

MySQL y MariaDB pueden confirmar DDL implícitamente. Si falla una migración, inspeccione el esquema antes de reintentar.

### 24.5 Compilación y despliegue

```bash
npm run build
```

El build compila Tailwind 4, empaqueta JavaScript y copia fuentes/licencias a `public/assets/`. Los assets compilados se incluyen para despliegue por FTP sin Node en producción.

En Apache/cPanel:

- document root: `public/`;
- HTTPS y cookie segura habilitados;
- secretos fuera de Git;
- permisos de escritura sólo en las rutas necesarias de `storage/`;
- reglas de reescritura activas;
- sin Play CDN ni servidor PHP integrado.

Consulte también `docs/deployment-cpanel.md` antes de publicar.

### 24.6 Trabajos privados

El ejecutor de trabajos es CLI y no tiene ruta HTTP:

```bash
php bin/jobs.php
```

La cola admite reclamación concurrente, lease, latidos, reintentos, recuperación e historial. Debe invocarse mediante cron o programador del sistema según `deploy/cron/jobs.cron.example`. No lance varios programadores sin entender los límites y la recuperación configurada.

SMTP y respaldos automáticos no están implementados como trabajos activos.

### 24.7 Logs y almacenamiento

- errores privados: `storage/logs/`;
- sesiones de archivo, si se configuran: `storage/sessions/`;
- respaldos: `storage/backups/`;
- importaciones privadas temporales: fuera de `public/`.

Defina rotación y retención del hosting. Los logs pueden contener contexto operativo y no deben ser públicos.

### 24.8 Respaldo y restauración

Una copia no se considera respaldo confiable hasta que pueda verificarse y restaurarse en un destino aislado. La política propuesta del proyecto contempla respaldos diarios y mensuales, pero su automatización y evidencia en el hosting todavía deben aprobarse.

Nunca pruebe una restauración sobre la base comercial. Use un destino aislado y valide:

- identidad de base y usuario;
- inventario de objetos;
- historial de migraciones;
- conteos y muestras de datos;
- capacidad de iniciar la aplicación sin escribir en producción.

### 24.9 Verificaciones de mantenimiento

```bash
find app bootstrap config public tests -name '*.php' -exec php -l {} \;
php tests/run.php
npm run build
git diff --check
```

Las suites MySQL y de navegador requieren bases aisladas, cuentas específicas y autorizaciones descritas en el README y en `docs/integration-m*.md`. No ejecute pruebas destructivas sobre la base de desarrollo o producción.

### 24.10 Comprobación rápida posterior al despliegue

1. `/` responde correctamente.
2. `/admin/login` muestra el formulario.
3. una ruta `/admin` sin sesión redirige al acceso.
4. `/.env` devuelve 404.
5. assets CSS, JavaScript y fuentes cargan localmente.
6. login, cierre de sesión y CSRF funcionan.
7. el usuario de validación sólo ve sus sucursales.
8. rutas clave de catálogo, cotizaciones, inventario, CMS y reportes responden.
9. los logs no revelan secretos.
10. el estado de migraciones coincide con la versión desplegada.

## 25. Seguridad y privacidad

- Use HTTPS en producción.
- Mantenga `SESSION_SECURE_COOKIE=true` bajo HTTPS.
- No comparta usuarios ni contraseñas.
- Asigne permisos mínimos y revíselos periódicamente.
- No incluya secretos en Git, logs, PDFs o capturas.
- No renderice entrada del usuario como HTML.
- Mantenga datos personales sólo cuando sean necesarios y autorizados.
- Publique el aviso de privacidad oficial antes de recibir solicitudes públicas.
- Revise licencias y procedencia de imágenes, fuentes y marcas.
- No ejecute SQL manual para saltar reglas de negocio, auditoría o inventario.
- Conserve `public/` como único document root.

## 26. Glosario

| Término | Definición |
| --- | --- |
| Apartado | Cantidad física reservada para una operación |
| Disponible | Físico menos apartado |
| Cobertura | Cantidad respaldada por una transferencia aprobada; no equivale a existencia en destino |
| Movimiento | Registro inmutable que aumenta o disminuye inventario |
| Variante | Presentación concreta y operable de un producto |
| Versión de cotización | Fotografía histórica de partidas, precios y condiciones |
| Alcance | Sucursales o recursos sobre los que un permiso es válido |
| CSRF | Protección que evita enviar una acción desde un sitio ajeno |
| Clave de operación | Identificador que evita duplicar una acción al reenviarla |
| CMS | Administración del contenido del sitio público |
| Recepción física | Confirmación de mercancía realmente recibida, distinta del documento |
| Despacho | Confirmación de salida física de mercancía |

## 27. Fuentes internas y mantenimiento del manual

Este manual se elaboró a partir de las rutas, controladores, vistas, reglas de dominio y documentación técnica del repositorio, principalmente:

- `config/routes.php`;
- `app/Application/Security/PermissionCatalog.php`;
- `app/Domain/`;
- `app/Controllers/Admin/` y `app/Controllers/Public/`;
- `app/Views/`;
- `README.md`;
- `docs/modules.md`;
- `docs/quote-workflow.md`;
- `docs/integration-m02.md` a `docs/integration-m13.md`;
- `docs/integration-returns.md`;
- `docs/operation-jobs.md`;
- `docs/deployment-cpanel.md`;
- cierres y controles de auditoría del proyecto.

Actualice este manual cuando cambien rutas, permisos, estados, reglas físicas, requisitos de publicación o procedimientos de despliegue. Una función planeada no debe documentarse como disponible hasta existir en código y contar con verificación proporcional a su riesgo.
