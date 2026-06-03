<?php

namespace App\Models;
use App\Models\Keluhan;
use Illuminate\Database\Eloquent\Model;


class Masyarakat extends Model
{
    protected $guarded = ['id'];

    protected function keluhans()
    {
        return $this->hasMany(Keluhan::class, 'masyarakat_id');
    }
}
