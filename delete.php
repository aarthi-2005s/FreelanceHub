<?php

include "db.php";


// Get project ID

if(isset($_GET['id']))
{

    $id = $_GET['id'];


    // Delete Query

    $sql = "DELETE FROM project WHERE project_id=$id";


    if(mysqli_query($conn,$sql))
    {

        echo "<script>
        alert('Project Deleted Successfully');
        window.location='view.php';
        </script>";

    }

    else
    {

        echo "Error deleting project: ".mysqli_error($conn);

    }

}

else
{

    header("location:view.php");

}


?>