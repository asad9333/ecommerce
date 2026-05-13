


<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <h2 class="fw-bold mb-4">🧾 Checkout</h2>

    <div class="row g-4">
        
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">Shipping Details</h5>

                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('checkout.placeOrder')); ?>" method="POST">
                        <?php echo csrf_field(); ?>

                        
                        <?php if(isset($buyNow) && $buyNow): ?>
                            <input type="hidden" name="buy_now_product_id" value="<?php echo e($product->id); ?>">
                            <input type="hidden" name="buy_now_quantity"   value="<?php echo e($quantity); ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Name</label>
                            <input type="text" name="name" class="form-control"
                                   value="<?php echo e(old('name', Auth::user()->name)); ?>"
                                   placeholder="Muhammad Ali" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Phone Number</label>
                            <input type="text" name="phone" class="form-control"
                                   value="<?php echo e(old('phone')); ?>"
                                   placeholder="+92 300 0000000" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Shipping Address</label>
                            <textarea name="shipping_address" class="form-control" rows="3"
                                      placeholder="House #, Street, City, Province" required><?php echo e(old('shipping_address')); ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            ✅ Place Order
                        </button>
                    </form>
                </div>
            </div>
        </div>

        
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">Order Summary</h5>

                    <?php if(isset($buyNow) && $buyNow): ?>
                        
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <p class="mb-0 fw-semibold"><?php echo e($product->name); ?></p>
                                <small class="text-muted">Qty: <?php echo e($quantity); ?></small>
                            </div>
                            <span class="text-success fw-bold">
                                $<?php echo e(number_format($product->price * $quantity, 2)); ?>

                            </span>
                        </div>
                    <?php else: ?>
                        
                        <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <p class="mb-0 fw-semibold"><?php echo e($item->product->name); ?></p>
                                    <small class="text-muted">Qty: <?php echo e($item->quantity); ?></small>
                                </div>
                                <span class="text-success fw-bold">
                                    $<?php echo e(number_format($item->product->price * $item->quantity, 2)); ?>

                                </span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>

                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total</span>
                        <span class="text-success">$<?php echo e(number_format($total, 2)); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ecommerce-laravel\resources\views/checkout.blade.php ENDPATH**/ ?>