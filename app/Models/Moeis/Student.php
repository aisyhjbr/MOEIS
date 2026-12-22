<?php
namespace App\Models\Moeis;
class Student extends BaseRecord
{
    protected $table = 'moeis_students';
    public function admission() { return $this->belongsTo(Admission::class, 'admission_id'); }

}
