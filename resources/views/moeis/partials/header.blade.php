<header>
    <button type="button" data-sidebar-toggle aria-label="Menu">☰</button>
    <img alt="Kementerian Pendidikan Malaysia" src="{{ asset('moeis/illustration-8.jpg') }}">
    <div class="brand"><strong>MOEIS</strong><small>Sistem Pengurusan Murid Generasi Baharu</small></div>
    <div class="right">
        <a title="Log aktiviti" href="{{ route('moeis.sistem.pengauditan') }}">♧</a>
        <a title="Bantuan" href="{{ route('moeis.bantuan.panduan') }}">?</a>
        <span>{{ $meta['role'] ?? 'Pentadbir KPM' }}</span>
    </div>
</header>
