<header>
    <nav aria-label="Main">
        <a href="{{ route('home') }}" class="brand" aria-label="Maulana Ismaindra home">MI<span></span></a>
        <div id="navigation">
            @foreach (['services' => 'Layanan', 'work' => 'Proyek', 'about' => 'Tentang'] as $section => $label)
                <a href="{{ route('home', [], false) }}#{{ $section }}">{{ $label }}</a>
            @endforeach
        </div>
        <div class="actions">
            <a class="link" href="{{ route('home', [], false) }}#contact">Diskusikan proyek ↗</a>
            <button id="themeToggle" hidden aria-label="Dark mode" aria-pressed="false"><span></span></button>
            <button id="menuToggle" hidden aria-label="Menu" aria-controls="navigation" aria-expanded="false"><span></span></button>
        </div>
    </nav>
</header>
