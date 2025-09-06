<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Scout\Searchable;

class FormOption extends Model
{
     use HasFactory, Searchable;
    protected $fillable = ['label'];

    public function formData()
    {
        return $this->hasMany(FormData::class, 'option_id');
    }

    public function toSearchableArray()
    {
        return [
            'id'    => $this->id,
            'label' => $this->label,
        ];
    }
}
