<?php
declare(strict_types=1);

use App\Domain\Modules\ProductModuleRegistry;
use App\Domain\Modules\ProductModulePolicy;
use App\Application\Exceptions\OperationConflict;

$productModules = ProductModuleRegistry::all();
check(isset($productModules['M08'], $productModules['M11']), 'Existing quote and CMS module identifiers are registered');
check(in_array('M05', $productModules['M10']['dependencies'], true), 'Deliveries declare their inventory dependency');
check(count($productModules) === count(array_unique(array_keys($productModules))), 'Product module identifiers are unique');
foreach ([['M01'=>['dependencies'=>['M02']]], ['M01'=>['dependencies'=>['M02']], 'M02'=>['dependencies'=>['M01']]]] as $invalidRegistry) {
    try { ProductModuleRegistry::validate($invalidRegistry); check(false, 'Invalid dependency graph must fail'); }
    catch (InvalidArgumentException) { check(true, 'Unknown or cyclic dependencies are rejected'); }
}
try { ProductModulePolicy::assertTransition('M10', true, ['M05'=>true, 'M08'=>false, 'M09'=>true]); check(false, 'Missing dependencies must prevent activation'); }
catch (OperationConflict $error) { check(str_contains($error->getMessage(), 'Cotizaciones'), 'Activation identifies the missing dependency'); }
try { ProductModulePolicy::assertTransition('M00', false, ['M00'=>true]); check(false, 'Protected modules cannot be disabled'); }
catch (OperationConflict) { check(true, 'Protected modules cannot be disabled'); }
ProductModulePolicy::assertTransition('M10', true, ['M05'=>true, 'M08'=>true, 'M09'=>true]);
check(true, 'Activation accepts a satisfied dependency set');

try { ProductModulePolicy::assertTransition('M05', false, ['M05'=>true, 'M06'=>true, 'M08'=>true]); check(false, 'Active dependents must prevent deactivation'); }
catch (OperationConflict $error) { check(str_contains($error->getMessage(), 'Compras') && str_contains($error->getMessage(), 'Cotizaciones'), 'Deactivation identifies every active dependent'); }
ProductModulePolicy::assertTransition('M05', false, ['M05'=>true]);
check(true, 'An optional module can be deactivated after dependents are disabled');
