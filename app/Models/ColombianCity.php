<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ColombianCity
 * 
 * @property int $id
 * @property string $city
 * @property int $status
 * @property int $colombian_department_id
 * @property int $especial_address
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property ColombianDepartment $colombian_department
 * @property Collection|Person[] $people
 *
 * @package App\Models
 */
class ColombianCity extends Model
{
	protected $table = 'colombian_cities';

	protected $casts = [
		'status' => 'int',
		'colombian_department_id' => 'int',
		'especial_address' => 'int'
	];

	protected $fillable = [
		'city',
		'status',
		'colombian_department_id',
		'especial_address'
	];

	public function colombian_department()
	{
		return $this->belongsTo(ColombianDepartment::class);
	}

	public function people()
	{
		return $this->hasMany(Person::class);
	}
}
