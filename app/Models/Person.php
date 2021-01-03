<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Person
 * 
 * @property int $id
 * @property string $name
 * @property string $lastname
 * @property string $city
 * @property string $email
 * @property string|null $phone
 * @property string|null $address
 * @property int $terms_accepted
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|Store[] $stores
 * @property Collection|ValidatedCode[] $validated_codes
 *
 * @package App\Models
 */
class Person extends Model
{
	protected $table = 'persons';

	protected $casts = [
		'terms_accepted' => 'int'
	];

	protected $fillable = [
		'name',
		'lastname',
		'city',
		'email',
		'phone',
		'address',
		'terms_accepted'
	];

	public function stores()
	{
		return $this->hasMany(Store::class);
	}

	public function validated_codes()
	{
		return $this->hasMany(ValidatedCode::class);
	}
}
