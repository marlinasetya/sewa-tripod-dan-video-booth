<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Guide - Video Booth & Tripod Rental System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
    </style>
</head>
<body>
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-2xl">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-white mb-2">✨ Login Guide</h1>
                <p class="text-indigo-100">Video Booth & Tripod Rental System</p>
            </div>

            <!-- Status Cards -->
            <div class="grid md:grid-cols-3 gap-4 mb-8">
                <!-- Database Status -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="text-center">
                        <div class="text-3xl mb-2">{{ $stats['users_count'] ?? 0 }}</div>
                        <div class="text-gray-600 font-semibold">Users in DB</div>
                        <div class="text-sm text-green-600 mt-2">✓ Ready</div>
                    </div>
                </div>

                <!-- Tripods Status -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="text-center">
                        <div class="text-3xl mb-2">{{ $stats['tripods_count'] ?? 0 }}</div>
                        <div class="text-gray-600 font-semibold">Tripods Available</div>
                        <div class="text-sm text-green-600 mt-2">✓ Ready</div>
                    </div>
                </div>

                <!-- System Status -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="text-center">
                        <div class="text-3xl mb-2">✓</div>
                        <div class="text-gray-600 font-semibold">System Status</div>
                        <div class="text-sm text-green-600 mt-2">All Systems Go!</div>
                    </div>
                </div>
            </div>

            <!-- Login Credentials -->
            <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">🔐 Test Credentials</h2>
                
                <div class="space-y-4">
                    <!-- USER Role -->
                    <div class="border-l-4 border-pink-500 pl-4 py-3">
                        <div class="font-semibold text-gray-800">👤 User Role</div>
                        <div class="text-sm text-gray-600 mt-1">
                            Email: <code class="bg-gray-100 px-2 py-1 rounded">user@gmail.com</code>
                        </div>
                        <div class="text-sm text-gray-600">
                            Password: <code class="bg-gray-100 px-2 py-1 rounded">user123</code>
                        </div>
                        <div class="text-xs text-gray-500 mt-2">✓ Can view tripods, make rentals & borrowings</div>
                    </div>

                    <!-- PETUGAS Role -->
                    <div class="border-l-4 border-blue-500 pl-4 py-3">
                        <div class="font-semibold text-gray-800">👨‍💼 Petugas Role</div>
                        <div class="text-sm text-gray-600 mt-1">
                            Email: <code class="bg-gray-100 px-2 py-1 rounded">petugas@gmail.com</code>
                        </div>
                        <div class="text-sm text-gray-600">
                            Password: <code class="bg-gray-100 px-2 py-1 rounded">petugas123</code>
                        </div>
                        <div class="text-xs text-gray-500 mt-2">✓ Can manage rentals & borrowings</div>
                    </div>

                    <!-- ADMIN Role -->
                    <div class="border-l-4 border-green-500 pl-4 py-3">
                        <div class="font-semibold text-gray-800">⚙️ Admin Role</div>
                        <div class="text-sm text-gray-600 mt-1">
                            Email: <code class="bg-gray-100 px-2 py-1 rounded">admin@gmail.com</code>
                        </div>
                        <div class="text-sm text-gray-600">
                            Password: <code class="bg-gray-100 px-2 py-1 rounded">admin123</code>
                        </div>
                        <div class="text-xs text-gray-500 mt-2">✓ Full system access with reports</div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="grid md:grid-cols-2 gap-4 mb-8">
                <a href="{{ route('login') }}" class="bg-indigo-600 text-white font-semibold py-3 px-6 rounded-lg hover:bg-indigo-700 transition text-center shadow-lg">
                    🔑 Go to Login Page
                </a>
                <a href="{{ route('register') }}" class="bg-white text-indigo-600 font-semibold py-3 px-6 rounded-lg hover:bg-gray-50 transition text-center shadow-lg border-2 border-indigo-600">
                    📝 Register New Account
                </a>
            </div>

            <!-- Debug Links -->
            <div class="bg-white bg-opacity-10 rounded-lg p-6 mb-8">
                <h3 class="text-white font-semibold mb-4">🔧 Debug Links</h3>
                <div class="grid md:grid-cols-2 gap-3">
                    <a href="/debug/users" class="text-indigo-200 hover:text-white underline text-sm">
                        → View All Users (JSON)
                    </a>
                    <a href="/debug/tripods" class="text-indigo-200 hover:text-white underline text-sm">
                        → View All Tripods (JSON)
                    </a>
                    <a href="{{ route('debug.login') }}" class="text-indigo-200 hover:text-white underline text-sm">
                        → Auto-login as User
                    </a>
                </div>
            </div>

            <!-- Instructions -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">📋 How to Test</h3>
                <ol class="space-y-3 text-gray-700">
                    <li class="flex">
                        <span class="font-bold text-indigo-600 mr-3">1.</span>
                        <span>Click "<strong>Go to Login Page</strong>" button above</span>
                    </li>
                    <li class="flex">
                        <span class="font-bold text-indigo-600 mr-3">2.</span>
                        <span>Choose a role and copy the credentials</span>
                    </li>
                    <li class="flex">
                        <span class="font-bold text-indigo-600 mr-3">3.</span>
                        <span>Paste email and password into the login form</span>
                    </li>
                    <li class="flex">
                        <span class="font-bold text-indigo-600 mr-3">4.</span>
                        <span>Click "Sign In" button</span>
                    </li>
                    <li class="flex">
                        <span class="font-bold text-indigo-600 mr-3">5.</span>
                        <span>You'll be redirected to your role-specific dashboard</span>
                    </li>
                    <li class="flex">
                        <span class="font-bold text-indigo-600 mr-3">6.</span>
                        <span><strong>USER ROLE:</strong> View tripods, make borrowings/rentals</span>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</body>
</html>
