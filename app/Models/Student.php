<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class Student extends Model
{
    public const FIELDS = ['name' => 'text', 'email' => 'email', 'phone' => 'tel', 'address' => 'textarea', 'date_of_birth' => 'date'];

    protected $fillable = ['name', 'email', 'phone', 'address', 'date_of_birth'];

    public function rules(): array
    {
        return ['name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('students')->ignore($this)],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date_format:Y-m-d|before_or_equal:today'];
    }

    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth ? Carbon::parse($this->date_of_birth)->age : null;
    }
}
