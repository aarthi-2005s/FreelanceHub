<?php

include "db.php";


// Search functionality

$search = "";


if(isset($_GET['search']))
{

    $search = $_GET['search'];

    $sql = "SELECT * FROM project 
            WHERE project_title LIKE '%$search%'
            OR category LIKE '%$search%'
            OR client_name LIKE '%$search%'";

}
else
{

    $sql = "SELECT * FROM project ORDER BY posted_date DESC";

}



$result = mysqli_query($conn,$sql);


?>


<!DOCTYPE html>

<html>

<head>

<title>Browse Projects - FreelanceHub</title>

<link rel="stylesheet" href="style.css">

</head>


<body>


<!-- Navigation -->


<nav>

<div class="logo">
FreelanceHub
</div>


<ul>

<li><a href="index.php">Home</a></li>

<li><a href="view.php">Browse Jobs</a></li>

<li><a href="add.php">Post Project</a></li>

</ul>

</nav>




<div class="container">


<h1>
Available Freelance Projects
</h1>



<!-- Search -->


<form method="GET">


<input type="text"
name="search"
placeholder="Search project, category or client..."
value="<?php echo $search; ?>">


<button type="submit">
Search
</button>


</form>





<table>


<tr>

<th>ID</th>

<th>Project Title</th>

<th>Client</th>

<th>Category</th>

<th>Budget</th>

<th>Deadline</th>

<th>Status</th>

<th>Actions</th>


</tr>




<?php


if(mysqli_num_rows($result)>0)

{


while($row=mysqli_fetch_assoc($result))

{


?>



<tr>


<td>

<?php echo $row['project_id']; ?>

</td>



<td>

<?php echo $row['project_title']; ?>

</td>



<td>

<?php echo $row['client_name']; ?>

</td>



<td>

<?php echo $row['category']; ?>

</td>



<td>

₹<?php echo $row['budget']; ?>

</td>



<td>

<?php echo $row['deadline']; ?>

</td>



<td>

<?php echo $row['project_status']; ?>

</td>




<td>


<!-- Edit -->

<a href="edit.php?id=<?php echo $row['project_id']; ?>">

<button>
Edit
</button>

</a>



<!-- Delete -->

<a href="delete.php?id=<?php echo $row['project_id']; ?>"
onclick="return confirm('Are you sure you want to delete this project?');">


<button style="background:red;">

Delete

</button>


</a>




<!-- Payment -->


<a href="payment.php?id=<?php echo $row['project_id']; ?>">


<button style="background:green;">

Pay Now

</button>


</a>



</td>


</tr>



<?php

}

}

else

{


echo "

<tr>

<td colspan='8'>

No Projects Found

</td>

</tr>

";


}



?>



</table>



</div>


</body>


</html>