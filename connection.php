<?php
$conn = new mysqli("127.0.0.1","root","sincerity##12","student_db",3307);

if ($conn->connect_error){
    die("Connection failed: ".$conn->connect_error);
}

/*$statement = $conn->prepare("INSERT INTO users(FirstName,LastName,Email,Password,Gender) VALUES(?,?,?,?,?)");
$statement->bind_param("sssis",$firstname,$lastname,$email,$password,$gender);

$firstname= "HIRWA";
$lastname="Angella";
$email= "angella2@gmail.com";
$password="123";
$gender="F";
$statement->execute();
echo "New record created successfully";

$statement-> close();*/
//$conn -> close();



?>