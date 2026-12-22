@if(count($metrics))
<div class="cards">
    @foreach($metrics as $label=>$value)
    <div class="metric"><span class="mi">{{ ['▤','✓','◷','⇄'][$loop->index%4] }}</span><div>{{ $label }}<strong>{{ number_format($value) }}</strong></div></div>
    @endforeach
</div>
@endif
