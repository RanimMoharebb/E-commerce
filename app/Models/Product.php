<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;



class Product extends Model
{
    protected $fillable = ['name','price','image','category_id','quantity', 'description'];
    
    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function orderitem(){
        return $this->hasMany(OrderItem::class);
    }
}
