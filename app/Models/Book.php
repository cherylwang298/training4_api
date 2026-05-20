<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Book extends Model
{
    //
    use HasUuids;

    protected $table = 'books';
    protected $fillable = [
        'title',
        'description'
    ];
}
