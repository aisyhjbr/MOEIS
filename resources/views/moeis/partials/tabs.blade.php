<nav class="tabs">
    <a class="{{ !$page?'active':'' }}" href="{{ route('moeis.'.$module.'.index') }}">Papan Pemuka</a>
    @foreach($meta['pages'] as $slug=>$sub)
        <a class="{{ $page===$slug?'active':'' }}" href="{{ route('moeis.'.$module.'.'.$slug) }}">{{ $sub['title'] }}</a>
    @endforeach
</nav>
