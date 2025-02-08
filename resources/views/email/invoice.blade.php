<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Email</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            padding: 20px;
            background-color: #f4f4f4;
        }

        .container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            max-width: 600px;
            margin: auto;
            border: 1px solid #ddd;
        }

        h2 {
            color: #333;
        }

        .code {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            margin: 20px 0;
        }

        .footer {
            font-size: 14px;
            color: #777;
            margin-top: 20px;
        }

        .footer a {
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="container">
        <p>Dear {{ $data->order->full_name }},</p>

        <p>Thank you for Order.</p>
        <p style="font-weight: bold; pading-top: 0px;">Your Order Details:</p>
        <p style="font-weight: bold; pading-top: 0px;">Invoice Number: <span >{{ $data->invoice_number }}</span></p>
        <p style="font-weight: bold; pading-top: 0px;">Amount: <span>{{ $data->amount }}</span></p>
        <p style="font-weight: bold; pading-top: 0px;">Quantity: <span>{{ $data->quantity }}</span></p>


        <a href="{{ route('stripe.checkout', [
            'order_id' => $data->order->id,
            'email' => $data->order->email,
            'product_name' => $data->order->category->name,
            'amount' => $data->amount,
            'quantity' => $data->quantity,
            'invoice_number' => $data->invoice_number,
            'invoice_id' => $data->id
        ]) }}" class="code">Pay Now</a>

        
        <p>Notes: {{ $data->notes }}</p>

        <p>Best regards,</p>
        <p>[Company_Name]</p>
        <p>[Contact Information]</p>
    </div>
</body>

</html>
