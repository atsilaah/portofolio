<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>{{ $project['title'] }} — Lala</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;0,900;1,500;1,600&family=Poppins:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="topnav" style="position:relative; border-bottom:1px solid var(--line);">
  <a href="{{ url('/') }}"><span>Lala</span></a>
  <span>Portfolio</span>
  <span>2025</span>
</div>

<section id="project-detail">
  <div class="blob" style="top:-80px; right:-80px; width:200px; height:200px;"></div>

  <a href="{{ url('/') }}" class="back-link">&larr; Kembali ke semua proyek</a>

  @if (!empty($project['role']))
  <p class="sec-eyebrow">{{ $project['role'] }} — Mata kuliah {{ $project['course'] }}</p>
  @else
  <p class="sec-eyebrow">Mata kuliah {{ $project['course'] }}</p>
  @endif

  <h2 class="sec-title" style="margin-bottom:6px;">{{ $project['title'] }}</h2>
  <p class="detail-subtitle">{{ $project['subtitle'] }}</p>

  <p class="detail-desc">{{ $project['desc'] }}</p>

  @if (!empty($project['documents']))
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

<footer>&copy; 2025 Lala. Seluruh hak cipta dilindungi.</footer>

</body>
</html>
