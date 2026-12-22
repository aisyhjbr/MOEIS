<?php
namespace App\Services\Moeis;

use App\Models\Moeis\{Guardian,Child,Admission,Student,DemoUser,SubmoduleRecord,ActivityLog};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RecordService
{
    public function query(string $collection)
    {
        $class = match($collection) {
            'guard'=>Guardian::class,'child'=>Child::class,'app'=>Admission::class,
            'student'=>Student::class,'user'=>DemoUser::class,
            'attendance','special','sync','session','archive','modules','notification','announcement','calendar'=>SubmoduleRecord::class,
            default=>abort(404),
        };
        $query=$class::query();
        if ($class===SubmoduleRecord::class) $query->where('collection',$collection);
        return $query;
    }

    public function labels(string $key): array
    {
        return match($key) {
            'guard'=>['Nama penjaga','Alamat'],'child'=>['Nama anak','Hubungan'],
            'app'=>['Nama murid','Sekolah pilihan'],'student'=>['Nama murid','Institusi'],
            'user'=>['Nama pengguna','Peranan'],default=>['Tajuk / Nama','Maklumat'],
        };
    }

    public function statuses(string $key): array
    {
        return $key==='app' ? ['Draf','Dihantar','Dalam saringan','Layak','Diluluskan','Ditawarkan','Diterima','Rayuan','Ditolak']
            : ['Aktif','Tidak aktif','Selesai','Dalam proses'];
    }

    public function save(string $key,array $fields,?string $id=null): void
    {
        DB::transaction(function() use ($key,$fields,$id) {
            if ($id!==null) {
                $record=$this->query($key)->lockForUpdate()->findOrFail($id);
                $record->update($fields);
            } else {
                $record=$this->query($key)->getModel()->newInstance();
                $record->fill($fields+['id'=>strtoupper($key).'-'.Str::ulid()]);
                if ($record instanceof SubmoduleRecord) $record->collection=$key;
                $record->save();
            }
            if ($key==='app' && in_array($record->status,['Diluluskan','Ditawarkan','Diterima'],true)) {
                $student=Student::where('admission_id',$record->id)->first();
                if (!$student) {
                    $student=new Student(['id'=>'M-'.Str::ulid(),'admission_id'=>$record->id]);
                }
                $student->fill(['name'=>$record->name,'detail'=>$record->detail,'status'=>'Aktif'])->save();
            }
            $this->log('Simpan '.$key.': '.$record->name);
        });
    }

    public function delete(string $key,string $id): void
    {
        DB::transaction(function() use ($key,$id) {
            $record=$this->query($key)->lockForUpdate()->findOrFail($id);
            $this->log('Padam '.$key.': '.$record->name);
            $record->delete();
        });
    }

    public function log(string $action): void
    {
        ActivityLog::create(['action'=>Str::limit($action,255,''),'created_at'=>now()]);
    }
}
