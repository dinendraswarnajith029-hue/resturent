<?php
declare(strict_types=1);

function app_users(): array {
    return [
        'admin' => ['name' => 'Admin User', 'role' => 'admin', 'password' => 'admin123'],
        'cashier' => ['name' => 'Cashier User', 'role' => 'cashier', 'password' => 'cashier123'],
        'kitchen' => ['name' => 'Kitchen User', 'role' => 'kitchen', 'password' => 'kitchen123'],
        'customer' => ['name' => 'Customer User', 'role' => 'customer', 'password' => 'customer123'],
    ];
}

function app_stats(): array {
    return [
        ['label' => "Today's Sales", 'value' => 'Rs. 184,500', 'trend' => '+12.8%', 'tone' => 'success'],
        ['label' => "Today's Orders", 'value' => '126', 'trend' => '+8', 'tone' => 'info'],
        ['label' => 'Occupied Tables', 'value' => '18 / 26', 'trend' => 'Busy', 'tone' => 'warning'],
        ['label' => 'Estimated Profit', 'value' => 'Rs. 56,120', 'trend' => 'Cost-based', 'tone' => 'warning'],
    ];
}

function app_tables(): array {
    return [
        ['id' => 'T01', 'seats' => 4, 'status' => 'available', 'order' => '-'],
        ['id' => 'T05', 'seats' => 6, 'status' => 'occupied', 'order' => '#1025'],
        ['id' => 'T07', 'seats' => 4, 'status' => 'preparing', 'order' => '#1026'],
        ['id' => 'T09', 'seats' => 2, 'status' => 'ready', 'order' => '#1024'],
        ['id' => 'G01', 'seats' => 4, 'status' => 'reserved', 'order' => '#R203'],
        ['id' => 'F02', 'seats' => 8, 'status' => 'payment pending', 'order' => '#1044'],
    ];
}

function app_orders(): array {
    return [
        ['id' => '1026', 'table' => 'T11', 'source' => 'QR_CUSTOMER', 'status' => 'NEW', 'items' => 3, 'total' => 'Rs. 3,840'],
        ['id' => '1025', 'table' => 'T05', 'source' => 'CASHIER', 'status' => 'PREPARING', 'items' => 2, 'total' => 'Rs. 3,850'],
        ['id' => '1024', 'table' => 'Counter', 'source' => 'CASHIER', 'status' => 'READY', 'items' => 4, 'total' => 'Rs. 2,620'],
    ];
}

function app_menu_categories(): array {
    return ['All', 'Rice', 'Kottu', 'Noodles', 'Drinks', 'Desserts'];
}

function app_menu_items(): array {
    return [
        ['name' => 'Mongolian Fried Rice', 'price' => 'From Rs. 850', 'status' => 'Available', 'category' => 'Rice'],
        ['name' => 'Chicken Kottu', 'price' => 'From Rs. 980', 'status' => 'Available', 'category' => 'Kottu'],
        ['name' => 'Fresh Lime Soda', 'price' => 'From Rs. 240', 'status' => 'Available', 'category' => 'Drinks'],
        ['name' => 'Chocolate Brownie', 'price' => 'From Rs. 420', 'status' => 'Available', 'category' => 'Desserts'],
    ];
}

function app_reports(): array {
    return [
        'Daily Sales',
        'Weekly Sales',
        'Monthly Sales',
        'Cash Sales',
        'Card Sales',
        'Profit Report',
        'Product Sales',
        'Category Sales',
        'Cashier Report',
        'Table Report',
        'Audit Logs',
    ];
}

function app_role_label(string $role): string {
    return match ($role) {
        'admin' => 'Admin',
        'cashier' => 'Cashier',
        'kitchen' => 'Kitchen Staff',
        'customer' => 'Customer',
        default => ucfirst($role),
    };
}

function app_is_logged_in(): bool {
    return app_current_user()['role'] !== 'guest';
}

function app_current_user(): array {
    $guest = ['username' => 'guest', 'name' => 'Guest', 'role' => 'guest'];

    if (!isset($_SESSION['user'])) {
        return $guest;
    }

    $user = $_SESSION['user'];
    if (is_array($user)) {
        return [
            'username' => (string)($user['username'] ?? 'guest'),
            'name' => (string)($user['name'] ?? 'Guest'),
            'role' => (string)($user['role'] ?? 'guest'),
        ];
    }

    if (is_string($user) && $user !== '') {
        $users = app_users();
        if (isset($users[$user])) {
            return [
                'username' => $user,
                'name' => $users[$user]['name'],
                'role' => $users[$user]['role'],
            ];
        }
    }

    return $guest;
}

function app_login(string $username, string $password): bool {
    $users = app_users();
    if (!isset($users[$username])) {
        return false;
    }
    $user = $users[$username];
    if ($user['password'] !== $password) {
        return false;
    }
    $_SESSION['user'] = [
        'username' => $username,
        'name' => $user['name'],
        'role' => $user['role'],
    ];
    return true;
}

function app_logout(): void {
    unset($_SESSION['user']);
}

function app_role_allowed(array $roles): bool {
    $current = app_current_user()['role'] ?? DEFAULT_ROLE;
    return in_array($current, $roles, true);
}
