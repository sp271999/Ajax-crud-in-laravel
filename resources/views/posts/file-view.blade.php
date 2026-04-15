<!doctype html>
<html>
<head>
    <title>View File</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-5">
<div class="container">

    <h2>File Details</h2>

    <div class="card p-3">
        <p><strong>Original Name:</strong> {{ $file->original_name }}</p>
        <p><strong>Stored File:</strong> {{ $file->filename }}</p>
        <p><strong>Belongs to Post:</strong> {{ $file->post->title }}</p>

        @if(Str::contains($file->filename, ['jpg','png','jpeg','gif','webp']))
            <img src="{{ asset('storage/posts/' . $file->filename) }}" class="img-fluid mt-3" style="max-width:300px">
        @endif

        <div class="mt-4">
            <a href="{{ route('posts.file.download', $file->id) }}" class="btn btn-success">Download</a>

            <form action="{{ route('posts.file.delete', $file->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">Delete</button>
            </form>

            <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

</div>
</body>
</html>
