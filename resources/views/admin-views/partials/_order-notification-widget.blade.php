<!-- Order Notification Widget -->
<div id="order-notification-widget" class="order-notification-widget">
    <!-- Notification Bell Icon -->
    <div class="notification-bell" id="notification-bell" onclick="toggleNotificationPanel()">
        <i class="tio-notifications"></i>
        <span class="notification-badge" id="notification-badge" style="display: none;">0</span>
    </div>

    <!-- Notification Panel -->
    <div class="notification-panel" id="notification-panel" style="display: none;">
        <div class="notification-header">
            <h6>New Orders</h6>
            <button class="btn btn-sm btn-outline-secondary" onclick="clearAllNotifications()" type="button">
                <i class="tio-clear"></i>
            </button>
        </div>
        <div class="notification-list" id="notification-list">
            <!-- Notifications will be populated here -->
        </div>
        <div class="notification-footer">
            <a href="{{ route('admin.orders.list', 'pending') }}" class="btn btn-primary btn-sm">
                View All Orders
            </a>
        </div>
    </div>
</div>

<!-- Audio element for notification sound -->
<audio id="notification-sound" preload="auto">
    <source src="{{ asset('assets/admin/sounds/notification.mp3') }}" type="audio/mpeg">
    <source src="{{ asset('assets/admin/sounds/notification.wav') }}" type="audio/wav">
</audio>


<style>
.order-notification-widget {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    font-family: 'Inter', sans-serif;
}

.notification-bell {
    position: relative;
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    transition: all 0.3s ease;
    color: white;
    font-size: 20px;
}

.notification-bell:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
}

.notification-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #ff4757;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: bold;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

.notification-panel {
    position: absolute;
    top: 60px;
    right: 0;
    width: 350px;
    max-height: 500px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    border: 1px solid #e0e0e0;
    overflow: hidden;
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.notification-header {
    padding: 15px 20px;
    background: #f8f9fa;
    border-bottom: 1px solid #e0e0e0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.notification-header h6 {
    margin: 0;
    color: #333;
    font-weight: 600;
}

.notification-list {
    max-height: 350px;
    overflow-y: auto;
}

.notification-item {
    padding: 15px 20px;
    border-bottom: 1px solid #f0f0f0;
    transition: background-color 0.2s ease;
    cursor: pointer;
}

.notification-item:hover {
    background-color: #f8f9fa;
}

.notification-item:last-child {
    border-bottom: none;
}

.notification-item.new {
    background-color: #e8f5e8;
    border-left: 4px solid #28a745;
}

.notification-title {
    font-weight: 600;
    color: #333;
    margin-bottom: 5px;
    font-size: 14px;
}

.notification-message {
    color: #666;
    font-size: 13px;
    margin-bottom: 8px;
    line-height: 1.4;
}

.notification-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 12px;
    color: #999;
}

.notification-time {
    font-style: italic;
}

.order-amount {
    font-weight: 600;
    color: #28a745;
}

.notification-footer {
    padding: 15px 20px;
    background: #f8f9fa;
    border-top: 1px solid #e0e0e0;
    text-align: center;
}

.notification-footer .btn {
    width: 100%;
}

/* Empty state */
.notification-empty {
    padding: 40px 20px;
    text-align: center;
    color: #999;
}

.notification-empty i {
    font-size: 48px;
    margin-bottom: 15px;
    color: #ddd;
}

/* Responsive */
@media (max-width: 768px) {
    .order-notification-widget {
        top: 10px;
        right: 10px;
    }
    
    .notification-panel {
        width: 300px;
        right: -50px;
    }
    
    .notification-bell {
        width: 45px;
        height: 45px;
        font-size: 18px;
    }
}
</style>

<script>
let notifications = [];
let isNotificationPanelOpen = false;

// Initialize notification system
document.addEventListener('DOMContentLoaded', function() {
    console.log('Order notification system initialized');
    
    // Request notification permission
    requestNotificationPermission();
    
    // Initialize polling system
    initializePusher();
});

function initializePusher() {
    // Start polling for new orders every 5 seconds
    setInterval(function() {
        checkForNewOrders();
    }, 5000);
}

function checkForNewOrders() {
    fetch('{{ route("admin.check-new-orders") }}', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.has_new_orders && data.notifications) {
            console.log('New orders found:', data.notifications);
            
            // Process each new order notification
            data.notifications.forEach(function(notification) {
                handleNewOrder(notification);
            });
        }
    })
    .catch(error => {
        console.error('Error checking for new orders:', error);
    });
}

function handleNewOrder(notification) {
    // Add notification to list
    addNotification(notification);
    
    // Show desktop notification
    showDesktopNotification(notification);
    
    // Play sound
    playNotificationSound();
    
    // Update badge
    updateNotificationBadge();
}

function addNotification(notification) {
    // Check if notification already exists
    const exists = notifications.find(n => n.id === notification.id);
    if (exists) return;
    
    // Add to notifications array
    notifications.unshift(notification);
    
    // Limit to 20 notifications
    if (notifications.length > 20) {
        notifications = notifications.slice(0, 20);
    }
    
    // Update UI
    updateNotificationList();
}

function updateNotificationList() {
    const notificationList = document.getElementById('notification-list');
    
    if (notifications.length === 0) {
        notificationList.innerHTML = `
            <div class="notification-empty">
                <i class="tio-notifications-off"></i>
                <p>No new orders</p>
            </div>
        `;
        return;
    }
    
    let html = '';
    notifications.forEach(notification => {
        html += `
            <div class="notification-item new" onclick="viewOrder(${notification.order_id})">
                <div class="notification-title">${notification.title}</div>
                <div class="notification-message">${notification.message}</div>
                <div class="notification-meta">
                    <span class="notification-time">${notification.created_at}</span>
                    <span class="order-amount">${notification.order_amount}</span>
                </div>
            </div>
        `;
    });
    
    notificationList.innerHTML = html;
}

function updateNotificationBadge() {
    const badge = document.getElementById('notification-badge');
    const count = notifications.length;
    
    if (count > 0) {
        badge.textContent = count > 99 ? '99+' : count;
        badge.style.display = 'flex';
    } else {
        badge.style.display = 'none';
    }
}

function toggleNotificationPanel() {
    const panel = document.getElementById('notification-panel');
    isNotificationPanelOpen = !isNotificationPanelOpen;
    
    if (isNotificationPanelOpen) {
        panel.style.display = 'block';
        updateNotificationList();
    } else {
        panel.style.display = 'none';
    }
}

function clearAllNotifications() {
    notifications = [];
    updateNotificationList();
    updateNotificationBadge();
}

function viewOrder(orderId) {
    // Redirect to order details
    window.open('{{ route("admin.orders.details", ":id") }}'.replace(':id', orderId), '_blank');
}

function playNotificationSound() {
    const audio = document.getElementById('notification-sound');
    if (audio) {
        audio.currentTime = 0;
        audio.play().catch(error => {
            console.log('Could not play notification sound:', error);
        });
    }
}

// Desktop notification functions
function requestNotificationPermission() {
    if ('Notification' in window) {
        if (Notification.permission === 'default') {
            Notification.requestPermission().then(function(permission) {
                console.log('Notification permission:', permission);
                if (permission === 'granted') {
                    showWelcomeNotification();
                }
            });
        } else if (Notification.permission === 'granted') {
            console.log('Desktop notifications already enabled');
        } else {
            console.log('Desktop notifications blocked by user');
        }
    } else {
        console.log('This browser does not support desktop notifications');
    }
}

function showDesktopNotification(notification) {
    if ('Notification' in window && Notification.permission === 'granted') {
        const desktopNotification = new Notification(notification.title, {
            body: notification.message,
            icon: '{{ asset("assets/admin/img/logo.png") }}',
            badge: '{{ asset("assets/admin/img/logo.png") }}',
            tag: 'order-' + notification.order_id, // Prevents duplicate notifications
            requireInteraction: true // Keeps notification visible until user interacts
        });

        // Handle notification click
        desktopNotification.onclick = function() {
            window.focus();
            viewOrder(notification.order_id);
            desktopNotification.close();
        };

        // Auto close after 10 seconds
        setTimeout(() => {
            desktopNotification.close();
        }, 10000);

        return desktopNotification;
    }
}

function showWelcomeNotification() {
    if ('Notification' in window && Notification.permission === 'granted') {
        new Notification('Order Notifications Enabled', {
            body: 'You will now receive desktop notifications for new orders!',
            icon: '{{ asset("assets/admin/img/logo.png") }}',
            tag: 'welcome-notification'
        });
    }
}

// Close notification panel when clicking outside
document.addEventListener('click', function(event) {
    const widget = document.getElementById('order-notification-widget');
    const panel = document.getElementById('notification-panel');
    
    if (isNotificationPanelOpen && !widget.contains(event.target)) {
        panel.style.display = 'none';
        isNotificationPanelOpen = false;
    }
});

// Clean up when page unloads
window.addEventListener('beforeunload', function() {
    console.log('Page unloading, cleaning up notification system');
});
</script>
