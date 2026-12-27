<header class="site-header">
  <h1 class="brand">StudyNest</h1>
  <nav>
    <ul class="nav-links">
      <li><a href="index.php#courses">Courses</a></li>
      <li><a href="index.php#resources">Resources</a></li>
      <li><a href="index.php#media">Watch and Listen</a></li>
      <li><a href="index.php#news">Announcements</a></li>
      @if($username)
        <li><a href="add.php">Add Resource</a></li>
        <li>{{ $username }}</li>
        <li><a href="logout.php">Logout</a></li>
      @else
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
      @endif
    </ul>
  </nav>
</header>