<?php ob_start(); ?>

<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Back Button -->
    <div class="mb-4">
        <a href="/profile" class="text-blue-600 hover:text-blue-800">
            <i class="fas fa-arrow-left mr-2"></i> Back to Profile
        </a>
    </div>

    <!-- Edit Profile Card -->
    <div class="bg-white rounded shadow border border-gray-200 p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            Edit Profile
        </h2>

        <!-- Error Messages -->
        <?php if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    <?php foreach ($_SESSION['errors'] as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Edit Form -->
        <form action="/profile/update" method="POST" enctype="multipart/form-data" id="editProfileForm">
            <!-- Profile Picture Preview -->
            <div class="mb-6 text-center">
                <div class="inline-block relative">
                    <?php if (!empty($user['profile_picture'])): ?>
                        <img src="/uploads/profiles/<?php echo htmlspecialchars($user['profile_picture']); ?>" 
                             alt="Profile Picture" 
                             id="profilePreview"
                             class="w-32 h-32 rounded-full shadow-lg avatar mx-auto">
                    <?php else: ?>
                        <div id="profilePreview" 
                             class="w-32 h-32 rounded-full shadow-lg bg-blue-500 flex items-center justify-center text-white text-4xl font-bold mx-auto">
                            <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                        </div>
                    <?php endif; ?>
                    
                    <label for="profile_picture" 
                           class="absolute bottom-0 right-0 bg-blue-600 text-white p-2 rounded-full cursor-pointer hover:bg-blue-700">
                        <i class="fas fa-camera"></i>
                    </label>
                </div>
                <input type="file" 
                       id="profile_picture" 
                       name="profile_picture" 
                       accept="image/*" 
                       class="hidden"
                       onchange="previewImage(event)">
                <p class="text-gray-500 text-sm mt-2">Click camera icon to change photo</p>
            </div>

            <!-- Full Name -->
            <div class="mb-4">
                <label for="full_name" class="block text-gray-700 text-sm font-medium mb-2">
                    Full Name
                </label>
                <input type="text" 
                       id="full_name" 
                       name="full_name" 
                       value="<?php echo htmlspecialchars($_SESSION['old']['full_name'] ?? $user['full_name']); ?>"
                       class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500"
                       required
                       minlength="2"
                       maxlength="100">
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="block text-gray-700 text-sm font-medium mb-2">
                    Email
                </label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       value="<?php echo htmlspecialchars($_SESSION['old']['email'] ?? $user['email']); ?>"
                       class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500"
                       required>
            </div>

            <!-- Phone -->
            <div class="mb-6">
                <label for="phone" class="block text-gray-700 text-sm font-medium mb-2">
                    Phone (Optional)
                </label>
                <input type="tel" 
                       id="phone" 
                       name="phone" 
                       value="<?php echo htmlspecialchars($_SESSION['old']['phone'] ?? $user['phone'] ?? ''); ?>"
                       class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500"
                       maxlength="20">
            </div>

            <!-- Buttons -->
            <div class="flex space-x-3">
                <button type="submit" 
                        class="flex-1 bg-blue-600 text-white font-medium py-2 px-4 rounded hover:bg-blue-700">
                    Save Changes
                </button>
                
                <a href="/profile" 
                   class="flex-1 bg-gray-300 text-gray-700 font-medium py-2 px-4 rounded hover:bg-gray-400 text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <!-- Account Info -->
    <div class="mt-4 bg-blue-50 border border-blue-200 rounded p-4">
        <h3 class="font-medium text-gray-800 mb-2">Account Information</h3>
        <p class="text-sm text-gray-700">
            <strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?>
        </p>
        <p class="text-sm text-gray-700">
            <strong>Member since:</strong> <?php echo date('F d, Y', strtotime($user['created_at'])); ?>
        </p>
    </div>
</div>

<script>
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            // Validate file size (5MB max)
            if (file.size > 5242880) {
                alert('File size must not exceed 5MB');
                event.target.value = '';
                return;
            }

            // Validate file type
            const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!validTypes.includes(file.type)) {
                alert('Invalid file type. Allowed: JPG, JPEG, PNG, GIF');
                event.target.value = '';
                return;
            }

            // Show preview
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('profilePreview');
                preview.innerHTML = `<img src="${e.target.result}" class="w-32 h-32 rounded-full shadow-lg avatar">`;
            };
            reader.readAsDataURL(file);
        }
    }

    // Client-side validation
    document.getElementById('editProfileForm').addEventListener('submit', function(e) {
        const fullName = document.getElementById('full_name').value.trim();
        const email = document.getElementById('email').value.trim();

        if (fullName.length < 2) {
            e.preventDefault();
            alert('Full name must be at least 2 characters long!');
            return;
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            e.preventDefault();
            alert('Please enter a valid email address!');
            return;
        }
    });
</script>

<?php 
unset($_SESSION['old'], $_SESSION['errors']);
$content = ob_get_clean();
$title = 'Edit Profile - ' . APP_NAME;
require_once ROOT_PATH . '/views/layouts/main.php';
?>
