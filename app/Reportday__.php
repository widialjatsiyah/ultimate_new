<?php

namespace App;

// use DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reportday extends Model
{
    use HasFactory;
    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $guarded = ['id'];
    protected $table = 'reportday';

    /**
     * Return list of brands for a business
     *
     * @param  bool  $show_none = false
     * @return array
     */
    // public function cabang()
    // {
    //     return $this->belongsToMany(\App\BusinessLocation::class, 'product_locations', 'product_id', 'location_id');
    // }
}