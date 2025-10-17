<?php

// Order.php (Model)
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','contact_number','domain_name','duration', 'razorpay_order_id', 'amount', 'currency', 'status', 'discount_id', 'discount_amount', 'receipt'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

   
    public function offer()
    {
        return $this->belongsTo(Offer::class, 'discount_id');
    }



}
