@extends('layouts.app')

@section('content')
    <section class="hero">
        <div class="intro">
            <p class="mono role">Full-stack developer &nbsp;/&nbsp; Indonesia</p>
            <h1>Maulana <em>Ismaindra.</em></h1>
            <p class="summary">I build websites and web applications,<br> from digital publications to academic systems.</p>
            <div class="links">
                <a class="link" href="#work">Selected work ↓</a>
                <a class="link" href="https://github.com/imismaindra" target="_blank" rel="noopener noreferrer">GitHub ↗</a>
            </div>
        </div>
        <div class="portrait">
            <img src="{{ asset('images/profile.webp') }}" width="900" height="1350" alt="Maulana Ismaindra" fetchpriority="high">
        </div>
    </section>

    <section id="work">
        <h2>Selected work <sup>({{ sprintf('%02d', $featuredProjects->count()) }})</sup></h2>
        @forelse ($featuredProjects as $project)
            @php($detail = route('projects.show', $project->slug))
            <article class="project">
                @if ($project->thumbnail)
                    <a class="preview" href="{{ $detail }}">
                        <img src="{{ asset('storage/'.$project->thumbnail) }}" alt="{{ $project->title }}" loading="lazy" decoding="async">
                    </a>
                @endif
                <div class="project-info">
                    <p class="mono">{{ sprintf('%02d', $loop->iteration) }} / {{ $project->category }}</p>
                    <h3><a href="{{ $detail }}">{{ $project->title }} ↗</a></h3>
                    <p class="tools">{{ implode('   /   ', $project->technologies ?? []) }}</p>
                    <div class="project-links">
                        <a class="link" href="{{ $detail }}">View case study</a>
                        @if ($project->live_url)
                            <a class="link" href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer">Visit website ↗</a>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <p>For recent work, <a class="link" href="#contact">get in touch ↗</a></p>
        @endforelse
    </section>

    @if ($projects->where('featured', false)->isNotEmpty())
        <section class="archive">
            <h2>More work</h2>
            @foreach ($projects->where('featured', false) as $project)
                <div class="archive-row">
                    <span class="mono">{{ $project->year ?? '—' }}</span>
                    <a href="{{ route('projects.show', $project->slug) }}">{{ $project->title }}</a>
                    <span class="mono">{{ $project->category }}</span>
                    <a href="{{ $project->live_url ?: route('projects.show', $project->slug) }}"
                       aria-label="{{ $project->live_url ? 'Visit website' : 'View case study' }} — {{ $project->title }}"
                       @if ($project->live_url) target="_blank" rel="noopener noreferrer" @endif>↗</a>
                </div>
            @endforeach
        </section>
    @endif

    <section id="about" class="split">
        <h2>About</h2>
        <div>
            <p class="lead">I build <em>digital systems</em> that solve practical problems.</p>
            <p>As a full-stack developer, I work on everything from responsive interfaces to authentication and data flow. I also maintain the applications after launch.</p>
        </div>
    </section>

    <section id="stack" class="split">
        <h2>Stack</h2>
        <div class="tech-grid">
          <div class="tech-row">
            <h3>01 / Frontend</h3>
            <div class="tech-items">
              <span>React</span>
              <span>Next.js</span>
              <span>Vue</span>
              <span>Tailwind CSS</span>
              <span>JavaScript</span>
            </div>
          </div>

          <div class="tech-row">
            <h3>02 / Backend</h3>
            <div class="tech-items">
              <span>Laravel</span>
              <span>Node.js</span>
              <span>PHP</span>
              <span>Express</span>
            </div>
          </div>

          <div class="tech-row">
            <h3>03 / Database</h3>
            <div class="tech-items">
              <span>MySQL</span>
              <span>Prisma</span>
              <span>SQLite</span>
            </div>
          </div>

          <div class="tech-row">
            <h3>04 / Mobile</h3>
            <div class="tech-items">
              <span>React Native</span>
              <span>Expo</span>
            </div>
          </div>

          <div class="tech-row">
            <h3>05 / Other</h3>
            <div class="tech-items">
              <span>Python</span>
              <span>TensorFlow</span>
              <span>Git</span>
              <span>Botpress</span>
            </div>
          </div>
        </div>
      </section>

      <!-- EXPERIENCE -->
      <section id="experience">
        <h2>Experience</h2>
        <div class="timeline">
          <div class="timeline-item">
            <div class="timeline-date mono">2021 — 2023</div>
            <div>
              <h3 class="timeline-role">Web &amp; AI Chatbot Developer</h3>
              <div class="timeline-place">PT. Universal Big Data</div>
            </div>
            <p class="timeline-desc">
              Developed web applications, chatbot systems, and internal
              digital tools. Also involved in chatbot training and implementation.
            </p>
          </div>

          <div class="timeline-item">
            <div class="timeline-date mono">2023 — Present</div>
            <div>
              <h3 class="timeline-role">Informatics Engineering</h3>
              <div class="timeline-place">ITATS</div>
            </div>
            <p class="timeline-desc">
              Building academic and independent software projects while
              exploring full-stack development, system design, and product-oriented development.
            </p>
          </div>

          <div class="timeline-item">
            <div class="timeline-date mono">Present</div>
            <div>
              <h3 class="timeline-role">Independent Developer</h3>
              <div class="timeline-place">Indonesia</div>
            </div>
            <p class="timeline-desc">
              Developing websites, management systems, content platforms,
              and digital products for practical use.
            </p>
          </div>
        </div>
      </section>


    <section id="contact">
        <p class="mono role">Available for selected projects</p>
        <h2>Get in <em>touch.</em></h2>
        <div class="contact-row">
            <a class="link" href="mailto:hello@ismaindra.web.id">hello@ismaindra.web.id ↗</a>
            <div class="links">
                <a href="https://github.com/imismaindra">GitHub</a>
                <a href="https://www.linkedin.com/in/ismaindra/">LinkedIn</a>
                <a href="https://www.instagram.com/imismaindra/">Instagram</a>
            </div>
        </div>
    </section>
@endsection
