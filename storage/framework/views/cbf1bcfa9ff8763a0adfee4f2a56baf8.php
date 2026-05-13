

<?php $__env->startSection('title', 'Products - E-Commerce Shop'); ?>

<?php $__env->startSection('content'); ?>
<div class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 mb-4">
                <h1 class="h2 mb-3">All Products</h1>
                <div class="row g-3">
                    <div class="col-md-4">
                        <form method="GET" action="<?php echo e(route('products.index')); ?>">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Search products..." value="<?php echo e($search ?? ''); ?>">
                                <button class="btn btn-primary" type="submit">
                                    <i class="bi bi-search"></i>
                                </button>
                                <button class="btn btn-outline-secondary" type="button" onclick="this.parentNode.querySelector('input[type=text]').value='';this.parentNode.submit();">
                                    Clear
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-4">
                        <form method="GET" action="<?php echo e(route('products.index')); ?>">
                            <input type="hidden" name="search" value="<?php echo e($search ?? ''); ?>">
                            <select name="category" class="form-select" onchange="this.form.submit()">
                                <option value="">All Categories</option>
                                <option value="Electronics" <?php echo e(($category ?? '') == 'Electronics' ? 'selected' : ''); ?>>Electronics</option>
                                <option value="Clothing" <?php echo e(($category ?? '') == 'Clothing' ? 'selected' : ''); ?>>Clothing</option>
                                <option value="Books" <?php echo e(($category ?? '') == 'Books' ? 'selected' : ''); ?>>Books</option>
                                <option value="Home" <?php echo e(($category ?? '') == 'Home' ? 'selected' : ''); ?>>Home & Garden</option>
                            </select>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-4">
            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-img-top position-relative overflow-hidden" style="height: 220px;">
                        <img src="<?php echo e(filter_var($product->image, FILTER_VALIDATE_URL) ? $product->image : asset('storage/' . $product->image)); ?>"
                             class="card-img-top w-100 h-100 object-fit-cover"
                             alt="<?php echo e($product->name); ?>">
                        <?php if($product->stock == 0): ?>
                            <div class="position-absolute top-0 start-0 bg-danger text-white px-2 py-1 small fw-bold">
                                Sold Out
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-category text-muted small mb-1"><?php echo e($product->category ?? 'General'); ?></h6>
                        <h5 class="card-title"><?php echo e(Str::limit($product->name, 50)); ?></h5>
                        <p class="card-text flex-grow-1"><?php echo e(Str::limit($product->description, 100)); ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="text-danger mb-0">$<?php echo e(number_format($product->price, 2)); ?></h4>
                            <span class="badge <?php echo e($product->stock > 0 ? 'bg-success' : 'bg-danger'); ?>">
                                <?php echo e($product->stock > 0 ? 'In Stock (' . $product->stock . ')' : 'Out of Stock'); ?>

                            </span>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0 pt-0">
                        <div class="d-flex gap-2 w-100">
                            <a href="<?php echo e(route('products.show', $product)); ?>" class="btn btn-outline-primary flex-fill">
                                <i class="bi bi-eye"></i> Details
                            </a>
                            <?php if($product->stock > 0): ?>
                                
                                <form action="<?php echo e(route('cart.add', $product)); ?>" method="POST" class="flex-fill">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bi bi-cart-plus"></i> Add to Cart
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-1 text-muted mb-4"></i>
                    <h3 class="text-muted">No products found</h3>
                    <p class="text-muted">Try adjusting your search or category filter.</p>
                    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary">Browse All Products</a>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <div class="row mt-5">
            <div class="col-12">
                <?php echo e($products->appends(request()->query())->links()); ?>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ecommerce-laravel\resources\views/products/index.blade.php ENDPATH**/ ?>