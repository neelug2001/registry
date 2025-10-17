<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 
        'description', 
        'required_document_sample', 
        'size', 
        'status', 
        'required'
    ];

}
