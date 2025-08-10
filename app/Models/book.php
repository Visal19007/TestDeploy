<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use ApiPlatform\Metadata\ApiResource;
#[ApiResource()]
class book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'description',
        'published_date',
        'isbn',
        'page_count',
    ];
}
