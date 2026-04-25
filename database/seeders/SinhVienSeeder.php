<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SinhVienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sv1 = \App\Models\tanganhtuan::create([
            'ho_ten' => 'Tạ Anh Tuấn',
            'ma_sv' => 'SV001'
        ]);

        $sv1->diems()->createMany([
            ['mon_hoc' => 'Lập trình PHP', 'diem_so' => 8.5],
            ['mon_hoc' => 'Cơ sở dữ liệu', 'diem_so' => 9.0],
            ['mon_hoc' => 'Phát triển Web', 'diem_so' => 7.5],
        ]);

        $sv2 = \App\Models\tanganhtuan::create([
            'ho_ten' => 'Nguyễn Văn A',
            'ma_sv' => 'SV002'
        ]);

        $sv2->diems()->createMany([
            ['mon_hoc' => 'Lập trình PHP', 'diem_so' => 7.0],
            ['mon_hoc' => 'Cơ sở dữ liệu', 'diem_so' => 6.5],
        ]);
    }
}
