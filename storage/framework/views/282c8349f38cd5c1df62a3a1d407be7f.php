

<?php $__env->startSection('title', 'Orders'); ?>

<?php $__env->startSection('content'); ?>

<?php if(session('success')): ?>
<div class="alert alert-success alert-dismissible fade show">
    <i class="bi bi-check-circle me-2"></i><?php echo e(session('success')); ?>

    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-cart-check me-2 text-primary"></i>All Orders
            <span class="badge bg-secondary ms-1"><?php echo e($orders->count()); ?></span>
        </h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead style="background:#f8f9fa;">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="py-3">Customer</th>
                    <th class="py-3">Total</th>
                    <th class="py-3">Status</th>
                    <th class="py-3">Address</th>
                    <th class="py-3">Date</th>
                    <th class="py-3">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="px-4 align-middle fw-semibold">#<?php echo e($order->id); ?></td>
                    <td class="align-middle"><?php echo e($order->user->name ?? 'Guest'); ?></td>
                    <td class="align-middle text-success fw-semibold">
                        $<?php echo e(number_format($order->total_price, 2)); ?>

                    </td>
                    <td class="align-middle">
                        <form action="<?php echo e(route('admin.orders.status', $order)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <select name="status" class="form-select form-select-sm" style="width:130px;" onchange="this.form.submit()">
                                <?php $__currentLoopData = ['pending','processing','shipped','delivered','cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($s); ?>" <?php echo e($order->status == $s ? 'selected' : ''); ?>>
                                    <?php echo e(ucfirst($s)); ?>

                                </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </form>
                    </td>
                    <td class="align-middle">
                        <small class="text-muted"><?php echo e(Str::limit($order->shipping_address, 30)); ?></small>
                    </td>
                    <td class="align-middle text-muted small">
                        <?php echo e($order->created_at->format('d M Y')); ?>

                    </td>
                    <td class="align-middle">
                        <a href="<?php echo e(route('admin.orders.items', $order)); ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-inbox display-4 d-block mb-2"></i>
                        No orders yet
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ecommerce-laravel\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>