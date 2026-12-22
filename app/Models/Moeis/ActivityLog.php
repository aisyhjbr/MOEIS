<?php
namespace App\Models\Moeis;
use Illuminate\Database\Eloquent\Model;
class ActivityLog extends Model {
    protected $table = 'moeis_activity_logs';
    public $timestamps = false;
    protected $fillable = ['action','created_at'];
    protected $casts = ['created_at'=>'datetime'];
}
