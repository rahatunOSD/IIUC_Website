<?php
if ($_POST['status'] === 'VALID') {
    echo "<h2>✅ Payment Successful</h2>";
    echo "Transaction ID: " . $_POST['tran_id'];
    echo "<br>Amount: ৳" . $_POST['amount'];
} else {
    echo "Payment verification failed!";
}
