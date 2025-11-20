<?php ob_start(); ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6" style="height: 600px;">
        <!-- Conversations List -->
        <div class="md:col-span-1 bg-white rounded shadow border border-gray-200 flex flex-col" style="height: 600px;">
            <div class="bg-blue-600 text-white p-4 flex-shrink-0">
                <h2 class="text-lg font-bold">
                    Messages
                </h2>
            </div>

            <!-- Search Users -->
            <div class="p-3 border-b flex-shrink-0">
                <input type="text" 
                       id="searchUsers" 
                       placeholder="Search..."
                       class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
            </div>

            <!-- Conversation List -->
            <div id="conversationList" class="overflow-y-auto flex-1" style="min-height: 0;">
                <?php if (empty($conversations)): ?>
                    <div class="p-6 text-center text-gray-500">
                        <i class="fas fa-inbox text-4xl mb-2"></i>
                        <p>No conversations yet</p>
                        <p class="text-sm mt-2">Select a user to start messaging</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($conversations as $conv): ?>
                        <div class="conversation-item p-3 border-b hover:bg-gray-50 cursor-pointer"
                             onclick="loadConversation(<?php echo $conv['other_user_id']; ?>, '<?php echo htmlspecialchars($conv['full_name']); ?>', '<?php echo htmlspecialchars($conv['profile_picture'] ?? ''); ?>')">
                            <div class="flex items-center space-x-3">
                                <!-- Profile Picture -->
                                <?php if (!empty($conv['profile_picture'])): ?>
                                    <img src="/uploads/profiles/<?php echo htmlspecialchars($conv['profile_picture']); ?>" 
                                         alt="<?php echo htmlspecialchars($conv['full_name']); ?>" 
                                         class="w-12 h-12 rounded-full avatar">
                                <?php else: ?>
                                    <div class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold">
                                        <?php echo strtoupper(substr($conv['full_name'], 0, 1)); ?>
                                    </div>
                                <?php endif; ?>

                                <!-- User Info -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-center">
                                        <h3 class="font-semibold text-gray-800 truncate">
                                            <?php echo htmlspecialchars($conv['full_name']); ?>
                                        </h3>
                                        <?php if ($conv['unseen_count'] > 0): ?>
                                            <span class="bg-red-500 text-white text-xs rounded-full px-2 py-1">
                                                <?php echo $conv['unseen_count']; ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="text-sm text-gray-600 truncate">
                                        <?php 
                                        if ($conv['last_message_sender_id'] == $_SESSION['user_id']) {
                                            echo 'You: ';
                                        }
                                        echo !empty($conv['last_message']) ? htmlspecialchars($conv['last_message']) : 'Photo';
                                        ?>
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        <?php 
                                        $time = strtotime($conv['last_message_time']);
                                        $diff = time() - $time;
                                        if ($diff < 60) {
                                            echo 'Just now';
                                        } elseif ($diff < 3600) {
                                            echo floor($diff / 60) . 'm ago';
                                        } elseif ($diff < 86400) {
                                            echo floor($diff / 3600) . 'h ago';
                                        } else {
                                            echo date('M d', $time);
                                        }
                                        ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- All Users (for new conversation) -->
            <div id="allUsersList" class="hidden overflow-y-auto flex-1" style="min-height: 0;">
                <?php foreach ($allUsers as $user): ?>
                    <div class="p-4 border-b hover:bg-gray-50 cursor-pointer transition duration-200"
                         onclick="loadConversation(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['full_name']); ?>', '<?php echo htmlspecialchars($user['profile_picture'] ?? ''); ?>')">
                        <div class="flex items-center space-x-3">
                            <?php if (!empty($user['profile_picture'])): ?>
                                <img src="/uploads/profiles/<?php echo htmlspecialchars($user['profile_picture']); ?>" 
                                     alt="<?php echo htmlspecialchars($user['full_name']); ?>" 
                                     class="w-12 h-12 rounded-full avatar">
                            <?php else: ?>
                                <div class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold">
                                    <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                                </div>
                            <?php endif; ?>

                            <div>
                                <h3 class="font-semibold text-gray-800">
                                    <?php echo htmlspecialchars($user['full_name']); ?>
                                </h3>
                                <p class="text-sm text-gray-600">
                                    @<?php echo htmlspecialchars($user['username']); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Chat Area -->
        <div class="md:col-span-2 bg-white rounded shadow border border-gray-200 flex flex-col" style="height: 600px;">
            <div id="chatArea" class="flex items-center justify-center text-gray-500 bg-gray-50" style="height: 600px;">
                <div class="text-center p-8">
                    <i class="fas fa-comments text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-xl font-medium text-gray-700 mb-2">Select a conversation</h3>
                    <p class="text-gray-500">Choose a user to start messaging</p>
                </div>
            </div>

            <!-- Chat Interface (Initially Hidden) -->
            <div id="chatInterface" class="hidden flex flex-col" style="height: 600px;">
                <!-- Chat Header -->
                <div id="chatHeader" class="bg-blue-600 text-white p-4 flex items-center justify-between border-b flex-shrink-0">
                    <!-- Will be populated by JavaScript -->
                </div>

                <!-- Messages Container -->
                <div id="messagesContainer" class="overflow-y-auto p-4 bg-gray-50" style="flex: 1; min-height: 0; max-height: 450px;">
                    <!-- Messages will be loaded here -->
                </div>

                <!-- Message Input -->
                <div class="bg-white border-t p-3 flex-shrink-0" style="height: auto;">
                    <form id="sendMessageForm" class="flex items-center space-x-2">
                        <input type="hidden" id="receiverId" value="">
                        
                        <!-- Image Upload Button -->
                        <label for="messageImage" class="cursor-pointer text-gray-600 hover:text-blue-600">
                            <i class="fas fa-image text-xl"></i>
                        </label>
                        <input type="file" id="messageImage" accept="image/*" class="hidden" onchange="previewMessageImage(event)">
                        
                        <!-- Message Text Input -->
                        <input type="text" 
                               id="messageText" 
                               placeholder="Type a message..."
                               class="flex-1 px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500"
                               autocomplete="off">
                        
                        <!-- Send Button -->
                        <button type="submit" 
                                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Send
                        </button>
                    </form>
                    
                    <!-- Image Preview -->
                    <div id="imagePreviewContainer" class="hidden mt-2">
                        <div class="relative inline-block">
                            <img id="imagePreview" src="" alt="Preview" class="max-h-20 rounded">
                            <button type="button" 
                                    onclick="removeImagePreview()"
                                    class="absolute -top-1 -right-1 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs hover:bg-red-600">
                                ×
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Set current logged user ID for JavaScript
    window.currentLoggedUserId = <?php echo $_SESSION['user_id']; ?>;
</script>
<script src="/js/chat.js"></script>

<?php 
$content = ob_get_clean();
$title = 'Messages - ' . APP_NAME;
require_once ROOT_PATH . '/views/layouts/main.php';
?>
