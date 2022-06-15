<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
	public $timestamps = false;

	protected $casts = [
		'category_id' => 'int',
		'stock' => 'int',
		'price' => 'float'
	];

	protected $fillable = [
		'category_id',
		'name',
		'description',
		'stock',
		'price'
	];

	public function category()
	{
		return $this->belongsTo(Category::class);
	}

	public function orders()
	{
		return $this->belongsToMany(Order::class)
					->withPivot('id', 'quantity');
	}

	public function images()
    {
        return $this->hasMany(Image::class);
    }

    public function scopeSearch($query, $val)
    {
        return $query
            ->where('products.name', 'like', '%'.$val.'%')
            ->Orwhere('products.description', 'like', '%'.$val.'%')
            ->Orwhere('stock', 'like', '%'.$val.'%')
            ->Orwhere('price', 'like', '%'.$val.'%')
            ->orWhereHas('category', function($q) use ($val){
                $q->where('title', 'like', '%' . $val . '%');
            });
    }

    public function getImageUrl()
    {
        return $this->images()->first()->url;
    }

}
