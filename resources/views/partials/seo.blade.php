@php
    $origin = config('seo.origin');
    $home = $origin.'/';
    $canonical = isset($caseStudy) ? $origin.route('projects.show', $caseStudy->slug, false) : $home;
    $projectMetadata = isset($caseStudy) ? config('seo.projects')[$caseStudy->slug] ?? [] : [];
    $title = isset($caseStudy)
        ? ($projectMetadata['title'] ?? $caseStudy->title).' | Maulana Ismaindra'
        : 'Maulana Ismaindra | Full-Stack Laravel Developer';
    $description = isset($caseStudy)
        ? ($projectMetadata['description'] ?? Str::limit(Str::squish(strip_tags($caseStudy->description)), 157))
        : 'Maulana Ismaindra is a full-stack developer based in Indonesia, building Laravel websites, academic systems, CMS platforms, and custom web applications.';
    $image = !empty($caseStudy->thumbnail) ? $origin.'/storage/'.$caseStudy->thumbnail : $origin.'/images/og-image.jpg';
    $person = [
        '@type' => 'Person',
        '@id' => $home.'#person',
        'name' => 'Maulana Ismaindra',
        'url' => $home,
        'jobTitle' => 'Full-Stack Developer',
        'image' => $origin.'/images/portrait-ismaindra.png',
        'knowsAbout' => ['Laravel', 'PHP', 'React', 'Next.js', 'MySQL', 'JavaScript'],
        'sameAs' => [
            'https://github.com/imismaindra',
            'https://www.linkedin.com/in/ismaindra/',
            'https://www.instagram.com/imismaindra/',
        ],
    ];
    $website = [
        '@type' => 'WebSite',
        '@id' => $home.'#website',
        'name' => 'Maulana Ismaindra',
        'url' => $home,
        'author' => ['@id' => $person['@id']],
    ];
    $page = [
        '@type' => isset($caseStudy) ? 'WebPage' : 'ProfilePage',
        'url' => $canonical,
        'name' => $title,
        'description' => $description,
        'isPartOf' => ['@id' => $website['@id']],
        'mainEntity' => isset($caseStudy) ? [
            '@type' => 'CreativeWork',
            'name' => $caseStudy->title,
            'description' => $description,
            'url' => $canonical,
            'creator' => ['@id' => $person['@id']],
        ] : ['@id' => $person['@id']],
    ];
    $schema = ['@context' => 'https://schema.org', '@graph' => [$person, $website, $page]];
@endphp
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $canonical }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ismaindra.web.id">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:image" content="{{ $image }}">
    @if (empty($caseStudy->thumbnail))
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
    @endif
    <meta property="og:image:alt" content="{{ $title }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $image }}">
    <script type="application/ld+json">{!! Illuminate\Support\Js::encode($schema, JSON_UNESCAPED_SLASHES) !!}</script>
