@extends('layout')

@section('title', 'Delete Resource - StudyNest')

@section('content')
<div class="content">
  <section>
    <h2>Delete Resource</h2>

    @if($error)
      <p class="errors">{{ $error }}</p>
    @endif

    <p>Are you sure you want to delete <strong>{{ $record['Title'] }}</strong>?</p>

    <form method="post" class="resource-form">
      <button type="submit">Yes, delete</button>
      <a href="index.php#resources">Cancel</a>
    </form>
  </section>
</div>
@endsection