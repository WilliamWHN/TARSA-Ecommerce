<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
	public $timestamps = false;

	protected $casts = [
		'code' => 'int'
	];

	protected $fillable = [
		'code',
		'status'
	];

	public function orders()
	{
		return $this->belongsToMany(Order::class)
					->withPivot('id', 'start_date', 'end_date');
	}
}
