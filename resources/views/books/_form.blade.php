<div class="mb-4">
  <label>Title</label>
  <input type="text" name="title" value="{{ old('title',$book->title ?? '') }}" class="input"/>
</div>
<div class="mb-4">
  <label>Author</label>
  <input type="text" name="author" value="{{ old('author',$book->author ?? '') }}" class="input"/>
</div>
<div class="mb-4">
  <label>Year</label>
  <input type="number" name="published_year" value="{{ old('published_year',$book->published_year ?? '') }}" class="input"/>
</div>
<div class="mb-4">
  <label>Genre</label>
  <select name="genre_id" class="input">
    <option value="">-- choose genre --</option>
    @foreach($genres as $g)
      <option value="{{ $g->id }}" 
         {{ old('genre_id',$book->genre_id ?? '')==$g->id?'selected':'' }}>
         {{ $g->name }}
      </option>
    @endforeach
  </select>
</div>
<div class="mb-4">
  <label>Synopsis</label>
  <textarea name="synopsis" class="input">{{ old('synopsis',$book->synopsis ?? '') }}</textarea>
</div>
<div class="mb-4">
  <label>Cover Image</label>
  <input type="file" name="cover_image" class="input"/>
</div>
