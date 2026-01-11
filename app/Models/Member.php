<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model representing a library member.
 */
class Member extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'member_id', 'email'];

    /**
     * Get the loans associated with the member.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
