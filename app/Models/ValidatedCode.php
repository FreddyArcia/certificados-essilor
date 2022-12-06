<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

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
 * @property Collection|Person[] $persons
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
    public function persons()
    {
        return $this->hasMany(Person::class,'id','person_id');
    }
}
