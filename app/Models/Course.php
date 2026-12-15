<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    public const FIELDS = ['name' => 'text', 'description' => 'textarea', 'duration' => 'number', 'fee' => 'number', 'difficulty' => 'select', 'is_active' => 'checkbox'];

    protected $fillable = ['name', 'description', 'duration', 'fee', 'difficulty', 'is_active'];

    public function rules(bool $partial = false): array
    {
        $prefix = $partial ? 'sometimes|' : '';

        return ['name' => $prefix.'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => $prefix.'required|integer|min:1|max:2147483647',
            'fee' => $prefix.'required|numeric|min:0|max:9999999999.99|decimal:0,2',
            'difficulty' => $prefix.'required|in:Easy,Medium,Hard',
            'is_active' => 'sometimes|boolean'];
    }

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'fee' => 'decimal:2'];
    }
}
