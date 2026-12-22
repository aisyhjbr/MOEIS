<section class="panel"><h3>{{ $title }}</h3><p class="muted">Tiada panggilan ke API agensi sebenar. Ujian menyimpan status dan log simulasi dalam database.</p>
<div class="scroll"><table><thead><tr><th>Sistem / Agensi</th><th>Status</th><th>Ujian terakhir</th><th>Tindakan</th></tr></thead><tbody>
@foreach($systems as $system)
<tr><td>{{ $system }}</td><td><span class="status">{{ isset($tested[$system])?'Diselaras (demo)':'Sedia diuji' }}</span></td><td>{{ $tested[$system]->tested_at ?? '—' }}</td><td>
<form method="POST" action="{{ route($base.'.sync') }}">@csrf<input type="hidden" name="system" value="{{ $system }}"><button class="secondary">Uji integrasi</button></form>
</td></tr>
@endforeach
</tbody></table></div></section>
