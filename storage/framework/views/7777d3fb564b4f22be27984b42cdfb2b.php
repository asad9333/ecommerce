

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>


<div class="row g-4 mb-4">

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                     style="width:56px;height:56px;background:#e8f5e9;">
                    <i class="bi bi-cart-check-fill text-success fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Orders</div>
                    <div class="fw-bold fs-4"><?php echo e($totalOrders); ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                     style="width:56px;height:56px;background:#e3f2fd;">
                    <i class="bi bi-box-seam-fill text-primary fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Products</div>
                    <div class="fw-bold fs-4"><?php echo e($totalProducts); ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                     style="width:56px;height:56px;background:#f3e5f5;">
                    <i class="bi bi-people-fill text-purple fs-4" style="color:#9c27b0;"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Users</div>
                    <div class="fw-bold fs-4"><?php echo e($totalUsers); ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                     style="width:56px;height:56px;background:#fff8e1;">
                    <i class="bi bi-currency-dollar text-warning fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Revenue</div>
                    <div class="fw-bold fs-4">$<?php echo e(number_format($totalRevenue, 2)); ?></div>
                </div>
            </div>
        </div>
    </div>

</div>


<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-semibold"><i class="bi bi-clock-history me-2 text-primary"></i>Recent Orders</h5>
        <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-sm btn-outline-primary">
            View All <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="card-body p-0">
        <?php if($recentOrders->isEmpty()): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox display-4 d-block mb-2"></i>
            No orders yet.
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background:#f8f9fa;">
                    <tr>
                        <th class="px-4 py-3">Order ID</th>
                        <th class="py-3">Customer</th>
                        <th class="py-3">Total</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Date</th>
                        <th class="py-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="px-4 align-middle fw-semibold">#<?php echo e($order->id); ?></td>
                        <td class="align-middle"><?php echo e($order->user->name ?? 'N/A'); ?></td>
                        <td class="align-middle text-success fw-semibold">
                            $<?php echo e(number_format($order->total_price, 2)); ?>

                        </td>
                        <td class="align-middle">
                            <?php
                                $badge = match($order->status) {
                                    'pending'   => 'warning text-dark',
                                    'confirmed' => 'info text-dark',
                                    'shipped'   => 'primary',
                                    'delivered' => 'success',
                                    'cancelled' => 'danger',
                                    default     => 'secondary',
                                };
                            ?>
                            <span class="badge bg-<?php echo e($badge); ?>">
                                <?php echo e(ucfirst($order->status)); ?>

                            </span>
                        </td>
                        <td class="align-middle text-muted small">
                            <?php echo e($order->created_at->format('d M Y')); ?>

                        </td>
                        <td class="align-middle">
                            <a href="<?php echo e(route('admin.orders.show', $order->id)); ?>"
                               class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ecommerce-laravel\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>