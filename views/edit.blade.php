@extends('layout')

@section('title', 'Edit Resource - StudyNest')

@section('content')
<div class="content">
  <section>
    <h2>Edit Resource</h2>

    @if($errors)
      <ul class="errors">
        @foreach($errors as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    @endif

    <form method="post" enctype="multipart/form-data" class="resource-form">
      @include('partials.resource-fields')

      @if(!empty($image))
        <p>Current image:<br>
          <img src="uploads/{{ rawurlencode($image) }}" alt="" width="150">
        </p>
      @endif

      <label for="file">Replace image (JPG, PNG or WEBP, maximum 2 MB)</label>
      <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

      <button type="submit">Save changes</button>
    </form>
  </section>
</div>
@endsection