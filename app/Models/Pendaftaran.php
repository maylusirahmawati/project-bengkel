<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $fillable = [
        'service_id',
        'nama',
        'alamat',   
        'no_tlp'
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
