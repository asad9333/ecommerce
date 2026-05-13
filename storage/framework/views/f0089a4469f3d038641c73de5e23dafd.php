<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin - E-Commerce Shop'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── Wrapper ── */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* ── Sidebar ── */
        .sidebar {
            width: 250px;
            min-width: 250px;
            min-height: 100vh;
            background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            border-radius: 6px;
            margin: 2px 0;
            padding: 8px 12px;
            transition: all 0.2s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background-color: rgba(255,255,255,0.15);
        }

        .sidebar .brand-link {
            color: #fff;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.1rem;
        }

        /* ── Main Content ── */
        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 24px;
            min-height: 100vh;
            background-color: #f8f9fa;
            width: calc(100% - 250px);
        }

        /* ── Top Bar ── */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid #dee2e6;
        }

        .top-bar h1 {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
            color: #2c3e50;
        }

        /* ── Logout button style ── */
        .logout-btn {
            color: rgba(255,255,255,0.8) !important;
            border: none;
            background: transparent;
            width: 100%;
            text-align: left;
            padding: 8px 12px;
            border-radius: 6px;
            transition: all 0.2s;
            cursor: pointer;
        }

        .logout-btn:hover {
            color: #fff !important;
            background-color: rgba(255,255,255,0.15);
        }
    </style>
</head>
<body>

<?php if(session('admin_id')): ?>

<div class="admin-wrapper">

    
    <div class="sidebar d-flex flex-column p-3 text-white">
        <a class="brand-link mb-4 d-block" href="<?php echo e(route('admin.dashboard')); ?>">
            <i class="bi bi-shop me-2"></i>Admin Panel
        </a>

        <nav class="nav nav-pills flex-column flex-grow-1">
            <a class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>"
               href="<?php echo e(route('admin.dashboard')); ?>">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>
            <a class="nav-link <?php echo e(request()->routeIs('admin.products.*') ? 'active' : ''); ?>"
               href="<?php echo e(route('admin.products.index')); ?>">
                <i class="bi bi-box-seam me-2"></i>Products
            </a>
            <a class="nav-link <?php echo e(request()->routeIs('admin.orders.*') ? 'active' : ''); ?>"
               href="<?php echo e(route('admin.orders.index')); ?>">
                <i class="bi bi-cart-check me-2"></i>Orders
            </a>
            <a class="nav-link <?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>"
               href="<?php echo e(route('admin.users.index')); ?>">
                <i class="bi bi-people me-2"></i>Users
            </a>
            <a class="nav-link <?php echo e(request()->routeIs('admin.admins.*') ? 'active' : ''); ?>"
               href="<?php echo e(route('admin.admins.index')); ?>">
                <i class="bi bi-person-badge me-2"></i>Admins
            </a>
            <a class="nav-link <?php echo e(request()->routeIs('admin.contacts.*') ? 'active' : ''); ?>"
               href="<?php echo e(route('admin.contacts.index')); ?>">
                <i class="bi bi-chat-dots me-2"></i>Contacts
            </a>
        </nav>

        <div class="mt-auto">
            <hr style="border-color: rgba(255,255,255,0.2);">
            <form action="<?php echo e(route('admin.logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="logout-btn">
                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                </button>
            </form>
        </div>
    </div>

    
    <div class="main-content">
        <div class="top-bar">
            <h1><?php echo $__env->yieldContent('title'); ?></h1>
            <span class="text-muted">
                Welcome, <strong><?php echo e(session('admin_name')); ?></strong>
            </span>
        </div>

        
        <?php echo $__env->yieldContent('content'); ?>
    </div>

</div>

<?php else: ?>

<div class="container-fluid bg-light min-vh-100">
    <?php echo $__env->yieldContent('content'); ?>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\xampp\htdocs\ecommerce-laravel\resources\views/layouts/admin.blade.php ENDPATH**/ ?>