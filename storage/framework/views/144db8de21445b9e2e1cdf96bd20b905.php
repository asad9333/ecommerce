


<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row">
        
        <div class="col-md-5">
            <?php if($product->image): ?>
                <img src="<?php echo e(asset('storage/' . $product->image)); ?>"
                     class="img-fluid rounded shadow"
                     alt="<?php echo e($product->name); ?>">
            <?php else: ?>
                <div class="bg-secondary d-flex align-items-center justify-content-center rounded"
                     style="height:350px; color:#fff; font-size:1.2rem;">
                    No Image
                </div>
            <?php endif; ?>
        </div>

        
        <div class="col-md-7">
            <h2 class="fw-bold"><?php echo e($product->name); ?></h2>
            <p class="text-muted"><?php echo e($product->description); ?></p>
            <h4 class="text-success fw-bold">$<?php echo e(number_format($product->price, 2)); ?></h4>
            <p>Category: <strong><?php echo e($product->category ?? 'N/A'); ?></strong></p>

            <hr>

            
            <form action="<?php echo e(route('cart.add', $product->id)); ?>" method="POST" class="d-inline">
                <?php echo csrf_field(); ?>
                <div class="d-flex align-items-center gap-2 mb-3">
                    <label class="fw-semibold">Quantity:</label>
                    <div class="input-group" style="width: 140px;">
                        <button type="button" class="btn btn-outline-secondary"
                            onclick="changeQty(-1)">−</button>
                        <input type="number" id="qty-cart" name="quantity"
                               value="1" min="1" class="form-control text-center">
                        <button type="button" class="btn btn-outline-secondary"
                            onclick="changeQty(1)">+</button>
                    </div>
                </div>
                <button type="submit" class="btn btn-success btn-lg me-2">
                    🛒 Add to Cart
                </button>
            </form>

            
            <form action="<?php echo e(route('checkout.buyNow', $product->id)); ?>" method="POST" class="d-inline">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="quantity" id="qty-buynow" value="1">
                <button type="submit" class="btn btn-primary btn-lg">
                    ⚡ Buy Now
                </button>
            </form>

            
            <div class="mt-3">
                <a href="<?php echo e(route('cart.index')); ?>" class="btn btn-outline-secondary">
                    🛍️ View Cart
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    function changeQty(delta) {
        const cartInput   = document.getElementById('qty-cart');
        const buyInput    = document.getElementById('qty-buynow');
        let val = parseInt(cartInput.value) + delta;
        if (val < 1) val = 1;
        cartInput.value = val;
        buyInput.value  = val;
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ecommerce-laravel\resources\views/products/show.blade.php ENDPATH**/ ?>