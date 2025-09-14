<?php
// Test script to create a new order and verify the polling notification system
require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Testing Polling-Based Notification System ===\n\n";

try {
    // Get a random customer for the test order
    $customer = DB::table('users')->inRandomOrder()->first();
    if (!$customer) {
        echo "❌ No customers found in database. Please add some customers first.\n";
        exit(1);
    }
    
    // Get a random branch for the test order
    $branch = DB::table('branches')->inRandomOrder()->first();
    if (!$branch) {
        echo "❌ No branches found in database. Please add some branches first.\n";
        exit(1);
    }
    
    echo "📋 Test Order Details:\n";
    echo "Customer: " . ($customer->f_name ?? 'Guest') . " (ID: {$customer->id})\n";
    echo "Branch: " . ($branch->name ?? 'Main Branch') . " (ID: {$branch->id})\n";
    
    // Create a new test order with realistic data
    $orderAmount = rand(25, 150) + (rand(0, 99) / 100); // Random amount between $25-$150
    
    $newOrderId = DB::table('orders')->insertGetId([
        'user_id' => $customer->id,
        'branch_id' => $branch->id,
        'order_amount' => $orderAmount,
        'payment_status' => 'unpaid',
        'order_status' => 'pending',
        'payment_method' => 'cash_on_delivery',
        'transaction_reference' => 'TXN' . time() . rand(100, 999),
        'delivery_address' => 'Test Address for Notification',
        'delivery_charge' => 5.00,
        'tax_amount' => round($orderAmount * 0.1, 2),
        'created_at' => now(),
        'updated_at' => now()
    ]);
    
    echo "💰 Order Amount: $" . number_format($orderAmount, 2) . "\n";
    echo "📦 Order Status: pending\n";
    echo "🆔 Order ID: $newOrderId\n\n";
    
    echo "🔔 NOTIFICATION TEST INSTRUCTIONS:\n";
    echo "=====================================\n";
    echo "1. Make sure you're on the admin dashboard page\n";
    echo "2. The polling system checks for new orders every 5 seconds\n";
    echo "3. You should see the following within 5-10 seconds:\n\n";
    
    echo "✅ EXPECTED RESULTS:\n";
    echo "• Desktop notification popup\n";
    echo "• Sound alert (notification.mp3)\n";
    echo "• Red badge on bell icon showing '1'\n";
    echo "• Console log: 'New orders found'\n";
    echo "• Console log: 'Handling new order notification'\n\n";
    
    echo "🔍 DEBUGGING STEPS (if no notification appears):\n";
    echo "1. Open browser Developer Tools (F12)\n";
    echo "2. Check Console tab for any errors\n";
    echo "3. Check Network tab for AJAX requests to '/admin/check-new-orders'\n";
    echo "4. Verify you're on the admin dashboard page\n";
    echo "5. Check if notification permission is granted\n\n";
    
    echo "⏰ The notification should appear within 5-10 seconds...\n";
    echo "If it doesn't work, please check the browser console and let me know what errors you see.\n";
    
} catch (Exception $e) {
    echo "❌ Error creating test order: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
}

