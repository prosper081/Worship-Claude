<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Worship-Claude – Home</title>
    <!-- Bootstrap 5 CSS + Icons + Custom Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background: #fefefe;
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        }
        /* Smooth scroll */
        html {
            scroll-behavior: smooth;
        }
        /* Navbar Sticky */
        .navbar {
            backdrop-filter: blur(8px);
            background: rgba(255,255,255,0.95) !important;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        /* Hero section */
        .hero {
            background: linear-gradient(135deg, #e6f0fa 0%, #ffffff 100%);
            padding: 5rem 0;
            margin-bottom: 2rem;
            border-radius: 0 0 2rem 2rem;
            position: relative;
            overflow: hidden;
        }
        .hero::after {
            content: '';
            position: absolute;
            bottom: -30px;
            left: 0;
            right: 0;
            height: 60px;
            background: #fefefe;
            border-radius: 60% 60% 0 0 / 100% 100% 0 0;
        }
        /* Service cards */
        .service-card {
            transition: transform 0.2s, box-shadow 0.2s;
            border-radius: 1.25rem;
            background: white;
            border: none;
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        /* Prayer cards */
        .prayer-card {
            background: white;
            border-left: 4px solid #0d6efd;
            border-radius: 1rem;
            transition: all 0.25s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.03);
            height: 100%;
        }
        .prayer-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(13,110,253,0.08);
            border-left-width: 6px;
        }
        .pray-btn {
            background: none;
            border: none;
            color: #6c757d;
            font-size: 0.85rem;
            transition: color 0.2s;
        }
        .pray-btn:hover {
            color: #0d6efd;
        }
        footer {
            background: #f8f9fa;
            padding: 2rem 0;
            margin-top: 3rem;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }
        .form-card {
            border-radius: 1.5rem;
            background: white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            transition: box-shadow 0.2s;
        }
        .form-card:hover {
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        .btn-primary {
            background: #0d6efd;
            border: none;
            padding: 0.6rem 1.8rem;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-primary:hover {
            background: #0b5ed7;
            transform: scale(1.02);
        }
        @media (max-width: 768px) {
            .hero { padding: 3rem 0; }
            .hero h1 { font-size: 2rem; }
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="#">
            <i class="fas fa-church me-2"></i> Worship-Claude
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#prayers">Prayer Wall</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                {{--  Dashboard button --}}
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary rounded-pill px-4 ms-lg-3">
                        <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                    </a>
                </li>
             
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section id="home" class="hero">
    <div class="container text-center position-relative" style="z-index: 2;">
        <h1 class="display-4 fw-bold text-primary">Welcome to Worship-Claude</h1>
        <p class="lead mt-3">A place of hope, healing, and community.<br>Join us Sundays at 10 AM</p>
        <a href="#prayers" class="btn btn-primary btn-lg rounded-pill px-5 mt-2">
            <i class="fas fa-praying-hands me-2"></i> Share a Prayer Request
        </a>
    </div>
</section>

<!-- Service Times -->
<div class="container mt-5 pt-4">
    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="service-card p-4 shadow-sm">
                <i class="fas fa-sun fa-3x text-primary mb-3"></i>
                <h5 class="fw-bold">Sunday Worship</h5>
                <p class="text-muted mb-0">10:00 AM & 12:30 PM</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="service-card p-4 shadow-sm">
                <i class="fas fa-praying-hands fa-3x text-primary mb-3"></i>
                <h5 class="fw-bold">Prayer Meeting</h5>
                <p class="text-muted mb-0">Wednesdays 7:00 PM</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="service-card p-4 shadow-sm">
                <i class="fas fa-users fa-3x text-primary mb-3"></i>
                <h5 class="fw-bold">Youth Night</h5>
                <p class="text-muted mb-0">Fridays 6:30 PM</p>
            </div>
        </div>
    </div>
</div>

<!-- Prayer Wall Section -->
<section id="prayers" class="container my-5 py-4">
    <div class="text-center mb-5">
        <h2 class="fw-bold display-6"><i class="fas fa-heart text-primary me-2"></i> Prayer Wall</h2>
        <p class="text-muted lead">Share your heart, and pray for others.</p>
    </div>

    <!-- List of prayer requests -->
    <div class="row g-4 mb-5">
        @forelse($prayerRequests as $prayer)
            <div class="col-md-6 col-lg-4">
                <div class="prayer-card p-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-user-circle text-primary fs-3 me-3"></i>
                        <div>
                            <strong class="d-block">{{ $prayer->name ?? 'Anonymous' }}</strong>
                            <small class="text-muted">{{ $prayer->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                    <p class="mb-3">{{ $prayer->prayer_request }}</p>
                    <div class="text-end">
                        <button class="pray-btn" onclick="alert('Thank you for praying! 🙏')">
                            <i class="fas fa-hands-praying me-1"></i> Pray for this
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted py-5">
                <i class="fas fa-pray fa-3x mb-3 d-block"></i>
                <p class="lead">No prayer requests yet. Be the first to share.</p>
            </div>
        @endforelse
    </div>

    <!-- Submit Prayer Request Form -->
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="form-card p-4 p-md-5">
                <h4 class="mb-4"><i class="fas fa-pen-alt text-primary me-2"></i> Submit a Prayer Request</h4>
                <form action="{{ route('prayer.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Name (optional)</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Sarah or Anonymous" value="{{ old('name') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact (optional)</label>
                        <input type="text" name="contact" class="form-control" placeholder="Email or phone (kept private)" value="{{ old('contact') }}">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Prayer Request <span class="text-danger">*</span></label>
                        <textarea name="prayer_request" class="form-control" rows="4" required placeholder="What would you like us to pray about?">{{ old('prayer_request') }}</textarea>
                        @error('prayer_request') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 py-2">
                        <i class="fas fa-paper-plane me-2"></i> Send Request
                    </button>
                </form>
                @if(session('success'))
                    <div class="alert alert-success mt-4 mb-0">{{ session('success') }}</div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer id="contact">
    <div class="container">
        <p class="mb-1">&copy; {{ date('Y') }} Worship-Claude. All are welcome.</p>
        <small class="text-muted">123 Faith Ave, Your City | office@worship-claude.org</small>
        <div class="mt-2">
            <a href="#" class="text-muted mx-2"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="text-muted mx-2"><i class="fab fa-twitter"></i></a>
            <a href="#" class="text-muted mx-2"><i class="fab fa-instagram"></i></a>
        </div>
    </div>
</footer>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>