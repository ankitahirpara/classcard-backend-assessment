<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class FormData extends Model
{
     use HasFactory;
    protected $fillable = ['user_id', 'option_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function option()
    {
        return $this->belongsTo(FormOption::class, 'option_id');
    }
}

