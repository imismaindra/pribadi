@extends('layouts.app')

@section('content')
    <article class="case-study">
        <a class="mono" href="{{ route('home') }}#work">← Selected work</a>
        <p class="mono">{{ $caseStudy->category }} @if ($caseStudy->year) / {{ $caseStudy->year }} @endif</p>
        <h1 class="section-title">{{ $caseStudy->title }}</h1>
        @if ($caseStudy->thumbnail)
            <img src="{{ asset('storage/'.$caseStudy->thumbnail) }}" alt="{{ $caseStudy->title }}" fetchpriority="high">
        @endif
        <p class="case-description">{{ $caseStudy->description }}</p>
        @if ($caseStudy->technologies)
            <p class="mono">{{ implode(' · ', $caseStudy->technologies) }}</p>
        @endif
        @if ($caseStudy->live_url)
            <a class="link" href="{{ $caseStudy->live_url }}" target="_blank" rel="noopener noreferrer">Visit website ↗</a>
        @endif
        @if ($caseStudy->github_url)
            <a class="link" href="{{ $caseStudy->github_url }}" target="_blank" rel="noopener noreferrer">GitHub ↗</a>
        @endif
    </article>

    @if ($adjacentProjects)
        <section aria-labelledby="more-work-heading">
            <h2 id="more-work-heading">More work</h2>
            <ul>
                @foreach ($adjacentProjects as $project)
                    <li><a class="link" href="{{ route('projects.show', $project->slug) }}">{{ $project->title }}</a></li>
                @endforeach
            </ul>
        </section>
    @endif
@endsection
