<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Order</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f5f5f5; font-family: Arial, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: 0 auto; background: white;">
        <!-- Header -->
        <tr>
            <td style="background: linear-gradient(135deg, #1a1a1a, #2d2d2d); padding: 30px; text-align: center;">
                <h1 style="color: #D4AF37; margin: 0; font-size: 28px;">LUXE ESSENCE</h1>
                <p style="color: #888; margin: 5px 0 0;">Admin Notification</p>
            </td>
        </tr>
        
        <!-- Alert -->
        <tr>
            <td style="padding: 30px; text-align: center;">
                <div style="width: 60px; height: 60px; background: #D4AF37; border-radius: 50%; margin: 0 auto 20px; line-height: 60px;">
                    <span style="color: #000; font-size: 30px;">&#128276;</span>
                </div>
                <h2 style="color: #333; margin: 0;">New Order Received!</h2>
                <p style="color: #666;">Order #{{ $order->id }}</p>
            </td>
        </tr>
        
        <!-- Order Details -->
        <tr>
            <td style="padding: 0 30px 30px;">
                <div style="background: #f9f9f9; border-radius: 10px; padding: 20px;">
                    <h3 style="color: #333; margin: 0 0 15px;">Order Information</h3>
                    <table width="100%" cellpadding="8" style="border-collapse: collapse;">
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="color: #666;">Order ID:</td>
                            <td style="color: #333; font-weight: bold; text-align: right;">#{{ $order->id }}</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="color: #666;">Date:</td>
                            <td style="color: #333; text-align: right;">{{ $order->created_at->format('M d, Y h:i A') }}</td>
                        </tr>
                        <tr>
                            <td style="color: #666;">Total Amount:</td>
                            <td style="color: #D4AF37; font-weight: bold; font-size: 18px; text-align: right;">{{ formatCurrency($order->total_amount) }}</td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
        
        <!-- Customer Info -->
        <tr>
            <td style="padding: 0 30px 30px;">
                <h3 style="color: #333; margin: 0 0 15px;">Customer Details</h3>
                <div style="background: #f9f9f9; border-radius: 10px; padding: 15px;">
                    <p style="margin: 0; color: #333;"><strong>Name:</strong> {{ $order->customer_name }}</p>
                    <p style="margin: 8px 0 0; color: #333;"><strong>Email:</strong> {{ $order->customer_email }}</p>
                    <p style="margin: 8px 0 0; color: #333;"><strong>Phone:</strong> {{ $order->customer_phone }}</p>
                    <p style="margin: 8px 0 0; color: #333;"><strong>Address:</strong> {{ $order->shipping_address }}</p>
                </div>
            </td>
        </tr>
        
        <!-- Items -->
        <tr>
            <td style="padding: 0 30px 30px;">
                <h3 style="color: #333; margin: 0 0 15px;">Order Items</h3>
                <table width="100%" cellpadding="10" style="border-collapse: collapse; background: #f9f9f9; border-radius: 10px;">
                    <thead>
                        <tr style="background: #D4AF37;">
                            <th style="color: #000; text-align: left;">Product</th>
                            <th style="color: #000; text-align: center;">Qty</th>
                            <th style="color: #000; text-align: right;">Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderItems as $item)
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="color: #333;">{{ $item->product->name ?? 'Product' }}</td>
                            <td style="color: #666; text-align: center;">{{ $item->quantity }}</td>
                            <td style="color: #D4AF37; font-weight: bold; text-align: right;">{{ formatCurrency($item->price * $item->quantity) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </td>
        </tr>
        
        <!-- Action Button -->
        <tr>
            <td style="padding: 0 30px 30px; text-align: center;">
                <a href="{{ url('/admin/orders') }}" style="display: inline-block; background: #D4AF37; color: #000; padding: 15px 40px; text-decoration: none; border-radius: 8px; font-weight: bold;">View Order</a>
            </td>
        </tr>
        
        <!-- Footer -->
        <tr>
            <td style="background: #1a1a1a; padding: 20px; text-align: center;">
                <p style="color: #888; margin: 0; font-size: 12px;">© 2026 Luxe Essence Admin Panel</p>
            </td>
        </tr>
    </table>
</body>
</html>
