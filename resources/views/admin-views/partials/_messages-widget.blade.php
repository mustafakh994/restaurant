@php
    $recent_conversations = \App\Model\Conversation::with('user')
        ->select('user_id', \DB::raw('MAX(created_at) as latest_message'))
        ->groupBy('user_id')
        ->orderBy('latest_message', 'desc')
        ->take(5)
        ->get();
    
    $unread_count = \App\Model\Conversation::where('checked', 0)->distinct('user_id')->count();
@endphp

<div class="card h-100">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0 d-flex align-items-center gap-2">
            <i class="tio-messages-outlined text-primary"></i>
            {{translate('Messages')}}
            @if($unread_count > 0)
                <span class="badge badge-soft-danger rounded-pill" id="unread-count">{{$unread_count}}</span>
            @endif
        </h5>
        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-secondary" onclick="toggleMessagesView()" id="toggle-view-btn">
                ⋮
            </button>
            <a href="{{route('admin.message.list')}}" class="btn btn-sm btn-outline-primary">
                {{translate('View All')}}
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        @if($recent_conversations->count() > 0)
            <!-- Messages List View -->
            <div class="messages-widget" id="messages-list-view">
                <!-- Search Bar -->
                <div class="px-3 py-2 border-bottom">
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
                <div class="px-3 py-2">
                    <button class="btn btn-sm btn-danger d-flex align-items-center gap-2" onclick="openNewMessageModal()">
                        <i class="tio-add"></i>
                        {{translate('New')}}
                    </button>
                </div>

                <!-- Messages List -->
                <div class="messages-list" style="max-height: 300px; overflow-y: auto;">
                    @foreach($recent_conversations as $conversation)
                        @php
                            $user = $conversation->user;
                            $latest_message = \App\Model\Conversation::where('user_id', $user->id)->latest()->first();
                            $unread_messages = \App\Model\Conversation::where(['user_id' => $user->id, 'checked' => 0])->count();
                        @endphp
                        <div class="message-item d-flex align-items-center p-3 border-bottom cursor-pointer" 
                             onclick="openConversationInWidget({{$user->id}})"
                             style="cursor: pointer; transition: background-color 0.2s;">
                            <div class="avatar position-relative me-3">
                                @if($user->image)
                                    <img src="{{asset('storage/app/public/profile/'.$user->image)}}" 
                                         class="img-fit rounded-circle" 
                                         alt="{{$user->f_name}}" 
                                         style="width: 40px; height: 40px;">
                                @else
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" 
                                         style="width: 40px; height: 40px;">
                                        <i class="tio-user text-muted"></i>
                                    </div>
                                @endif
                                @if($unread_messages > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" 
                                          style="font-size: 8px;">
                                        {{$unread_messages}}
                                    </span>
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h6 class="mb-1 text-dark">{{$user->f_name}} {{$user->l_name}}</h6>
                                    <small class="text-muted">
                                        {{\Carbon\Carbon::parse($latest_message->created_at)->diffForHumans()}}
                                    </small>
                                </div>
                                <p class="mb-0 text-muted small">
                                    {{$user->phone}}
                                </p>
                                @if($latest_message->reply)
                                    <p class="mb-0 text-muted small" style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        {{$latest_message->reply}}
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Conversation View -->
            <div class="conversation-widget d-none" id="conversation-view">
                <div class="d-flex align-items-center p-3 border-bottom bg-light">
                    <button class="btn btn-sm btn-outline-secondary me-2" onclick="backToMessagesList()">
                        <i class="tio-back-ui"></i>
                    </button>
                    <div class="d-flex align-items-center">
                        <div class="avatar me-3" id="conversation-avatar">
                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" 
                                 style="width: 40px; height: 40px;">
                                <i class="tio-user text-muted"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-0" id="conversation-user-name">User Name</h6>
                            <small class="text-muted" id="conversation-user-phone">Phone</small>
                        </div>
                    </div>
                </div>

                <!-- Messages Area -->
                <div class="conversation-messages p-3" style="max-height: 300px; overflow-y: auto;" id="conversation-messages">
                    <!-- Messages will be loaded here -->
                </div>

                <!-- Reply Area -->
                <div class="p-3 border-top">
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

            <!-- Empty State -->
            @if($recent_conversations->count() == 0)
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="tio-messages-outlined text-muted" style="font-size: 48px;"></i>
                    </div>
                    <p class="text-muted mb-0">{{translate('No messages yet')}}</p>
                    <small class="text-muted">{{translate('Start a conversation with your customers')}}</small>
                </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="tio-messages-outlined text-muted" style="font-size: 48px;"></i>
                </div>
                <p class="text-muted mb-0">{{translate('No messages yet')}}</p>
                <small class="text-muted">{{translate('Start a conversation with your customers')}}</small>
            </div>
        @endif
    </div>
</div>

<style>
.message-item:hover {
    background-color: #f8f9fa;
}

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

.message-bubble {
    max-width: 80%;
    padding: 8px 12px;
    border-radius: 18px;
    margin-bottom: 8px;
    word-wrap: break-word;
}

.message-bubble.customer {
    background-color: #e3f2fd;
    margin-left: auto;
    text-align: right;
}

.message-bubble.admin {
    background-color: #f5f5f5;
    margin-right: auto;
}

.message-time {
    font-size: 10px;
    color: #666;
    margin-top: 4px;
}
</style>

<script>
let currentUserId = null;
let messageCheckInterval = null;

// Audio for new message notification
const messageSound = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBSuBzvLZiTYIG2m98OScTgwOUarm7blmGgU7k9n1unEiBC13yO/eizEIHWq+8+OWT');
messageSound.volume = 0.3;

function openConversationInWidget(userId) {
    currentUserId = userId;
    
    // Hide messages list and show conversation view
    document.getElementById('messages-list-view').classList.add('d-none');
    document.getElementById('conversation-view').classList.remove('d-none');
    
    // Load conversation
    loadConversation(userId);
    
    // Mark messages as read
    markMessagesAsRead(userId);
    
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
                avatar.innerHTML = `<img src="{{asset('storage/app/public/profile/')}}/${user.image}" class="img-fit rounded-circle" alt="${user.f_name}" style="width: 40px; height: 40px;">`;
            } else {
                avatar.innerHTML = `<div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="tio-user text-muted"></i></div>`;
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
    const message = replyInput.value.trim();
    
    if (!message || !currentUserId) return;
    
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
    .then(response => response.json())
    .then(data => {
        replyInput.value = '';
        // Reload conversation
        loadConversation(currentUserId);
    })
    .catch(error => {
        console.error('Error sending reply:', error);
    });
}

function markMessagesAsRead(userId) {
    fetch(`{{route('admin.message.view', '')}}/${userId}`)
        .then(response => response.json())
        .catch(error => console.error('Error marking messages as read:', error));
}

function startMessageCheck() {
    if (messageCheckInterval) return;
    
    messageCheckInterval = setInterval(() => {
        checkForNewMessages();
    }, 5000); // Check every 5 seconds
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
                
                // Update unread count
                const unreadBadge = document.getElementById('unread-count');
                if (unreadBadge) {
                    unreadBadge.textContent = unreadCount[1];
                } else {
                    // Create badge if it doesn't exist
                    const header = document.querySelector('.card-header h5');
                    const badge = document.createElement('span');
                    badge.className = 'badge badge-soft-danger rounded-pill';
                    badge.id = 'unread-count';
                    badge.textContent = unreadCount[1];
                    header.appendChild(badge);
                }
            }
        })
        .catch(error => console.error('Error checking for new messages:', error));
}

function toggleMessagesView() {
    // Toggle between different views if needed
    // For now, this can be used for future enhancements
    console.log('Toggle messages view clicked');
}

function openNewMessageModal() {
    // You can implement a modal for new messages here
    window.location.href = "{{route('admin.message.list')}}";
}

// Search functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('message-search');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const messageItems = document.querySelectorAll('.message-item');
            
            messageItems.forEach(item => {
                const userName = item.querySelector('h6').textContent.toLowerCase();
                const phone = item.querySelector('p').textContent.toLowerCase();
                
                if (userName.includes(searchTerm) || phone.includes(searchTerm)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }
    
    // Allow Enter key to send reply
    const replyInput = document.getElementById('reply-input');
    if (replyInput) {
        replyInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendReply();
            }
        });
    }
    
    // Start checking for new messages when page loads
    startMessageCheck();
});

// Clean up when page unloads
window.addEventListener('beforeunload', function() {
    stopMessageCheck();
});
</script>
