<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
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
}
