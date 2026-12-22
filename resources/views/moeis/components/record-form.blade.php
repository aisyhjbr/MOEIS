<section class="record-editor">
<h3>{{ $edit?'Kemaskini rekod':'Tambah rekod' }}</h3>
<form method="POST" action="{{ $edit?route($base.'.update',['record'=>$edit->id]):route($base.'.store') }}">
    @csrf
    @if($edit) @method('PUT') @endif
    <div class="fields">
        <label>{{ $labels[0] }}<input required name="name" maxlength="180" value="{{ old('name',$edit?->name) }}" {{ $page==='status-penawaran'?'readonly':'' }}></label>
        <label>{{ $labels[1] }}<input required name="detail" maxlength="255" value="{{ old('detail',$edit?->detail) }}" {{ $page==='status-penawaran'?'readonly':'' }}></label>
        <label>Status<select name="status" required>@foreach($statuses as $status)<option value="{{ $status }}" @selected(old('status',$edit?->status)===$status)>{{ $status }}</option>@endforeach</select></label>
    </div>
    <div class="toolbar"><button class="primary">Simpan</button><a href="{{ route($base) }}" class="secondary">Batal</a></div>
</form>
</section>
