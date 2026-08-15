@props(['action', 'method' => 'POST', 'note' => null, 'submitLabel' => 'Save Note'])

<form action="{{ $action }}" method="POST">
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif
    <div class="form-group mb-3">
        <label for="title">Title</label>
        <input type="text" name="title" placeholder="Enter the note title" id="title"
            class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $note?->title) }}">
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group mb-3">
        <label for="content">Content</label>
        <textarea name="content" placeholder="Enter the note content" id="content"
            class="form-control @error('content') is-invalid @enderror">{{ old('content', $note?->content) }}</textarea>
        @error('content')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
</form>
