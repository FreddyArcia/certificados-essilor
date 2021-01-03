<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Store
 * 
 * @property int $id
 * @property string $store
 * @property string $nit
 * @property string $password
 * @property int $person_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Person $person
 *
 * @package App\Models
 */
class Store extends Model
{
	protected $table = 'stores';

	protected $casts = [
		'person_id' => 'int'
	];

	protected $hidden = [
		'password'
	];

	protected $fillable = [
		'store',
		'nit',
		'password',
		'person_id'
	];

	public function person()
	{
		return $this->belongsTo(Person::class);
	}
}
