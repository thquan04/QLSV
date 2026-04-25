<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diem extends Model
{
    protected $fillable = ['sinh_vien_id', 'mon_hoc', 'diem_so'];

    public function sinhVien()
    {
        return $this->belongsTo(tanganhtuan::class, 'sinh_vien_id');
    }
}
