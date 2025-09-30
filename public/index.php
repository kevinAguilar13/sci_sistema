<?php
// public/index.php
session_start();

// --- MANEJO DE ACCIONES POST (Formularios) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    switch ($action) {
        case 'doLogin':
            require_once '../src/controllers/LoginController.php';
            handleLogin();
            break;
        // usuarios
        case 'createUser':
            require_once '../src/controllers/UserController.php';
            handleCreateUser();
            break;
        case 'updateUser':
            require_once '../src/controllers/UserController.php';
            handleUpdateUser();
            break;
        case 'deleteUser':
            require_once '../src/controllers/UserController.php';
            handleDeleteUser();
            break;
        // Productos ---
        case 'createProducto':
            require_once '../src/controllers/ProductoController.php';
            handleCreateProducto();
            break;
        case 'updateProducto':
            require_once '../src/controllers/ProductoController.php';
            handleUpdateProducto();
            break;
        case 'deleteProducto':
            require_once '../src/controllers/ProductoController.php';
            handleDeleteProducto();
            break;
        // Proveedores
        case 'createProveedor':
            require_once '../src/controllers/ProveedorController.php';
            handleCreateProveedor();
            break;
        case 'updateProveedor':
            require_once '../src/controllers/ProveedorController.php';
            handleUpdateProveedor();
            break;
        case 'deleteProveedor':
            require_once '../src/controllers/ProveedorController.php';
            handleDeleteProveedor();
            break;
            //compras
        case 'deleteCompra':
            require_once '../src/controllers/CompraController.php';
            handleDeleteCompra();
            break;
            //cotizacion
        case 'createSolicitud':
            require_once '../src/controllers/CotizacionController.php';
            handleCreateSolicitud();
            break;
        case 'deleteSolicitud':
            require_once '../src/controllers/CotizacionController.php';
            handleDeleteSolicitud();
            break;
    }
    exit(); 
}

// --- ROUTER PRINCIPAL (Navegación por GET) ---
$page = $_GET['page'] ?? null;

if ($page === 'logout') {
    require_once '../src/controllers/LogoutController.php';
    handleLogout();
    exit();
}
if ($page === 'ejecutar_scraper') {
    require_once '../src/core/scraper.php';
    $id_solicitud = $_GET['id'] ?? 0;
    if ($id_solicitud > 0) {
        ejecutarScraperParaSolicitud($id_solicitud);
    }
    // Reactivamos la redirección
    header('Location: index.php?page=cotizaciones');
    exit();
}

// Si no hay sesión, la única página que puede ver es el login.
if (!isset($_SESSION['user_id'])) {
    require_once '../src/views/login.php';
    exit();
}

// --- PREPARACIÓN DE DATOS Y CARGA DE VISTA (VERSIÓN UNIFICADA Y CORRECTA) ---

// 1. Definimos TODAS las páginas permitidas en una sola lista.
$allowed_pages = [
    'dashboard', 
    'cotizaciones', 
    'compras', 
    'productos', 
    'proveedores', 
    'usuarios', 
    'resultados_cotizacion', 
    'nueva_cotizacion'
];
$page = $_GET['page'] ?? 'dashboard';

// 2. Si la página solicitada no está en la lista, vamos al dashboard.
if (!in_array($page, $allowed_pages)) {
    $page = 'dashboard';
}

// 3. Verificamos los permisos para la página de usuarios.
if ($page === 'usuarios' && $_SESSION['user_rol'] !== 'administrador') {
    header('Location: index.php?page=dashboard');
    exit();
}

// 4. Preparamos los datos necesarios para la página que se va a mostrar.
switch ($page) {
    case 'usuarios':
        require_once '../src/controllers/UserController.php';
        $usuarios = prepareUserData(); // Preparamos la variable $usuarios para la vista
        break;
    
    // Para las páginas de cotizaciones, por ahora no se preparan datos.
    case 'cotizaciones':
    case 'resultados_cotizacion':
    case 'nueva_cotizacion':
        // No se necesita cargar datos por ahora
        break;
    
    // (Aquí añadiremos más 'case' para las otras páginas, como 'proveedores')
}
//----productos--
$data = []; // Variable para pasar datos a la vista
switch ($page) {
    case 'usuarios':
        require_once '../src/controllers/UserController.php';
        $data['usuarios'] = prepareUserData();
        break;
        //producto
    case 'productos':
        require_once '../src/controllers/ProductoController.php';
        $data = prepareProductoData(); // Preparamos productos y categorías
        break;
        //provedor
    case 'proveedores':
        require_once '../src/controllers/ProveedorController.php';
        $data = prepareProveedorData();
        break;
        //compras
        case 'compras':
        require_once '../src/controllers/CompraController.php';
        $data = prepareCompraData();
        break;
        //cotizacion
        case 'cotizaciones':
        require_once '../src/controllers/CotizacionController.php';
        $data = prepareCotizacionesData();
        break;
    case 'nueva_cotizacion':
        require_once '../src/controllers/CotizacionController.php';
        $data = prepareNuevaCotizacionData();
        break;
    case 'resultados_cotizacion':
        require_once '../src/controllers/CotizacionController.php';
        $data = prepareResultadosData();
        break;
}
// 5. Finalmente, cargamos la plantilla principal que usará los datos preparados.
require_once '../src/views/layout/template.php';