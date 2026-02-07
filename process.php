<?php
require 'vendor/autoload.php';
use net\authorize\api\contract\v1 as AnetAPI;
use net\authorize\api\controller as AnetController;

// Authorize.Net Configuration
$apiLoginId = '';
$transactionKey = '';
$endpoint = \net\authorize\api\constants\ANetEnvironment::SANDBOX; // Change to PRODUCTION for live

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Validate and sanitize input
        $firstName = filter_var($_POST['firstName'], FILTER_SANITIZE_STRING);
        $lastName = filter_var($_POST['lastName'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $address = filter_var($_POST['address'], FILTER_SANITIZE_STRING);
        $city = filter_var($_POST['city'], FILTER_SANITIZE_STRING);
        $state = filter_var($_POST['state'], FILTER_SANITIZE_STRING);
        $zip = filter_var($_POST['zip'], FILTER_SANITIZE_STRING);
        $phone = filter_var($_POST['phone'], FILTER_SANITIZE_STRING);
        $cardNumber = str_replace(' ', '', $_POST['cardNumber']);
        $expMonth = $_POST['expMonth'];
        $expYear = $_POST['expYear'];
        $cvv = $_POST['cvv'];
        $amount = $_POST['amount'];
        $orderId = $_POST['orderId'];
        
        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName($apiLoginId);
        $merchantAuthentication->setTransactionKey($transactionKey);
        
        $creditCard = new AnetAPI\CreditCardType();
        $creditCard->setCardNumber($cardNumber);
        $creditCard->setExpirationDate($expYear . "-" . $expMonth);
        $creditCard->setCardCode($cvv);
        
        $paymentOne = new AnetAPI\PaymentType();
        $paymentOne->setCreditCard($creditCard);
        
        $order = new AnetAPI\OrderType();
        $order->setInvoiceNumber($orderId);
        $order->setDescription("Online Purchase");
        
        $customer = new AnetAPI\CustomerDataType();
        $customer->setType("individual");
        $customer->setId($orderId);
        $customer->setEmail($email);
        
        $customerAddress = new AnetAPI\CustomerAddressType();
        $customerAddress->setFirstName($firstName);
        $customerAddress->setLastName($lastName);
        $customerAddress->setAddress($address);
        $customerAddress->setCity($city);
        $customerAddress->setState($state);
        $customerAddress->setZip($zip);
        $customerAddress->setCountry("USA");
        $customerAddress->setPhoneNumber($phone);
        
        $transactionRequestType = new AnetAPI\TransactionRequestType();
        $transactionRequestType->setTransactionType("authCaptureTransaction");
        $transactionRequestType->setAmount($amount);
        $transactionRequestType->setOrder($order);
        $transactionRequestType->setPayment($paymentOne);
        $transactionRequestType->setCustomer($customer);
        $transactionRequestType->setBillTo($customerAddress);
        
        $request = new AnetAPI\CreateTransactionRequest();
        $request->setMerchantAuthentication($merchantAuthentication);
        $request->setTransactionRequest($transactionRequestType);
        
        $controller = new AnetController\CreateTransactionController($request);
        $response = $controller->executeWithApiResponse($endpoint);
        
        if ($response != null) {
            $tresponse = $response->getTransactionResponse();
            
            if (($tresponse != null) && ($tresponse->getResponseCode() == "1")) {
               
                $transactionId = $tresponse->getTransId();
                $authCode = $tresponse->getAuthCode();
                
                header("Location: success.php?trans_id=" . $transactionId . "&order_id=" . $orderId);
                exit();
                
            } else {
               
                $errorMessages = [];
                if ($tresponse != null && $tresponse->getErrors() != null) {
                    foreach ($tresponse->getErrors() as $error) {
                        $errorMessages[] = $error->getErrorText();
                    }
                }
                
                
                header("Location: error.php?error=" . urlencode(implode(', ', $errorMessages)));
                exit();
            }
        } else {
            throw new Exception("No response returned");
        }
        
    } catch (Exception $e) {
        
        header("Location: error.php?error=" . urlencode($e->getMessage()));
        exit();
    }
} else {
    
    header("Location: index.php");
    exit();
}
?>