@extends('layout')

@section('title', 'Login - StudyNest')

@section('content')
<div class="content">
  <section>
    <h2>Login</h2>

    @if($error)
      <ul class="errors">
        <li>{{ $error }}</li>
      </ul>
    @endif

    <form method="post" class="resource-form">
      <input type="text" name="username" placeholder="Username" value="{{ $old }}">
      <input type="password" name="password" placeholder="Password">
      <button type="submit">Login</button>
    </form>
  </section>
</div>
@endsection