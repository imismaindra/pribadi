<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ config('seo.origin') }}/</loc></url>
    @foreach ($projects as $project)
        <url><loc>{{ config('seo.origin') . route('projects.show', $project->slug, false) }}</loc></url>
    @endforeach
</urlset>
