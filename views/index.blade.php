@extends('layout')

@section('title', 'StudyNest')

@section('content')
<div class="content">

  <section id="courses">
    <h2>Courses</h2>
    <p>Pick a subject and start learning at your own pace.</p>
    <div class="cards">
      @foreach($featuredCourses as $course)
        @include('partials.course-card', ['course' => $course])
      @endforeach
    </div>
  </section>

  <section id="beginner">
    <h2>Beginner Courses</h2>
    <div class="cards">
      @foreach($beginnerCourses as $course)
        @include('partials.course-card', ['course' => $course])
      @endforeach
    </div>
  </section>

  <section id="glance">
    <h2>Course at a Glance</h2>
    <ul class="glance-list">
      @foreach($courseSummaries as $summary)
        <li>{{ $summary }}</li>
      @endforeach
    </ul>
    <p class="total">Total study time: {{ formatDuration($totalWeeks) }}</p>
  </section>

  <section id="resources">
    <h2>Study Resources</h2>

    <form method="get" action="index.php#resources" class="search-form">
      <input type="search" name="q" placeholder="Search resources" value="{{ $search }}">
      <select name="category">
        <option value="">All categories</option>
        @foreach($categories as $cat)
          <option value="{{ $cat['CategoryID'] }}" {{ $filter === (int) $cat['CategoryID'] ? 'selected' : '' }}>
            {{ $cat['CategoryName'] }}
          </option>
        @endforeach
      </select>
      <button type="submit">Search</button>
      <a href="index.php#resources">Reset</a>
    </form>

    <p class="result-count">{{ $totalRecords }} resource(s) found</p>

    <ul class="resource-list">
      @forelse($resources as $resource)
        @include('partials.resource-card', ['resource' => $resource])
      @empty
        <li>No resources match your search.</li>
      @endforelse
    </ul>

    @if($totalPages > 1)
      <nav class="pagination">
        @for($i = 1; $i <= $totalPages; $i++)
          <a href="{{ 'index.php?' . http_build_query(['page' => $i, 'q' => $search, 'category' => $filter]) . '#resources' }}"
             class="{{ $i === $page ? 'current' : '' }}">{{ $i }}</a>
        @endfor
      </nav>
    @endif
  </section>

  <section id="media">
    <h2>Watch and Listen</h2>
    <div class="media-grid">
      <figure>
        <img src="images/desk.jpg" alt="A tidy desk with a laptop, lamp, notebook and plant">
        <figcaption>Set up a calm study space before you start.</figcaption>
      </figure>
      <div>
        <h3>Intro video</h3>
        <video controls>
          <source src="media/intro.mp4" type="video/mp4">
          Your browser does not support video.
        </video>
      </div>
      <div class="audio-box">
        <h3>Focus chime</h3>
        <audio controls>
          <source src="media/tip.mp3" type="audio/mpeg">
          Your browser does not support audio.
        </audio>
      </div>
    </div>
  </section>

  <section id="news">
    <h2>Announcements</h2>
    <p>New study guides are added every Monday.</p>
  </section>

</div>

<aside>
  <h2>Study Tips</h2>
  <ul>
    <li>Study in 25-minute blocks.</li>
    <li>Take short breaks.</li>
    <li>Review notes the same day.</li>
  </ul>
</aside>
@endsection