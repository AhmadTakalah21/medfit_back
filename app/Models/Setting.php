<?php 
 
namespace App\Models; 
 
use Illuminate\Database\Eloquent\Model; 
 
class Setting extends Model 
{ 
 
    protected $fillable = [ 
        'name', 
        'app_url_android', 
        'app_url_ios', 
        'email', 
        'support_phone_number', 
        'psychological_support_number'
    ]; 
} 
 