/**
 * Chat Application JavaScript
 * Handles real-time messaging with AJAX polling
 */

let currentUserId = null;
let currentUserName = '';
let currentUserPicture = '';
let lastMessageId = 0;
let pollingInterval = null;
let selectedImageFile = null;

/**
 * Load conversation with a specific user
 */
function loadConversation(userId, userName, userPicture) {
    currentUserId = userId;
    currentUserName = userName;
    currentUserPicture = userPicture;
    lastMessageId = 0;

    // Hide empty state, show chat interface
    document.getElementById('chatArea').classList.add('hidden');
    document.getElementById('chatInterface').classList.remove('hidden');

    // Update chat header
    updateChatHeader();

    // Load messages
    loadMessages();

    // Start polling for new messages
    startPolling();

    // Focus on message input
    document.getElementById('messageText').focus();
}

/**
 * Update chat header with user info
 */
function updateChatHeader() {
    const header = document.getElementById('chatHeader');
    
    let avatarHtml = '';
    if (currentUserPicture) {
        avatarHtml = `<img src="/uploads/profiles/${currentUserPicture}" 
                           alt="${currentUserName}" 
                           class="w-10 h-10 rounded-full avatar">`;
    } else {
        const initial = currentUserName.charAt(0).toUpperCase();
        avatarHtml = `<div class="w-10 h-10 rounded-full bg-white bg-opacity-20 flex items-center justify-center text-white font-bold">
                        ${initial}
                      </div>`;
    }

    header.innerHTML = `
        <div class="flex items-center space-x-3">
            ${avatarHtml}
            <div>
                <h3 class="font-medium">${escapeHtml(currentUserName)}</h3>
                <p class="text-sm text-blue-100">Online</p>
            </div>
        </div>
        <div>
            <button onclick="refreshMessages()" 
                    class="text-white hover:text-blue-100"
                    title="Refresh">
                <i class="fas fa-sync-alt"></i>
            </button>
        </div>
    `;
}

/**
 * Load messages from server
 */
function loadMessages() {
    if (!currentUserId) return;

    fetch(`/messages/conversation?user_id=${currentUserId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayMessages(data.messages);
                
                // Update last message ID
                if (data.messages.length > 0) {
                    lastMessageId = data.messages[data.messages.length - 1].id;
                }
            }
        })
        .catch(error => {
            // Silent fail - will retry on next poll
        });
}

/**
 * Display messages in the chat container
 */
function displayMessages(messages) {
    const container = document.getElementById('messagesContainer');
    container.innerHTML = '';

    if (messages.length === 0) {
        container.innerHTML = `
            <div class="text-center text-gray-500 mt-8">
                <i class="fas fa-comment-dots text-4xl mb-3"></i>
                <p>No messages yet. Start the conversation!</p>
            </div>
        `;
        return;
    }

    messages.forEach(message => {
        const messageElement = createMessageElement(message);
        container.appendChild(messageElement);
    });

    // Scroll to bottom after rendering
    setTimeout(() => scrollToBottom(false), 100);
}

/**
 * Create message element
 */
function createMessageElement(message) {
    const div = document.createElement('div');
    // Get current user ID from a global variable that will be set in the view
    const isOwn = message.sender_id == window.currentLoggedUserId;
    
    div.className = `flex mb-4 ${isOwn ? 'justify-end' : 'justify-start'}`;

    let avatarHtml = '';
    if (!isOwn) {
        if (message.sender_picture) {
            avatarHtml = `<img src="/uploads/profiles/${message.sender_picture}" 
                             alt="${message.sender_name}" 
                             class="w-8 h-8 rounded-full avatar mr-2">`;
        } else {
            const initial = message.sender_name.charAt(0).toUpperCase();
            avatarHtml = `<div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold mr-2">
                            ${initial}
                          </div>`;
        }
    }

    let messageContent = '';
    
    // Add text if present
    if (message.message_text) {
        messageContent = `<p class="break-words">${escapeHtml(message.message_text)}</p>`;
    }
    
    // Add image if present
    if (message.message_image && message.message_image !== '' && message.message_image !== null) {
        const imageUrl = `/uploads/messages/${message.message_image}`;
        messageContent += `
            ${message.message_text ? '<div class="mt-2"></div>' : ''}
            <img src="${imageUrl}" 
                 alt="Image" 
                 class="rounded cursor-pointer"
                 style="max-width: 250px; max-height: 250px; display: block;"
                 onclick="viewImage('${imageUrl}')"
                 onerror="this.style.display='none'">`;
    }

    const time = formatTime(message.created_at);
    const seenIcon = isOwn ? (message.is_seen ? '<i class="fas fa-check-double text-blue-500"></i>' : '<i class="fas fa-check"></i>') : '';

    div.innerHTML = `
        ${!isOwn ? avatarHtml : ''}
        <div class="max-w-md">
            ${!isOwn ? `<p class="text-xs text-gray-600 mb-1">${escapeHtml(message.sender_name)}</p>` : ''}
            <div class="${isOwn ? 'bg-blue-600 text-white' : 'bg-white border border-gray-200'} rounded-lg px-3 py-2 shadow">
                ${messageContent}
            </div>
            <p class="text-xs text-gray-400 mt-1 ${isOwn ? 'text-right' : ''}">
                ${time} ${seenIcon}
            </p>
        </div>
    `;

    return div;
}

/**
 * Send message
 */
document.getElementById('sendMessageForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const messageText = document.getElementById('messageText').value.trim();
    const receiverId = currentUserId;

    if (!receiverId) {
        alert('Please select a user to send message');
        return;
    }

    if (!messageText && !selectedImageFile) {
        alert('Please enter a message or select an image');
        return;
    }

    const formData = new FormData();
    formData.append('receiver_id', receiverId);
    formData.append('message_text', messageText);
    
    if (selectedImageFile) {
        formData.append('message_image', selectedImageFile);
    }

    // Disable send button
    const sendButton = this.querySelector('button[type="submit"]');
    sendButton.disabled = true;
    sendButton.innerHTML = 'Sending...';

    fetch('/messages/send', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Clear input
            document.getElementById('messageText').value = '';
            removeImagePreview();
            
            // Reload messages and scroll to bottom
            loadMessages();
            setTimeout(() => scrollToBottom(true), 200);
        } else {
            alert('Failed to send message. Please try again.');
        }
    })
    .catch(error => {
        alert('Failed to send message. Please try again.');
    })
    .finally(() => {
        // Re-enable send button
        sendButton.disabled = false;
        sendButton.innerHTML = 'Send';
    });
});

/**
 * Poll for new messages
 */
function startPolling() {
    // Clear existing interval
    if (pollingInterval) {
        clearInterval(pollingInterval);
    }

    // Poll every 3 seconds
    pollingInterval = setInterval(() => {
        if (currentUserId && lastMessageId > 0) {
            fetch(`/messages/new?user_id=${currentUserId}&last_message_id=${lastMessageId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.messages.length > 0) {
                        // Append new messages
                        const container = document.getElementById('messagesContainer');
                        data.messages.forEach(message => {
                            const messageElement = createMessageElement(message);
                            container.appendChild(messageElement);
                            lastMessageId = message.id;
                        });
                        setTimeout(() => scrollToBottom(true), 100);
                    }
                })
                .catch(error => {
                    // Silent fail - will retry on next poll
                });
        }
    }, 3000);
}

/**
 * Refresh messages manually
 */
function refreshMessages() {
    loadMessages();
}

/**
 * Preview message image before sending
 */
function previewMessageImage(event) {
    const file = event.target.files[0];
    if (file) {
        // Validate file size (5MB)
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

        selectedImageFile = file;

        // Show preview
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').src = e.target.result;
            document.getElementById('imagePreviewContainer').classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
}

/**
 * Remove image preview
 */
function removeImagePreview() {
    document.getElementById('messageImage').value = '';
    document.getElementById('imagePreviewContainer').classList.add('hidden');
    selectedImageFile = null;
}

/**
 * View full image in new tab
 */
function viewImage(imagePath) {
    window.open(imagePath, '_blank');
}

/**
 * Search users
 */
document.getElementById('searchUsers').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    
    if (searchTerm === '') {
        // Show conversation list
        document.getElementById('conversationList').classList.remove('hidden');
        document.getElementById('allUsersList').classList.add('hidden');
    } else {
        // Show all users list and filter
        document.getElementById('conversationList').classList.add('hidden');
        document.getElementById('allUsersList').classList.remove('hidden');
        
        const userItems = document.querySelectorAll('#allUsersList > div');
        userItems.forEach(item => {
            const text = item.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    }
});

/**
 * Utility Functions
 */
function scrollToBottom(smooth = true) {
    const container = document.getElementById('messagesContainer');
    if (container) {
        if (smooth) {
            container.scrollTo({
                top: container.scrollHeight,
                behavior: 'smooth'
            });
        } else {
            container.scrollTop = container.scrollHeight;
        }
    }
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function formatTime(timestamp) {
    const date = new Date(timestamp);
    const now = new Date();
    const diff = now - date;

    if (diff < 60000) {
        return 'Just now';
    } else if (diff < 3600000) {
        return Math.floor(diff / 60000) + 'm ago';
    } else if (diff < 86400000) {
        return Math.floor(diff / 3600000) + 'h ago';
    } else if (date.toDateString() === now.toDateString()) {
        return date.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
    } else {
        return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
    }
}

// Stop polling when leaving page
window.addEventListener('beforeunload', function() {
    if (pollingInterval) {
        clearInterval(pollingInterval);
    }
});
