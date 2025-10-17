<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Domain extends Model
{
    use HasFactory;

   
    protected $table = 'domains';

    // Fields that can be mass assigned
    protected $fillable = [
        'domain_name',
        'extension',
        'price',
        'currency',
        'domain_status',
        'seller_id',
        'description',
        'listed_at',
        'expiry_date',
        'sold_at',
        'is_featured',
        'views',
        'document_status',
        'updated_at',
    ];

    

    /**
     * Get full domain name (domain_name + extension)
     */
    public function getFullDomainAttribute()
    {
        return $this->domain_name . $this->extension;
    }

    /**
     * Seller relationship (if you have a Seller or User model)
     */
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}
