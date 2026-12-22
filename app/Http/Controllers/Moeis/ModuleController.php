<?php
namespace App\Http\Controllers\Moeis;

use App\Http\Controllers\Controller;
use App\Models\Moeis\{ActivityLog,Integration};
use App\Services\Moeis\RecordService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

abstract class ModuleController extends Controller
{
    protected string $module;
    public function __construct(protected RecordService $records) {}

    protected function context(Request $request): array
    {
        $module=$this->module;
        $meta=config("moeis.modules.$module");
        $page=$request->route('page');
        $item=$page ? ($meta['pages'][$page]??abort(404)) : null;
        return compact('module','meta','page','item')+['modules'=>config('moeis.modules'),'title'=>$item['title']??$meta['title'],'base'=>"moeis.$module.$page"];
    }

    public function index(Request $request)
    {
        $data=$this->context($request);
        $keys=match($this->module) {
            'awam'=>['child','app','guard','attendance'],
            'kemasukan'=>['app','student'],
            'profil-murid'=>['student','guard','special','attendance'],
            'sistem'=>['user','modules','notification','announcement'],
            default=>[],
        };
        $names=['child'=>'Anak jagaan','app'=>'Permohonan','guard'=>'Penjaga','attendance'=>'Rekod kehadiran','student'=>'Murid','special'=>'Data khas','user'=>'Pengguna demo','modules'=>'Konfigurasi modul','notification'=>'Notifikasi','announcement'=>'Hebahan'];
        $metrics=[];
        foreach ($keys as $key) $metrics[$names[$key]]=$this->records->query($key)->count();
        if($this->module==='kemasukan'){
            $metrics['Diluluskan / Ditawarkan']=$this->records->query('app')->whereIn('status',['Diluluskan','Ditawarkan','Diterima'])->count();
            $metrics['Dalam saringan']=$this->records->query('app')->whereIn('status',['Dihantar','Dalam saringan'])->count();
        }
        if($this->module==='integrasi') {
            $total=count(config('moeis.systems.external'))+count(config('moeis.systems.internal'));
            $n=Integration::count();
            $metrics=['Jumlah sistem'=>$total,'Integrasi diuji'=>$n,'Belum diuji'=>$total-$n,'Log ujian'=>ActivityLog::where('action','like','Ujian integrasi:%')->count()];
        }
        $data['metrics']=$metrics;
        $data['logs']=ActivityLog::orderByDesc('id')->limit(5)->get();
        $data['summaryRecords']=count($keys) ? $this->records->query($keys[0])->latest()->limit(5)->get():collect();
        return view("moeis.{$this->module}.index",$data);
    }

    public function show(Request $request)
    {
        $data=$this->context($request);
        $key=$data['item']['collection'];
        if (in_array($key,['external','internal'],true)) {
            $data['systems']=config("moeis.systems.$key");
            $data['tested']=Integration::all()->keyBy('system');
        } elseif ($key==='log') {
            $q=ActivityLog::orderByDesc('id');
            if($this->module==='integrasi') $q->where('action','like','Ujian integrasi:%');
            $data['logs']=$q->paginate(15);
        } elseif ($key) {
            $q=$this->records->query($key);
            $search=(string)$request->query('q','');
            if ($search!=='') $q->where(function($q)use($search){$q->where('name','like',"%$search%")->orWhere('detail','like',"%$search%")->orWhere('status','like',"%$search%")->orWhere('id','like',"%$search%");});
            $data['rows']=$q->orderBy('created_at')->orderBy('id')->paginate(15)->withQueryString();
            $data['labels']=$this->records->labels($key);
            $data['statuses']=$this->records->statuses($key);
            $data['edit']=$request->filled('edit')?$this->records->query($key)->findOrFail($request->query('edit')):null;
            $data['canCreate']=$this->module!=='awam'||$data['page']!=='status-penawaran';
            $data['canDelete']=$data['canCreate'];
            $data['canEdit']=true;
            if($this->module==='awam'&&$key==='app') {
                $data['statuses']=$this->allowedStatuses($request,$key,$data['edit']?->status);
                $data['canEdit']=count($data['statuses'])>0;
            }
        }
        return view($data['item']['view'],$data);
    }

    protected function collection(Request $request): string
    {
        $key=$this->context($request)['item']['collection'];
        abort_if(!$key||in_array($key,['log','external','internal']),404);
        return $key;
    }

    protected function allowedStatuses(Request $request,string $key,?string $existing=null): array
    {
        if($this->module!=='awam'||$key!=='app') return $this->records->statuses($key);
        if($request->route('page')==='status-penawaran') return $existing==='Ditawarkan'?['Diterima','Rayuan']:[];
        return $existing===null||in_array($existing,['Draf','Dihantar'],true)?['Draf','Dihantar']:[];
    }

    protected function validated(Request $request,string $key,?string $existing=null): array
    {
        $statuses=$this->allowedStatuses($request,$key,$existing);
        abort_if(!$statuses,403,'Status rekod ini tidak boleh diubah di halaman ini.');
        return $request->validate(['name'=>'required|string|max:180','detail'=>'required|string|max:255','status'=>['required',Rule::in($statuses)]]);
    }

    protected function backTo(Request $request)
    {
        return redirect()->route($this->context($request)['base'])->with('success','Rekod berjaya dikemas kini dalam MySQL.');
    }

    public function store(Request $request)
    {
        $key=$this->collection($request);
        $this->records->save($key,$this->validated($request,$key));
        return $this->backTo($request);
    }
    public function update(Request $request)
    {
        $key=$this->collection($request); $id=$request->route('record');
        $old=$this->records->query($key)->findOrFail($id);
        $fields=$this->validated($request,$key,$old->status);
        if($this->module==='awam'&&$request->route('page')==='status-penawaran'){
            $fields['name']=$old->name;$fields['detail']=$old->detail;
        }
        $this->records->save($key,$fields,$id);
        return $this->backTo($request);
    }
    public function destroy(Request $request)
    {
        $key=$this->collection($request);$id=$request->route('record');
        if($this->module==='awam'&&$key==='app'){
            $row=$this->records->query($key)->findOrFail($id);
            abort_unless(in_array($row->status,['Draf','Dihantar'],true),403);
        }
        $this->records->delete($key,$id);
        return $this->backTo($request);
    }
    public function sync(Request $request)
    {
        $key=$this->context($request)['item']['collection'];
        abort_unless(in_array($key,['external','internal'],true),404);
        $data=$request->validate(['system'=>['required',Rule::in(config("moeis.systems.$key"))]]);
        DB::transaction(function()use($data){
            Integration::updateOrCreate(['system'=>$data['system']],['tested_at'=>now()]);
            $this->records->log('Ujian integrasi: '.$data['system']);
        });
        return $this->backTo($request);
    }
    public function export(Request $request)
    {
        $key=$this->collection($request);
        return response()->streamDownload(function()use($key){
            $f=fopen('php://output','w');
            fwrite($f,"\xEF\xBB\xBF");fputcsv($f,['ID','Nama','Maklumat','Status'],',','"','');
            foreach($this->records->query($key)->orderBy('id')->cursor() as $row) {
                $cells=array_map(fn($v)=>preg_match('/^[=+@\-\t\r\n]/',(string)$v)?"'".$v:$v,[$row->id,$row->name,$row->detail,$row->status]);
                fputcsv($f,$cells,',','"','');
            }
            fclose($f);
        },"moeis-$key.csv",['Content-Type'=>'text/csv; charset=UTF-8']);
    }
    public function letter(Request $request)
    {
        abort_unless($this->collection($request)==='app',404);
        $row=$this->records->query('app')->findOrFail($request->route('record'));
        abort_unless(in_array($row->status,['Diluluskan','Ditawarkan','Diterima'],true),403);
        return response()->streamDownload(fn()=>print("MOEIS — SURAT TAWARAN SIMULASI\nBukan dokumen rasmi\n\nNama: {$row->name}\nInstitusi: {$row->detail}\nStatus: {$row->status}\n"),'Surat-'.$row->id.'.txt',['Content-Type'=>'text/plain; charset=UTF-8']);
    }
}
