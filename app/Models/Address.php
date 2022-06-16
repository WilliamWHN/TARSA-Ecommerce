<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

	public $timestamps = false;

	protected $fillable = [
		'street',
		'number',
		'zip_code',
		'city',
		'country'
	];

	public function users()
	{
		return $this->belongsToMany(User::class)
					->withPivot('isBilling', 'isPayment');
	}
}
