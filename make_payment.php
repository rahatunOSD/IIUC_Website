<?php
session_start();
if (!isset($_SESSION['name'])) {
    header("Location: login.html");
    exit();
}

$name = $_SESSION['name'];
$amount = 1000;
$date = date("F d, Y l");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Make Payment | IIUC UMS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
    font-family: "Poppins", sans-serif;
}
.header{
    background:#026333;
    color:#fff;
    padding:18px 0;
}
.header h4{
    margin:0;
    font-weight:600;
}
.info-card{
    background:#fff;
    border-radius:10px;
    padding:20px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}
.payment-card{
    border-radius:12px;
    cursor:pointer;
    transition:.3s;
    border:1px solid #ddd;
    padding:15px;
}
.payment-card:hover{
    transform:translateY(-6px);
    box-shadow:0 10px 25px rgba(0,0,0,.15);
}
.pay-btn{
    background:#026333;
    color:#fff;
    font-size:18px;
    padding:12px 30px;
    border-radius:8px;
}
.pay-btn:hover{
    background:#014c26;
    color:#fff;
}
.footer{
    text-align:center;
    color:#777;
    margin-top:40px;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header text-center">
    <h4>International Islamic University Chattogram</h4>
    <small><?php echo $date; ?></small>
</div>

<div class="container my-4">

    <!-- STUDENT INFO -->
    <div class="info-card mb-4">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Name:</strong> <?php echo $name; ?></p>
                <p><strong>Department:</strong> Computer Science & Engineering</p>
                <p><strong>Program:</strong> Bachelor Program</p>
            </div>
            <div class="col-md-6">
                <p><strong>Semester:</strong> Autumn 2025</p>
                <p><strong>Registration No:</strong> 0062310005101442</p>
                <p><strong>Payable Amount:</strong> <span class="text-danger fw-bold"><?php echo $amount; ?> BDT</span></p>
            </div>
        </div>
    </div>

    <!-- PAYMENT METHODS -->
    <div class="info-card text-center">
        <h5 class="mb-4">Select Payment Method</h5>

        <div class="row g-4 justify-content-center">

            <div class="col-md-3">
                <div class="payment-card" onclick="openModal('bKash')">
                    <img src="bkash.png" class="img-fluid mb-2" style="height:55px">
                    <p class="fw-semibold mb-0">bKash</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="payment-card" onclick="openModal('Rocket')">
                    <img src="rocket.png" class="img-fluid mb-2" style="height:55px">
                    <p class="fw-semibold mb-0">Rocket</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="payment-card" onclick="openModal('Nagad')">
                    <img src="nagad.jfif" class="img-fluid mb-2" style="height:55px">
                    <p class="fw-semibold mb-0">Nagad</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="payment-card">
                    <img src="visa.png" class="img-fluid mb-2" style="height:55px">
                    <p class="fw-semibold mb-0">Visa / MasterCard</p>
                    <form action="sslcommerz_pay.php" method="POST" class="mt-2">
                        <input type="hidden" name="amount" value="<?php echo $amount; ?>">
                        <button type="submit" class="btn pay-btn btn-sm">
                            <i class="bi bi-lock-fill"></i> Pay Securely
                        </button>
                    </form>
                </div>
            </div>

        </div>

    </div>

</div>

<!-- PAYMENT MODAL FOR bKash / Rocket / Nagad -->
<div class="modal fade" id="paymentModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="methodTitle"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <div class="mb-3">
            <label class="form-label">Payment Number</label>
            <input type="text" class="form-control" placeholder="01XXXXXXXXX" id="payNumber">
        </div>

        <div class="mb-3">
            <label class="form-label">OTP</label>
            <input type="password" class="form-control" placeholder="Enter OTP" id="payOTP">
        </div>

        <div class="text-center">
            <button class="btn btn-success px-4" onclick="paymentSuccess()">Confirm Payment</button>
        </div>

        <div class="alert alert-success mt-3 d-none" id="successMsg">
            ✅ Payment Successful!  
            <br>Thank you for your payment.
        </div>

      </div>
    </div>
  </div>
</div>

<div class="footer">
    © <?php echo date("Y"); ?> IIUC | Secure Payment Demo
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
let modal = new bootstrap.Modal(document.getElementById('paymentModal'));

function openModal(method){
    document.getElementById("methodTitle").innerText = method + " Payment";
    document.getElementById("successMsg").classList.add("d-none");
    document.getElementById("payNumber").value = '';
    document.getElementById("payOTP").value = '';
    modal.show();
}

function paymentSuccess(){
    let number = document.getElementById("payNumber").value;
    let otp = document.getElementById("payOTP").value;

    if(number === '' || otp === ''){
        alert('Please enter payment number and OTP!');
        return;
    }

    document.getElementById("successMsg").classList.remove("d-none");
}
</script>

</body>
</html>
