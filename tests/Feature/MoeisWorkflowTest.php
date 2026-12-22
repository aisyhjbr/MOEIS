<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MoeisWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_launcher_and_all_module_pages_render(): void
    {
        $this->get('/')->assertOk()->assertSee('MOEIS');
        $this->get(route('moeis.dashboard'))->assertOk();
        foreach(config('moeis.modules') as $key=>$module) {
            $this->get(route("moeis.$key.index"))->assertOk();
            foreach($module['pages'] as $slug=>$page) $this->get(route("moeis.$key.$slug"))->assertOk();
        }
    }

    public function test_approval_workflow_creates_one_student_and_logs_integration(): void
    {
        $payload=['name'=>'Murid Ujian','detail'=>'SK Contoh','status'=>'Dihantar'];
        $this->post(route('moeis.awam.permohonan.store'),$payload)->assertRedirect(route('moeis.awam.permohonan'));
        $id=\App\Models\Moeis\Admission::firstOrFail()->id;
        $this->assertDatabaseCount('moeis_students',0);
        $payload['status']='Diluluskan';
        $url=route('moeis.kemasukan.kelulusan.update',['record'=>$id]);
        $this->put($url,$payload)->assertRedirect(route('moeis.kemasukan.kelulusan'));
        $this->put($url,$payload)->assertRedirect();
        $this->assertDatabaseCount('moeis_students',1);
        $this->assertDatabaseHas('moeis_students',['admission_id'=>$id,'name'=>'Murid Ujian']);
        $this->get(route('moeis.profil-murid.pendaftaran'))->assertOk()->assertSee('Murid Ujian');
        $this->post(route('moeis.integrasi.luaran.sync'),['system'=>'myIDENTITY (JPN)'])->assertRedirect();
        $this->assertDatabaseHas('moeis_integrations',['system'=>'myIDENTITY (JPN)']);
        $this->assertDatabaseHas('moeis_activity_logs',['action'=>'Ujian integrasi: myIDENTITY (JPN)']);
    }

    public function test_validation_and_public_cannot_self_approve(): void
    {
        $this->postJson(route('moeis.awam.permohonan.store'),['name'=>'Demo','detail'=>'SK','status'=>'Diluluskan'])->assertUnprocessable();
        $this->postJson(route('moeis.integrasi.luaran.sync'),['system'=>'Unknown'])->assertUnprocessable();
        $this->assertDatabaseCount('moeis_admissions',0);
    }
}
