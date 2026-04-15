<!doctype html>
<html>
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AJAX CRUD - Posts (Multiple Files)</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body class="p-5">
<div class="container">
    <h1>AJAX CRUD - Posts (Multiple Files Upload)</h1>

    <form id="postForm" enctype="multipart/form-data">
        <input type="hidden" id="post_id" name="post_id">

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" id="title" class="form-control">
        </div>

        <div class="mb-3">
            <label>Body</label>
            <textarea name="body" id="body" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Images / Files (Multiple)</label>
            <input type="file" name="files[]" id="files" multiple class="form-control">
        </div>

        <button type="submit" id="saveBtn" class="btn btn-primary">Save</button>
        <button type="button" id="resetBtn" class="btn btn-secondary">Reset</button>
    </form>

    <hr>

    <h3>All Posts</h3>
    <button id="deleteSelectedPostsBtn" class="btn btn-danger mb-3">
        Delete Selected Posts
    </button>

    <table class="table table-bordered" id="postsTable">
        <thead>
        <tr>
            <th ><input type="checkbox" id="selectAll"></th>
            <th>ID</th>
            <th>Title</th>
            <th>Body</th>
            <th>Files</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<script>
$.ajaxSetup({
    headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") }
});

// RESET FORM
function resetForm() {
    $('#postForm')[0].reset();
    $('#post_id').val('');
    $('#saveBtn').text('Save');
}

// LOAD POSTS LIST
function loadPosts() {
    $.get("{{ route('posts.list') }}", function(data){
        const tbody = $('#postsTable tbody').empty();

        data.forEach(function(post){
            let filesHtml = '';

            if (post.files && post.files.length) {
                filesHtml += `<ul class="list-group">`;

                post.files.forEach(f => {
                    filesHtml += `
                        <li class="list-group-item d-flex justify-content-between">
                            <span>${f.original_name}</span>
                            
                        </li>
                    `;
                });

                filesHtml += `</ul>`;
            }

            const row = `
                <tr>
        <td><input type="checkbox" class="post-checkbox" data-id="${post.id}"></td>

        <td>${post.id}</td>
        <td>${post.title}</td>
        <td>${post.body ?? ''}</td>
        <td>${filesHtml}</td>

        <td>

             <a href="/posts/${post.id}/download-all" 
       class="btn btn-sm btn-success">
       Download 
    </a>
             <button class="btn btn-sm btn-warning view-btn" data-id="${post.id}">View</button>
            <button class="btn btn-sm btn-info edit-btn" data-id="${post.id}">Edit</button>
            <button class="btn btn-sm btn-danger delete-btn" data-id="${post.id}">Delete</button>
        </td>
    </tr>
            `;

            tbody.append(row);
        });
    });
}

$(document).ready(function(){
    loadPosts();

    // SELECT ALL POSTS
    $(document).on('change', '#selectAll', function () {
        $('.post-checkbox').prop('checked', $(this).prop('checked'));
    });

    $(document).on('change', '.post-checkbox', function(){
        $('#selectAll').prop(
            $('.post-checkbox').length === $('.post-checkbox:checked').length
        );
    });

    $('#resetBtn').click(resetForm);

    // CREATE / UPDATE POST
    $('#postForm').submit(function(e){
        e.preventDefault();

        let postId = $('#post_id').val();
        let url = postId ? "/posts/" + postId : "{{ route('posts.store') }}";

        let formData = new FormData(this);

        if (postId) formData.append('_method', 'PUT');

        $.ajax({
            url: url,
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,

            success: function(res){
                alert(res.message || 'Saved Successfully');
                resetForm();
                loadPosts();
            },

            error: function(xhr){
                alert("Something went wrong.");
            }
        });
    });

//    view
    $(document).on("click", ".view-btn", function () {
    const id = $(this).data("id");
    window.location.href = "/posts/" + id + "/view";
});


    // EDIT POST
    $(document).on("click", ".edit-btn", function(){
        const id = $(this).data('id');

        $.get('/posts/' + id, function(post){
            $('#post_id').val(post.id);
            $('#title').val(post.title);
            $('#body').val(post.body);
            $('#saveBtn').text('Update');

            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    });

    // DELETE POST
    $(document).on("click", ".delete-btn", function(){
        const id = $(this).data('id');
        if (!confirm("Delete this post?")) return;

        $.ajax({
            url: "/posts/" + id,
            method: "DELETE",
            success: function(){
                loadPosts();
            }
        });
    });

    // DELETE SINGLE FILE
    $(document).on("click", ".delete-file-btn", function () {
        const fileId = $(this).data("file-id");

        if (!confirm("Delete this file?")) return;

        $.ajax({
            url: "/posts/file/" + fileId,
            method: "DELETE",
            success: function () {
                alert("File deleted");
                loadPosts();
            }
        });
    });

    // DELETE MULTIPLE POSTS
    $(document).on('click', '#deleteSelectedPostsBtn', function () {
        let ids = $('.post-checkbox:checked').map(function(){ 
            return $(this).data('id');
        }).get();

        if (ids.length === 0) {
            alert("No posts selected");
            return;
        }

        if (!confirm("Delete selected posts?")) return;

        $.ajax({
            url: "/posts/delete-multiple",
            method: "DELETE",
            data: { ids: ids },
            success: function (res) {
                alert(res.message || "Deleted successfully");
                loadPosts();
            }
        });
    });

});
</script>

</body>
</html>
