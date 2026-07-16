<?php
include "db.php";

// Fetch latest projects
$sql = "SELECT * FROM project ORDER BY posted_date DESC LIMIT 3";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>
<head>

<title>Freelance Marketplace</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<!-- Navigation Bar -->

<nav>

<div class="logo">
FreelanceHub
</div>

<ul>

<li><a href="index.php">Home</a></li>
<li><a href="view.php">Browse Jobs</a></li>
<li><a href="add.php">Post Project</a></li>
<li><a href="#">Categories</a></li>
<li><a href="#">About</a></li>
<li><a href="#">Contact</a></li>

</ul>

</nav>


<!-- Hero Section -->

<section class="hero">

<h1>
Find The Perfect Freelancer For Your Project
</h1>

<p>
Connect with skilled professionals for technology,
design, writing and marketing services.
</p>


<a href="view.php">
<button>Browse Projects</button>
</a>


<a href="add.php">
<button>Post a Project</button>
</a>

</section>



<!-- Categories -->

<section class="categories">

<h2>Popular Categories</h2>


<div class="cards">


<div class="card">
<h3>Technology</h3>
<p>
Web Development<br>
Software Engineering<br>
App Creation
</p>
</div>


<div class="card">
<h3>Design & Media</h3>
<p>
Graphic Design<br>
Video Editing<br>
Photography
</p>
</div>


<div class="card">
<h3>Writing</h3>
<p>
Copywriting<br>
Blogging<br>
Translation
</p>
</div>


<div class="card">
<h3>Business</h3>
<p>
SEO<br>
Marketing<br>
Bookkeeping
</p>
</div>


</div>

</section>




<!-- Featured Projects -->


<section class="projects">

<h2>Featured Projects</h2>


<div class="cards">


<?php

while($row = mysqli_fetch_assoc($result))
{

?>


<div class="card">


<h3>
<?php echo $row['project_title']; ?>
</h3>


<p>
Category:
<?php echo $row['category']; ?>
</p>


<p>
Budget:
₹<?php echo $row['budget']; ?>
</p>


<p>
Status:
<?php echo $row['project_status']; ?>
</p>


</div>


<?php

}

?>

</div>


</section>



<!-- Why Choose Us -->

<section class="why">


<h2>Why Choose FreelanceHub?</h2>


<div class="cards">


<div class="card">
<h3>✔ Verified Freelancers</h3>
<p>Work with skilled professionals.</p>
</div>


<div class="card">
<h3>✔ Secure Projects</h3>
<p>Your project details are protected.</p>
</div>


<div class="card">
<h3>✔ Easy Hiring</h3>
<p>Find experts quickly.</p>
</div>


</div>


</section>



<!-- Footer -->


<footer>

<h3>FreelanceHub</h3>

<p>
Connect | Create | Grow
</p>

<p>
© 2026 Freelance Marketplace
</p>


</footer>



</body>
</html>