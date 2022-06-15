<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory;
    use SoftDeletes;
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
					->withPivot('isBilling', 'isDelivery');
	}

	public function orders()
	{
		return $this->hasMany(Order::class);
	}

    public function scopeSearch($query, $val)
    {
        return $query
            ->where('firstname', 'like', '%'.$val.'%')
            ->Orwhere('lastname', 'like', '%'.$val.'%')
            ->Orwhere('email', 'like', '%'.$val.'%')
            ->Orwhere('type', 'like', '%'.$val.'%');
    }

    public function getDeliveryAddress()
    {
        if($this->addresses()->exists()){
            foreach ($this->addresses()->get() as $address){
                if($address->pivot->isDelivery){return $address;}
            }
        }
        return false;
    }

    public function getBillingAddress()
    {
        if($this->addresses()->exists()){
            foreach ($this->addresses()->get() as $address){
                if($address->pivot->isBilling){return $address;}
            }
        }
        return false;
    }
}
