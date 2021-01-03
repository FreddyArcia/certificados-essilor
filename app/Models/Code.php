<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Code
 * 
 * @property int $id
 * @property string $code
 * @property int $essilor_product_id
 * @property int $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property EssilorProduct $essilor_product
 * @property Collection|ValidatedCode[] $validated_codes
 *
 * @package App\Models
 */
class Code extends Model
{
	protected $table = 'codes';

	protected $casts = [
		'essilor_product_id' => 'int',
		'status' => 'int'
	];

	protected $fillable = [
		'code',
		'essilor_product_id',
		'status'
	];

	public function essilor_product()
	{
		return $this->belongsTo(EssilorProduct::class);
	}

	public function validated_codes()
	{
		return $this->hasMany(ValidatedCode::class);
	}
}
