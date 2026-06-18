<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;


class LodgeRule extends Model
{

    use HasTranslations;

    public $translatable = ['rule'];
    protected $fillable = [
        'lodge_id',
        'check_in_from',
        'check_in_to',
        'check_out_from',
        'check_out_to',
        'rule',
    ];
    protected $casts = [];




    public function lodge()
    {
        return $this->belongsTo(Lodge::class);

    }

}
