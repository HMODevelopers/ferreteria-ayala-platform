<?php
declare(strict_types=1);

namespace App\Domain\Modules;

use InvalidArgumentException;

final class ProductModuleRegistry
{
    private const MODULES = [
        'M00' => ['Persistencia', 'Almacena los datos y permite guardar operaciones de forma consistente.', [], [], 'La instalación necesita leer y guardar datos para funcionar.', null],
        'M01' => ['Sucursales', 'Organiza sucursales, horarios y alcance operativo.', ['M00'], [], 'El acceso administrativo y el alcance de los usuarios dependen de las sucursales.', null],
        'M02' => ['Acceso y seguridad', 'Gestiona acceso, usuarios, roles y auditoría.', ['M00', 'M01'], [], 'El inicio de sesión, los permisos y esta configuración dependen de este módulo.', null],
        'M03' => ['Catálogo', 'Administra productos, categorías, marcas, unidades e importaciones.', ['M02'], [], null, 'Se detendrán las consultas, ediciones e importaciones del catálogo.'],
        'M04' => ['Precios e impuestos', 'Configura reglas comerciales y precios por sucursal.', ['M01', 'M02', 'M03'], [], null, 'Se detendrán el cálculo y la edición de precios, impuestos y reglas comerciales.'],
        'M05' => ['Inventario', 'Consulta existencias y registra movimientos de mercancía.', ['M01', 'M02', 'M03'], [], null, 'Se detendrán las consultas de existencias, los ajustes y los conteos.'],
        'M06' => ['Compras', 'Administra proveedores, compras y recepciones.', ['M02', 'M03', 'M05'], [], null, 'Se detendrán la gestión de proveedores y las compras y recepciones pendientes.'],
        'M07' => ['Clientes', 'Administra el directorio y los contactos comerciales.', ['M01', 'M02'], [], null, 'Se ocultará el directorio y se detendrá el registro y la edición de clientes.'],
        'M08' => ['Cotizaciones', 'Gestiona solicitudes, cotizaciones y seguimiento comercial.', ['M01', 'M02', 'M03', 'M04', 'M05', 'M07'], ['M11'], null, 'Se detendrán la recepción web y la gestión de cotizaciones y solicitudes en curso.'],
        'M09' => ['Transferencias', 'Mueve mercancía entre sucursales y registra su cobertura comercial.', ['M01', 'M02', 'M05', 'M08'], [], null, 'Se detendrán las transferencias entre sucursales y quedarán pendientes las que sigan abiertas.'],
        'M10' => ['Entregas', 'Gestiona preparación, despacho, entrega y evidencias.', ['M05', 'M08', 'M09'], [], null, 'Se detendrán la preparación, el despacho, la recepción y la gestión de evidencias de entregas.'],
        'M11' => ['Sitio público y contenidos', 'Publica contenidos y administra medios, reseñas y documentos legales.', ['M01', 'M02', 'M03'], ['M08'], null, 'El sitio público, sus formularios y la edición de su contenido quedarán fuera de servicio.'],
        'M12' => ['Notificaciones y tareas', 'Entrega avisos internos y ejecuta trabajos operativos.', ['M02'], ['M06', 'M08', 'M09', 'M10', 'M11'], null, 'Se pausarán las tareas programadas y la generación y consulta de avisos internos.'],
        'M13' => ['Reportes', 'Consulta indicadores operativos y permite exportarlos a Excel y PDF.', ['M02'], ['M03', 'M05', 'M06', 'M07', 'M08', 'M09', 'M10', 'M11'], null, 'Se bloquearán el centro de reportes y sus exportaciones. Mientras esté habilitado puede consultar datos históricos de otros módulos.'],
        'M14' => ['Devoluciones', 'Registra devoluciones de entregas y a proveedores.', ['M02', 'M05', 'M06', 'M10'], [], null, 'Se detendrán el registro y el procesamiento de devoluciones a proveedores y de clientes.'],
    ];

    public static function all(): array
    {
        $result = [];
        foreach (self::MODULES as $code => [$name, $description, $dependencies, $integrations, $essentialReason, $disableImpact]) {
            $essential = $essentialReason !== null;
            $result[$code] = compact('name', 'description', 'dependencies', 'integrations', 'essential', 'essentialReason', 'disableImpact');
        }
        self::validate($result);
        return $result;
    }

    /** @param array<string, array{dependencies:list<string>, integrations?:list<string>}> $modules */
    public static function validate(array $modules): void
    {
        $visited = [];
        $visiting = [];
        $visit = static function (string $code) use (&$visit, &$visited, &$visiting, $modules): void {
            if (isset($visited[$code])) return;
            if (isset($visiting[$code])) throw new InvalidArgumentException('Existe una dependencia circular entre módulos.');
            if (!isset($modules[$code])) throw new InvalidArgumentException('Una dependencia modular no está registrada.');
            $visiting[$code] = true;
            foreach ($modules[$code]['dependencies'] as $dependency) $visit($dependency);
            foreach ($modules[$code]['integrations'] ?? [] as $integration) {
                if (!isset($modules[$integration]) || $integration === $code) {
                    throw new InvalidArgumentException('Una integración modular no es válida.');
                }
            }
            unset($visiting[$code]);
            $visited[$code] = true;
        };
        foreach (array_keys($modules) as $code) $visit($code);
    }
}
