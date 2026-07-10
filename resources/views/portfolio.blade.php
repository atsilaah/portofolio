<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Lala — Creative Portfolio</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;0,900;1,500;1,600&family=Poppins:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<!-- HERO -->
<div class="hero">
  <div class="blob" style="top:130px; left:-60px; width:160px; height:160px;"></div>
  <div class="blob" style="bottom:-100px; right:-100px; width:280px; height:280px;"></div>
  <svg class="sparkle" style="top:60px; left:30px; width:18px;" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0c0 5 3 9 8 10-5 1-8 5-8 10 0-5-3-9-8-10 5-1 8-5 8-10z"/></svg>
  <svg class="sparkle" style="bottom:70px; right:90px; width:22px;" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0c0 5 3 9 8 10-5 1-8 5-8 10 0-5-3-9-8-10 5-1 8-5 8-10z"/></svg>

  <div class="topnav">
    <nav class="topnav-menu">
      <a href="#about">Profil singkat</a>
      <a href="#skills">Skill</a>
      <a href="#projects">Proyek</a>
      <a href="#contact">Kontak</a>
    </nav>
  </div>

  <div class="hero-left">
    <div class="photo-frame">
      <img src="{{ asset('images/PROFIL-LALA.PNG') }}" alt="Foto profil Lala" style="width:100%; height:100%; object-fit:cover;">
    </div>
  </div>

  <div class="hero-right">
    <div class="script">Creative</div>
    <div class="bold-serif">Portfolio</div>
    <div class="tagline">Atsilah Fakihatul Jannah</div>
  </div>
</div>

<!-- ABOUT -->
<section id="about">
  <div class="blob" style="top:-80px; right:-80px; width:200px; height:200px;"></div>
  <p class="sec-eyebrow">Tentang</p>
  <h2 class="sec-title">Profil singkat</h2>
  <div class="about">
    <div>
      <p>Saya mahasiswa Sistem Informasi dengan fokus pada peran sebagai Project Manager dalam pengembangan sistem, mulai dari perencanaan proyek, pengelolaan tim, hingga memastikan proyek berjalan sesuai timeline dan target yang ditentukan.</p>
    </div>
    <div>
      <div class="fact"><span class="k">Fokus</span><span class="v">Project Manager</span></div>
      <div class="fact"><span class="k">Lokasi</span><span class="v">Jember, Jawa Timur</span></div>
      <div class="fact"><span class="k">Ketersediaan</span><span class="v">Terbuka untuk magang</span></div>
    </div>
  </div>
</section>

<!-- SKILLS -->
<section id="skills">
  <p class="sec-eyebrow">Kemampuan</p>
  <h2 class="sec-title">Skill</h2>
  <div class="skill-grid">
    <div class="skill-card">
      <h4>Project Planning & Scheduling</h4>
      <ul>
        <li>Perencanaan proyek</li>
        <li>Penjadwalan & timeline</li>
        <li>Manajemen risiko</li>
      </ul>
    </div>
    <div class="skill-card">
      <h4>Tools</h4>
      <ul>
        <li>Trello</li>
        <li>ProjectLibre</li>
        <li>Enterprise Architect</li>
        <li>PowerDesigner</li>
      </ul>
    </div>
    <div class="skill-card">
      <h4>Soft Skills</h4>
      <ul>
        <li>Time Management</li>
        <li>Team Coordination</li>
        <li>Strategic Marketing</li>
        <li>Problem Solving</li>
      </ul>
    </div>
  </div>
</section>

<!-- PROJECTS -->
<div class="proj-heading" id="projects">
  <span class="sec-eyebrow">Portofolio kerja</span>
  <span class="sec-title">Proyek</span>
</div>

@foreach ($projects as $slug => $project)
<section id="{{ $slug }}" class="project-section">
  @if ($loop->even)
  <div class="blob" style="top:-80px; left:-80px; width:200px; height:200px;"></div>
  @else
  <div class="blob" style="bottom:-90px; right:-90px; width:220px; height:220px;"></div>
  @endif

  @if (!empty($project['role']))
  <p class="sec-eyebrow">{{ $project['role'] }} — Mata kuliah {{ $project['course'] }}</p>
  @else
  <p class="sec-eyebrow">Mata kuliah {{ $project['course'] }}</p>
  @endif

  <h3 class="proj-title-big">{{ $project['title'] }}</h3>
  <p class="detail-subtitle">{{ $project['subtitle'] }}</p>
  <p class="detail-desc">{{ $project['desc'] }}</p>

  {{-- Screenshot tampilan aplikasi, ditampilkan besar & terpisah dari dokumen --}}
  @if (!empty($project['screenshot']))
  <div class="proj-screenshot">
    <img src="{{ asset('images/projects/' . $project['screenshot']) }}" alt="Tampilan {{ $project['title'] }}">
  </div>
  @endif

  {{-- Galeri dokumen pendukung (WBS, Gantt, dll) --}}
  @if (!empty($project['documents']))
  <p class="doc-heading">Dokumen pendukung</p>
  <div class="doc-grid">
    @foreach ($project['documents'] as $doc)
    <div class="doc-card">
      <div class="doc-photo">
        <img src="{{ asset('images/projects/' . $doc['image']) }}" alt="{{ $doc['label'] }}" style="width:100%; height:100%; object-fit:cover;">
      </div>
      <div class="doc-label">{{ $doc['label'] }}</div>
    </div>
    @endforeach
  </div>
  @endif
</section>
@endforeach

<!-- CONTACT -->
<section id="contact" class="contact">
  <svg class="sparkle" style="top:30px; right:60px; width:20px;" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0c0 5 3 9 8 10-5 1-8 5-8 10 0-5-3-9-8-10 5-1 8-5 8-10z"/></svg>
  <p class="sec-eyebrow" style="text-align:center;">Kontak</p>
  <div class="bold-serif">Let's talk</div>
  <div class="contact-links">
    <a href="mailto:attsilah@gmail.com">E-mail</a>
    <a href="https://www.linkedin.com/in/atsilah?utm_source=share_via&utm_content=profile&utm_medium=member_ios" target="_blank" rel="noopener noreferrer">LinkedIn</a>
  </div>
</section>

<footer>&copy; 2026</footer>

</body>
</html>
