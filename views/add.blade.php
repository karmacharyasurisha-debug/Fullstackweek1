@extends('layout')

@section('title', 'Add Resource - StudyNest')

@section('content')
<div class="content">
  <section>
    <h2>Add Resource</h2>

    @if($errors)
      <ul class="errors">
        @foreach($errors as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    @endif

    <form method="post" enctype="multipart/form-data" class="resource-form">
      @include('partials.resource-fields')

      <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
      <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

      <button type="submit">Add</button>
    </form>
  </section>
</div>
@endsection