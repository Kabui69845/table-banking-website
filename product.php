<!DOCTYPE html>
<html>
  <head>
    <title>Our Products - Tablebank</title>
    <link rel="stylesheet" href="css/settings.css">
    <style>
      /* tabs */
      .tab {
        display: inline-block;
        margin: 0 15px;
        padding: 10px 20px;
        text-decoration: none;
        color: white;
        font-weight: bold;
      }

      /*containers */
      .feature {
        display: inline-block;
        width: 200px;
        vertical-align: top;
        margin: 10px;
        text-align: left;
        border: 1px solid #ccc; /* border */
        border-radius: 5px;
        padding: 10px;
      }
    </style>
  </head>
  <body>
    <!-- tabs -->
    <center>
    <div class="top-ribbon">
    <div class="top-ribbon">
      <a href="home.php" class="tab">Home</a>
      <a href="contactus.php" class="tab">Contact Us</a>
      </div>
      </div>
    </center>

    <br><br><br>

    <center>
      <h1>Our Table Banking Products</h1>
      <br>
      These are the financial products available for our members.
      <br><br>

      <!-- containers -->
      <div class="feature">
        <strong>Merry-Go-Round</strong>
        <br><br>
        Monthly contribution shared among members at year
        <br>
        Minimum Contribution: Ksh 200.00 (optional per group)
      </div>

      <div class="feature">
        <strong>Group Savings</strong>
        <br><br>
        Monthly mandatory contribution by members.
        <br>
        Minimum Contribution: Ksh 200.00
      </div>

      <div class="feature">
        <strong>Group Loans</strong>
        <br><br>
        This is according to your savings and the money available in your group.
      </div>

      <div class="feature">
        <strong>Our Office Loan</strong>
        <br><br>
        A collateral may be required for this loan.
      </div>
<div>
echo "Our monthly interest rate per month 1.8% on reducing balance"
<form method="post" action=""> 
    Desired loan amount: <input type="number" name="loan"> 
    <input type="submit" value="Calculate interest"> 
</form>


<?php
define("interest", 0.018); 
 $loan = $_POST["loan"];
    $payableamount = interest * $loan + $loan;
    echo "<br>Your first month's interest on reducing balance is: " . (interest * $loan) . " shillings";
    echo "<br>Your loan being " . $loan . " and an interest of 1.8% total, payable amount will be " . $payableamount."shillings";
?>
</div>
    </center>
<div class="bottom-ribbon">
    <center>
      © 2025 TableBanking System. All Rights Reserved
    </center>
    </div>
  </body>
  
</html>
