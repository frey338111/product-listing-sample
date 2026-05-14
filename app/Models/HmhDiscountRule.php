<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HmhDiscountRule extends Model
{
    protected $table = 'hmh_discount_rule';

    protected $primaryKey = 'rule_id';

    public $timestamps = false;

    protected $fillable = [
        'title',
        'rule_type',
        'discount',
        'enabled',
    ];

    protected function casts(): array
    {
        return [
            'discount' => 'integer',
            'enabled' => 'boolean',
        ];
    }

    public function links(): HasMany
    {
        return $this->hasMany(HmhDiscountRuleLink::class, 'rule_id', 'rule_id');
    }
}
