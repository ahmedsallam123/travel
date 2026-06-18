<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'module_id',
    ];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
