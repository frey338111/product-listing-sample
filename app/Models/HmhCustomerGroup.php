<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HmhCustomerGroup extends Model
{
    protected $table = 'hmh_customer_group';

    protected $primaryKey = 'group_id';

    public $timestamps = false;

    protected $fillable = [
        'group_title',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'customer_group_id', 'group_id');
    }
}
