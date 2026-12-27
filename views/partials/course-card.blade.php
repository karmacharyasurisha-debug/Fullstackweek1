<article class="card">
  <img src="{{ $course['image'] }}" alt="{{ $course['alt'] }}">
  <h3>{{ $course['title'] }}</h3>
  <p>{{ $course['description'] }}</p>
  <span class="card-meta">{{ $course['category']['Level'] }} &middot; {{ $course['category']['Length'] }}</span>
  <a href="#">View course</a>
</article>