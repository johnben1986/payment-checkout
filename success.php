<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .success-container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .success-icon {
            font-size: 80px;
            color: #2ecc71;
            margin-bottom: 20px;
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .message {
            color: #7f8c8d;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .details {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            text-align: left;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .detail-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .label {
            color: #7f8c8d;
        }

        .value {
            color: #2c3e50;
            font-weight: 500;
        }

        .actions {
            margin-top: 30px;
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .btn {
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #3498db;
            color: white;
        }

        .btn-secondary {
            background: #ecf0f1;
            color: #2c3e50;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        @media (max-width: 480px) {
            .actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">✓</div>
        <h1>Payment Successful!</h1>
        
        <div class="message">
            Thank you for your purchase. Your payment has been processed successfully.
            A confirmation email has been sent to your registered email address.
        </div>
        
        <div class="details">
            <div class="detail-item">
                <span class="label">Transaction ID:</span>
                <span class="value"><?php echo htmlspecialchars($_GET['trans_id'] ?? 'N/A'); ?></span>
            </div>
            <div class="detail-item">
                <span class="label">Order Number:</span>
                <span class="value"><?php echo htmlspecialchars($_GET['order_id'] ?? 'N/A'); ?></span>
            </div>
            <div class="detail-item">
                <span class="label">Date & Time:</span>
                <span class="value"><?php echo date('F j, Y, g:i a'); ?></span>
            </div>
        </div>
        
        <div class="actions">
            <a href="index.php" class="btn btn-primary">Make Another Payment</a>
            <a href="#" class="btn btn-secondary">Download Receipt</a>
        </div>
    </div>
</body>
</html>