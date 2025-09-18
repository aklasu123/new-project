<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @include('admin.admincss')
</head>
<body>
    <!-- Sidebar -->
    @include('admin.sidebar')

    <!-- Main Content -->
    <div id="content">
        <!-- Top Bar -->
     @include('admin.header')

        <!-- Main Content -->
        @include('admin.main')

        <!-- Footer -->
        @include('admin.footer')
    </div>


</body>
</html>