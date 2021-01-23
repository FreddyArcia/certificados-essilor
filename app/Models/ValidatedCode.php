<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ValidatedCode
 * 
 * @property int $id
 * @property int $code_id
 * @property int $person_id
 * @property int $is_store
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Code $code
 * @property Person $person
 *
 * @package App\Models
 */
class ValidatedCode extends Model
{
	protected $table = 'validated_codes';

	protected $casts = [
		'code_id' => 'int',
		'person_id' => 'int',
		'is_store' => 'int'
	];

	protected $fillable = [
		'code_id',
		'person_id',
		'is_store'
	];

	public function code()
	{
		return $this->belongsTo(Code::class);
	}

	public function person()
	{
		return $this->belongsTo(Person::class);
	}
}
