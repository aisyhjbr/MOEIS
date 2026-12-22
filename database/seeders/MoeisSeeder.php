<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MoeisSeeder extends Seeder
{
    public function run(): void
    {
        $sample = [
            'moeis_guardians'=>[['id'=>'P-001','name'=>'Penjaga Demo','detail'=>'Selangor','status'=>'Aktif']],
            'moeis_children'=>[['id'=>'C-001','name'=>'Murid Demo A','detail'=>'Anak','status'=>'Aktif']],
            'moeis_admissions'=>[
                ['id'=>'A-001','name'=>'Murid Demo A','detail'=>'SK Contoh','status'=>'Dihantar'],
                ['id'=>'A-002','name'=>'Murid Demo B','detail'=>'SMK Contoh','status'=>'Dalam saringan'],
            ],
            'moeis_students'=>[['id'=>'M-001','name'=>'Murid Demo C','detail'=>'SK Contoh','status'=>'Aktif']],
            'moeis_demo_users'=>[['id'=>'U-001','name'=>'Pentadbir Demo','detail'=>'Pentadbir KPM','status'=>'Aktif']],
        ];
        foreach ($sample as $table=>$rows) {
            foreach ($rows as $row) DB::table($table)->insertOrIgnore($row+['created_at'=>now(),'updated_at'=>now()]);
        }
    }
}
