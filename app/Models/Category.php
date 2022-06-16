<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory;
    use SoftDeletes;

	public $timestamps = false;

	protected $fillable = [
		'title',
		'description'
	];

	public function products()
	{
		return $this->hasMany(Product::class);
	}

	public function scopeSearch($query, $val)
    {
        return $query
            ->where('title', 'like', '%'.$val.'%')
            ->Orwhere('description', 'like', '%'.$val.'%');
    }

}
