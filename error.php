<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Error</title>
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

        .error-container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .error-icon {
            font-size: 80px;
            color: #e74c3c;
            margin-bottom: 20px;
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .error-message {
            background: #fdf2f2;
            border-left: 4px solid #e74c3c;
            padding: 15px;
            margin: 20px 0;
            text-align: left;
            border-radius: 4px;
        }

        .message {
            color: #7f8c8d;
            margin-bottom: 30px;
            line-height: 1.6;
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

        .troubleshooting {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 30px;
            text-align: left;
        }

        .troubleshooting h3 {
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .troubleshooting ul {
            padding-left: 20px;
            color: #7f8c8d;
        }

        .troubleshooting li {
            margin-bottom: 8px;
        }

        @media (max-width: 480px) {
            .actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-icon">✗</div>
        <h1>Payment Failed</h1>
        
        <div class="message">
            We're sorry, but there was an error processing your payment.
        </div>
        
        <div class="error-message">
            <?php 
            $error = $_GET['error'] ?? 'Unknown error occurred';
            echo htmlspecialchars($error);
            ?>
        </div>
        
        <div class="troubleshooting">
            <h3>What to try:</h3>
            <ul>
                <li>Check your card details and try again</li>
                <li>Ensure you have sufficient funds</li>
                <li>Contact your bank for authorization</li>
                <li>Try a different payment method</li>
            </ul>
        </div>
        
        <div class="actions">
            <a href="index.php" class="btn btn-primary">Try Again</a>
            <a href="#" class="btn btn-secondary">Contact Support</a>
        </div>
    </div>
</body>
</html>