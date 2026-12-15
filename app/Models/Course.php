<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeVisibleTo($query, User $viewer)
    {
        return $viewer->role === 'admin' ? $query : $query->whereBelongsTo($viewer, 'owner');
    }

    public const FIELDS = ['name' => 'text', 'description' => 'textarea', 'duration' => 'number', 'fee' => 'number', 'difficulty' => 'select', 'is_active' => 'checkbox'];

    protected $fillable = ['name', 'description', 'duration', 'fee', 'difficulty', 'is_active'];

    public function rules(): array
    {
        return ['name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1|max:2147483647',
            'fee' => 'required|numeric|min:0|max:9999999999.99|decimal:0,2',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'is_active' => 'sometimes|boolean'];
    }

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'fee' => 'decimal:2'];
    }
}
