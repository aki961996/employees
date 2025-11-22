<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasFactory , SoftDeletes;

    protected $fillable = [
        'first_name',
        'last_name',
        'willing_to_work'
    ];


    public function languages(){
        return $this->belongsToMany(Language::class);
    }
}
