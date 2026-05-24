@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card" style="border: none; border-radius: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
            <div class="card-header" style="background: white; border-radius: 24px 24px 0 0; padding: 1.2rem 1.5rem; border-bottom: 1px solid #eef2f6;">
                <h5 style="font-weight: 600; margin: 0;"><i class="fas fa-plus-circle me-2" style="color: #4361ee;"></i>Create New Task</h5>
            </div>
            <div class="card-body" style="padding: 1.5rem;">
                <form action="{{ route('tasks.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Task Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="Enter task title" required>
                        @error('title')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Enter task description (optional)">{{ old('description') }}</textarea>
                        @error('description')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">Select a category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <button type="button" class="btn" data-bs-toggle="modal" data-bs-target="#addCategoryModal" style="border-radius: 0 12px 12px 0; background: #f8fafc; border: 1px solid #e2e8f0; border-left: none; color: #4361ee;">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        @error('category_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Due Date <span class="text-danger">*</span></label>
                        <input type="date" name="due_date" class="form-control @error('due_date') is-invalid @enderror" value="{{ old('due_date') }}" required>
                        @error('due_date')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Create Task</button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary"><i class="fas fa-times me-2"></i>Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection