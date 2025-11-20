<?php ob_start(); ?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Profile Header -->
    <div class="bg-white rounded shadow border border-gray-200 overflow-hidden">
        <!-- Cover Photo -->
        <div class="h-32 bg-blue-600"></div>
        
        <!-- Profile Info -->
        <div class="relative px-6 pb-6">
            <!-- Profile Picture -->
            <div class="absolute -top-16 left-6">
                <?php if (!empty($user['profile_picture'])): ?>
                    <img src="/uploads/profiles/<?php echo htmlspecialchars($user['profile_picture']); ?>" 
                         alt="Profile Picture" 
                         class="w-32 h-32 rounded-full border-4 border-white shadow avatar">
                <?php else: ?>
                    <div class="w-32 h-32 rounded-full border-4 border-white shadow bg-blue-500 flex items-center justify-center text-white text-4xl font-bold">
                        <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Edit Button -->
            <div class="pt-4 flex justify-end">
                <a href="/profile/edit" 
                   class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Edit Profile
                </a>
            </div>
            
            <!-- User Details -->
            <div class="mt-8">
                <h1 class="text-2xl font-bold text-gray-800 mb-1">
                    <?php echo htmlspecialchars($user['full_name']); ?>
                </h1>
                <p class="text-gray-600 mb-4">
                    @<?php echo htmlspecialchars($user['username']); ?>
                </p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Email -->
                    <div class="border border-gray-200 rounded p-4">
                        <p class="text-sm text-gray-500 mb-1">Email</p>
                        <p class="font-medium text-gray-800"><?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                    
                    <!-- Phone -->
                    <div class="border border-gray-200 rounded p-4">
                        <p class="text-sm text-gray-500 mb-1">Phone</p>
                        <p class="font-medium text-gray-800">
                            <?php echo !empty($user['phone']) ? htmlspecialchars($user['phone']) : 'Not provided'; ?>
                        </p>
                    </div>
                    
                    <!-- Member Since -->
                    <div class="border border-gray-200 rounded p-4">
                        <p class="text-sm text-gray-500 mb-1">Member Since</p>
                        <p class="font-medium text-gray-800">
                            <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                        </p>
                    </div>
                    
                    <!-- Last Seen -->
                    <div class="border border-gray-200 rounded p-4">
                        <p class="text-sm text-gray-500 mb-1">Last Seen</p>
                        <div>
                            <p class="text-sm text-gray-500">Last Seen</p>
                            <p class="font-medium">
                                <?php 
                                if ($user['last_seen']) {
                                    $lastSeen = strtotime($user['last_seen']);
                                    $diff = time() - $lastSeen;
                                    if ($diff < 60) {
                                        echo 'Just now';
                                    } elseif ($diff < 3600) {
                                        echo floor($diff / 60) . ' minutes ago';
                                    } elseif ($diff < 86400) {
                                        echo floor($diff / 3600) . ' hours ago';
                                    } else {
                                        echo date('M d, Y', $lastSeen);
                                    }
                                } else {
                                    echo 'Never';
                                }
                                ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="/messages" 
           class="bg-white border border-gray-200 p-6 rounded shadow hover:shadow-md text-center">
            <i class="fas fa-comments text-3xl text-blue-600 mb-3"></i>
            <h3 class="text-lg font-medium text-gray-800">Messages</h3>
        </a>
        
        <a href="/profile/edit" 
           class="bg-white border border-gray-200 p-6 rounded shadow hover:shadow-md text-center">
            <i class="fas fa-user-edit text-3xl text-green-600 mb-3"></i>
            <h3 class="text-lg font-medium text-gray-800">Edit Profile</h3>
        </a>
        
        <a href="/logout" 
           class="bg-white border border-gray-200 p-6 rounded shadow hover:shadow-md text-center">
            <i class="fas fa-sign-out-alt text-3xl text-red-600 mb-3"></i>
            <h3 class="text-lg font-medium text-gray-800">Logout</h3>
        </a>
    </div>
</div>

<?php 
$content = ob_get_clean();
$title = 'My Profile - ' . APP_NAME;
require_once ROOT_PATH . '/views/layouts/main.php';
?>
