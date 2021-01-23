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
 * @property string $email
 * @property string|null $phone
 * @property string|null $cellphone
 * @property string|null $address
 * @property int $terms_accepted
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property int $colombian_department_id
 * @property int $colombian_city_id
 * @property string $password
 * @property int|null $store_id
 * 
 * @property ColombianCity $colombian_city
 * @property ColombianDepartment $colombian_department
 * @property Store|null $store
 * @property Collection|ValidatedCode[] $validated_codes
 *
 * @package App\Models
 */
class Person extends Model
{
	protected $table = 'persons';

	protected $casts = [
		'terms_accepted' => 'int',
		'colombian_department_id' => 'int',
		'colombian_city_id' => 'int',
		'store_id' => 'int'
	];

	protected $hidden = [
		'password'
	];

	protected $fillable = [
		'name',
		'lastname',
		'email',
		'phone',
		'cellphone',
		'address',
		'terms_accepted',
		'colombian_department_id',
		'colombian_city_id',
		'password',
		'store_id'
	];

	public function colombian_city()
	{
		return $this->belongsTo(ColombianCity::class);
	}

	public function colombian_department()
	{
		return $this->belongsTo(ColombianDepartment::class);
	}

	public function store()
	{
		return $this->belongsTo(Store::class);
	}

	public function validated_codes()
	{
		return $this->hasMany(ValidatedCode::class);
	}
}
