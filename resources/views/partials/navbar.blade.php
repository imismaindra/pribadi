<header>
    <nav aria-label="Main">
        <a href="{{ route('home') }}" class="brand" aria-label="Maulana Ismaindra home">MI<span></span></a>
        <div id="navigation">
            @foreach (['Work', 'About', 'Stack', 'Experience'] as $label)
                <a href="{{ route('home', [], false) }}#{{ strtolower($label) }}">{{ $label }}</a>
            @endforeach
        </div>
        <div class="actions">
            <a class="link" href="{{ route('home', [], false) }}#contact">Get in touch ↗</a>
            <button id="themeToggle" hidden aria-label="Dark mode" aria-pressed="false"><span></span></button>
            <button id="menuToggle" hidden aria-label="Menu" aria-controls="navigation" aria-expanded="false"><span></span></button>
        </div>
    </nav>
</header>
