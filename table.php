<?php
$conn = mysqli_connect("localhost", "root", "", "feedback");

$sql = "CREATE TABLE feedback (
       name VARCHAR(50),
    age INT,
gender VARCHAR(30),
blood_grp VARCHAR(20),
mobile_num VARCHAR(10),
email VARCHAR(80),
address VARCHAR(80),
health VARCHAR(80)
)";

if (mysqli_query($conn, $sql)) {
    echo "Table created successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}
mysqli_close($conn);



?>