<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ourservices extends Model
{
    use HasFactory;

    protected $table = 'our_services';

    protected $fillable = [
        'title',
        'des1',
        'des2',
        'des3',
        'fc1',
        'fc2',
        'img',
    ];
}
