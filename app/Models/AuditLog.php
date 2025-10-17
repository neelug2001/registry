<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    // Make the columns fillable
    protected $fillable = [
        'user_id',
        'action',
        'table_name',
        'record_id',
        'previous_values',
    ];

    // Cast 'previous_values' as JSON
    protected $casts = [
        'previous_values' => 'array',
    ];
}
