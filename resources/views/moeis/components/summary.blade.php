@if($module==='integrasi')
<div class="two">
<section class="panel"><h3>Aliran Data Integrasi</h3><div class="flow"><span>Agensi Luaran</span> ⇄ <span>MOEIS</span> ⇄ <span>Sistem KPM</span></div><p class="muted">Pertukaran data simulasi sahaja.</p></section>
<section class="panel"><h3>Status Integrasi</h3>@php($pct=round(100*$metrics['Integrasi diuji']/max(1,$metrics['Jumlah sistem'])))<div class="chart"><div class="donut" style="--pct:{{ $pct }}%" data-value="{{ $pct }}%"></div><span>{{ $metrics['Integrasi diuji'] }} daripada {{ $metrics['Jumlah sistem'] }} sistem telah diuji (demo).</span></div></section>
</div>
@elseif($module==='bantuan')
@include('moeis.components.guide')
@else
<section class="panel"><h3>Rekod terkini</h3><div class="scroll"><table><thead><tr><th>ID</th><th>Nama</th><th>Maklumat</th><th>Status</th></tr></thead><tbody>
@forelse($summaryRecords as $row)<tr><td>{{ $row->id }}</td><td>{{ $row->name }}</td><td>{{ $row->detail }}</td><td><span class="status">{{ $row->status }}</span></td></tr>
@empty<tr><td colspan="4">Belum ada rekod.</td></tr>@endforelse
</tbody></table></div></section>
@endif
@include('moeis.components.logs')
