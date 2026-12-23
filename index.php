<?php 
	require 'connect.php';

	// Create connection
	$conn = new mysqli($servername, $username, $password, $dbname);
	// Check connection
	if ($conn->connect_error) {
	  die("Connection failed: " . $conn->connect_error);
	}

	$sql = "INSERT INTO exam_pets (petID, petName, species)
	VALUES ('John', 'Doe', 'john@example.com')";

	if ($conn->query($sql) === TRUE) {
	  echo "New record created successfully";
	} else {
	  echo "Error: " . $sql . "<br>" . $conn->error;
	}

	$conn->close();
 ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Mock exam pet shop</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<h1 id="heading">
		Pet shop for mock exam
	</h1>
	<br>
	<form>
		<input type="text" placeholder="Petname">
		<br>
		<select>
			<option value="Dog">Dog</option>
			<option value="Cat">Cat</option>
			<option value="Others">Others</option>
		</select>
		<br>
		<button> <a href="add.php">submit</a></button>
	</form>
	<div id="card-gallary">
		<div class="card">
			<div class="card-image">
				<img src="" alt="image">
				
			</div>
			<div id="card-text">
				desciption
			</div>
			<div class="card-button">
				<button>
					<a href="edit.php">Edit</a>
				</button>
				<br>
				<button>
					<a href="edit.php">Delete</a>
				</button>
			</div>
		</div>
	</div>
</body>
</html>