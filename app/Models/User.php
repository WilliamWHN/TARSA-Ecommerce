<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{

    use \Illuminate\Notifications\Notifiable;

	public $timestamps = false;

	protected $hidden = [
		'password',
        'remember_token'
	];

	protected $fillable = [
		'firstname',
		'lastname',
		'email',
		'password',
		'type'
	];

	public function addresses()
	{
		return $this->belongsToMany(Address::class)
					->withPivot('isBilling', 'isPayment');
	}

	public function orders()
	{
		return $this->hasMany(Order::class);
	}
}
