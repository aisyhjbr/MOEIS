<?php
namespace App\Http\Controllers\Moeis;
use App\Http\Controllers\Controller;
use App\Models\Moeis\{Student,Admission,DemoUser,Integration,ActivityLog};
class DashboardController extends Controller
{
    public function launcher() { return view('moeis.launcher',['modules'=>config('moeis.modules')]); }
    public function index()
    {
        return view('moeis.dashboard',[
            'modules'=>config('moeis.modules'),'module'=>null,'page'=>null,'meta'=>null,'title'=>'Dashboard MOEIS',
            'metrics'=>['Murid berdaftar'=>Student::count(),'Permohonan kemasukan'=>Admission::count(),'Pengguna demo'=>DemoUser::count(),'Integrasi diuji'=>Integration::count()],
            'logs'=>ActivityLog::latest('id')->limit(5)->get(),
        ]);
    }
}
