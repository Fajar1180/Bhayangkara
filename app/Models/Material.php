<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = [
        'title',
        'description',
        'category_id',
        'file_path',
        'link',
        'created_by',
    ];

    public function category()
    {
        return $this->belongsTo(MaterialCategory::class, 'category_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getTypeAttribute()
    {
        if ($this->file_path) {
            return 'file';
        } elseif ($this->link) {
            return 'link';
        }
        return 'text';
    }
}
