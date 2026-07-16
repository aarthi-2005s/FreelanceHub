<?php

include "db.php";


// Get project ID

$id = $_GET['id'];


// Fetch existing data

$sql = "SELECT * FROM project WHERE project_id=$id";

$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);



$message="";


// Update Project

if(isset($_POST['update']))
{

    $title = $_POST['project_title'];
    $client = $_POST['client_name'];
    $category = $_POST['category'];
    $budget = $_POST['budget'];
    $deadline = $_POST['deadline'];
    $description = $_POST['description'];
    $status = $_POST['project_status'];



    if(empty($title) || empty($client) || empty($budget))
    {

        $message="Required fields cannot be empty";

    }

    else
    {


    $update = "UPDATE project SET

    project_title='$title',
    client_name='$client',
    category='$category',
    budget='$budget',
    deadline='$deadline',
    description='$description',
    project_status='$status'

    WHERE project_id=$id";



    if(mysqli_query($conn,$update))
    {

        $message="Project Updated Successfully";


        header("refresh:1;url=view.php");

    }

    else
    {

        $message="Update Failed ".mysqli_error($conn);

    }


    }


}



?>



<!DOCTYPE html>

<html>

<head>

<title>Edit Project</title>

<link rel="stylesheet" href="style.css">

</head>


<body>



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


<h1>Edit Project</h1>



<p style="color:green;text-align:center;">

<?php echo $message; ?>

</p>




<form method="POST">


<label>
Project Title
</label>


<input type="text"
name="project_title"
value="<?php echo $row['project_title']; ?>">



<label>
Client Name
</label>


<input type="text"
name="client_name"
value="<?php echo $row['client_name']; ?>">



<label>
Category
</label>


<select name="category">


<option>
<?php echo $row['category']; ?>
</option>

<option>
Technology
</option>

<option>
Design and Media
</option>

<option>
Writing and Translation
</option>

<option>
Business and Marketing
</option>


</select>




<label>
Budget
</label>


<input type="text"
name="budget"
value="<?php echo $row['budget']; ?>">



<label>
Deadline
</label>


<input type="date"
name="deadline"
value="<?php echo $row['deadline']; ?>">



<label>
Description
</label>


<textarea name="description">

<?php echo $row['description']; ?>

</textarea>




<label>
Project Status
</label>


<select name="project_status">


<option>
<?php echo $row['project_status']; ?>
</option>


<option>
Open
</option>


<option>
In Progress
</option>


<option>
Completed
</option>


<option>
Closed
</option>


</select>



<button type="submit" name="update">

Update Project

</button>



</form>


</div>


</body>

</html>