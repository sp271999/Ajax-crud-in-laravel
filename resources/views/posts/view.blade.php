<!doctype html>
<html lang="en">
<head>
    <title>View Post</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- CSRF --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="bg-light">

<div class="container py-4">

    {{-- Back --}}
    <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
        ← Back to Posts
    </a>

    {{-- POST --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h3>{{ $post->title }}</h3>
            <!-- <p class="text-muted">
                Posted on {{ $post->created_at->format('d M Y, h:i A') }}
            </p> -->

            @if($post->body)
                <p style="white-space: pre-line">{{ $post->body }}</p>
            @endif
        </div>
    </div>

    {{-- FILES --}}
<div class="card shadow-sm mb-4">
    <div class="card-header"><strong>Attached Files</strong></div>
    <div class="card-body">

        @if($post->files->count())
            <div class="row g-3">
                @foreach($post->files as $file)
                    @php
                        $ext = strtolower(pathinfo($file->filename, PATHINFO_EXTENSION));
                        $isImage = in_array($ext, ['jpg','jpeg','png','gif','webp']);
                        $fileUrl = asset('storage/' . $file->filename);
                    @endphp

                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-body text-center">

                                <h6 class="text-truncate">
                                    {{ $file->original_name }}
                                </h6>

                                {{-- IMAGE --}}
                                @if($isImage)
                                    <img src="{{ $fileUrl }}"
                                         class="img-fluid rounded border mb-2"
                                         style="max-height:180px">
                                @else
                                    {{-- PDF / DOC ICON --}}
                                    <div class="fs-1 mb-2">📄</div>
                                @endif

                                {{-- OPEN FILE --}}
                                <a href="{{ $fileUrl }}"
                                   target="_blank"
                                   class="btn btn-sm btn-outline-primary w-100">
                                    Open
                                </a>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted">No files attached.</p>
        @endif
    </div>
</div>

    {{-- COMMENTS --}}
    <div class="card shadow-sm">
        <div class="card-header"><strong>Comments</strong></div>
        <div class="card-body">

            <div id="commentList">
                @forelse($post->comments as $comment)
                    <div class="border-bottom mb-3 pb-2">
                        <div class="small text-muted d-flex justify-content-between">
                            <span>{{ $comment->name ?? 'Anonymous' }}</span>
                            <span>{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <p>{{ $comment->comment }}</p>
                    </div>
                @empty
                    <p class="text-muted" id="noComments">
                        No comments yet. Be the first one!
                    </p>
                @endforelse
            </div>

            <hr>

            {{-- ADD COMMENT --}}
            <form id="commentForm">
                @csrf
                <input type="hidden" name="post_id" value="{{ $post->id }}">

                <textarea name="comment"
                          class="form-control mb-2"
                          rows="3"
                          required
                          placeholder="Write your comment"></textarea>

                <button class="btn btn-primary btn-sm">
                    Post Comment
                </button>
            </form>
        </div>
    </div>
</div>

{{-- jQuery --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function () {

    $('#commentForm').submit(function (e) {
        e.preventDefault();

        let postId = $('input[name="post_id"]').val();   // ✅ get hidden input
        let comment = $('textarea[name="comment"]').val(); // ✅ get textarea

        $.ajax({
            url: "/comments/store",
            type: "POST",
            data: {
                post_id: postId,
                comment: comment,
                _token: $('meta[name="csrf-token"]').attr('content')
            },

            success: function (res) {
                console.log(res);

                // ✅ append comment instantly (no refresh)
                $('#noComments').remove();

                $('#commentList').prepend(`
                    <div class="border-bottom mb-3 pb-2">
                        <div class="small text-muted d-flex justify-content-between">
                            <span>Anonymous</span>
                            <span>just now</span>
                        </div>
                        <p>${comment}</p>
                    </div>
                `);

                $('textarea[name="comment"]').val(''); // clear textarea
            },

            error: function (xhr) {
                console.error(xhr.responseText);
                alert('Failed to post comment');
            }
        });
    });

});
</script>


{{-- Bootstrap --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
