<?php

include "db.php";

$message = "";


if(isset($_POST['submit']))
{

    $title = $_POST['project_title'];
    $client = $_POST['client_name'];
    $category = $_POST['category'];
    $budget = $_POST['budget'];
    $deadline = $_POST['deadline'];
    $description = $_POST['description'];
    $status = $_POST['project_status'];


    // Validation

    if(empty($title) || empty($client) || empty($category) || empty($budget) || empty($deadline) || empty($description))
    {
        $message = "All fields are required!";
    }

    elseif(!is_numeric($budget))
    {
        $message = "Budget must contain only numbers!";
    }

    else
    {

        $sql = "INSERT INTO project
        (
            project_title,
            client_name,
            category,
            budget,
            deadline,
            description,
            project_status
        )

        VALUES

        (
            '$title',
            '$client',
            '$category',
            '$budget',
            '$deadline',
            '$description',
            '$status'
        )";


        if(mysqli_query($conn,$sql))
        {
            $message = "Project Posted Successfully!";
        }

        else
        {
            $message = "Error: ".mysqli_error($conn);
        }

    }

}

?>


<!DOCTYPE html>

<html>

<head>

<title>Post Project - FreelanceHub</title>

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



<!-- Form Container -->


<div class="container">


<h1>
Post Your Project
</h1>


<p class="message">
<?php echo $message; ?>
</p>



<form method="POST">



<label>
Project Title
</label>

<input type="text" 
name="project_title"
placeholder="Enter project title">





<label>
Client Name
</label>

<input type="text"
name="client_name"
placeholder="Enter client name">





<label>
Category
</label>


<select name="category">


<option value="">
Select Category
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
Budget (₹)
</label>


<input type="text"
name="budget"
placeholder="Enter project budget">





<label>
Deadline
</label>


<input type="date"
name="deadline">





<label>
Project Description
</label>


<textarea 
name="description"
rows="5"
placeholder="Describe your project"></textarea>





<label>
Project Status
</label>


<select name="project_status">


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





<button type="submit" name="submit">

Post Project

</button>



</form>


</div>



</body>

</html>