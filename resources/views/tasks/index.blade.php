@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 style="font-weight: 700;">My Tasks</h4><p style="color: #64748b; font-size: 0.8rem;">Organize, track, and complete your daily objectives</p></div>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary"><i class="fas fa-plus me-2"></i>New Task</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6"><div class="stat-card"><div class="stat-label">Total</div><div class="stat-value">{{ $pendingTasks->count() + $completedTasks->count() }}</div></div></div>
    <div class="col-md-3 col-6"><div class="stat-card"><div class="stat-label">Pending</div><div class="stat-value" style="color:#f59e0b;">{{ $pendingTasks->count() }}</div></div></div>
    <div class="col-md-3 col-6"><div class="stat-card"><div class="stat-label">Completed</div><div class="stat-value" style="color:#10b981;">{{ $completedTasks->count() }}</div></div></div>
    <div class="col-md-3 col-6"><div class="stat-card"><div class="stat-label">Overdue</div><div class="stat-value" style="color:#dc2626;">{{ $pendingTasks->filter(fn($t)=>$t->isOverdue())->count() }}</div></div></div>
</div>

<div class="filter-bar">
    <div class="row g-3 align-items-end">
        <div class="col-md-5"><label class="form-label"><i class="fas fa-tag me-1"></i>Category</label><select id="categoryFilter" class="form-select"><option value="all">All Categories</option>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
        <div class="col-md-5"><label class="form-label"><i class="fas fa-sort me-1"></i>Sort by Due Date</label><select id="sortFilter" class="form-select"><option value="asc">Earliest First</option><option value="desc">Latest First</option></select></div>
        <div class="col-md-2"><button class="btn btn-secondary w-100" onclick="resetFilters()" style="border-radius: 12px;"><i class="fas fa-undo-alt me-1"></i>Reset</button></div>
    </div>
</div>

<!-- Pending Tasks -->
<div class="mb-4">
    <div class="section-header pending-header"><i class="fas fa-clock"></i><span>Pending Tasks</span><span class="badge-count" id="pendingCountBadge">0</span></div>
    <table class="task-table">
        <thead><tr><th>Task</th><th>Description</th><th>Category</th><th>Due Date</th><th style="text-align: center;">Actions</th></tr></thead>
        <tbody id="pendingTable">
            @foreach($pendingTasks as $t)
            <tr data-category="{{ $t->category_id }}" data-due="{{ $t->due_date }}">
                <td><span class="task-title">{{ $t->title }}</span>@if($t->description)<div class="task-desc">{{ Str::limit($t->description, 60) }}</div>@endif</td>
                <td class="text-muted" style="font-size: 0.8rem;">{{ $t->description ?: '—' }}</td>
                <td><span class="badge-cat">{{ $t->category->name }}</span></td>
                <td style="min-width: 100px;">@if($t->isOverdue())<span style="color:#dc2626; font-weight:500;"><i class="far fa-calendar-alt me-1"></i>{{ $t->due_date->format('M d, Y') }}</span><span class="badge-overdue">Overdue</span>@else<i class="far fa-calendar-alt me-1"></i>{{ $t->due_date->format('M d, Y') }}@endif</td>
                <td><div class="action-group justify-content-center">
                    <form action="{{ route('tasks.toggle', $t) }}" method="POST" id="completeForm_{{ $t->id }}">@csrf<button type="button" class="action-btn btn-complete" onclick="showCompleteModal({{ $t->id }}, '{{ addslashes($t->title) }}', this.form)"><i class="fas fa-check me-1"></i>Complete</button></form>
                    <form action="{{ route('tasks.destroy', $t) }}" method="POST" id="deleteForm_{{ $t->id }}">@csrf @method('DELETE')<button type="button" class="action-btn btn-delete" onclick="showDeleteModal({{ $t->id }}, '{{ addslashes($t->title) }}', this.form)"><i class="fas fa-trash me-1"></i>Delete</button></form>
                </div></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div id="pendingEmpty" class="empty-state" style="display: none;"><i class="fas fa-check-circle"></i><p>No pending tasks. Great job!</p></div>
</div>

<hr>

<!-- Completed Tasks -->
<div>
    <div class="section-header completed-header"><i class="fas fa-check-circle"></i><span>Completed Tasks</span><span class="badge-count" id="completedCountBadge">0</span></div>
    <table class="task-table">
        <thead><tr><th>Task</th><th>Description</th><th>Category</th><th>Completed Date</th><th style="text-align: center;">Actions</th></tr></thead>
        <tbody id="completedTable">
            @foreach($completedTasks as $t)
            <tr data-category="{{ $t->category_id }}">
                <td><span class="task-title completed">{{ $t->title }}</span>@if($t->description)<div class="task-desc">{{ Str::limit($t->description, 60) }}</div>@endif</td>
                <td class="text-muted" style="font-size: 0.8rem;">{{ $t->description ?: '—' }}</td>
                <td><span class="badge-cat">{{ $t->category->name }}</span></td>
                <td><i class="far fa-calendar-check me-1"></i>{{ $t->updated_at->format('M d, Y') }}</td>
                <td><div class="action-group justify-content-center">
                    <form action="{{ route('tasks.toggle', $t) }}" method="POST" id="undoForm_{{ $t->id }}">@csrf<button type="button" class="action-btn btn-undo" onclick="showUndoModal({{ $t->id }}, '{{ addslashes($t->title) }}', this.form)"><i class="fas fa-undo me-1"></i>Undo</button></form>
                    <form action="{{ route('tasks.destroy', $t) }}" method="POST" id="deleteForm2_{{ $t->id }}">@csrf @method('DELETE')<button type="button" class="action-btn btn-delete" onclick="showDeleteModal({{ $t->id }}, '{{ addslashes($t->title) }}', this.form)"><i class="fas fa-trash me-1"></i>Delete</button></form>
                </div></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div id="completedEmpty" class="empty-state" style="display: none;"><i class="fas fa-inbox"></i><p>No completed tasks yet.</p></div>
</div>

<script>
function filterTasks(){
    let cat = document.getElementById('categoryFilter').value;
    let pendingRows = document.querySelectorAll('#pendingTable tr');
    let completedRows = document.querySelectorAll('#completedTable tr');
    let pendingCount = 0, completedCount = 0, overdueCount = 0;
    pendingRows.forEach(row => { let show = (cat === 'all' || row.dataset.category === cat); row.style.display = show ? '' : 'none'; if(show) { pendingCount++; if(row.innerHTML.includes('Overdue')) overdueCount++; } });
    completedRows.forEach(row => { let show = (cat === 'all' || row.dataset.category === cat); row.style.display = show ? '' : 'none'; if(show) completedCount++; });
    document.getElementById('pendingCountBadge').innerText = pendingCount;
    document.getElementById('completedCountBadge').innerText = completedCount;
    document.getElementById('pendingEmpty').style.display = pendingCount === 0 ? 'block' : 'none';
    document.getElementById('completedEmpty').style.display = completedCount === 0 ? 'block' : 'none';
    document.querySelector('#pendingTable').style.display = pendingCount === 0 ? 'none' : '';
    document.querySelector('#completedTable').style.display = completedCount === 0 ? 'none' : '';
}
function sortTasks(){
    let order = document.getElementById('sortFilter').value;
    let tbody = document.getElementById('pendingTable');
    let rows = Array.from(tbody.querySelectorAll('tr'));
    rows.sort((a,b) => { let da = new Date(a.dataset.due), db = new Date(b.dataset.due); return order === 'asc' ? da - db : db - da; });
    rows.forEach(row => tbody.appendChild(row));
}
function resetFilters(){ document.getElementById('categoryFilter').value = 'all'; document.getElementById('sortFilter').value = 'asc'; filterTasks(); sortTasks(); }
document.getElementById('categoryFilter').addEventListener('change', filterTasks);
document.getElementById('sortFilter').addEventListener('change', sortTasks);
filterTasks(); sortTasks();
</script>
@endsection