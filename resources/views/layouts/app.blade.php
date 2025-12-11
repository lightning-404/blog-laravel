<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel Blog') }}</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700" rel="stylesheet" />

    
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: radial-gradient(circle at top left, #e0f4ff, #f6f9ff, #fef6ff);
            min-height: 100vh;
        }

        .main-wrapper {
            padding-bottom: 40px;
        }

        .page-header {
            margin-bottom: 1.5rem;
        }

        .page-header h1 {
            font-weight: 700;
            letter-spacing: 0.03em;
        }

        .badge-category {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
        }

        .card-blog {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.12);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
            background: #ffffff;
        }

        .card-blog:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.18);
        }

        .card-blog img {
            border-bottom: 1px solid rgba(148, 163, 184, 0.35);
        }

        .btn-gradient {
            background: linear-gradient(135deg, #6366f1, #ec4899);
            border: none;
            color: #fff !important;
        }

        .btn-gradient:hover {
            opacity: 0.9;
            color: #fff !important;
        }

        .pill-btn {
            border-radius: 999px;
        }

        .hero-section {
            padding: 32px 24px;
            border-radius: 24px;
            background: linear-gradient(135deg, #4f46e5, #ec4899);
            color: #ffffff;
            box-shadow: 0 18px 45px rgba(79, 70, 229, 0.45);
            margin-bottom: 24px;
        }

        .hero-section h1 {
            font-size: 2rem;
            font-weight: 700;
        }

        .hero-section p {
            margin-bottom: 0;
            opacity: 0.92;
        }

        footer {
            font-size: 0.85rem;
            color: #64748b;
        }

        .fav-star {
            font-size: 1rem;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

   
    @include('layouts.navigation')

    <div class="main-wrapper">
        <div class="container my-4">
            
            @if (session('success'))
                <div class="alert alert-success shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger shadow-sm">
                    <strong>حدثت بعض الأخطاء:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            
            @yield('content')

            <footer class="mt-5 text-center">
               شو الاخبار ماشي الحال كلو تميم   Laravel  مرحبا🧑‍💻
            </footer>
        </div>
    </div>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
