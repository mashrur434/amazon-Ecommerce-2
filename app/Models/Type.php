<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'types';   // Important: your table name is plural

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        // Add any other columns you have in categories table
    ];

    /**
     * Relationship with Product
     * One category can have many products
     */
    public function products()
    {
        return $this->hasMany(\App\Models\products::class,'type_id');
    }

    /**
     * Optional: To display name nicely in Filament and dropdowns
     */
    public function getNameAttribute($value)
    {
        return ucwords($value);   // Capitalize first letter of each word
    }
}

