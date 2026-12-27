<li>
  @if(!empty($resource['ImageFile']))
    <img src="uploads/{{ rawurlencode($resource['ImageFile']) }}" alt="" width="120">
  @endif
  <a href="{{ $resource['Url'] }}" target="_blank" rel="noopener">{{ $resource['Title'] }}</a>
  <small>{{ $resource['Description'] }}</small>
  <small class="cat-tag">{{ $resource['CategoryName'] }}</small>
  @if($username)
    <span class="actions">
      <a href="edit.php?id={{ $resource['ResourceID'] }}">Edit</a>
      <a href="delete.php?id={{ $resource['ResourceID'] }}">Delete</a>
    </span>
  @endif
</li>