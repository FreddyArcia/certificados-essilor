<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Store
 * 
 * @property int $id
 * @property string $store
 * @property string $nit
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|Person[] $people
 *
 * @package App\Models
 */
class Store extends Model
{
	protected $table = 'stores';

	protected $fillable = [
		'store',
		'nit'
	];

	public function people()
	{
		return $this->hasMany(Person::class);
	}
}
