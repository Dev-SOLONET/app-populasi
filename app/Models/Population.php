<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Population extends Model
{
    protected $fillable = [
        'province_id',
        'city_id',
        'district_id',
        'village_id',
        'population',
        'luas',
        'kepadatan',
        'jumlah_usia',
        'jumlah_rt',
        'jumlah_rw',
    ];

    protected $casts = [
        'population' => 'integer',
        'luas' => 'decimal:2',
        'kepadatan' => 'decimal:2',
        'jumlah_usia' => 'integer',
        'jumlah_rt' => 'integer',
        'jumlah_rw' => 'integer',
    ];

    /**
     * Get the province
     */
    public function province()
    {
        return $this->belongsTo('Laravolt\Indonesia\Models\Province', 'province_id');
    }

    /**
     * Get the city
     */
    public function city()
    {
        return $this->belongsTo('Laravolt\Indonesia\Models\City', 'city_id');
    }

    /**
     * Get the district
     */
    public function district()
    {
        return $this->belongsTo('Laravolt\Indonesia\Models\District', 'district_id');
    }

    /**
     * Get the village
     */
    public function village()
    {
        return $this->belongsTo('Laravolt\Indonesia\Models\Village', 'village_id');
    }
}
