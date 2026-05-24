<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>TaskFlow | Task Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f4f6f9; color: #1a1a2e; }
        
        /* Navbar */
        .navbar { background: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.04); padding: 1rem 0; }
        .navbar-brand { font-weight: 700; font-size: 1.3rem; color: #0f172a; letter-spacing: -0.3px; }
        .navbar-brand i { color: #4361ee; margin-right: 8px; }
        
        /* Cards */
        .stat-card { background: white; border-radius: 20px; padding: 1.2rem; box-shadow: 0 1px 2px rgba(0,0,0,0.03), 0 1px 6px -1px rgba(0,0,0,0.02); border: 1px solid #eef2f6; transition: all 0.2s; }
        .stat-card:hover { border-color: #dce4ec; box-shadow: 0 4px 12px rgba(0,0,0,0.04); }
        .stat-label { font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; margin-bottom: 0.5rem; }
        .stat-value { font-size: 1.8rem; font-weight: 700; color: #0f172a; }
        
        /* Filter Bar */
        .filter-bar { background: white; border-radius: 16px; padding: 1rem 1.25rem; margin-bottom: 2rem; border: 1px solid #eef2f6; }
        .form-label { font-size: 0.7rem; font-weight: 600; color: #64748b; margin-bottom: 0.25rem; text-transform: uppercase; letter-spacing: 0.3px; }
        .form-select, .form-control { border-radius: 12px; border-color: #e2e8f0; font-size: 0.85rem; padding: 0.5rem 0.75rem; background: #ffffff; }
        .form-select:focus, .form-control:focus { border-color: #4361ee; box-shadow: 0 0 0 3px rgba(67,97,238,0.1); }
        
        /* Section Headers */
        .section-header { margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid #eef2f6; display: flex; align-items: center; gap: 8px; }
        .section-header i { font-size: 1rem; }
        .section-header span { font-weight: 600; font-size: 0.95rem; }
        .pending-header i, .pending-header span { color: #f59e0b; }
        .completed-header i, .completed-header span { color: #10b981; }
        .badge-count { background: #f1f5f9; padding: 2px 10px; border-radius: 30px; font-size: 0.7rem; font-weight: 600; margin-left: 10px; }
        
        /* Tables */
        .task-table { background: white; border-radius: 20px; overflow: hidden; border: 1px solid #eef2f6; width: 100%; }
        .task-table thead th { background: #fafbfc; padding: 14px 16px; font-size: 0.7rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid #eef2f6; }
        .task-table tbody td { padding: 14px 16px; font-size: 0.85rem; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }
        .task-table tbody tr:hover { background: #fafbfc; }
        
        /* Badges */
        .badge-cat { background: #f1f5f9; padding: 4px 12px; border-radius: 30px; font-size: 0.7rem; font-weight: 500; color: #475569; }
        .badge-overdue { background: #fef2f2; color: #dc2626; padding: 4px 10px; border-radius: 30px; font-size: 0.65rem; font-weight: 600; margin-left: 8px; }
        .task-title { font-weight: 600; color: #0f172a; }
        .task-title.completed { text-decoration: line-through; color: #94a3b8; font-weight: 400; }
        .task-desc { color: #64748b; font-size: 0.75rem; margin-top: 4px; }
        
        /* Action Buttons */
        .action-group { display: flex; gap: 8px; }
        .action-btn { min-width: 80px; padding: 6px 12px; border-radius: 10px; font-size: 0.7rem; font-weight: 500; border: none; cursor: pointer; transition: all 0.2s; }
        .btn-complete { background: #e6f4ea; color: #137333; border: 1px solid #ceead6; }
        .btn-complete:hover { background: #ceead6; transform: translateY(-1px); }
        .btn-delete { background: #fef2f2; color: #b91c1c; border: 1px solid #fce4e4; }
        .btn-delete:hover { background: #fce4e4; transform: translateY(-1px); }
        .btn-undo { background: #fff3e0; color: #c45c00; border: 1px solid #ffe0b2; }
        .btn-undo:hover { background: #ffe0b2; transform: translateY(-1px); }
        .btn-primary { background: #4361ee; border: none; border-radius: 12px; padding: 8px 20px; font-size: 0.8rem; font-weight: 500; transition: all 0.2s; }
        .btn-primary:hover { background: #334bcb; transform: translateY(-1px); }
        .btn-secondary { background: #f1f5f9; border: none; border-radius: 12px; padding: 8px 20px; font-size: 0.8rem; font-weight: 500; color: #475569; }
        .btn-secondary:hover { background: #e2e8f0; }
        
        /* Modal */
        .modal-content { border: none; border-radius: 24px; overflow: hidden; }
        .modal-header { border-bottom: 1px solid #eef2f6; padding: 1.2rem 1.5rem; background: #fafbfc; }
        .modal-header .modal-title { font-weight: 600; font-size: 1rem; }
        .modal-body { padding: 1.5rem; }
        .modal-footer { border-top: 1px solid #eef2f6; padding: 1rem 1.5rem; background: #fafbfc; justify-content: center; gap: 12px; }
        .modal-icon { width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; }
        .modal-icon-success { background: #e6f4ea; color: #137333; }
        .modal-icon-warning { background: #fef3c7; color: #f59e0b; }
        .modal-icon-danger { background: #fef2f2; color: #dc2626; }
        .modal-icon i { font-size: 1.5rem; }
        .modal-message { text-align: center; }
        .modal-message h5 { font-weight: 600; margin-bottom: 0.5rem; font-size: 1rem; }
        .modal-message p { color: #64748b; font-size: 0.8rem; margin-bottom: 0; }
        .task-name-highlight { background: #f1f5f9; padding: 2px 8px; border-radius: 8px; font-weight: 500; }
        .btn-modal-confirm { background: #4361ee; border: none; border-radius: 12px; padding: 8px 20px; font-size: 0.8rem; font-weight: 500; color: white; }
        .btn-modal-confirm:hover { background: #334bcb; }
        .btn-modal-cancel { background: #f1f5f9; border: none; border-radius: 12px; padding: 8px 20px; font-size: 0.8rem; font-weight: 500; color: #475569; }
        .btn-modal-cancel:hover { background: #e2e8f0; }
        .btn-modal-delete { background: #dc2626; border: none; border-radius: 12px; padding: 8px 20px; font-size: 0.8rem; font-weight: 500; color: white; }
        .btn-modal-delete:hover { background: #b91c1c; }
        
        /* Empty State */
        .empty-state { text-align: center; padding: 3rem; background: #fafbfc; border-radius: 20px; border: 1px solid #eef2f6; color: #94a3b8; }
        .empty-state i { font-size: 2.5rem; margin-bottom: 1rem; opacity: 0.5; }
        
        /* Add Category Button */
        .input-group-btn .btn { border-radius: 0 12px 12px 0; background: #f8fafc; border-color: #e2e8f0; color: #4361ee; }
        .input-group-btn .btn:hover { background: #eff3f6; }
        
        hr { margin: 2rem 0; border-color: #eef2f6; }
        .text-muted-small { font-size: 0.7rem; color: #94a3b8; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <span class="navbar-brand"><i class="fas fa-tasks"></i> TaskFlow</span>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" style="border-radius: 14px; background: #e6f4ea; border: none; color: #137333;">
                <i class="fas fa-check-circle me-2"></i> <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <!-- MODAL: COMPLETE -->
    <div class="modal fade" id="completeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 360px;">
            <div class="modal-content">
                <div class="modal-body" style="padding: 1.5rem;">
                    <div class="modal-icon modal-icon-success"><i class="fas fa-check-circle"></i></div>
                    <div class="modal-message">
                        <h5>Complete Task</h5>
                        <p>Mark <span id="completeTaskTitle" class="task-name-highlight"></span> as completed?</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn-modal-confirm" id="confirmCompleteBtn">Complete</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL: UNDO -->
    <div class="modal fade" id="undoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 360px;">
            <div class="modal-content">
                <div class="modal-body" style="padding: 1.5rem;">
                    <div class="modal-icon modal-icon-warning"><i class="fas fa-undo-alt"></i></div>
                    <div class="modal-message">
                        <h5>Undo Task</h5>
                        <p>Move <span id="undoTaskTitle" class="task-name-highlight"></span> back to pending?</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn-modal-confirm" id="confirmUndoBtn">Undo</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL: DELETE -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 360px;">
            <div class="modal-content">
                <div class="modal-body" style="padding: 1.5rem;">
                    <div class="modal-icon modal-icon-danger"><i class="fas fa-trash-alt"></i></div>
                    <div class="modal-message">
                        <h5>Delete Task</h5>
                        <p>Permanently delete <span id="deleteTaskTitle" class="task-name-highlight"></span>?</p>
                        <p class="text-muted-small mt-2"><i class="fas fa-exclamation-triangle me-1"></i> This action cannot be undone.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn-modal-delete" id="confirmDeleteBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL: ADD CATEGORY -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 360px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-tag me-2" style="color: #4361ee;"></i>Add New Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" id="newCategoryName" class="form-control" placeholder="e.g., Meeting, Urgent, Design" autocomplete="off">
                        <div id="categoryError" class="text-danger" style="font-size: 0.7rem; display: none; margin-top: 5px;">Please enter a category name.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn-modal-confirm" id="saveCategoryBtn">Save Category</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let pendingForm = null;
        let completeModal, undoModal, deleteModal, categoryModal;
        
        function showCompleteModal(id, title, form) { pendingForm = form; document.getElementById('completeTaskTitle').innerText = title; if (!completeModal) completeModal = new bootstrap.Modal(document.getElementById('completeModal')); completeModal.show(); }
        function showUndoModal(id, title, form) { pendingForm = form; document.getElementById('undoTaskTitle').innerText = title; if (!undoModal) undoModal = new bootstrap.Modal(document.getElementById('undoModal')); undoModal.show(); }
        function showDeleteModal(id, title, form) { pendingForm = form; document.getElementById('deleteTaskTitle').innerText = title; if (!deleteModal) deleteModal = new bootstrap.Modal(document.getElementById('deleteModal')); deleteModal.show(); }
        
        document.getElementById('confirmCompleteBtn')?.addEventListener('click', () => { if (pendingForm) { pendingForm.submit(); pendingForm = null; } if (completeModal) completeModal.hide(); });
        document.getElementById('confirmUndoBtn')?.addEventListener('click', () => { if (pendingForm) { pendingForm.submit(); pendingForm = null; } if (undoModal) undoModal.hide(); });
        document.getElementById('confirmDeleteBtn')?.addEventListener('click', () => { if (pendingForm) { pendingForm.submit(); pendingForm = null; } if (deleteModal) deleteModal.hide(); });
        
// Add Category AJAX - FIXED
document.getElementById('saveCategoryBtn')?.addEventListener('click', function() {
    let categoryName = document.getElementById('newCategoryName').value.trim();
    let errorDiv = document.getElementById('categoryError');
    
    if (categoryName === '') {
        errorDiv.style.display = 'block';
        return;
    }
    errorDiv.style.display = 'none';
    
    let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    fetch('/categories', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ name: categoryName })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success === true) {
            let newId = data.category.id;
            let newName = data.category.name;
            
            let select = document.getElementById('category_id');
            let option = document.createElement('option');
            option.value = newId;
            option.text = newName;
            option.selected = true;
            select.appendChild(option);
            
            document.getElementById('newCategoryName').value = '';
            let modalEl = bootstrap.Modal.getInstance(document.getElementById('addCategoryModal'));
            modalEl.hide();
            
            // FIXED: Hanapin ang tamang container para sa alert message
            let container = document.querySelector('.container');
            let alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success alert-dismissible fade show';
            alertDiv.style.borderRadius = '14px';
            alertDiv.innerHTML = '<i class="fas fa-check-circle me-2"></i> Category "' + categoryName + '" added successfully!<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
            
            // Insert sa first child ng container
            let firstChild = container.firstChild;
            if (firstChild) {
                container.insertBefore(alertDiv, firstChild);
            } else {
                container.appendChild(alertDiv);
            }
            
            setTimeout(() => alertDiv.remove(), 3000);
        } else {
            throw new Error('Server returned success=false');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error adding category: ' + error.message);
    });
});
        document.getElementById('newCategoryName')?.addEventListener('input', () => { document.getElementById('categoryError').style.display = 'none'; });
    </script>
</body>
</html><?php /**PATH C:\Users\Novito\task-management-system\resources\views/layouts/app.blade.php ENDPATH**/ ?>