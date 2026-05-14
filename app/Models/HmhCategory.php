<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HmhCategory extends Model
{
    protected $table = 'hmh_category';

    protected $primaryKey = 'category_id';

    public $timestamps = false;

    protected $fillable = [
        'title',
        'description',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(HmhProduct::class, 'category_id', 'category_id');
    }
}
