

<?php $__env->startSection('content'); ?>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5">
                <h1 class="display-4 fw-bold text-primary">Welcome to E-Commerce Shop</h1>
                <p class="lead">Discover amazing products at unbeatable prices</p>
                <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary btn-lg">Shop Now</a>
            </div>
        </div>
        <h2 class="h3 mb-4">Featured Products</h2>
        <div class="row g-4">
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-img-top position-relative overflow-hidden" style="height: 220px;">
                        <img src="<?php echo e(filter_var($product->image, FILTER_VALIDATE_URL) ? $product->image : asset('storage/' . $product->image)); ?>"
                             class="card-img-top w-100 h-100 object-fit-cover"
                             alt="<?php echo e($product->name); ?>">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-category text-muted small mb-1"><?php echo e($product->category ?? 'General'); ?></h6>
                        <h5 class="card-title"><?php echo e(Str::limit($product->name, 40)); ?></h5>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <h4 class="text-danger mb-0">$<?php echo e(number_format($product->price, 2)); ?></h4>
                            <div>
                                <?php if($product->stock > 0): ?>
                                    <span class="badge bg-success fs-6">In Stock (<?php echo e($product->stock); ?>)</span>
                                <?php else: ?>
                                    <span class="badge bg-danger fs-6">Out of Stock</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0 pt-0">
                        <div class="d-grid gap-2">
                            <a href="<?php echo e(route('products.show', $product)); ?>" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-eye me-1"></i>View Details
                            </a>
                            <?php if($product->stock > 0): ?>
                            
                            <form action="<?php echo e(route('cart.add', $product)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                    <i class="bi bi-cart-plus me-1"></i>Add to Cart
                                </button>
                            </form>
                            <?php else: ?>
                            <button class="btn btn-secondary btn-sm w-100" disabled>Out of Stock</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="text-center mt-5">
            <a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-primary btn-lg">
                View All Products <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ecommerce-laravel\resources\views/home/index.blade.php ENDPATH**/ ?>