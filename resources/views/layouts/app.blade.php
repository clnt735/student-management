<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #1a1a1a;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --danger-color: #dc3545;
            --light-bg: #faf8f6;
            --border-color: #e8e4df;
            --accent-color: #8b5a3c;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #faf8f6 0%, #f5f1ed 100%);
            min-height: 100vh;
            color: #1a1a1a;
        }
        
        .navbar {
            background: #ffffff !important;
            border-bottom: 1px solid #e8e4df;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        
        .navbar-brand {
            font-size: 1.25rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            color: #1a1a1a !important;
            transition: transform 0.2s ease;
        }
        
        .navbar-brand:hover {
            transform: translateX(2px);
        }
        
        .container {
            max-width: 1000px;
            padding: 2rem 1rem;
        }
        
        .card {
            border: 1px solid #e8e4df;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
            transition: box-shadow 0.3s ease;
        }
        
        .card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        
        .btn {
            font-weight: 500;
            border-radius: 0.375rem;
            transition: all 0.2s ease;
            letter-spacing: 0.3px;
        }
        
        .btn-primary {
            background: #1a1a1a;
            border-color: #1a1a1a;
            box-shadow: 0 2px 4px rgba(26, 26, 26, 0.15);
        }
        
        .btn-primary:hover {
            background: #0a0a0a;
            border-color: #0a0a0a;
            box-shadow: 0 4px 8px rgba(26, 26, 26, 0.25);
            transform: translateY(-1px);
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(5px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>



<div class="container">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>