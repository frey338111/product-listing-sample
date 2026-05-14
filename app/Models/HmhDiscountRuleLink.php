<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HmhDiscountRuleLink extends Model
{
    protected $table = 'hmh_discount_rule_links';

    protected $primaryKey = 'links_id';

    public $timestamps = false;

    protected $fillable = [
        'rule_id',
        'link_id',
    ];

    protected function casts(): array
    {
        return [
            'rule_id' => 'integer',
            'link_id' => 'integer',
        ];
    }

    public function rule(): BelongsTo
    {
        return $this->belongsTo(HmhDiscountRule::class, 'rule_id', 'rule_id');
    }
}
