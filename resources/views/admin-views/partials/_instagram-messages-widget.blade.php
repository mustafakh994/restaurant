@php
    $recent_conversations = \App\Model\Conversation::with('user')
        ->select('user_id', \DB::raw('MAX(created_at) as latest_message'))
        ->groupBy('user_id')
        ->orderBy('latest_message', 'desc')
        ->take(5)
        ->get();
    
    $unread_count = \App\Model\Conversation::where('checked', 0)->distinct('user_id')->count();
@endphp

<!-- Instagram-style Floating Messages Widget -->
<div id="instagram-messages-widget" class="instagram-messages-widget d-none">
    <!-- Widget Header -->
    <div class="widget-header">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <i class="tio-messages-outlined text-white"></i>
                <span class="text-white font-weight-bold">{{translate('Messages')}}</span>
                @if($unread_count > 0)
                    <span class="badge badge-danger rounded-pill" id="widget-unread-count">{{$unread_count}}</span>
                @endif
            </div>
            <div class="d-flex align-items-center gap-2">
                <!-- <button class="btn btn-sm btn-outline-light" onclick="minimizeInstagramMessages()" id="minimize-btn" type="button">
                    <i class="tio-minus"></i>
                </button> -->
                <button class="btn btn-sm btn-outline-light" onclick="toggleFullscreenMessages()" id="fullscreen-btn" type="button" title="Fullscreen">
                    <i class="tio-fullscreen" id="fullscreen-icon"></i>
                </button>
                <button class="btn btn-sm btn-outline-light" onclick="closeInstagramMessages()" id="close-btn" type="button" title="Minimize">
                    <i class="tio-chevron-down"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Widget Content -->
    <div class="widget-content">
        @if($recent_conversations->count() > 0)
            <!-- Messages List View -->
            <div class="messages-list-view" id="messages-list-view">
                <!-- Search Bar -->
                <div class="search-section">
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" placeholder="{{translate('Search for customers...')}}" id="message-search">
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <i class="tio-search"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- New Message Button -->
                <div class="new-message-section">
                    <button class="btn btn-sm btn-primary w-100" onclick="openNewMessageModal()">
                        <i class="tio-add"></i>
                        {{translate('New Message')}}
                    </button>
                </div>

                <!-- Messages List -->
                <div class="messages-list">
                    @foreach($recent_conversations as $conversation)
                        @php
                            $user = $conversation->user;
                            $latest_message = \App\Model\Conversation::where('user_id', $user->id)->latest()->first();
                            $unread_messages = \App\Model\Conversation::where(['user_id' => $user->id, 'checked' => 0])->count();
                        @endphp
                        <div class="message-item" onclick="openConversationInWidget({{$user->id}})">
                            <div class="avatar-section">
                                @if($user->image)
                                    <img src="{{asset('storage/app/public/profile/'.$user->image)}}" 
                                         class="user-avatar" 
                                         alt="{{$user->f_name}}">
                                @else
                                    <div class="user-avatar-placeholder">
                                        <i class="tio-user"></i>
                                    </div>
                                @endif
                                @if($unread_messages > 0)
                                    <span class="unread-badge">{{$unread_messages}}</span>
                                @endif
                            </div>
                            <div class="message-info">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h6 class="user-name">{{$user->f_name}} {{$user->l_name}}</h6>
                                    <small class="message-time">
                                        {{\Carbon\Carbon::parse($latest_message->created_at)->diffForHumans()}}
                                    </small>
                                </div>
                                <p class="user-phone">{{$user->phone}}</p>
                                @if($latest_message->reply)
                                    <p class="last-message">
                                        {{$latest_message->reply}}
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Conversation View -->
            <div class="conversation-view d-none" id="conversation-view">
                <div class="conversation-header">
                    <button class="btn btn-sm btn-outline-secondary" onclick="backToMessagesList()">
                        <i class="tio-back-ui"></i>
                    </button>
                    <div class="d-flex align-items-center">
                        <div class="conversation-avatar" id="conversation-avatar">
                            <div class="user-avatar-placeholder">
                                <i class="tio-user"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-0" id="conversation-user-name">User Name</h6>
                            <small class="text-muted" id="conversation-user-phone">Phone</small>
                        </div>
                    </div>
                </div>

                <!-- Messages Area -->
                <div class="conversation-messages" id="conversation-messages">
                    <!-- Messages will be loaded here -->
                </div>

                <!-- Reply Area -->
                <div class="reply-section">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="{{translate('Type your message...')}}" id="reply-input">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="button" onclick="sendReply()">
                                <i class="tio-send-outlined"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        @else
            <!-- Empty State -->
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="tio-messages-outlined"></i>
                </div>
                <p class="empty-text">{{translate('No messages yet')}}</p>
                <small class="empty-subtext">{{translate('Start a conversation with your customers')}}</small>
            </div>
        @endif
    </div>
</div>

<!-- Minimized Widget -->
<div id="instagram-messages-minimized" class="instagram-messages-minimized d-none">
    <div class="minimized-content" onclick="maximizeInstagramMessages()">
        <i class="tio-messages-outlined"></i>
        @if($unread_count > 0)
            <span class="minimized-badge">{{$unread_count}}</span>
        @endif
    </div>
</div>

<style>
/* Instagram-style Messages Widget Styles */
.instagram-messages-widget {
    position: fixed !important;
    bottom: 20px !important;
    right: 20px !important;
    width: 350px !important;
    height: 500px !important;
    background: white !important;
    border-radius: 12px !important;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12) !important;
    z-index: 99999 !important;
    display: flex !important;
    flex-direction: column !important;
    overflow: hidden !important;
    transition: all 0.3s ease !important;
    visibility: visible !important;
    opacity: 1 !important;
}

/* Fullscreen mode styles */
.instagram-messages-widget.fullscreen {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    bottom: 0 !important;
    right: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    border-radius: 0 !important;
    z-index: 999999 !important;
}

.instagram-messages-minimized {
    position: fixed !important;
    bottom: 20px !important;
    right: 20px !important;
    width: 60px !important;
    height: 60px !important;
    background: #007bff !important;
    border-radius: 50% !important;
    box-shadow: 0 4px 16px rgba(0, 123, 255, 0.3) !important;
    z-index: 99999 !important;
    cursor: pointer !important;
    transition: all 0.3s ease !important;
    visibility: visible !important;
    opacity: 1 !important;
}

.instagram-messages-minimized:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4);
}

.minimized-content {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
    position: relative;
}

.minimized-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #dc3545;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.widget-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 15px;
    color: white;
}

.widget-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.search-section {
    padding: 15px;
    border-bottom: 1px solid #e9ecef;
}

.new-message-section {
    padding: 0 15px 15px;
}

.messages-list {
    flex: 1;
    overflow-y: auto;
    padding: 0 15px;
}

.message-item {
    display: flex;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #f8f9fa;
    cursor: pointer;
    transition: background-color 0.2s;
}

.message-item:hover {
    background-color: #f8f9fa;
    margin: 0 -15px;
    padding: 12px 15px;
    border-radius: 8px;
}

.avatar-section {
    position: relative;
    margin-right: 12px;
}

.user-avatar {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    object-fit: cover;
}

.user-avatar-placeholder {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
    font-size: 20px;
}

.unread-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #dc3545;
    color: white;
    border-radius: 50%;
    width: 18px;
    height: 18px;
    font-size: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.message-info {
    flex: 1;
    min-width: 0;
}

.user-name {
    margin: 0;
    font-size: 14px;
    font-weight: 600;
    color: #212529;
}

.user-phone {
    margin: 0;
    font-size: 12px;
    color: #6c757d;
}

.last-message {
    margin: 4px 0 0 0;
    font-size: 13px;
    color: #495057;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.message-time {
    color: #6c757d;
    font-size: 11px;
}

.conversation-view {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.conversation-header {
    padding: 15px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    align-items: center;
    gap: 12px;
}

.conversation-avatar {
    margin-right: 12px;
}

.conversation-messages {
    flex: 1;
    padding: 15px;
    overflow-y: auto;
    background: #f8f9fa;
}

.reply-section {
    padding: 15px;
    border-top: 1px solid #e9ecef;
    background: white;
}

.empty-state {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 40px 20px;
}

.empty-icon {
    font-size: 48px;
    color: #6c757d;
    margin-bottom: 16px;
}

.empty-text {
    margin: 0 0 8px 0;
    color: #495057;
    font-weight: 500;
}

.empty-subtext {
    color: #6c757d;
    margin: 0;
}

.message-bubble {
    max-width: 80%;
    padding: 10px 14px;
    border-radius: 18px;
    margin-bottom: 8px;
    word-wrap: break-word;
    position: relative;
}

.message-bubble.customer {
    background-color: #e3f2fd;
    margin-left: auto;
    text-align: right;
}

.message-bubble.admin {
    background-color: white;
    margin-right: auto;
    border: 1px solid #e9ecef;
}

.message-time {
    font-size: 10px;
    color: #666;
    margin-top: 4px;
}

/* Scrollbar Styling */
.messages-list::-webkit-scrollbar,
.conversation-messages::-webkit-scrollbar {
    width: 4px;
}

.messages-list::-webkit-scrollbar-track,
.conversation-messages::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.messages-list::-webkit-scrollbar-thumb,
.conversation-messages::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 2px;
}

.messages-list::-webkit-scrollbar-thumb:hover,
.conversation-messages::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Responsive Design */
@media (max-width: 768px) {
    .instagram-messages-widget {
        width: 100% !important;
        height: 100% !important;
        bottom: 0 !important;
        right: 0 !important;
        border-radius: 0 !important;
    }
    
    .instagram-messages-minimized {
        bottom: 20px !important;
        right: 20px !important;
    }
}

/* Protection against other CSS rules */
[data-instagram-widget="true"] {
    position: fixed !important;
    z-index: 99999 !important;
}

[data-instagram-widget="true"].instagram-messages-widget {
    display: flex !important;
    visibility: visible !important;
    opacity: 1 !important;
}

[data-instagram-widget="true"].instagram-messages-minimized {
    display: flex !important;
    visibility: visible !important;
    opacity: 1 !important;
}
</style>

<script>
let currentUserId = null;
let messageCheckInterval = null;
let isMinimized = false;
let isFullscreen = false;

// Audio for new message notification
const messageSound = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBSuBzvLZiTYIG2m98OScTgwOUarm7blmGgU7k9n1unEiBC13yO/eizEIHWq+8+OWT');
messageSound.volume = 0.3;

function toggleInstagramMessages() {
    const widget = document.getElementById('instagram-messages-widget');
    const minimized = document.getElementById('instagram-messages-minimized');
    
    if (!widget || !minimized) {
        console.error('Widget elements not found');
        return;
    }
    
    // Reset the closed flag when toggling
    window.widgetClosed = false;
    
    if (widget.classList.contains('d-none') || widget.style.display === 'none') {
        // Show widget
        widget.classList.remove('d-none');
        widget.style.setProperty('display', 'flex', 'important');
        widget.style.setProperty('visibility', 'visible', 'important');
        widget.style.setProperty('opacity', '1', 'important');
        widget.style.setProperty('z-index', '99999', 'important');
        
        minimized.classList.add('d-none');
        minimized.style.setProperty('display', 'none', 'important');
        minimized.style.setProperty('visibility', 'hidden', 'important');
        minimized.style.setProperty('opacity', '0', 'important');
        minimized.style.setProperty('z-index', '-1', 'important');
        
        isMinimized = false;
        startMessageCheck();
    } else {
        // Minimize widget
        minimizeInstagramMessages();
    }
}

function minimizeInstagramMessages() {
    const widget = document.getElementById('instagram-messages-widget');
    const minimized = document.getElementById('instagram-messages-minimized');
    
    if (!widget || !minimized) return;
    
    // Don't set closed flag for minimize - we want to be able to restore
    widget.classList.add('d-none');
    widget.style.setProperty('display', 'none', 'important');
    widget.style.setProperty('visibility', 'hidden', 'important');
    widget.style.setProperty('opacity', '0', 'important');
    widget.style.setProperty('z-index', '-1', 'important');
    
    minimized.classList.remove('d-none');
    minimized.style.setProperty('display', 'flex', 'important');
    minimized.style.setProperty('visibility', 'visible', 'important');
    minimized.style.setProperty('opacity', '1', 'important');
    minimized.style.setProperty('z-index', '99999', 'important');
    
    isMinimized = true;
    stopMessageCheck();
}

function maximizeInstagramMessages() {
    const widget = document.getElementById('instagram-messages-widget');
    const minimized = document.getElementById('instagram-messages-minimized');
    
    if (!widget || !minimized) return;
    
    // Reset the closed flag when maximizing
    window.widgetClosed = false;
    
    widget.classList.remove('d-none');
    widget.style.setProperty('display', 'flex', 'important');
    widget.style.setProperty('visibility', 'visible', 'important');
    widget.style.setProperty('opacity', '1', 'important');
    widget.style.setProperty('z-index', '99999', 'important');
    
    minimized.classList.add('d-none');
    minimized.style.setProperty('display', 'none', 'important');
    minimized.style.setProperty('visibility', 'hidden', 'important');
    minimized.style.setProperty('opacity', '0', 'important');
    minimized.style.setProperty('z-index', '-1', 'important');
    
    isMinimized = false;
    startMessageCheck();
}

function closeInstagramMessages() {
    console.log('Minimizing Instagram messages widget...');
    
    // Instead of closing, just minimize the widget
    minimizeInstagramMessages();
}

function toggleFullscreenMessages() {
    console.log('Toggling fullscreen mode...');
    
    const widget = document.getElementById('instagram-messages-widget');
    const fullscreenIcon = document.getElementById('fullscreen-icon');
    
    if (!widget || !fullscreenIcon) {
        console.error('Widget or fullscreen icon not found');
        return;
    }
    
    if (isFullscreen) {
        // Exit fullscreen
        widget.classList.remove('fullscreen');
        fullscreenIcon.className = 'tio-fullscreen';
        isFullscreen = false;
        console.log('Exited fullscreen mode');
    } else {
        // Enter fullscreen
        widget.classList.add('fullscreen');
        fullscreenIcon.className = 'tio-fullscreen-exit';
        isFullscreen = true;
        console.log('Entered fullscreen mode');
    }
}

function openConversationInWidget(userId) {
    console.log('Opening conversation for user:', userId);
    currentUserId = userId;
    
    // Hide messages list and show conversation view
    const messagesListView = document.getElementById('messages-list-view');
    const conversationView = document.getElementById('conversation-view');
    
    if (messagesListView) messagesListView.classList.add('d-none');
    if (conversationView) conversationView.classList.remove('d-none');
    
    // Load conversation
    loadConversation(userId);
    
    // Mark messages as read
    markMessagesAsRead(userId);
    
    // Reinitialize reply input for the conversation
    setTimeout(() => {
        initializeReplyInput();
    }, 100);
    
    // Start checking for new messages
    startMessageCheck();
}

function backToMessagesList() {
    // Show messages list and hide conversation view
    document.getElementById('messages-list-view').classList.remove('d-none');
    document.getElementById('conversation-view').classList.add('d-none');
    
    // Stop checking for new messages
    stopMessageCheck();
    
    // Refresh the messages list
    location.reload();
}

function loadConversation(userId) {
    fetch(`{{route('admin.message.view', '')}}/${userId}`)
        .then(response => response.json())
        .then(data => {
            // Update user info
            const user = data.user;
            document.getElementById('conversation-user-name').textContent = `${user.f_name} ${user.l_name}`;
            document.getElementById('conversation-user-phone').textContent = user.phone;
            
            // Update avatar
            const avatar = document.getElementById('conversation-avatar');
            if (user.image) {
                avatar.innerHTML = `<img src="{{asset('storage/app/public/profile/')}}/${user.image}" class="user-avatar" alt="${user.f_name}">`;
            } else {
                avatar.innerHTML = `<div class="user-avatar-placeholder"><i class="tio-user"></i></div>`;
            }
            
            // Display messages
            displayMessages(data.convs);
        })
        .catch(error => {
            console.error('Error loading conversation:', error);
        });
}

function displayMessages(conversations) {
    const messagesContainer = document.getElementById('conversation-messages');
    messagesContainer.innerHTML = '';
    
    conversations.forEach(conv => {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message-bubble ${conv.is_reply ? 'admin' : 'customer'}`;
        
        const messageText = conv.reply || conv.message || '';
        const timestamp = new Date(conv.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        
        messageDiv.innerHTML = `
            <div>${messageText}</div>
            <div class="message-time">${timestamp}</div>
        `;
        
        messagesContainer.appendChild(messageDiv);
    });
    
    // Scroll to bottom
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
}

function sendReply() {
    const replyInput = document.getElementById('reply-input');
    if (!replyInput) {
        console.error('Reply input not found');
        return;
    }
    
    const message = replyInput.value.trim();
    
    if (!message) {
        console.log('No message to send');
        return;
    }
    
    if (!currentUserId) {
        console.error('No current user ID');
        return;
    }
    
    console.log('Sending reply:', message, 'to user:', currentUserId);
    
    // Disable input while sending
    replyInput.disabled = true;
    
    // Send reply
    fetch(`{{route('admin.message.store', '')}}/${currentUserId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            reply: message
        })
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Reply sent successfully:', data);
        replyInput.value = '';
        replyInput.disabled = false;
        // Reload conversation
        loadConversation(currentUserId);
    })
    .catch(error => {
        console.error('Error sending reply:', error);
        replyInput.disabled = false;
        alert('Error sending message. Please try again.');
    });
}

function markMessagesAsRead(userId) {
    fetch(`{{route('admin.message.view', '')}}/${userId}`)
        .then(response => response.json())
        .catch(error => console.error('Error marking messages as read:', error));
}

function startMessageCheck() {
    if (messageCheckInterval || isMinimized) return;
    
    messageCheckInterval = setInterval(() => {
        try {
            checkForNewMessages();
        } catch (error) {
            console.error('Error in message check:', error);
        }
    }, 10000); // Check every 10 seconds to reduce load
}

function stopMessageCheck() {
    if (messageCheckInterval) {
        clearInterval(messageCheckInterval);
        messageCheckInterval = null;
    }
}

function checkForNewMessages() {
    fetch('{{route("admin.message.get_conversations")}}')
        .then(response => response.json())
        .then(data => {
            // Check if there are new unread messages
            const unreadCount = data.conversation_sidebar.match(/badge.*?(\d+)/);
            if (unreadCount && unreadCount[1] > 0) {
                // Play sound for new message
                messageSound.play().catch(e => console.log('Could not play sound:', e));
                
                // Update unread count in sidebar
                const sidebarBadge = document.getElementById('sidebar-message-count');
                if (sidebarBadge) {
                    sidebarBadge.textContent = unreadCount[1];
                } else {
                    // Create badge if it doesn't exist
                    const toggleBtn = document.getElementById('instagram-messages-toggle');
                    const badge = document.createElement('span');
                    badge.className = 'badge badge-danger rounded-pill';
                    badge.id = 'sidebar-message-count';
                    badge.textContent = unreadCount[1];
                    toggleBtn.appendChild(badge);
                }
                
                // Update widget badge
                const widgetBadge = document.getElementById('widget-unread-count');
                if (widgetBadge) {
                    widgetBadge.textContent = unreadCount[1];
                } else {
                    // Create widget badge if it doesn't exist
                    const widgetHeader = document.querySelector('.widget-header .d-flex');
                    const badge = document.createElement('span');
                    badge.className = 'badge badge-danger rounded-pill';
                    badge.id = 'widget-unread-count';
                    badge.textContent = unreadCount[1];
                    widgetHeader.appendChild(badge);
                }
                
                // Update minimized badge
                const minimizedBadge = document.querySelector('.minimized-badge');
                if (minimizedBadge) {
                    minimizedBadge.textContent = unreadCount[1];
                } else {
                    const minimizedContent = document.querySelector('.minimized-content');
                    const badge = document.createElement('span');
                    badge.className = 'minimized-badge';
                    badge.textContent = unreadCount[1];
                    minimizedContent.appendChild(badge);
                }
            }
        })
        .catch(error => console.error('Error checking for new messages:', error));
}

function openNewMessageModal() {
    // You can implement a modal for new messages here
    window.location.href = "{{route('admin.message.list')}}";
}

// Search functionality and input handling
document.addEventListener('DOMContentLoaded', function() {
    console.log('Initializing Instagram messages widget...');
    
    const searchInput = document.getElementById('message-search');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const messageItems = document.querySelectorAll('.message-item');
            
            messageItems.forEach(item => {
                const userName = item.querySelector('.user-name');
                const phone = item.querySelector('.user-phone');
                
                if (userName && phone) {
                    const userNameText = userName.textContent.toLowerCase();
                    const phoneText = phone.textContent.toLowerCase();
                    
                    if (userNameText.includes(searchTerm) || phoneText.includes(searchTerm)) {
                        item.style.display = 'flex';
                    } else {
                        item.style.display = 'none';
                    }
                }
            });
        });
    }
    
    // Initialize reply input handling
    initializeReplyInput();
});

// Function to initialize reply input (can be called multiple times)
function initializeReplyInput() {
    const replyInput = document.getElementById('reply-input');
    if (replyInput) {
        console.log('Initializing reply input...');
        
        // Remove existing event listeners to prevent duplicates
        replyInput.removeEventListener('keypress', handleReplyKeypress);
        replyInput.removeEventListener('input', handleReplyInput);
        
        // Add new event listeners
        replyInput.addEventListener('keypress', handleReplyKeypress);
        replyInput.addEventListener('input', handleReplyInput);
        
        // Ensure input is enabled
        replyInput.disabled = false;
        replyInput.focus();
    } else {
        console.log('Reply input not found, will retry...');
        // Retry after a short delay
        setTimeout(initializeReplyInput, 500);
    }
}

function handleReplyKeypress(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        sendReply();
    }
}

function handleReplyInput(e) {
    // Enable/disable send button based on input
    const sendButton = e.target.parentElement.querySelector('button');
    if (sendButton) {
        sendButton.disabled = !e.target.value.trim();
    }
}

// Clean up when page unloads
window.addEventListener('beforeunload', function() {
    stopMessageCheck();
});

// Keyboard support for fullscreen
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && isFullscreen) {
        toggleFullscreenMessages();
    }
});

// Protection against other scripts hiding the widget (reduced frequency)
setInterval(function() {
    try {
        // Don't restore if widget was intentionally closed
        if (window.widgetClosed) {
            return;
        }
        
        const widget = document.getElementById('instagram-messages-widget');
        const minimized = document.getElementById('instagram-messages-minimized');
        
        if (widget && !widget.classList.contains('d-none') && widget.style.display === 'none') {
            console.log('Widget was hidden by another script, restoring...');
            widget.style.setProperty('display', 'flex', 'important');
            widget.style.setProperty('visibility', 'visible', 'important');
            widget.style.setProperty('opacity', '1', 'important');
            widget.style.setProperty('z-index', '99999', 'important');
        }
        
        if (minimized && !minimized.classList.contains('d-none') && minimized.style.display === 'none') {
            console.log('Minimized widget was hidden by another script, restoring...');
            minimized.style.setProperty('display', 'flex', 'important');
            minimized.style.setProperty('visibility', 'visible', 'important');
            minimized.style.setProperty('opacity', '1', 'important');
            minimized.style.setProperty('z-index', '99999', 'important');
        }
    } catch (error) {
        console.error('Error in widget protection:', error);
    }
}, 3000); // Reduced frequency to every 3 seconds

// Prevent other scripts from interfering with our widget
document.addEventListener('DOMContentLoaded', function() {
    const widget = document.getElementById('instagram-messages-widget');
    const minimized = document.getElementById('instagram-messages-minimized');
    
    if (widget) {
        // Add a data attribute to identify our widget
        widget.setAttribute('data-instagram-widget', 'true');
    }
    
    if (minimized) {
        minimized.setAttribute('data-instagram-widget', 'true');
    }
    
    // Add event listeners as backup for button clicks
    const closeBtn = document.getElementById('close-btn');
    const minimizeBtn = document.getElementById('minimize-btn');
    const fullscreenBtn = document.getElementById('fullscreen-btn');
    
    if (closeBtn) {
        closeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Minimize button clicked via event listener');
            closeInstagramMessages();
        });
    }
    
    if (minimizeBtn) {
        minimizeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Minimize button clicked via event listener');
            minimizeInstagramMessages();
        });
    }
    
    if (fullscreenBtn) {
        fullscreenBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Fullscreen button clicked via event listener');
            toggleFullscreenMessages();
        });
    }
});
</script>
