<section class="panel"><h3>Log Aktiviti</h3><div class="scroll"><table>
<thead><tr><th>Masa</th><th>Aktiviti</th><th>Status</th></tr></thead>
<tbody>@forelse($logs as $row)<tr><td>{{ $row->created_at }}</td><td>{{ $row->action }}</td><td><span class="status">Simulasi</span></td></tr>@empty<tr><td colspan="3">Belum ada aktiviti.</td></tr>@endforelse</tbody>
</table></div>
@if($logs instanceof \Illuminate\Pagination\AbstractPaginator) @include('moeis.components.pagination',['paginator'=>$logs]) @endif
</section>
