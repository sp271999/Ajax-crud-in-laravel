<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>File</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
     
      <div class="container">

      <h2>Ajax File crud </h2>

       <!-- Upload Form -->
    <form id="uploadForm" enctype="multipart/form-data">
        <div class="mb-2">
            <label>Title</label>
            <input type="text" name="title" class="form-control">
        </div>

        <div class="mb-2">
            <label>Choose File</label>
            <input type="file" name="file" class="form-control">
        </div>

        <button class="btn btn-primary" type="submit">Upload</button>
    </form>
    
    <hr>

     <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>File</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="fileTable"></tbody>
    </table>

      </div>

      <script>
        $(document).ready(function () {

             $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
        }
    });


    loadFiles();   // load on page open

    // ------------------------------
    // UPLOAD FILE AJAX
    // ------------------------------
    $("#uploadForm").submit(function (e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: "/file",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,

            success: function () {
                $("#uploadForm")[0].reset();
                loadFiles();
                alert("File uploaded successfully!");
            }
        });
    });
  
     function loadFiles() {
        $.get("/list", function (res) {
            let rows = "";

            $.each(res, function (i, file) {

                rows += `
                    <tr>
                        <td>${file.id}</td>
                        <td>${file.title}</td>
                        <td>
                            <a href="/download/${file.id}" class="btn btn-success btn-sm">Download</a>
                        </td>
                        <td>
                            <button class="btn btn-danger btn-sm" onclick="deleteFile(${file.id})">Delete</button>
                        </td>
                    </tr>
                `;
            });

            $("#fileTable").html(rows);
        });
    }

});

// ------------------------------
// DELETE FILE AJAX
// ------------------------------
function deleteFile(id) {
    if (!confirm("Delete this file?")) return;

    $.ajax({
        url: "/delete/" + id,
        type: "DELETE",
        data: { _token: $("meta[name='csrf-token']").attr("content") },

        success: function () {
            alert("File deleted!");
            location.reload();
        }
    });
}
</script>

</body>
</html>

      </script>

</body>
</html>