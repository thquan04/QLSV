<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tanganhtuan extends Model
{
    protected $table = 'sinh_viens';
    protected $fillable = ['ho_ten', 'ma_sv'];

    public function diems()
    {
        return $this->hasMany(Diem::class, 'sinh_vien_id');
    }
}
