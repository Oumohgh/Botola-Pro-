<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Botola Pro Connect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
        }

        body {
            background: linear-gradient(135deg, #7B2CBF 0%, #5A189A 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Navbar Styles */
        .navbar {
            background-color: white !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand img {
            height: 50px;
            width: auto;
        }

        .navbar-nav .nav-link {
            color: #333 !important;
            margin-left: 15px;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: #7B2CBF !important;
        }

        .navbar-nav .nav-link.login {
            background: linear-gradient(135deg, #7B2CBF 0%, #5A189A 100%);
            color: white !important;
            padding: 8px 20px !important;
            border-radius: 5px;
            margin-left: 15px;
        }

        .navbar-nav .nav-link.login:hover {
            opacity: 0.9;
        }

        /* Main Content */
        main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .register-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 40px;
            width: 100%;
            max-width: 500px;
            animation: slideUp 0.5s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .register-card h2 {
            color: #333;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .register-card .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            color: #333;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .form-control {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #7B2CBF;
            box-shadow: 0 0 0 0.2rem rgba(123, 44, 191, 0.1);
        }

        .form-select {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px 15px;
            font-size: 0.95rem;
        }

        .form-select:focus {
            border-color: #7B2CBF;
            box-shadow: 0 0 0 0.2rem rgba(123, 44, 191, 0.1);
        }

        /* Avatar Upload */
        .avatar-upload {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 25px;
        }

        .avatar-preview {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            overflow: hidden;
            border: 3px solid #7B2CBF;
        }

        .avatar-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar-preview i {
            font-size: 2.5rem;
            color: #7B2CBF;
        }

        .avatar-input-label {
            cursor: pointer;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
            background: linear-gradient(135deg, #7B2CBF 0%, #5A189A 100%);
            padding: 8px 16px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .avatar-input-label:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        #avatarInput {
            display: none;
        }

        /* Checkbox */
        .form-check {
            margin-bottom: 25px;
        }

        .form-check-input {
            width: 18px;
            height: 18px;
            margin-top: 3px;
            cursor: pointer;
            border-color: #ddd;
        }

        .form-check-input:checked {
            background-color: #2FA84F;
            border-color: #2FA84F;
        }

        .form-check-input:focus {
            border-color: #7B2CBF;
            box-shadow: 0 0 0 0.2rem rgba(123, 44, 191, 0.1);
        }

        .form-check-label {
            color: #666;
            margin-left: 8px;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .form-check-label a {
            color: #7B2CBF;
            text-decoration: none;
            font-weight: 600;
        }

        .form-check-label a:hover {
            text-decoration: underline;
        }

        /* Button */
        .btn-register {
            background: linear-gradient(135deg, #2FA84F 0%, #229d3d 100%);
            color: white;
            border: none;
            padding: 12px 20px;
            font-weight: 600;
            border-radius: 8px;
            width: 100%;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .btn-register:hover {
            background: linear-gradient(135deg, #229d3d 0%, #1a7a30 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(47, 168, 79, 0.3);
            color: white;
        }

        .btn-register:active {
            transform: translateY(0);
        }

        /* Login Link */
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 0.9rem;
        }

        .login-link a {
            color: #7B2CBF;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        /* Footer Styles */
        footer {
            background: linear-gradient(135deg, #4a1a7a 0%, #2d0a4d 100%);
            color: white;
            padding: 40px 20px 20px;
            margin-top: auto;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }

        .footer-column h5 {
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li {
            margin-bottom: 10px;
        }

        .footer-column ul li a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-column ul li a:hover {
            color: #2FA84F;
        }

        .footer-logo img {
            height: 80px;
            width: auto;
            margin-bottom: 15px;
        }

        .footer-description {
            color: #ccc;
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }

        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-radius: 50%;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            background: #2FA84F;
            transform: translateY(-3px);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
            text-align: center;
            color: #999;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .register-card {
                padding: 30px 20px;
            }

            .navbar-nav .nav-link {
                margin-left: 0;
                padding: 8px 0 !important;
            }

            main {
                padding: 30px 15px;
            }

            .footer-content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="#">
                <img src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/image-GpIycuhGCvj1yRpnF9UuNaFeiiMDw8.png" alt="Botola Pro">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('home')}}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('matches') }}">Matches</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('fantasy') }}">Fantasy League</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('rank') }}">Rankings</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link login" href="{{ route('login') }}">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


    <main>
        <div class="register-card">
            <h2>Create Account</h2>
            <p class="subtitle">Join Botola Pro Connect today</p>

            <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data">
                @csrf


                <div class="avatar-upload">
                    <div class="avatar-preview" id="avatarPreview">
                        <i class="fas fa-user"></i>
                    </div>
                    <label for="avatarInput" class="avatar-input-label">
                        <i class="fas fa-camera"></i> Upload Avatar
                    </label>
                    <input type="file" id="avatarInput" name="avatar" accept="image/*">
                </div>

                <!-- Full Name -->
                <div class="form-group">
                    <label for="fullName" class="form-label">Full Name</label>
                    <input
                        type="text"
                        class="form-control @error('name') is-invalid @enderror"
                        id="fullName"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter your full name"
                        required
                    >
                    @error('name')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input
                        type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        required
                    >
                    @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        class="form-control @error('password') is-invalid @enderror"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-group">
                    <label for="confirmPassword" class="form-label">Confirm Password</label>
                    <input
                        type="password"
                        class="form-control @error('password_confirmation') is-invalid @enderror"
                        id="confirmPassword"
                        name="password_confirmation"
                        placeholder="Confirm your password"
                        required
                    >
                    @error('password_confirmation')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Favorite Team -->
                <div class="form-group">
                    <label for="favoriteTeam" class="form-label">Favorite Team</label>
                    <select
                        class="form-select @error('favorite_team') is-invalid @enderror"
                        id="favoriteTeam"
                        name="favorite_team"
                        required
                    >
                        <option value="">Select your favorite team</option>
                        <option value="raja" @selected(old('favorite_team') === 'raja')>Raja Club Athletic</option>
                        <option value="wydad" @selected(old('favorite_team') === 'wydad')>Wydad Casablanca</option>
                        <option value="fez" @selected(old('favorite_team') === 'fez')>Fez FC</option>
                        <option value="marrakech" @selected(old('favorite_team') === 'marrakech')>FC Marrakech</option>
                        <option value="berkane" @selected(old('favorite_team') === 'berkane')>US Berkane</option>
                        <option value="casablanca" @selected(old('favorite_team') === 'casablanca')>Casablanca SC</option>
                        <option value="nahda" @selected(old('favorite_team') === 'nahda')>Nahda Tanger</option>
                        <option value="meknes" @selected(old('favorite_team') === 'meknes')>FC Meknes</option>
                        <option value="rabat" @selected(old('favorite_team') === 'rabat')>ASFAR Rabat</option>
                        <option value="other" @selected(old('favorite_team') === 'other')>Other Team</option>
                    </select>
                    @error('favorite_team')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Terms & Conditions -->
                <div class="form-check">
                    <input
                        type="checkbox"
                        class="form-check-input @error('terms') is-invalid @enderror"
                        id="terms"
                        name="terms"
                        required
                    >
                    <label class="form-check-label" for="terms">
                        I agree to the <a href="#">Terms & Conditions</a>
                    </label>
                    @error('terms')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Register Button -->
                <button type="submit" class="btn btn-register">
                    <i class="fas fa-user-plus me-2"></i>Register
                </button>

                <!-- Login Link -->
                <div class="login-link">
                    Already have an account? <a href="{{ route('login') }}">Login here</a>
                </div>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <!-- Column 1: Logo & Description -->
            <div class="footer-column footer-logo">
                <img src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/image-GpIycuhGCvj1yRpnF9UuNaFeiiMDw8.png" alt="Botola Pro Connect">
                <p class="footer-description">
                    Botola Pro Connect is your ultimate football platform for the Moroccan league. Connect with fans, follow matches, and manage your fantasy league.
                </p>
                <div class="social-icons">
                    <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" title="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>


            <div class="footer-column">
                <h5>Quick Links</h5>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Matches</a></li>
                    <li><a href="#">Fantasy League</a></li>
                    <li><a href="#">Rankings</a></li>
                    <li><a href="#">Teams</a></li>
                </ul>
            </div>


            <div class="footer-column">
                <h5>More</h5>
                <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                    <li><a href="#">FAQ</a></li>
                </ul>
            </div>
        </div>


        <div class="footer-bottom">
            <p>&copy; 2026 Botola Pro Connect. All rights reserved.</p>
        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>

        const avatarInput = document.getElementById('avatarInput');
        const avatarPreview = document.getElementById('avatarPreview');

        avatarInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    avatarPreview.innerHTML = `<img src="${event.target.result}" alt="Avatar Preview">`;
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>
