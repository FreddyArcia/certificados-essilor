<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ColombianDepartment
 * 
 * @property int $id
 * @property string $department
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|ColombianCity[] $colombian_cities
 * @property Collection|Person[] $people
 *
 * @package App\Models
 */
class ColombianDepartment extends Model
{
	protected $table = 'colombian_departments';

	protected $fillable = [
		'department'
	];

	public function colombian_cities()
	{
		return $this->hasMany(ColombianCity::class);
	}

	public function people()
	{
		return $this->hasMany(Person::class);
	}
}
