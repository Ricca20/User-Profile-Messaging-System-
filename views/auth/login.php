<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo APP_NAME; ?></title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Logo/Title -->
        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">
                <i class="fas fa-comments text-blue-600"></i> <?php echo APP_NAME; ?>
            </h1>
            <p class="text-gray-600">Sign in to your account</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-lg shadow p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Login</h2>

            <!-- Error Messages -->
            <?php if (isset($_SESSION['errors']['login'])): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <?php echo htmlspecialchars($_SESSION['errors']['login']); ?>
                </div>
                <?php unset($_SESSION['errors']['login']); ?>
            <?php endif; ?>

            <!-- Success Message -->
            <?php if (isset($_SESSION['success'])): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <?php echo htmlspecialchars($_SESSION['success']); ?>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <!-- Login Form -->
            <form action="/login" method="POST" id="loginForm">
                <!-- Username -->
                <div class="mb-4">
                    <label for="username" class="block text-gray-700 text-sm font-medium mb-2">
                        Username
                    </label>
                    <input type="text" 
                           id="username" 
                           name="username" 
                           value="<?php echo htmlspecialchars($_SESSION['old']['username'] ?? ''); ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500"
                           placeholder="Enter your username"
                           required>
                    <?php if (isset($_SESSION['errors']['username'])): ?>
                        <p class="text-red-500 text-xs mt-1"><?php echo htmlspecialchars($_SESSION['errors']['username']); ?></p>
                    <?php endif; ?>
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label for="password" class="block text-gray-700 text-sm font-medium mb-2">
                        Password
                    </label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500"
                           placeholder="Enter your password"
                           required>
                    <?php if (isset($_SESSION['errors']['password'])): ?>
                        <p class="text-red-500 text-xs mt-1"><?php echo htmlspecialchars($_SESSION['errors']['password']); ?></p>
                    <?php endif; ?>
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                        class="w-full bg-blue-600 text-white font-medium py-2 px-4 rounded hover:bg-blue-700">
                    Login
                </button>
            </form>

            <!-- Register Link -->
            <div class="mt-4 text-center">
                <p class="text-gray-600 text-sm">
                    Don't have an account? 
                    <a href="/register" class="text-blue-600 hover:underline">
                        Register
                    </a>
                </p>
            </div>
        </div>

        <!-- Demo Credentials -->
        <div class="mt-4 bg-white rounded-lg shadow p-4">
            <p class="font-medium text-gray-700 mb-2">Demo Accounts:</p>
            <p class="text-sm text-gray-600">john_doe / password123</p>
            <p class="text-sm text-gray-600">jane_smith / password123</p>
        </div>
    </div>



    <?php unset($_SESSION['old'], $_SESSION['errors']); ?>
</body>
</html>
