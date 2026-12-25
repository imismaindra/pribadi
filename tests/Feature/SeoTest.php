<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_metadata_links_and_sitemap(): void
    {
        $data = [
            'title' => 'Campus & Lab',
            'category' => 'Web',
            'description' => 'Scheduling for students & staff.',
            'thumbnail' => 'projects/demo.webp',
        ];
        Project::create($data + ['slug' => 'campus', 'featured' => true]);
        Project::create($data + ['slug' => 'archive', 'live_url' => 'https://example.org']);

        $home = $this->get('/?utm_source=test')->assertOk()
            ->assertSee('<link rel="canonical" href="https://ismaindra.web.id/">', false)
            ->assertSee('Full-Stack Laravel Developer')
            ->assertSee('loading="lazy"', false)
            ->assertSee('/projects/campus')->assertSee('/projects/archive')
            ->assertSee('https://example.org')
            ->assertDontSee('href="#"', false)->assertDontSee('Placeholder');

        $graph = $this->graph($home->getContent());
        $this->assertSame(['Person', 'WebSite', 'ProfilePage'], array_column($graph, '@type'));
        $this->assertSame($graph[0]['@id'], $graph[2]['mainEntity']['@id']);

        $response = $this->get('/sitemap.xml')->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $xml = simplexml_load_string($response->getContent());
        $this->assertSame([
            'https://ismaindra.web.id/',
            'https://ismaindra.web.id/projects/archive',
            'https://ismaindra.web.id/projects/campus',
        ], array_map('strval', $xml->xpath('//*[local-name()="loc"]')));
    }

    public function test_project_metadata_escapes_data_and_missing_projects_return_404(): void
    {
        $title = 'Demo </script><script>alert(1)</script>';
        Project::create([
            'slug' => 'demo', 'title' => $title, 'description' => 'A demo.',
            'category' => 'Web', 'technologies' => ['Laravel'],
        ]);
        $page = $this->get('/projects/demo?ref=test')->assertOk()
            ->assertSee('<link rel="canonical" href="https://ismaindra.web.id/projects/demo">', false)
            ->assertSee('href="/#work"', false)->assertSee('Laravel')
            ->assertDontSee($title, false);
        $this->assertSame($title, $this->graph($page->getContent())[2]['mainEntity']['name']);
        $this->get('/projects/missing')->assertNotFound();
    }

    public function test_login_is_excluded_from_search(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('noindex, nofollow');
    }

    private function graph(string $html): array
    {
        $this->assertSame(1, preg_match('~<script type="application/ld\+json">(.*?)</script>~s', $html, $matches));

        return json_decode($matches[1], true, flags: JSON_THROW_ON_ERROR)['@graph'];
    }
}
