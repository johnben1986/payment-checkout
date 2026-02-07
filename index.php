<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Secure Payment</title>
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

        .container {
            max-width: 1000px;
            width: 100%;
            margin: 0 auto;
        }

        .checkout-wrapper {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        @media (min-width: 768px) {
            .checkout-wrapper {
                flex-direction: row;
            }
        }

        .cart-summary {
            flex: 1;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .payment-form {
            flex: 1.5;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .total {
            display: flex;
            justify-content: space-between;
            font-size: 20px;
            font-weight: bold;
            color: #2c3e50;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #eee;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        input:focus {
            outline: none;
            border-color: #3498db;
        }

        .row {
            display: flex;
            gap: 15px;
        }

        .row .form-group {
            flex: 1;
        }

        .card-icons {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .card-icons img {
            height: 30px;
            opacity: 0.5;
        }

        .card-icons img.active {
            opacity: 1;
        }

        .submit-btn {
            background: linear-gradient(135deg, #3498db, #2c3e50);
            color: white;
            border: none;
            padding: 16px;
            font-size: 18px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            transition: transform 0.2s, box-shadow 0.2s;
            margin-top: 20px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        }

        .submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .secure-notice {
            text-align: center;
            margin-top: 20px;
            color: #7f8c8d;
            font-size: 14px;
        }

        .secure-notice i {
            color: #2ecc71;
            margin-right: 5px;
        }

        .loading {
            display: none;
            text-align: center;
            margin-top: 20px;
        }

        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #3498db;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .error-message {
            color: #e74c3c;
            font-size: 14px;
            margin-top: 5px;
            display: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="checkout-wrapper">
            <!-- Cart Summary -->
            <div class="cart-summary">
                <h1>Order Summary</h1>
                <div class="cart-item">
                    <span>Product 1</span>
                    <span>$99.99</span>
                </div>
                <div class="cart-item">
                    <span>Product 2</span>
                    <span>$49.99</span>
                </div>
                <div class="cart-item">
                    <span>Shipping</span>
                    <span>$9.99</span>
                </div>
                <div class="total">
                    <span>Total</span>
                    <span>$159.97</span>
                </div>
                
                <div class="secure-notice">
                    <i>🔒</i> 256-bit SSL Security • PCI Compliant
                </div>
            </div>

            <!-- Payment Form -->
            <div class="payment-form">
                <h1>Payment Details</h1>
                <form id="paymentForm" action="process.php" method="POST">
                    <!-- Billing Information -->
                    <div class="form-group">
                        <label for="firstName">First Name *</label>
                        <input type="text" id="firstName" name="firstName" required>
                        <div class="error-message" id="firstNameError"></div>
                    </div>

                    <div class="form-group">
                        <label for="lastName">Last Name *</label>
                        <input type="text" id="lastName" name="lastName" required>
                        <div class="error-message" id="lastNameError"></div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required>
                        <div class="error-message" id="emailError"></div>
                    </div>

                    <div class="form-group">
                        <label for="address">Billing Address *</label>
                        <input type="text" id="address" name="address" required>
                        <div class="error-message" id="addressError"></div>
                    </div>

                    <div class="row">
                        <div class="form-group">
                            <label for="city">City *</label>
                            <input type="text" id="city" name="city" required>
                        </div>
                        <div class="form-group">
                            <label for="state">State *</label>
                            <input type="text" id="state" name="state" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group">
                            <label for="zip">ZIP Code *</label>
                            <input type="text" id="zip" name="zip" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone">
                        </div>
                    </div>

                    <!-- Payment Details -->
                    <div class="form-group">
                        <label>Card Type</label>
                        <div class="card-icons">
                            <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCA0MCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjQwIiBoZWlnaHQ9IjI0IiByeD0iNCIgZmlsbD0iIzAwMDBGRiIvPgo8L3N2Zz4K" alt="Visa" class="active">
                            <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCA0MCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjQwIiBoZWlnaHQ9IjI0IiByeD0iNCIgZmlsbD0iI0ZGN0MwMCIvPgo8L3N2Zz4K" alt="Mastercard">
                            <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCA0MCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjQwIiBoZWlnaHQ9IjI0IiByeD0iNCIgZmlsbD0iIzAwMDAwMCIvPgo8L3N2Zz4K" alt="Amex">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="cardNumber">Card Number *</label>
                        <input type="text" id="cardNumber" name="cardNumber" maxlength="19" placeholder="1234 5678 9012 3456" required>
                        <div class="error-message" id="cardNumberError"></div>
                    </div>

                    <div class="row">
                        <div class="form-group">
                            <label for="expMonth">Expiration Month *</label>
                            <select id="expMonth" name="expMonth" required style="width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px;">
                                <option value="">Month</option>
                                <?php for($i = 1; $i <= 12; $i++): ?>
                                    <option value="<?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?>">
                                        <?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="expYear">Expiration Year *</label>
                            <select id="expYear" name="expYear" required style="width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px;">
                                <option value="">Year</option>
                                <?php for($i = date('Y'); $i <= date('Y') + 10; $i++): ?>
                                    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="cvv">CVV *</label>
                            <input type="text" id="cvv" name="cvv" maxlength="4" placeholder="123" required>
                            <div class="error-message" id="cvvError"></div>
                        </div>
                    </div>

                    <input type="hidden" name="amount" value="159.97">
                    <input type="hidden" name="orderId" value="<?php echo 'ORD' . date('YmdHis') . rand(100,999); ?>">

                    <button type="submit" class="submit-btn" id="submitBtn">
                        Pay $159.97
                    </button>

                    <div class="loading" id="loading">
                        <div class="spinner"></div>
                        <p>Processing payment...</p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('paymentForm');
            const cardNumber = document.getElementById('cardNumber');
            const cvv = document.getElementById('cvv');
            const submitBtn = document.getElementById('submitBtn');
            const loading = document.getElementById('loading');
            
            cardNumber.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
                let formatted = value.replace(/(\d{4})/g, '$1 ').trim();
                e.target.value = formatted.substring(0, 19);
                
                const firstDigit = value.charAt(0);
                const icons = document.querySelectorAll('.card-icons img');
                icons.forEach(icon => icon.classList.remove('active'));
                
                if (firstDigit === '4') {
                    icons[0].classList.add('active');
                } else if (firstDigit === '5') {
                    icons[1].classList.add('active');
                } else if (firstDigit === '3') {
                    icons[2].classList.add('active');
                }
            });
            
            cvv.addEventListener('input', function(e) {
                e.target.value = e.target.value.replace(/[^0-9]/gi, '');
            });
            
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                let isValid = true;
                
                const requiredFields = form.querySelectorAll('[required]');
                requiredFields.forEach(field => {
                    field.style.borderColor = '#e0e0e0';
                    const errorDiv = document.getElementById(field.id + 'Error');
                    if (errorDiv) errorDiv.style.display = 'none';
                    
                    if (!field.value.trim()) {
                        field.style.borderColor = '#e74c3c';
                        const errorDiv = document.getElementById(field.id + 'Error');
                        if (errorDiv) {
                            errorDiv.textContent = 'This field is required';
                            errorDiv.style.display = 'block';
                        }
                        isValid = false;
                    }
                });
                
                const cardValue = cardNumber.value.replace(/\s+/g, '');
                if (cardValue.length < 13 || cardValue.length > 19) {
                    document.getElementById('cardNumberError').textContent = 'Invalid card number';
                    document.getElementById('cardNumberError').style.display = 'block';
                    cardNumber.style.borderColor = '#e74c3c';
                    isValid = false;
                }
                
                if (cvv.value.length < 3 || cvv.value.length > 4) {
                    document.getElementById('cvvError').textContent = 'Invalid CVV';
                    document.getElementById('cvvError').style.display = 'block';
                    cvv.style.borderColor = '#e74c3c';
                    isValid = false;
                }
                
                if (isValid) {
                    submitBtn.disabled = true;
                    loading.style.display = 'block';
                    
                    form.submit();
                }
            });
            
            form.querySelectorAll('input').forEach(input => {
                input.addEventListener('blur', function() {
                    if (this.required && !this.value.trim()) {
                        this.style.borderColor = '#e74c3c';
                    } else {
                        this.style.borderColor = '#e0e0e0';
                    }
                });
            });
        });
    </script>
</body>
</html>