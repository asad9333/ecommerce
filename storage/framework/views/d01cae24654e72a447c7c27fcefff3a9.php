

<?php $__env->startSection('title', 'Products'); ?>

<?php $__env->startSection('content'); ?>


<?php if(session('success')): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle me-2"></i><?php echo e(session('success')); ?>

    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>


<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0">Total: <strong><?php echo e($products->count()); ?></strong> products</p>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#productModal" id="addProductBtn">
        <i class="bi bi-plus-lg me-2"></i>Add New Product
    </button>
</div>


<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <?php if($products->count() > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="productsTable">
                <thead style="background:#2c3e50; color:#fff;">
                    <tr>
                        <th class="px-3 py-3">#</th>
                        <th class="py-3">Image</th>
                        <th class="py-3">Name</th>
                        <th class="py-3">Category</th>
                        <th class="py-3">Price</th>
                        <th class="py-3">Stock</th>
                        <th class="py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="px-3 align-middle text-muted"><?php echo e($product->id); ?></td>
                        <td class="align-middle">
                            <img src="<?php echo e($product->image ? (filter_var($product->image, FILTER_VALIDATE_URL) ? $product->image : asset('storage/' . $product->image)) : asset('storage/products/default.png')); ?>"
                                 class="rounded"
                                 style="width:48px; height:48px; object-fit:cover;"
                                 alt="<?php echo e($product->name); ?>"
                                 onerror="this.src='https://ui-avatars.com/api/?name=<?php echo e(urlencode($product->name)); ?>&size=48&background=random'">
                        </td>
                        <td class="align-middle fw-semibold"><?php echo e(Str::limit($product->name, 35)); ?></td>
                        <td class="align-middle">
                            <span class="badge bg-secondary"><?php echo e($product->category ?? 'N/A'); ?></span>
                        </td>
                        <td class="align-middle fw-semibold text-success">$<?php echo e(number_format($product->price, 2)); ?></td>
                        <td class="align-middle">
                            <span class="badge fs-6
                                <?php echo e($product->stock > 10 ? 'bg-success' : ($product->stock > 0 ? 'bg-warning text-dark' : 'bg-danger')); ?>">
                                <?php echo e($product->stock); ?>

                            </span>
                        </td>
                        <td class="align-middle text-center">
                            <button class="btn btn-sm btn-outline-primary me-1 edit-product"
                                    data-id="<?php echo e($product->id); ?>"
                                    data-bs-toggle="modal"
                                    data-bs-target="#productModal"
                                    title="Edit">
                                <i class="bi bi-pencil-fill"></i>
                            </button>
                            <form action="<?php echo e(route('admin.products.destroy', $product)); ?>"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete <?php echo e(addslashes($product->name)); ?>?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-sm btn-outline-danger" type="submit" title="Delete">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-box-seam display-1 text-muted"></i>
            <h5 class="mt-3 text-muted">No Products Yet</h5>
            <p class="text-muted">Click "Add New Product" to get started.</p>
        </div>
        <?php endif; ?>
    </div>
</div>


<div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="max-height: 90vh; display: flex; flex-direction: column;">

            
            <div class="modal-header flex-shrink-0" style="background:#2c3e50;">
                <h5 class="modal-title text-white" id="modalTitle">
                    <i class="bi bi-plus-circle me-2"></i>Add Product
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="productForm" enctype="multipart/form-data" style="display: flex; flex-direction: column; flex: 1; overflow: hidden;">
                <?php echo csrf_field(); ?>

                
                <div class="modal-body flex-grow-1 overflow-auto">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="prod_name" class="form-control" placeholder="e.g. iPhone 15" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Category</label>
                            <input type="text" name="category" id="prod_category" class="form-control" placeholder="e.g. Electronics">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" id="prod_description" class="form-control" rows="3" placeholder="Product description..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Price <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="price" id="prod_price" step="0.01" min="0" class="form-control" placeholder="0.00" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Stock <span class="text-danger">*</span></label>
                            <input type="number" name="stock" id="prod_stock" class="form-control" min="0" placeholder="0" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Product Image</label>
                            <input type="file" name="image" id="prod_image" class="form-control" accept="image/*">
                            <div class="form-text"><i class="bi bi-info-circle me-1"></i>Recommended: 400×400px. Leave empty to keep existing image.</div>

                            
                            <div id="imagePreview" class="mt-2 d-none align-items-center gap-2" style="display:none;">
                                <img id="previewImg" src="" alt="Preview"
                                     class="rounded border"
                                     style="width:60px; height:60px; object-fit:cover; flex-shrink:0;">
                                <p id="currentImageLabel" class="text-muted small mb-0">Current Image</p>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="modal-footer flex-shrink-0">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">
                        <i class="bi bi-x me-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary px-4" id="submitBtn">
                        <i class="bi bi-check-lg me-1"></i>Save Product
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
$(document).ready(function () {

    let editingId = null;

    // Image preview when new file selected
    $('#prod_image').on('change', function () {
        let file = this.files[0];
        if (file) {
            let reader = new FileReader();
            reader.onload = function(e) {
                $('#previewImg').attr('src', e.target.result);
                $('#currentImageLabel').text('New Image');
                $('#imagePreview').removeClass('d-none').css('display', 'flex');
            };
            reader.readAsDataURL(file);
        } else {
            $('#imagePreview').addClass('d-none').css('display', 'none');
        }
    });

    // "Add New" button — reset form
    $('#addProductBtn').on('click', function () {
        editingId = null;
        $('#productForm')[0].reset();
        $('#imagePreview').addClass('d-none').css('display', 'none');
        $('#modalTitle').html('<i class="bi bi-plus-circle me-2"></i>Add Product');
        $('#submitBtn').html('<i class="bi bi-check-lg me-1"></i>Save Product').prop('disabled', false);
    });

    // Edit button — load product data
    $(document).on('click', '.edit-product', function () {
        editingId = $(this).data('id');
        $('#modalTitle').html('<i class="bi bi-pencil me-2"></i>Edit Product');
        $('#submitBtn').html('<i class="bi bi-check-lg me-1"></i>Update Product').prop('disabled', false);

        $.get('/admin/products/' + editingId + '/edit', function (data) {
            $('#productForm')[0].reset();
            $('#imagePreview').addClass('d-none').css('display', 'none');
            $('#prod_name').val(data.name);
            $('#prod_category').val(data.category);
            $('#prod_description').val(data.description);
            $('#prod_price').val(data.price);
            $('#prod_stock').val(data.stock);

            if (data.image) {
                let imgSrc = data.image.startsWith('http')
                    ? data.image
                    : '/storage/' + data.image;
                $('#previewImg').attr('src', imgSrc);
                $('#currentImageLabel').text('Current Image');
                $('#imagePreview').removeClass('d-none').css('display', 'flex');
            }
        });
    });

    // Reset modal fully on close
    $('#productModal').on('hidden.bs.modal', function () {
        editingId = null;
        $('#productForm')[0].reset();
        $('#imagePreview').addClass('d-none').css('display', 'none');
        $('#modalTitle').html('<i class="bi bi-plus-circle me-2"></i>Add Product');
        $('#submitBtn').html('<i class="bi bi-check-lg me-1"></i>Save Product').prop('disabled', false);
    });

    // Form submit
    $('#productForm').on('submit', function (e) {
        e.preventDefault();

        let url = editingId
            ? '<?php echo e(route("admin.products.update", ":id")); ?>'.replace(':id', editingId)
            : '<?php echo e(route("admin.products.store")); ?>';

        let formData = new FormData(this);
        if (editingId) formData.append('_method', 'PUT');

        $('#submitBtn').prop('disabled', true).html(
            '<span class="spinner-border spinner-border-sm me-1"></span>Saving...'
        );

        $.ajax({
            url: url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function () {
                $('#productModal').modal('hide');
                location.reload();
            },
            error: function (xhr) {
                $('#submitBtn').prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i>Save Product');
                let errors = xhr.responseJSON?.errors;
                if (errors) {
                    alert('Please fix:\n' + Object.values(errors).flat().join('\n'));
                } else {
                    alert('Something went wrong. Please try again.');
                }
            }
        });
    });

});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ecommerce-laravel\resources\views/admin/products/index.blade.php ENDPATH**/ ?>