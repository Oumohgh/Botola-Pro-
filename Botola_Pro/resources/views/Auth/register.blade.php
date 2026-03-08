<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Botola Pro - Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-purple-600 via-purple-700 to-purple-900 min-h-screen flex flex-col">
 
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <img src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/media-JtNKQ865v4EVcbn0nFB6kFmtlTGrtZ.jpeg" alt="Botola Pro Logo" class="h-16 w-16">
                    <div>
                        <h1 class="text-2xl font-bold text-purple-700">Botola Pro</h1>
                        <p class="text-xs text-purple-600">البطولة الاحترافية</p>
                    </div>
                </div>

                <!-- Navigation Links -->
                <ul class="hidden md:flex gap-6 items-center">
                    <li><a href="#" class="text-gray-700 hover:text-purple-700 font-semibold transition">Home</a></li>
                    <li><a href="#" class="text-gray-700 hover:text-purple-700 font-semibold transition">Matches</a></li>
                    <li><a href="#" class="text-gray-700 hover:text-purple-700 font-semibold transition">Fantasy League</a></li>
                    <li><a href="#" class="text-gray-700 hover:text-purple-700 font-semibold transition">Rankings</a></li>
                    <li><a href="#" class="text-gray-700 hover:text-purple-700 font-semibold transition">Login</a></li>
                </ul>

                <!-- Mobile Menu Button -->
                <button class="md:hidden text-gray-700">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="flex-1 flex items-center justify-center px-4 py-8 md:py-12">
        <div class="bg-white rounded-2xl shadow-2xl p-8 md:p-12 w-full max-w-md">
            <!-- Header -->
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-800 mb-2">Create Account</h2>
                <p class="text-gray-600">Join Botola Pro Fantasy League Today</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <!-- Avatar Upload -->
                <div class="flex flex-col items-center mb-6">
                    <div class="w-24 h-24 bg-gray-200 rounded-full flex items-center justify-center overflow-hidden border-4 border-purple-300">
                        <img id="avatarPreview" src="https://via.placeholder.com/96" alt="Avatar" class="w-full h-full object-cover">
                    </div>
                    <label class="mt-4 px-4 py-2 bg-purple-600 text-white rounded-lg cursor-pointer hover:bg-purple-700 transition text-sm font-semibold">
                        Upload Photo
                        <input type="file" id="avatarInput" name="avatar" accept="image/*" class="hidden" onchange="previewAvatar(event)">
                    </label>
                </div>

                <!-- Full Name -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Full Name</label>
                    <input type="text" name="name" placeholder="Your full name" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-purple-600 transition" required>
                    @error('name')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Email Address</label>
                    <input type="email" name="email" placeholder="your@email.com" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-purple-600 transition" required>
                    @error('email')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Password</label>
                    <input type="password" name="password" placeholder="••••••••" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-purple-600 transition" required>
                    @error('password')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" placeholder="••••••••" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-purple-600 transition" required>
                </div>

                <!-- Favorite Team -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Favorite Team</label>
                    <select name="favorite_team" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-purple-600 transition" required>
                        <option value="">Select your favorite team</option>
                        <option value="raja">Raja Casablanca</option>
                        <option value="wydad">Wydad Casablanca</option>
                        <option value="fes">Fès</option>
                        <option value="marrakech">Marrakech</option>
                        <option value="meknes">Meknès</option>
                        <option value="tetouan">Tétouan</option>
                        <option value="oujda">Oujda</option>
                        <option value="tanger">Tanger</option>
                        <option value="ifni">IFNI Midar</option>
                        <option value="tangier">Tangier</option>
                    </select>
                    @error('favorite_team')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
                </div>

                <!-- Terms & Conditions -->
                <div class="flex items-center gap-3">
                    <input type="checkbox" id="terms" name="terms" class="w-4 h-4 text-purple-600 rounded focus:ring-purple-600" required>
                    <label for="terms" class="text-gray-700 text-sm">I agree to the <a href="#" class="text-purple-600 hover:underline font-semibold">Terms & Conditions</a></label>
                </div>
                @error('terms')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror

                <!-- Register Button -->
                <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-3 rounded-lg transition transform hover:scale-105 duration-200 mt-6">
                    Register Now
                </button>

                <!-- Login Link -->
                <p class="text-center text-gray-600 mt-4">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-purple-600 hover:underline font-semibold">Login here</a>
                </p>
            </form>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <!-- About -->
                <div>
                    <h3 class="text-lg font-bold mb-4">About Botola Pro</h3>
                    <p class="text-gray-400 text-sm">Experience the ultimate fantasy football league for Morocco's professional championship.</p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="#" class="hover:text-white transition">Home</a></li>
                        <li><a href="#" class="hover:text-white transition">Matches</a></li>
                        <li><a href="#" class="hover:text-white transition">Standings</a></li>
                        <li><a href="#" class="hover:text-white transition">Contact</a></li>
                    </ul>
                </div>

                <!-- Support -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Support</h3>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="#" class="hover:text-white transition">FAQ</a></li>
                        <li><a href="#" class="hover:text-white transition">Help Center</a></li>
                        <li><a href="#" class="hover:text-white transition">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-white transition">Terms of Service</a></li>
                    </ul>
                </div>

                <!-- Follow Us -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Follow Us</h3>
                    <div class="flex gap-4">
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-facebook-f text-xl"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-twitter text-xl"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-instagram text-xl"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-youtube text-xl"></i></a>
                    </div>
                </div>
            </div>

            <!-- Copyright -->
            <div class="border-t border-gray-700 pt-8 text-center text-gray-400 text-sm">
                <p>&copy; 2024 Botola Pro. All rights reserved. | Made with <span class="text-red-500">❤</span> for Moroccan Football Fans</p>
            </div>
        </div>
    </footer>

    <!-- Avatar Preview Script -->
    <script>
        function previewAvatar(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('avatarPreview').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>
