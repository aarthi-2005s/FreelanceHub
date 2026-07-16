<?php

include "db.php";


$id=$_GET['id'];


$sql="SELECT * FROM project WHERE project_id=$id";

$result=mysqli_query($conn,$sql);

$project=mysqli_fetch_assoc($result);



$message="";


if(isset($_POST['pay']))
{

$client=$_POST['client_name'];
$amount=$_POST['amount'];
$method=$_POST['payment_method'];



$query="INSERT INTO payment
(project_id,client_name,amount,payment_method)

VALUES

('$id','$client','$amount','$method')";


if(mysqli_query($conn,$query))
{
$message="Payment Successful!";
}

else
{
$message="Payment Failed";
}


}


?>


<!DOCTYPE html>

<html>

<head>

<title>Payment</title>

<link rel="stylesheet" href="style.css">

</head>


<body>


<div class="container">


<h1>Make Payment</h1>


<p class="message">
<?php echo $message; ?>
</p>



<form method="POST">


<label>
Project Name
</label>

<input type="text"
value="<?php echo $project['project_title']; ?>"
readonly>



<label>
Client Name
</label>

<input type="text"
name="client_name"
required>



<label>
Amount
</label>

<input type="text"
name="amount"
value="<?php echo $project['budget']; ?>">



<label>
Payment Method
</label>


<select name="payment_method">


<option>UPI</option>

<option>Credit Card</option>

<option>Debit Card</option>

<option>Net Banking</option>


</select>



<button name="pay">
Pay Now
</button>



</form>


</div>


</body>

</html>