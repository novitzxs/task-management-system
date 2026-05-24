<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Task extends Model
{
    protected $table = 'tasks';
    
    protected $fillable = [
        'title', 
        'description', 
        'category_id', 
        'due_date', 
        'status'
    ];

    protected $casts = [
        'due_date' => 'date',
        'status' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function isOverdue()
    {
        if ($this->status == 1) {
            return false;
        }
        return Carbon::now()->startOfDay()->gt($this->due_date);
    }
}