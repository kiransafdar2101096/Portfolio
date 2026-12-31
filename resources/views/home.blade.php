@use(App\Support\Content)
@php
    $firstName = Str::before(trim($c['name']).' ', ' ');
    $resumeName = Str::slug($c['name'], '_', null).'_resume.pdf';
    $icon = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='18' fill='#fbf7f1'/><text x='50' y='72' font-family='Georgia,serif' font-size='62' font-weight='600' text-anchor='middle' fill='#282321'>".e(Str::substr($firstName, 0, 1)).'</text></svg>';
    $heroHeading = preg_replace('/\.$/', '<span class="period">.</span>', Content::heading($c['hero_heading'])->toHtml());
    $paragraphs = preg_split('/\R\s*\R/', trim($c['about_text']), -1, PREG_SPLIT_NO_EMPTY);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#fbf7f1">
  <meta name="description" content="{{ $c['meta_description'] }}">
  <title>{{ $c['name'] }}{{ $c['role'] !== '' ? ' — '.$c['role'] : '' }}</title>
  <link rel="icon" href="data:image/svg+xml,{{ rawurlencode($icon) }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('style.css') }}?v={{ filemtime(public_path('style.css')) }}">
</head>
<body>
  <div class="page-shell">
    <header class="site-header">
      <a class="brand" href="#" aria-label="{{ $c['name'] }} home">{{ $firstName }}<span>.</span></a>
      <nav class="main-nav" id="mainNav" aria-label="Main navigation">
        <a href="#about">About</a>
        <a href="#projects">Projects</a>
        <a href="#contact">Contact</a>
      </nav>
      <a class="header-cta" href="#contact">Let's talk <span aria-hidden="true">↗</span></a>
      <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation" aria-expanded="false">
        <span></span><span></span>
      </button>
    </header>

    <main>
      <section class="hero" id="home">
        <div class="hero-copy reveal">
          <p class="eyebrow"><span class="eyebrow-line"></span> {{ $c['hero_greeting'] }} <span class="name">{{ $c['name'] }}</span></p>
          <h1>{!! $heroHeading !!}</h1>
          <p class="hero-description">{{ Content::lines($c['hero_text']) }}</p>
          <div class="hero-actions">
            <a class="button button-dark" href="#projects">{{ $c['hero_button'] }} <span>↗</span></a>
            <a class="button button-outline" href="{{ asset($c['resume']) }}" download="{{ $resumeName }}">{{ $c['resume_button'] }} <span>↓</span></a>
          </div>
        </div>

        <div class="hero-visual reveal">
          <div class="photo-orbit"></div>
          <div class="photo-frame">
            <img src="{{ asset($c['photo']) }}" alt="Portrait of {{ $c['name'] }}">
          </div>
          <span class="visual-spark spark-one" aria-hidden="true">✳</span>
          <span class="visual-spark spark-two" aria-hidden="true">✦</span>
        </div>
        <a class="scroll-cue" href="#about" aria-label="Scroll to about section"><span></span> SCROLL TO EXPLORE</a>
      </section>

      <section class="intro-section section reveal" id="about">
        <div class="section-kicker">01 / {{ $c['about_label'] }}</div>
        <div class="intro-content">
          <h2>{{ Content::heading($c['about_heading']) }}</h2>
          <div class="intro-text">
@foreach ($paragraphs as $paragraph)
            <p>{{ Content::lines($paragraph) }}</p>
@endforeach
            <a class="underlined-link" href="#contact">{{ $c['about_link'] }} <span>↗</span></a>
          </div>
        </div>
      </section>

      <section class="work-section section reveal" id="projects">
        <div class="section-heading">
          <div>
            <div class="section-kicker">02 / {{ $c['work_label'] }}</div>
            <h2>{{ Content::heading($c['work_heading']) }}</h2>
          </div>
          <p>{{ Content::lines($c['work_text']) }}</p>
        </div>
        <div class="project-grid">
@foreach ($projects as $project)
          <article class="project-card">
            <a class="project-preview" href="{{ $project->url }}" target="_blank" rel="noopener" aria-label="Open {{ $project->title }} live site">
              <img src="{{ asset($project->image) }}" alt="Screenshot of {{ $project->title }}" loading="lazy">
            </a>
            <div class="project-info">
              <div>
                <h3>{{ $project->title }}</h3>
                <p class="project-tag">{{ $project->tag }}</p>
                <p class="project-desc">{{ Content::lines($project->description) }}</p>
              </div>
              <a href="{{ $project->url }}" target="_blank" rel="noopener" aria-label="View {{ $project->title }}">↗</a>
            </div>
          </article>
@endforeach
        </div>
      </section>

      <section class="contact-section section reveal" id="contact">
        <div class="section-kicker">03 / {{ $c['contact_label'] }}</div>
        <h2>{{ Content::heading($c['contact_heading']) }}</h2>
        <a class="button button-say-hello" href="mailto:{{ $c['email'] }}">{{ $c['contact_button'] }} <span>↗</span></a>
      </section>
    </main>

    <footer class="site-footer">
      <div class="footer-left">
        <a class="brand" href="#">{{ $firstName }}<span>.</span></a>
        <span class="footer-email">{{ $c['email'] }}</span>
      </div>
      <span class="footer-credit">Designed &amp; developed by {{ $c['name'] }}</span>
@if ($c['github'] !== '')
      <div class="footer-links">
        <a href="{{ $c['github'] }}">GitHub ↗</a>
      </div>
@endif
    </footer>
  </div>
  <script src="{{ asset('script.js') }}"></script>
</body>
</html>
