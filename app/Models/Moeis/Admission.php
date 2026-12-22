<?php
namespace App\Models\Moeis;
class Admission extends BaseRecord
{
    protected $table = 'moeis_admissions';
    public function student() { return $this->hasOne(Student::class, 'admission_id'); }

}
