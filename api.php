<?php
require_once 'config.php';
require_once 'auth.php';
require_once 'products.php';
require_once 'cart.php';
require_once 'orders.php';
require_once 'Categories.php';
require_once 'users';
header("Content-Type: application/json");

// Initialize classes
$auth = new Auth();
$product = new Product();
$cart = new Cart();
$order = new Order();

// Get request method and path
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = str_replace('/kidsmart/api.php', '', $path); // Adjust based on your actual path

// Get input data
$input = json_decode(file_get_contents('php://input'), true);
if(!$input) {
    $input = $_POST;
}

// Helper function to send JSON response
function sendResponse($status, $data) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

// API Routing
switch($path) {
    // Authentication endpoints
    case '/register':
        if($method == 'POST') {
            $result = $auth->register(
                $input['name'],
                $input['email'],
                $input['password'],
                $input['role'] ?? 'customer',
                $input['phone'] ?? null,
                $input['address'] ?? null
            );
            sendResponse($result['success'] ? 201 : 400, $result);
        }
        break;
        
    case '/login':
        if($method == 'POST') {
            $result = $auth->login($input['email'], $input['password']);
            sendResponse($result['success'] ? 200 : 401, $result);
        }
        break;
        
    case '/logout':
        if($method == 'POST') {
            $result = $auth->logout();
            sendResponse(200, $result);
        }
        break;
        
    case '/user':
        if($method == 'GET') {
            $user = $auth->getCurrentUser();
            sendResponse($user ? 200 : 401, ['user' => $user]);
        }
        break;
        
    // Product endpoints
    case '/products':
        if($method == 'GET') {
            $limit = $_GET['limit'] ?? null;
            $offset = $_GET['offset'] ?? null;
            $category_id = $_GET['category_id'] ?? null;
            $search = $_GET['search'] ?? null;
            
            $products = $product->getAllProducts($limit, $offset, $category_id, $search);
            sendResponse(200, ['products' => $products]);
        }
        break;
        
    case '/products/featured':
        if($method == 'GET') {
            $products = $product->getAllProducts(8, 0, null, null);
            sendResponse(200, ['products' => $products]);
        }
        break;
        
    case preg_match('/\/products\/(\d+)/', $path, $matches) ? true : false:
        $product_id = $matches[1];
        
        if($method == 'GET') {
            $product_data = $product->getProductById($product_id);
            sendResponse($product_data ? 200 : 404, ['product' => $product_data]);
        }
        break;
        
    // Cart endpoints
    case '/cart':
        $user_id = $auth->isLoggedIn() ? $_SESSION['user_id'] : null;
        $session_id = session_id();
        
        if($method == 'GET') {
            $cart_data = $cart->getCart($user_id, $session_id);
            sendResponse(200, $cart_data);
        }
        break;
        
    case '/cart/add':
        if($method == 'POST') {
            $user_id = $auth->isLoggedIn() ? $_SESSION['user_id'] : null;
            $session_id = session_id();
            
            $result = $cart->addToCart(
                $input['product_id'],
                $input['quantity'] ?? 1,
                $input['attributes'] ?? [],
                $user_id,
                $session_id
            );
            sendResponse($result['success'] ? 200 : 400, $result);
        }
        break;
        
    case '/cart/update':
        if($method == 'POST') {
            $user_id = $auth->isLoggedIn() ? $_SESSION['user_id'] : null;
            $session_id = session_id();
            
            $result = $cart->updateCartItem(
                $input['item_id'],
                $input['quantity'],
                $user_id,
                $session_id
            );
            sendResponse($result['success'] ? 200 : 400, $result);
        }
        break;
        
    case '/cart/remove':
        if($method == 'POST') {
            $user_id = $auth->isLoggedIn() ? $_SESSION['user_id'] : null;
            $session_id = session_id();
            
            $result = $cart->removeFromCart(
                $input['item_id'],
                $user_id,
                $session_id
            );
            sendResponse($result['success'] ? 200 : 400, $result);
        }
        break;
        
    case '/cart/clear':
        if($method == 'POST') {
            $user_id = $auth->isLoggedIn() ? $_SESSION['user_id'] : null;
            $session_id = session_id();
            
            $result = $cart->clearCart($user_id, $session_id);
            sendResponse($result['success'] ? 200 : 400, $result);
        }
        break;
        
    case '/cart/merge':
        if($method == 'POST' && $auth->isLoggedIn()) {
            $session_id = $input['session_id'] ?? session_id();
            $result = $cart->mergeCarts($_SESSION['user_id'], $session_id);
            sendResponse($result['success'] ? 200 : 400, $result);
        }
        break;
        
    // Order endpoints
    case '/orders':
        if($method == 'POST' && $auth->isLoggedIn()) {
            // Get cart items
            $cart_data = $cart->getCart($_SESSION['user_id'], null);
            
            if(count($cart_data['items']) == 0) {
                sendResponse(400, ['success' => false, 'message' => 'Cart is empty']);
            }
            
            // Process order
            $result = $order->processOrder(
                $_SESSION['user_id'],
                $cart_data['items'],
                $input['billing_address'],
                $input['shipping_address'],
                $input['payment_method'],
                $input['notes'] ?? null
            );
            
            if($result['success']) {
                // Clear cart after successful order
                $cart->clearCart($_SESSION['user_id'], null);
            }
            
            sendResponse($result['success'] ? 201 : 400, $result);
        }
        
        if($method == 'GET' && $auth->isLoggedIn()) {
            $limit = $_GET['limit'] ?? null;
            $offset = $_GET['offset'] ?? null;
            
            $orders = $order->getUserOrders($_SESSION['user_id'], $limit, $offset);
            sendResponse(200, ['orders' => $orders]);
        }
        break;
        
    case preg_match('/\/orders\/(\d+)/', $path, $matches) ? true : false:
        $order_id = $matches[1];
        
        if($method == 'GET') {
            $user_id = $auth->isLoggedIn() ? $_SESSION['user_id'] : null;
            $order_data = $order->getOrder($order_id, $user_id);
            sendResponse($order_data ? 200 : 404, ['order' => $order_data]);
        }
        break;
        
    // Admin endpoints (protected by role)
    case '/admin/products':
        if($method == 'POST' && $auth->isLoggedIn() && $_SESSION['user_role'] == 'admin') {
            $result = $product->addProduct($input);
            sendResponse($result['success'] ? 201 : 400, $result);
        }
        break;
        
    case preg_match('/\/admin\/products\/(\d+)/', $path, $matches) ? true : false:
        $product_id = $matches[1];
        
        if($method == 'PUT' && $auth->isLoggedIn() && $_SESSION['user_role'] == 'admin') {
            $result = $product->updateProduct($product_id, $input);
            sendResponse($result['success'] ? 200 : 400, $result);
        }
        
        if($method == 'DELETE' && $auth->isLoggedIn() && $_SESSION['user_role'] == 'admin') {
            $result = $product->deleteProduct($product_id);
            sendResponse($result['success'] ? 200 : 400, $result);
        }
        break;
        
    case preg_match('/\/admin\/orders\/(\d+)\/status/', $path, $matches) ? true : false:
        $order_id = $matches[1];
        
        if($method == 'PUT' && $auth->isLoggedIn() && $_SESSION['user_role'] == 'admin') {
            $result = $order->updateOrderStatus($order_id, $input['status']);
            sendResponse($result['success'] ? 200 : 400, $result);
        }
        break;
        
    case preg_match('/\/admin\/orders\/(\d+)\/ship/', $path, $matches) ? true : false:
        $order_id = $matches[1];
        
        if($method == 'POST' && $auth->isLoggedIn() && $_SESSION['user_role'] == 'admin') {
            $result = $order->addShippingInfo(
                $order_id,
                $input['carrier'],
                $input['tracking_number'],
                $input['estimated_delivery']
            );
            sendResponse($result['success'] ? 200 : 400, $result);
        }
        break;
        
    default:
        sendResponse(404, ['error' => 'Endpoint not found']);
}

sendResponse(400, ['error' => 'Invalid request']);
?>