<?php
use App\Controllers\Admin as Admin;
use App\Core\{AppKernel, Request, Response};

$moduleControllers = [
    Admin\CategoriesController::class => 'M03', Admin\BrandsController::class => 'M03',
    Admin\UnitsController::class => 'M03', Admin\AttributesController::class => 'M03',
    Admin\ProductsController::class => 'M03', Admin\ProductImportsController::class => 'M03',
    Admin\PricesController::class => 'M04', Admin\TaxesController::class => 'M04',
    Admin\InventoryController::class => 'M05',
    Admin\SuppliersController::class => 'M06', Admin\PurchasesController::class => 'M06',
    Admin\CustomersController::class => 'M07',
    Admin\QuotesController::class => 'M08', Admin\QuoteWorkflowsController::class => 'M08',
    Admin\QuoteRequestsController::class => 'M08',
    Admin\TransfersController::class => 'M09',
    Admin\DeliveriesController::class => 'M10',
    Admin\CmsController::class => 'M11', Admin\WebsiteBrandsController::class => 'M11',
    Admin\ReviewsController::class => 'M11',
    Admin\NotificationsController::class => 'M12',
    Admin\ReportsController::class => 'M13',
    Admin\ReturnsController::class => 'M14',
];
$moduleRoutes = ['/admin/cms/terms' => 'M08', '/admin/branches/web-quotes' => 'M08'];
$router->beforeDispatch(static function (Request $request, array $action) use ($moduleControllers, $moduleRoutes): ?Response {
    $module = $moduleRoutes[$request->path] ?? $moduleControllers[$action[0]] ?? null;
    if ($module === null || AppKernel::session()->userId() === null) return null;
    if ($request->path === '/admin/branches/web-quotes' && !AppKernel::productEnabled('M11')) $module = 'M11';
    return AppKernel::productEnabled($module) ? null : (new Admin\ModuleUnavailableController())->show($module);
});

$router->get('/', [App\Controllers\Public\HomeController::class, 'index']);
$router->get('/admin/login', [App\Controllers\Admin\LoginController::class, 'form']);
$router->post('/admin/login', [App\Controllers\Admin\LoginController::class, 'login']);
$router->post('/admin/logout', [App\Controllers\Admin\LoginController::class, 'logout']);
$router->get('/admin', [App\Controllers\Admin\DashboardController::class, 'index']);
$router->get('/admin/product-configuration', [App\Controllers\Admin\ProductConfigurationController::class, 'index']);
$router->post('/admin/product-configuration', [App\Controllers\Admin\ProductConfigurationController::class, 'update']);
$router->get('/admin/notifications', [App\Controllers\Admin\NotificationsController::class, 'index']);
$router->get('/admin/notifications/status', [App\Controllers\Admin\NotificationsController::class, 'status']);
$router->get('/admin/notifications/open', [App\Controllers\Admin\NotificationsController::class, 'open']);
$router->post('/admin/notifications/read', [App\Controllers\Admin\NotificationsController::class, 'read']);
$router->get('/admin/users', [App\Controllers\Admin\UsersController::class, 'index']);
$router->get('/admin/users/create', [App\Controllers\Admin\UsersController::class, 'createForm']);
$router->post('/admin/users/create', [App\Controllers\Admin\UsersController::class, 'create']);
$router->get('/admin/users/edit', [App\Controllers\Admin\UsersController::class, 'editForm']);
$router->post('/admin/users/update', [App\Controllers\Admin\UsersController::class, 'update']);
$router->post('/admin/users/status', [App\Controllers\Admin\UsersController::class, 'status']);
$router->post('/admin/users/password', [App\Controllers\Admin\UsersController::class, 'password']);
$router->post('/admin/users/assignments', [App\Controllers\Admin\UsersController::class, 'assignments']);
$router->get('/admin/roles', [App\Controllers\Admin\RolesController::class, 'index']);
$router->get('/admin/roles/create', [App\Controllers\Admin\RolesController::class, 'createForm']);
$router->post('/admin/roles/create', [App\Controllers\Admin\RolesController::class, 'create']);
$router->get('/admin/roles/edit', [App\Controllers\Admin\RolesController::class, 'editForm']);
$router->post('/admin/roles/update', [App\Controllers\Admin\RolesController::class, 'update']);
$router->get('/admin/branches', [App\Controllers\Admin\BranchesController::class, 'index']);
$router->get('/admin/branches/create', [App\Controllers\Admin\BranchesController::class, 'createForm']);
$router->post('/admin/branches/create', [App\Controllers\Admin\BranchesController::class, 'create']);
$router->get('/admin/branches/edit', [App\Controllers\Admin\BranchesController::class, 'editForm']);
$router->post('/admin/branches/update', [App\Controllers\Admin\BranchesController::class, 'update']);
$router->post('/admin/branches/status', [App\Controllers\Admin\BranchesController::class, 'status']);
$router->post('/admin/branches/web-quotes', [App\Controllers\Admin\BranchesController::class, 'webQuotes']);
$router->post('/admin/branches/hours/create', [App\Controllers\Admin\BranchesController::class, 'addHours']);
$router->post('/admin/branches/hours/delete', [App\Controllers\Admin\BranchesController::class, 'removeHours']);
$router->post('/admin/branches/special/create', [App\Controllers\Admin\BranchesController::class, 'addSpecialHours']);
$router->post('/admin/branches/special/delete', [App\Controllers\Admin\BranchesController::class, 'removeSpecialHours']);
$router->post('/admin/branches/services', [App\Controllers\Admin\BranchesController::class, 'saveService']);
$router->get('/admin/branches/detail', [App\Controllers\Admin\BranchesController::class, 'detail']);
$router->get('/admin/audit', [App\Controllers\Admin\AuditController::class, 'index']);
$router->get('/admin/categories', [App\Controllers\Admin\CategoriesController::class, 'index']);
$router->get('/admin/categories/create', [App\Controllers\Admin\CategoriesController::class, 'createForm']);
$router->post('/admin/categories/create', [App\Controllers\Admin\CategoriesController::class, 'create']);
$router->get('/admin/categories/edit', [App\Controllers\Admin\CategoriesController::class, 'editForm']);
$router->post('/admin/categories/update', [App\Controllers\Admin\CategoriesController::class, 'update']);
$router->post('/admin/categories/status', [App\Controllers\Admin\CategoriesController::class, 'status']);
$router->post('/admin/categories/image', [App\Controllers\Admin\CategoriesController::class, 'image']);
$router->get('/admin/brands', [App\Controllers\Admin\BrandsController::class, 'index']);
$router->get('/admin/brands/create', [App\Controllers\Admin\BrandsController::class, 'createForm']);
$router->post('/admin/brands/create', [App\Controllers\Admin\BrandsController::class, 'create']);
$router->get('/admin/brands/edit', [App\Controllers\Admin\BrandsController::class, 'editForm']);
$router->post('/admin/brands/update', [App\Controllers\Admin\BrandsController::class, 'update']);
$router->post('/admin/brands/status', [App\Controllers\Admin\BrandsController::class, 'status']);
$router->post('/admin/brands/logo', [App\Controllers\Admin\BrandsController::class, 'logo']);
$router->get('/admin/cms/brands', [App\Controllers\Admin\WebsiteBrandsController::class, 'index']);
$router->post('/admin/cms/brands/create', [App\Controllers\Admin\WebsiteBrandsController::class, 'create']);
$router->post('/admin/cms/brands/visibility', [App\Controllers\Admin\WebsiteBrandsController::class, 'visibility']);
$router->post('/admin/cms/brands/order', [App\Controllers\Admin\WebsiteBrandsController::class, 'order']);
$router->get('/admin/units', [App\Controllers\Admin\UnitsController::class, 'index']);
$router->get('/admin/units/create', [App\Controllers\Admin\UnitsController::class, 'createForm']);
$router->post('/admin/units/create', [App\Controllers\Admin\UnitsController::class, 'create']);
$router->get('/admin/units/edit', [App\Controllers\Admin\UnitsController::class, 'editForm']);
$router->post('/admin/units/update', [App\Controllers\Admin\UnitsController::class, 'update']);
$router->post('/admin/units/status', [App\Controllers\Admin\UnitsController::class, 'status']);
$router->get('/admin/attributes', [App\Controllers\Admin\AttributesController::class, 'index']);
$router->post('/admin/attributes/create', [App\Controllers\Admin\AttributesController::class, 'create']);
$router->post('/admin/attributes/status', [App\Controllers\Admin\AttributesController::class, 'status']);
$router->post('/admin/attributes/options/create', [App\Controllers\Admin\AttributesController::class, 'createOption']);
$router->post('/admin/attributes/options/status', [App\Controllers\Admin\AttributesController::class, 'optionStatus']);
$router->post('/admin/attributes/options/delete', [App\Controllers\Admin\AttributesController::class, 'deleteOption']);
$router->get('/admin/products', [App\Controllers\Admin\ProductsController::class, 'index']);
$router->get('/admin/products/create', [App\Controllers\Admin\ProductsController::class, 'createForm']);
$router->post('/admin/products/create', [App\Controllers\Admin\ProductsController::class, 'create']);
$router->get('/admin/products/detail', [App\Controllers\Admin\ProductsController::class, 'detail']);
$router->get('/admin/products/edit', [App\Controllers\Admin\ProductsController::class, 'editForm']);
$router->post('/admin/products/update', [App\Controllers\Admin\ProductsController::class, 'update']);
$router->post('/admin/products/status', [App\Controllers\Admin\ProductsController::class, 'status']);
$router->post('/admin/products/variants/create', [App\Controllers\Admin\ProductsController::class, 'createVariant']);
$router->post('/admin/products/variants/update', [App\Controllers\Admin\ProductsController::class, 'updateVariant']);
$router->post('/admin/products/variants/status', [App\Controllers\Admin\ProductsController::class, 'variantStatus']);
$router->post('/admin/products/barcodes/create', [App\Controllers\Admin\ProductsController::class, 'addBarcode']);
$router->post('/admin/products/barcodes/delete', [App\Controllers\Admin\ProductsController::class, 'removeBarcode']);
$router->get('/admin/products/barcodes', [App\Controllers\Admin\ProductsController::class, 'barcodeLookup']);
$router->get('/admin/products/labels', [App\Controllers\Admin\ProductsController::class, 'labels']);
$router->post('/admin/products/conversions/create', [App\Controllers\Admin\ProductsController::class, 'addConversion']);
$router->post('/admin/products/conversions/delete', [App\Controllers\Admin\ProductsController::class, 'removeConversion']);
$router->post('/admin/products/attributes', [App\Controllers\Admin\ProductsController::class, 'attributes']);
$router->get('/admin/prices', [App\Controllers\Admin\PricesController::class, 'index']);
$router->get('/admin/prices/create', [App\Controllers\Admin\PricesController::class, 'createForm']);
$router->get('/admin/prices/edit', [App\Controllers\Admin\PricesController::class, 'editForm']);
$router->post('/admin/prices/save', [App\Controllers\Admin\PricesController::class, 'save']);
$router->post('/admin/prices/status', [App\Controllers\Admin\PricesController::class, 'status']);
$router->get('/admin/prices/calculate', [App\Controllers\Admin\PricesController::class, 'calculate']);
$router->get('/admin/taxes', [App\Controllers\Admin\TaxesController::class, 'index']);
$router->post('/admin/taxes/categories/create', [App\Controllers\Admin\TaxesController::class, 'createCategory']);
$router->post('/admin/taxes/categories/status', [App\Controllers\Admin\TaxesController::class, 'categoryStatus']);
$router->post('/admin/taxes/rates/create', [App\Controllers\Admin\TaxesController::class, 'createRate']);
$router->post('/admin/taxes/rates/status', [App\Controllers\Admin\TaxesController::class, 'rateStatus']);
$router->post('/admin/price-lists/create', [App\Controllers\Admin\TaxesController::class, 'createList']);
$router->post('/admin/price-lists/status', [App\Controllers\Admin\TaxesController::class, 'listStatus']);
$router->post('/admin/price-lists/rules/create', [App\Controllers\Admin\TaxesController::class, 'createListRule']);
$router->post('/admin/price-lists/rules/status', [App\Controllers\Admin\TaxesController::class, 'listRuleStatus']);
$router->post('/admin/discount-policies/save', [App\Controllers\Admin\TaxesController::class, 'savePolicy']);
$router->post('/admin/discount-policies/status', [App\Controllers\Admin\TaxesController::class, 'policyStatus']);
$router->get('/admin/inventory', [App\Controllers\Admin\InventoryController::class, 'index']);
$router->get('/admin/inventory/movements', [App\Controllers\Admin\InventoryController::class, 'movements']);
$router->get('/admin/inventory/adjustments', [App\Controllers\Admin\InventoryController::class, 'adjustmentForm']);
$router->post('/admin/inventory/adjustments', [App\Controllers\Admin\InventoryController::class, 'adjust']);
$router->post('/admin/inventory/thresholds', [App\Controllers\Admin\InventoryController::class, 'threshold']);
$router->get('/admin/inventory/counts', [App\Controllers\Admin\InventoryController::class, 'counts']);
$router->post('/admin/inventory/counts/create', [App\Controllers\Admin\InventoryController::class, 'createCount']);
$router->get('/admin/inventory/counts/detail', [App\Controllers\Admin\InventoryController::class, 'countDetail']);
$router->post('/admin/inventory/counts/items', [App\Controllers\Admin\InventoryController::class, 'addCountItem']);
$router->post('/admin/inventory/counts/complete', [App\Controllers\Admin\InventoryController::class, 'completeCount']);
$router->post('/admin/inventory/counts/cancel', [App\Controllers\Admin\InventoryController::class, 'cancelCount']);
$router->get('/admin/inventory/tracking', [App\Controllers\Admin\InventoryController::class, 'tracking']);
$router->get('/admin/suppliers', [App\Controllers\Admin\SuppliersController::class, 'index']);
$router->get('/admin/suppliers/create', [App\Controllers\Admin\SuppliersController::class, 'createForm']);
$router->post('/admin/suppliers/create', [App\Controllers\Admin\SuppliersController::class, 'create']);
$router->get('/admin/suppliers/edit', [App\Controllers\Admin\SuppliersController::class, 'editForm']);
$router->post('/admin/suppliers/update', [App\Controllers\Admin\SuppliersController::class, 'update']);
$router->post('/admin/suppliers/status', [App\Controllers\Admin\SuppliersController::class, 'status']);
$router->get('/admin/purchases', [App\Controllers\Admin\PurchasesController::class, 'index']);
$router->get('/admin/purchases/create', [App\Controllers\Admin\PurchasesController::class, 'createForm']);
$router->post('/admin/purchases/create', [App\Controllers\Admin\PurchasesController::class, 'create']);
$router->get('/admin/purchases/edit', [App\Controllers\Admin\PurchasesController::class, 'editForm']);
$router->post('/admin/purchases/update', [App\Controllers\Admin\PurchasesController::class, 'update']);
$router->get('/admin/purchases/detail', [App\Controllers\Admin\PurchasesController::class, 'detail']);
$router->post('/admin/purchases/items/create', [App\Controllers\Admin\PurchasesController::class, 'addItem']);
$router->post('/admin/purchases/items/delete', [App\Controllers\Admin\PurchasesController::class, 'removeItem']);
$router->post('/admin/purchases/confirm', [App\Controllers\Admin\PurchasesController::class, 'confirm']);
$router->get('/admin/purchases/receipts/create', [App\Controllers\Admin\PurchasesController::class, 'receiptForm']);
$router->post('/admin/purchases/receipts/create', [App\Controllers\Admin\PurchasesController::class, 'receive']);
$router->get('/admin/customers', [App\Controllers\Admin\CustomersController::class, 'index']);
$router->get('/admin/customers/create', [App\Controllers\Admin\CustomersController::class, 'createForm']);
$router->post('/admin/customers/create', [App\Controllers\Admin\CustomersController::class, 'create']);
$router->get('/admin/customers/detail', [App\Controllers\Admin\CustomersController::class, 'detail']);
$router->get('/admin/customers/edit', [App\Controllers\Admin\CustomersController::class, 'editForm']);
$router->post('/admin/customers/update', [App\Controllers\Admin\CustomersController::class, 'update']);
$router->get('/admin/customers/status', [App\Controllers\Admin\CustomersController::class, 'statusForm']);
$router->post('/admin/customers/status', [App\Controllers\Admin\CustomersController::class, 'status']);

$router->get('/admin/quotes', [App\Controllers\Admin\QuotesController::class, 'index']);
$router->get('/admin/quotes/create', [App\Controllers\Admin\QuotesController::class, 'createForm']);
$router->get('/admin/quotes/edit', [App\Controllers\Admin\QuotesController::class, 'editForm']);
$router->post('/admin/quotes/save', [App\Controllers\Admin\QuotesController::class, 'save']);
$router->get('/admin/quotes/detail', [App\Controllers\Admin\QuotesController::class, 'detail']);
$router->post('/admin/quotes/action', [App\Controllers\Admin\QuotesController::class, 'action']);
$router->get('/admin/quotes/lookup', [App\Controllers\Admin\QuotesController::class, 'lookup']);
$router->get('/admin/quotes/pdf', [App\Controllers\Admin\QuotesController::class, 'pdf']);

$router->get('/admin/transfers', [App\Controllers\Admin\TransfersController::class, 'index']);
$router->get('/admin/transfers/create', [App\Controllers\Admin\TransfersController::class, 'createForm']);
$router->post('/admin/transfers/create', [App\Controllers\Admin\TransfersController::class, 'create']);
$router->get('/admin/transfers/detail', [App\Controllers\Admin\TransfersController::class, 'detail']);
$router->get('/admin/transfers/products', [App\Controllers\Admin\TransfersController::class, 'products']);
$router->post('/admin/transfers/action', [App\Controllers\Admin\TransfersController::class, 'action']);

$router->get('/admin/deliveries', [App\Controllers\Admin\DeliveriesController::class, 'index']);
$router->get('/admin/deliveries/create', [App\Controllers\Admin\DeliveriesController::class, 'createForm']);
$router->post('/admin/deliveries/create', [App\Controllers\Admin\DeliveriesController::class, 'create']);
$router->get('/admin/deliveries/detail', [App\Controllers\Admin\DeliveriesController::class, 'detail']);
$router->post('/admin/deliveries/action', [App\Controllers\Admin\DeliveriesController::class, 'action']);
$router->get('/admin/deliveries/resources', [App\Controllers\Admin\DeliveriesController::class, 'resources']);
$router->post('/admin/deliveries/resources', [App\Controllers\Admin\DeliveriesController::class, 'saveResource']);

$router->get('/admin/returns', [App\Controllers\Admin\ReturnsController::class, 'index']);
$router->get('/admin/returns/create', [App\Controllers\Admin\ReturnsController::class, 'createForm']);
$router->post('/admin/returns/create', [App\Controllers\Admin\ReturnsController::class, 'create']);
$router->get('/admin/returns/detail', [App\Controllers\Admin\ReturnsController::class, 'detail']);
$router->post('/admin/returns/action', [App\Controllers\Admin\ReturnsController::class, 'action']);

$router->get('/admin/cms', [App\Controllers\Admin\CmsController::class, 'index']);
$router->post('/admin/cms/save', [App\Controllers\Admin\CmsController::class, 'save']);
$router->get('/admin/reviews', [App\Controllers\Admin\ReviewsController::class, 'index']);
$router->post('/admin/reviews/action', [App\Controllers\Admin\ReviewsController::class, 'action']);
$router->get('/admin/cms/legal', [App\Controllers\Admin\CmsController::class, 'legal']);
$router->post('/admin/cms/legal', [App\Controllers\Admin\CmsController::class, 'saveLegal']);
$router->get('/admin/cms/terms', [App\Controllers\Admin\CmsController::class, 'terms']);
$router->post('/admin/cms/terms', [App\Controllers\Admin\CmsController::class, 'saveTerms']);
$router->get('/admin/media', [App\Controllers\Admin\MediaController::class, 'index']);
$router->post('/admin/media/upload', [App\Controllers\Admin\MediaController::class, 'upload']);
$router->get('/admin/media/file', [App\Controllers\Admin\MediaController::class, 'file']);
$router->get('/admin/quote-requests', [App\Controllers\Admin\QuoteRequestsController::class, 'index']);
$router->post('/admin/quote-requests/action', [App\Controllers\Admin\QuoteRequestsController::class, 'action']);
$router->get('/pagina', [App\Controllers\Public\CmsController::class, 'page']);
$router->get('/legal', [App\Controllers\Public\CmsController::class, 'legal']);
$router->get('/media', [App\Controllers\Public\CmsController::class, 'image']);
$router->get('/solicitar-cotizacion', [App\Controllers\Public\CmsController::class, 'requestForm']);
$router->post('/solicitar-cotizacion', [App\Controllers\Public\CmsController::class, 'receive']);
$router->post('/resenas', [App\Controllers\Public\CmsController::class, 'receiveReview']);
$router->post('/admin/media/arrange', [App\Controllers\Admin\MediaController::class, 'arrange']);
$router->get('/sitemap.xml', [App\Controllers\Public\CmsController::class, 'sitemap']);
$router->get('/admin/cms/settings', [App\Controllers\Admin\CmsController::class, 'settings']);
$router->get('/admin/privacy', [App\Controllers\Admin\CmsController::class, 'privacy']);
$router->post('/admin/privacy', [App\Controllers\Admin\CmsController::class, 'savePrivacy']);
$router->post('/admin/cms/settings', [App\Controllers\Admin\CmsController::class, 'configure']);

$router->get('/admin/quotes/intake', [App\Controllers\Admin\QuoteWorkflowsController::class, 'intake']);
$router->post('/admin/quotes/intake', [App\Controllers\Admin\QuoteWorkflowsController::class, 'receive']);
$router->get('/admin/quotes/workflow', [App\Controllers\Admin\QuoteWorkflowsController::class, 'show']);
$router->get('/admin/quotes/workflow/action', [App\Controllers\Admin\QuoteWorkflowsController::class, 'actionForm']);
$router->post('/admin/quotes/workflow/action', [App\Controllers\Admin\QuoteWorkflowsController::class, 'act']);
$router->get('/admin/quotes/workflow/prepare', [App\Controllers\Admin\QuoteWorkflowsController::class, 'prepareForm']);
$router->post('/admin/quotes/workflow/prepare', [App\Controllers\Admin\QuoteWorkflowsController::class, 'prepare']);

$router->get('/admin/quotes/action', [App\Controllers\Admin\QuotesController::class, 'actionForm']);
$router->get('/admin/reports', [App\Controllers\Admin\ReportsController::class, 'index']);
$router->get('/admin/reports/export', [App\Controllers\Admin\ReportsController::class, 'export']);
$router->get('/admin/products/import', [App\Controllers\Admin\ProductImportsController::class, 'form']);
$router->get('/admin/products/import/template', [App\Controllers\Admin\ProductImportsController::class, 'template']);
$router->post('/admin/products/import/preview', [App\Controllers\Admin\ProductImportsController::class, 'preview']);
$router->post('/admin/products/import/confirm', [App\Controllers\Admin\ProductImportsController::class, 'confirm']);
