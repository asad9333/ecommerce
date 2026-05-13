

<?php $__env->startSection('title', 'Contacts & Messages'); ?>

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
            <i class="bi bi-chat-dots me-2 text-primary"></i>All Messages
            <span class="badge bg-secondary ms-1"><?php echo e($messages->count()); ?></span>
        </h5>
        <?php $unread = $messages->where('is_read', false)->count(); ?>
        <?php if($unread > 0): ?>
        <span class="badge bg-danger"><?php echo e($unread); ?> Unread</span>
        <?php endif; ?>
    </div>

    <div class="card-body p-0">
        <?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="p-4 border-bottom <?php echo e($message->is_read ? '' : 'bg-light'); ?>">
            <div class="d-flex justify-content-between align-items-start">
                <div class="d-flex gap-3">
                    
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0"
                         style="width:44px;height:44px;background:#2c3e50;font-size:0.9rem;">
                        <?php echo e(strtoupper(substr($message->customer_name ?? 'U', 0, 1))); ?>

                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="fw-semibold"><?php echo e($message->customer_name ?? 'Unknown'); ?></span>
                            <?php if(!$message->is_read): ?>
                            <span class="badge bg-danger" style="font-size:0.7rem;">NEW</span>
                            <?php endif; ?>
                            <span class="text-muted small">Order #<?php echo e($message->order_id); ?></span>
                        </div>
                        <?php if($message->customer_phone): ?>
                        <div class="text-muted small mb-1">
                            <i class="bi bi-telephone me-1"></i><?php echo e($message->customer_phone); ?>

                        </div>
                        <?php endif; ?>
                        <p class="mb-0 text-dark"><?php echo e($message->message); ?></p>
                    </div>
                </div>

                
                <div class="text-end flex-shrink-0 ms-3">
                    <div class="text-muted small mb-2">
                        <?php echo e($message->created_at->format('d M Y, h:i A')); ?>

                    </div>
                    <?php if(!$message->is_read): ?>
                    <form action="<?php echo e(route('admin.messages.markRead', $message)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>
                        <button type="submit" class="btn btn-sm btn-outline-success">
                            <i class="bi bi-check-lg me-1"></i>Mark Read
                        </button>
                    </form>
                    <?php else: ?>
                    <span class="text-success small">
                        <i class="bi bi-check-all me-1"></i>Read
                    </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-chat-dots display-4 d-block mb-2"></i>
            No messages yet.
        </div>
        <?php endif; ?>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ecommerce-laravel\resources\views/admin/contacts/index.blade.php ENDPATH**/ ?>