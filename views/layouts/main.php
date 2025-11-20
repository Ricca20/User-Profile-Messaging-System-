<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? APP_NAME; ?></title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        .avatar {
            object-fit: cover;
        }
        
        /* Simple scrollbar styling */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        
        /* Smooth scrolling for messages */
        #messagesContainer {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body class="bg-gray-50">
    <?php if (isset($_SESSION['user_id'])): ?>
        <!-- Navigation Bar -->
        <nav class="bg-white shadow border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="/messages" class="text-xl font-bold text-blue-600 hover:text-blue-700">
                            <i class="fas fa-comments"></i> <?php echo APP_NAME; ?>
                        </a>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <!-- Unseen Messages Badge -->
                        <div class="relative">
                            <a href="/messages" class="text-gray-600 hover:text-blue-600">
                                <i class="fas fa-envelope"></i>
                                <span id="unseenBadge" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-4 w-4 flex items-center justify-center hidden">0</span>
                            </a>
                        </div>
                        
                        <!-- User Menu -->
                        <div class="flex items-center space-x-2">
                            <?php if (!empty($_SESSION['profile_picture'])): ?>
                                <img src="/uploads/profiles/<?php echo htmlspecialchars($_SESSION['profile_picture']); ?>" 
                                     alt="Profile" 
                                     class="w-8 h-8 rounded-full avatar">
                            <?php else: ?>
                                <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-sm">
                                    <?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="relative">
                                <button id="userMenuBtn" class="text-gray-700 font-medium hover:text-blue-600 focus:outline-none">
                                    <?php echo htmlspecialchars($_SESSION['full_name']); ?>
                                    <i class="fas fa-chevron-down text-xs ml-1"></i>
                                </button>
                                
                                <!-- Dropdown Menu -->
                                <div id="userDropdown" class="absolute right-0 mt-2 w-48 bg-white rounded shadow-lg border border-gray-200 hidden z-10">
                                    <a href="/profile" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        My Profile
                                    </a>
                                    <a href="/messages" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Messages
                                    </a>
                                    <hr class="my-1">
                                    <a href="/logout" class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                        Logout
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    <?php endif; ?>

    <!-- Flash Messages -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded" role="alert">
                <?php echo htmlspecialchars($_SESSION['success']); ?>
            </div>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['errors']['login']) || isset($_SESSION['errors']['register']) || isset($_SESSION['errors']['profile'])): ?>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded" role="alert">
                <?php 
                echo htmlspecialchars($_SESSION['errors']['login'] ?? $_SESSION['errors']['register'] ?? $_SESSION['errors']['profile']); 
                ?>
            </div>
        </div>
        <?php unset($_SESSION['errors']['login'], $_SESSION['errors']['register'], $_SESSION['errors']['profile']); ?>
    <?php endif; ?>

    <!-- Main Content -->
    <main>
        <?php echo $content ?? ''; ?>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <p class="text-center text-gray-600 text-sm">
                &copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.
            </p>
        </div>
    </footer>

    <!-- Update unseen count badge -->
    <?php if (isset($_SESSION['user_id'])): ?>
    <script>
        // Dropdown toggle
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('userMenuBtn');
            const dropdown = document.getElementById('userDropdown');
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdown.classList.toggle('hidden');
            });
            document.addEventListener('click', function(e) {
                if (!btn.contains(e.target) && !dropdown.contains(e.target)) {
                    dropdown.classList.add('hidden');
                }
            });
        });

        function updateUnseenCount() {
            fetch('/messages/unseen-count')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.count > 0) {
                        document.getElementById('unseenBadge').textContent = data.count;
                        document.getElementById('unseenBadge').classList.remove('hidden');
                    } else {
                        document.getElementById('unseenBadge').classList.add('hidden');
                    }
                });
        }
        
        // Update every 5 seconds
        updateUnseenCount();
        setInterval(updateUnseenCount, 5000);
    </script>
    <?php endif; ?>
</body>
</html>
