<?php
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $id = $_POST['id'];
    $email = $_POST['email'];
    
    // Create the data string
    $student_data = "Name: $name, ID: $id, Email: $email\n";
    
    // Save the data to the file
    $file = 'students.txt';
    file_put_contents($file, $student_data, FILE_APPEND);
    
    echo "Student registered successfully! <a href='index.html'>Go Back</a>";
}
?>