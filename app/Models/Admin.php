<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    // Use the 'admin' guard for this model
    protected $guard = 'admin';

    // Define the fields you want to be mass assignable
    protected $fillable = ['name', 'email', 'password'];

    // Hide the password from arrays (optional)
    protected $hidden = ['password', 'remember_token'];
}
