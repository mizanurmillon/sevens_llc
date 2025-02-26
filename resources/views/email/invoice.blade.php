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
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #333;
            text-align: center;
        }

        .details {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
            border-left: 5px solid #05bb51;
        }

        .details p {
            margin: 5px 0;
            font-size: 16px;
        }

        .pay-button {
            display: inline-block;
            padding: 12px 20px;
            background-color: #21da74;
            color: #fff;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
            border-radius: 5px;
            text-align: center;
            margin: 20px auto;
            display: block;
            width: 50%;
        }

        .pay-button:hover {
            background-color: #0eb950;
        }

        .footer {
            font-size: 14px;
            color: #777;
            margin-top: 20px;
            text-align: center;
        }

        .footer a {
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Invoice Details</h2>
        <p>Dear <strong>{{ $data->order->full_name }}</strong>,</p>

        <p>Thank you for your order. Below are the details:</p>

        <div class="details">
            <p><strong>Invoice Number:</strong> {{ $data->invoice_number }}</p>
            <p><strong>Amount:</strong> ${{ $data->amount }} per unit</p>
            <p><strong>Quantity:</strong> {{ $data->quantity }}</p>
            <hr>
            <p><strong>Total Amount:</strong> {{ $data->amount * $data->quantity }}</p>
        </div>

        <a href="{{ route('stripe.checkout', [
            'order_id' => $data->order->id,
            'email' => $data->order->email,
            'product_name' => $data->order->category->name,
            'amount' => $data->amount,
            'quantity' => $data->quantity,
            'invoice_number' => $data->invoice_number,
            'invoice_id' => $data->id
        ]) }}" class="pay-button" style="color: #141212">Pay Now</a>

        <p><strong>Notes:</strong> {{ $data->notes }}</p>

        <p>Best regards,</p>
        <p><strong>[Company_Name]</strong></p>
        <p class="footer">For any queries, contact us at <a href="mailto:support@company.com">support@company.com</a></p>
    </div>
</body>

</html>
