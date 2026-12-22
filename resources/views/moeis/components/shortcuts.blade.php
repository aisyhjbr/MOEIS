<section class="panel"><h3>Capaian pantas</h3><div class="quick">
@foreach($meta['pages'] as $slug=>$sub)
    <a href="{{ route('moeis.'.$module.'.'.$slug) }}"><b>{{ ['⊕','▤','✓','⇄','⚙','▣'][$loop->index%6] }}</b>{{ $sub['title'] }}</a>
@endforeach
</div></section>
