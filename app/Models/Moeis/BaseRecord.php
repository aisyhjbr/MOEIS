<?php
namespace App\Models\Moeis;
use Illuminate\Database\Eloquent\Model;
abstract class BaseRecord extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id','name','detail','status','collection','admission_id'];
}
