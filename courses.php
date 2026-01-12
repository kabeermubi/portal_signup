<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select a Course</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card col-md-6 col-12 mx-auto">
            <div class="card-header">Select a Course</div>
            <div class="card-body">
                <div class="d-flex justify-content-center" id="loading-spinner">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
                <div id="departments-content" style="display: none;">
                    <!-- Departments will be loaded here -->
                </div>
            </div>
            <div class="card-footer">
                <button class="btn btn-primary col-12 fa fa-paper-plane"> Submit</button>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        fetch('fetchDept.php?prog=5')
        .then(response => response.text())
        .then(html => {
            document.getElementById('departments-content').innerHTML = html;
            document.getElementById('departments-content').style.display = 'block';
            document.getElementById('loading-spinner').style.display = 'none';
        })
        .catch(error => {
            console.error('Error fetching departments:', error);
            document.getElementById('departments-content').innerHTML = '<p class="text-danger">Error loading departments. Please try again.</p>';
            document.getElementById('departments-content').style.display = 'block';
            document.getElementById('loading-spinner').style.display = 'none';
        });
    });
    </script>
</body>
</html>