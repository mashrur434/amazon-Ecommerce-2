<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class products extends Model
{
    use HasFactory;

    protected $fillable = ['image', 'name',  'description', 'Price','finasell' ,'quantity','category_id','brands_id','type_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function brand()
{
    return $this->belongsTo(Brand::class,'brands_id');
}
    public function type()
{
    return $this->belongsTo(Type::class,'type_id');
}
public function ratings()
{
    return $this->hasMany(Rating::class,'product_id');
}


}
