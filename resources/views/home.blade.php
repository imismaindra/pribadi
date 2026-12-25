@extends('layouts.app')

@section('content')
    <section class="hero">
        <div class="intro">
            <p class="mono role">Maulana Ismaindra / Full-stack developer</p>
            <h1>Website dan<br>sistem untuk <em>bisnis Anda.</em></h1>
            <p class="summary">Saya membantu bisnis, sekolah, dan organisasi membuat website dan aplikasi sesuai kebutuhan.</p>
            <div class="links">
                <a class="button-primary" href="#contact">Diskusikan proyek ↗</a>
                <a class="link" href="#work">Lihat proyek ↓</a>
            </div>
        </div>
        <div class="portrait">
            {{-- Trace the portrait inside its original black border at any display size. --}}
            <svg width="0" height="0" aria-hidden="true" focusable="false">
                <clipPath id="portraitClip" clipPathUnits="objectBoundingBox">
                    <path d="M0.32069 0.15824
                        C0.32317 0.13594 0.33680 0.09876 0.35415 0.06654
                        Q0.36902 0.04424 0.39257 0.03061
                        L0.42354 0.02441
                        Q0.45700 0.01078 0.47559 0.01326
                        Q0.50905 0.01698 0.52515 0.03061
                        L0.57224 0.06283
                        Q0.58340 0.07274 0.59207 0.09628
                        Q0.58835 0.10991 0.59331 0.13098
                        Q0.58835 0.14957 0.57100 0.16691
                        L0.56605 0.21772
                        Q0.54870 0.24870 0.55489 0.27844
                        L0.59455 0.32553
                        Q0.61809 0.32429 0.63296 0.32677
                        Q0.69120 0.34164 0.71599 0.35403
                        Q0.73457 0.36270 0.73829 0.40855
                        Q0.75192 0.52379 0.73953 0.56840
                        L0.71846 0.63160
                        Q0.72094 0.64895 0.70979 0.66134
                        L0.71351 0.69727
                        L0.23891 0.69727
                        Q0.21784 0.59318 0.25378 0.41227
                        Q0.25874 0.38005 0.29343 0.36766
                        L0.37522 0.34411
                        Q0.41487 0.33544 0.43594 0.31314
                        L0.42850 0.28463
                        Q0.40248 0.26109 0.38265 0.22020
                        L0.36654 0.19665
                        Q0.33185 0.20161 0.32069 0.15824 Z"/>
                </clipPath>
            </svg>
            <img src="{{ asset('images/portrait-ismaindra.png') }}" width="1280" height="1280" alt="Maulana Ismaindra" fetchpriority="high">
        </div>
    </section>

    <section id="services" aria-labelledby="services-heading">
        <div class="services-header">
            <h2 id="services-heading">Layanan</h2>
            <div class="services-controls" hidden>
                <span class="mono" role="status" aria-atomic="true"></span>
                <button type="button" aria-label="Slide layanan sebelumnya" aria-controls="services-track">←</button>
                <button type="button" aria-label="Slide layanan berikutnya" aria-controls="services-track">→</button>
            </div>
        </div>
        <div class="services-track" id="services-track">
            <div class="services-slide">
                <div><h3>Website profil</h3><p>Untuk bisnis, sekolah, dan organisasi.</p></div>
                <div><h3>CMS dan portal</h3><p>Kelola konten dan publikasi dengan mudah.</p></div>
                <div><h3>Sistem internal</h3><p>Aplikasi sesuai alur kerja tim Anda.</p></div>
            </div>
            <div class="services-slide">
                <div><h3>Landing page</h3><p>Halaman untuk promosi produk, jasa, atau acara.</p></div>
                <div><h3>Sistem akademik</h3><p>Kelola data dan proses akademik sekolah atau kampus.</p></div>
                <div><h3>Toko online</h3><p>Tampilkan katalog produk dan kelola pesanan dalam satu tempat.</p></div>
            </div>
            <div class="services-slide">
                <div><h3>Integrasi API</h3><p>Hubungkan website dengan aplikasi atau layanan yang sudah Anda gunakan.</p></div>
                <div><h3>Redesign website</h3><p>Perbarui tampilan dan navigasi situs, termasuk pengalaman di ponsel.</p></div>
                <div><h3>Pemeliharaan website</h3><p>Bantu perbarui konten, perbaiki bug, dan rawat situs setelah peluncuran.</p></div>
            </div>
        </div>
    </section>

    @php($otherProjects = $projects->diff($featuredProjects))
    <section id="work">
        <div class="work-heading">
            <h2>Proyek pilihan</h2>
            @if ($otherProjects->isNotEmpty())
                <a class="link" href="#project-archive">Lihat proyek lain ↓</a>
            @endif
        </div>
        <div class="work-grid">
            @forelse ($featuredProjects as $project)
                @php($detail = route('projects.show', $project->slug))
                <article class="project">
                    @if ($project->thumbnail)
                        <a class="preview" href="{{ $detail }}">
                            <img src="{{ asset('storage/'.$project->thumbnail) }}" alt="{{ $project->title }}" loading="lazy" decoding="async">
                        </a>
                    @endif
                    <div class="project-info">
                        <h3><a href="{{ $detail }}">{{ $project->title }}</a></h3>
                        <p>{{ Str::limit(Str::squish($project->description), 135) }}</p>
                        <div class="project-links">
                            <a class="link" href="{{ $detail }}">Lihat studi kasus ↗</a>
                            @if ($project->live_url)
                                <a class="link" href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer">Buka situs ↗</a>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <p><a class="link" href="#contact">Tanyakan contoh proyek ↗</a></p>
            @endforelse
        </div>
    </section>

    @if ($otherProjects->isNotEmpty())
        <section id="project-archive" class="archive">
            <h2>Proyek lainnya</h2>
            @foreach ($otherProjects as $project)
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
        <h2>Tentang</h2>
        <div>
            <p class="lead">Saya membangun <em>sistem digital</em> untuk kebutuhan sehari-hari.</p>
            <p>Saya menangani pengembangan dari antarmuka hingga autentikasi dan pengelolaan data, serta membantu pemeliharaan setelah aplikasi diluncurkan.</p>
        </div>
    </section>

    <section id="stack" class="split">
        <h2>Teknologi</h2>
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
        <h2>Pengalaman</h2>
        <div class="timeline">
          <div class="timeline-item">
            <div class="timeline-date mono">2021 — 2023</div>
            <div>
              <h3 class="timeline-role">Web &amp; AI Chatbot Developer</h3>
              <div class="timeline-place">PT. Universal Big Data</div>
            </div>
            <p class="timeline-desc">
              Mengembangkan aplikasi web, chatbot, dan alat internal, serta terlibat dalam pelatihan dan implementasi chatbot.
            </p>
          </div>

          <div class="timeline-item">
            <div class="timeline-date mono">2023 — Present</div>
            <div>
              <h3 class="timeline-role">Informatics Engineering</h3>
              <div class="timeline-place">ITATS</div>
            </div>
            <p class="timeline-desc">
              Mengerjakan proyek perangkat lunak akademik dan mandiri dengan fokus pada pengembangan full-stack dan perancangan sistem.
            </p>
          </div>

          <div class="timeline-item">
            <div class="timeline-date mono">Present</div>
            <div>
              <h3 class="timeline-role">Independent Developer</h3>
              <div class="timeline-place">Indonesia</div>
            </div>
            <p class="timeline-desc">
              Mengembangkan website, sistem manajemen, dan platform konten untuk kebutuhan sehari-hari.
            </p>
          </div>
        </div>
      </section>


    <section id="contact" class="contact-panel">
        <h2>Punya <em>proyek?</em></h2>
        <div>
            <p>Ceritakan kebutuhan Anda dan apa yang ingin dibuat.</p>
            <a class="link" href="mailto:hello@ismaindra.web.id">hello@ismaindra.web.id ↗</a>
        </div>
    </section>
@endsection
