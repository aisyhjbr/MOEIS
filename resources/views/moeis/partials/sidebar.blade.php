<aside class="sidebar" id="sidebar">
    <a class="navbtn portal-return" href="{{ route('moeis.index') }}">▦ &nbsp; Laman Utama / Aplikasi</a>
    <a class="navbtn {{ !$module?'active':'' }}" href="{{ route('moeis.dashboard') }}"><span class="navicon">⌂</span>Papan Pemuka</a>
    <div class="label">MODUL PENGURUSAN</div>
    @foreach($modules as $key=>$mod)
        <a class="navbtn {{ $module===$key?'active':'' }}" href="{{ route('moeis.'.$key.'.index') }}"><span class="navicon">{{ ['♟','▤','▣','⚙','⇄','?'][$loop->index] }}</span>{{ $mod['title'] }}</a>
        @if($module===$key)
            @foreach($mod['pages'] as $slug=>$sub)
                <a class="subbtn {{ $page===$slug?'active':'' }}" href="{{ route('moeis.'.$key.'.'.$slug) }}">• {{ $sub['title'] }}</a>
            @endforeach
        @endif
    @endforeach
    <div class="foot">MOEIS Fasa 1<br>Prototaip cadangan · MVC</div>
</aside>
