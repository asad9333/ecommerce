

<?php $__env->startSection('title', 'Shopping Cart'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Home</a></li>
                        <li class="breadcrumb-item active">Cart</li>
                    </ol>
                </nav>
            </div>
        </div>
        
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(empty($items)): ?>
            <div class="text-center py-10">
                <i class="bi bi-cart-x display-1 text-muted mb-4"></i>
                <h3 class="text-muted mb-3">Your cart is empty</h3>
                <p class="text-muted mb-4">Add some products to get started</p>
                <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary btn-lg">
                    <i class="bi bi-shop me-2"></i>Continue Shopping
                </a>
            </div>
        <?php else: ?>
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="card shadow">
                        <div class="card-header bg-white border-0">
                            <h4 class="mb-0">
                                <i class="bi bi-cart3 text-primary me-2"></i>Shopping Cart (<?php echo e(count($items)); ?> items)
                            </h4>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Subtotal</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="<?php echo e($item->product->image ? asset('storage/' . $item->product->image) : 'https://picsum.photos/80/80?random=' . $item->product->id); ?>" class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;" alt="<?php echo e($item->product->name); ?>">
                                                    <div>
                                                        <h6 class="mb-1"><?php echo e($item->product->name); ?></h6>
                                                        <small class="text-muted"><?php echo e($item->product->category); ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>$<?php echo e(number_format($item->product->price, 2)); ?></td>
                                            <td>
                                                <form action="<?php echo e(route('cart.update')); ?>" method="POST" class="d-inline">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="product_id" value="<?php echo e($item->product->id); ?>">
                                                    <div class="input-group input-group-sm" style="width: 120px;">
                                                        <button class="btn btn-outline-secondary" type="button" onclick="this.parentNode.querySelector('input').stepDown()">
                                                            -
                                                        </button>
                                                        <input type="number" name="quantity" class="form-control text-center border-0 px-2" min="1" max="<?php echo e($item->product->stock); ?>" value="<?php echo e($item->quantity); ?>" style="height: 38px;">
                                                        <button class="btn btn-outline-secondary" type="button" onclick="this.parentNode.querySelector('input').stepUp()">
                                                            +
                                                        </button>
                                                    </div>
                                                    <button type="submit" class="btn btn-sm btn-primary mt-1">Update</button>
                                                </form>
                                            </td>
                                            <td class="fw-bold text-success">$<?php echo e(number_format($item->subtotal, 2)); ?></td>
                                            <td>
                                                <form action="<?php echo e(route('cart.remove')); ?>" method="POST" class="d-inline" onsubmit="return confirm('Remove <?php echo e($item->product->name); ?> from cart?')">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="product_id" value="<?php echo e($item->product->id); ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="bi bi-trash"></i> Remove
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer bg-light border-0">
                            <div class="row justify-content-end">
                                <div class="col-md-4">
                                    <div class="card bg-white shadow-sm">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>Total:</span>
                                                <span class="h4 mb-0 fw-bold text-success">$<?php echo e(number_format($total, 2)); ?></span>
                                            </div>
                                            <a href="<?php echo e(route('checkout.index')); ?>" class="btn btn-success btn-lg w-100">
                                                <i class="bi bi-credit-card me-2"></i>Proceed to Checkout
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ecommerce-laravel\resources\views/cart/index.blade.php ENDPATH**/ ?>