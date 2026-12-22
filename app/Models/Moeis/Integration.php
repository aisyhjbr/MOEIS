<?php
namespace App\Models\Moeis;
use Illuminate\Database\Eloquent\Model;
class Integration extends Model {
    protected $table = 'moeis_integrations';
    protected $primaryKey = 'system';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable = ['system','tested_at'];
    protected $casts = ['tested_at'=>'datetime'];
}
