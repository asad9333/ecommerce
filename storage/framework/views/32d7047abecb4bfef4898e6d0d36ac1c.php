<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'E-Commerce Shop'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .cart-badge {
            position: absolute;
            top: -6px;
            right: -8px;
            font-size: 0.65rem;
            min-width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }
        .cart-icon-wrap {
            position: relative;
            display: inline-block;
        }
        .nav-link:hover .bi-cart3 {
            transform: scale(1.15);
        }
        .bi-cart3 {
            transition: transform 0.2s;
            font-size: 1.3rem;
        }
    </style>
</head>
<body>

    
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="<?php echo e(route('home')); ?>">
                <i class="bi bi-shop text-warning me-2"></i>E-Commerce Shop
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>"
                           href="<?php echo e(route('home')); ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('products.*') ? 'active' : ''); ?>"
                           href="<?php echo e(route('products.index')); ?>">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('contact.*') ? 'active' : ''); ?>"
                           href="<?php echo e(route('contact.index')); ?>">Contact</a>
                    </li>
                </ul>

                
                <ul class="navbar-nav align-items-center gap-2">

                    
                    <li class="nav-item">
                        <a class="nav-link px-2" href="<?php echo e(route('cart.index')); ?>" title="Cart">
                            <span class="cart-icon-wrap">
                                <i class="bi bi-cart3"></i>
                                <?php if(auth()->guard()->check()): ?>
                                    <?php
                                        $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity');
                                    ?>
                                    <?php if($cartCount > 0): ?>
                                    <span class="cart-badge bg-danger text-white"><?php echo e($cartCount); ?></span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </span>
                        </a>
                    </li>

                    
                    <?php if(auth()->guard()->check()): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-1"
                           href="#" role="button" data-bs-toggle="dropdown">
                            <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white"
                                 style="width:30px;height:30px;font-size:0.8rem;">
                                <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                            </div>
                            <?php echo e(auth()->user()->name); ?>

                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="<?php echo e(route('cart.index')); ?>">
                                    <i class="bi bi-cart me-2"></i>My Cart
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="<?php echo e(route('logout')); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('login')); ?>">
                            <i class="bi bi-person me-1"></i>Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-warning btn-sm fw-semibold" href="<?php echo e(route('register')); ?>">
                            Register
                        </a>
                    </li>
                    <?php endif; ?>

                </ul>
            </div>
        </div>
    </nav>

    
    <?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show mb-0 rounded-0" role="alert">
        <div class="container">
            <i class="bi bi-check-circle me-2"></i><?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show mb-0 rounded-0" role="alert">
        <div class="container">
            <i class="bi bi-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php endif; ?>

    
    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    
    <footer class="bg-dark text-light py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5 class="fw-bold"><i class="bi bi-shop text-warning me-2"></i>E-Commerce Shop</h5>
                    <p class="text-muted">Your trusted online store for quality products.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5 class="fw-bold">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo e(route('home')); ?>" class="text-muted text-decoration-none">Home</a></li>
                        <li><a href="<?php echo e(route('products.index')); ?>" class="text-muted text-decoration-none">Products</a></li>
                        <li><a href="<?php echo e(route('contact.index')); ?>" class="text-muted text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    <h5 class="fw-bold">Contact Info</h5>
                    <p class="text-muted"><i class="bi bi-telephone me-2"></i>+1 (555) 123-4567</p>
                    <p class="text-muted"><i class="bi bi-envelope me-2"></i>info@eshop.com</p>
                </div>
            </div>
            <hr class="border-secondary">
            <div class="text-center text-muted">
                <p class="mb-0">&copy; <?php echo e(date('Y')); ?> E-Commerce Shop. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\xampp\htdocs\ecommerce-laravel\resources\views/layouts/app.blade.php ENDPATH**/ ?>