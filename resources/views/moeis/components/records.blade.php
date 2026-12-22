<section class="panel">
    <h3>Senarai {{ $title }}</h3>
    <div class="toolbar">
        <form class="searchform" method="GET" action="{{ route($base) }}">
            <input name="q" aria-label="Carian rekod" placeholder="Cari nama, ID atau status..." value="{{ request('q') }}">
            <button class="secondary">Cari</button>
            @if(request('q'))<a class="secondary" href="{{ route($base) }}">Reset</a>@endif
        </form>
        @if($canCreate)<a class="primary" href="{{ route($base,['new'=>1]) }}">+ Tambah rekod</a>@endif
        <a class="secondary" href="{{ route($base.'.export') }}">Eksport CSV</a>
    </div>
    @if(($canCreate && (request('new') || ($errors->any()&&!$edit))) || ($edit && $canEdit))
        @include('moeis.components.record-form')
    @endif
    <div class="scroll"><table>
    <thead><tr><th>ID</th><th>{{ $labels[0] }}</th><th>{{ $labels[1] }}</th><th>Status</th><th>Tindakan</th></tr></thead>
    <tbody>
    @forelse($rows as $row)
        @php
        $publicApplication=$module==='awam' && $item['collection']==='app';
        $editable=!$publicApplication || ($page==='status-penawaran' ? $row->status==='Ditawarkan' : in_array($row->status,['Draf','Dihantar']));
        @endphp
        <tr><td>{{ $row->id }}</td><td>{{ $row->name }}</td><td>{{ $row->detail }}</td><td><span class="status">{{ $row->status }}</span></td>
        <td><div class="row-actions">
            @if($editable)<a class="secondary" href="{{ route($base,['edit'=>$row->id]) }}">{{ $module==='kemasukan'?'Proses':'Lihat / Edit' }}</a>@endif
            @if($canDelete && (!$publicApplication || $editable))
            <form method="POST" action="{{ route($base.'.destroy',['record'=>$row->id]) }}" data-confirm="Padam rekod demonstrasi ini?">@csrf @method('DELETE')<button class="secondary danger">Padam</button></form>
            @endif
            @if($item['collection']==='app' && in_array($row->status,['Diluluskan','Ditawarkan','Diterima']))
                <a class="secondary" href="{{ route($base.'.letter',['record'=>$row->id]) }}">Surat</a>
            @endif
        </div></td></tr>
    @empty<tr><td colspan="5">Tiada rekod dijumpai.</td></tr>@endforelse
    </tbody>
    </table></div>
    @include('moeis.components.pagination',['paginator'=>$rows])
    <p class="muted">{{ $rows->total() }} rekod · Disimpan dalam MySQL</p>
</section>
