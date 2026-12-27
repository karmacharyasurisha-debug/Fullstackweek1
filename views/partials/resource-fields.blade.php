<label for="title">Title</label>
<input type="text" id="title" name="title" maxlength="100" value="{{ $title }}">

<label for="description">Description</label>
<input type="text" id="description" name="description" maxlength="255" value="{{ $description }}">

<label for="url">Web address (URL)</label>
<input type="text" id="url" name="url" maxlength="255" placeholder="https://example.com" value="{{ $url }}">

<label for="course_id">Course</label>
<select id="course_id" name="course_id">
  <option value="">-- Choose a course --</option>
  @foreach($courses as $c)
    <option value="{{ $c['CourseID'] }}" {{ (string) $courseId === (string) $c['CourseID'] ? 'selected' : '' }}>
      {{ $c['Title'] }}
    </option>
  @endforeach
</select>

<label for="category_id">Category</label>
<select id="category_id" name="category_id">
  <option value="">-- Choose a category --</option>
  @foreach($categories as $cat)
    <option value="{{ $cat['CategoryID'] }}" {{ (string) $categoryId === (string) $cat['CategoryID'] ? 'selected' : '' }}>
      {{ $cat['CategoryName'] }}
    </option>
  @endforeach
</select>