<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HmhProduct extends Model
{
    protected $table = 'hmh_product';

    protected $primaryKey = 'product_id';

    public $timestamps = false;

    protected $fillable = [
        'title',
        'description',
        'category_id',
        'price',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(HmhCategory::class, 'category_id', 'category_id');
    }
}
