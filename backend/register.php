<?php
// database connection//
$db = mysqli_connect("localhost","root","","myblogs_2025");

if($_SERVER["REQUEST_METHOD"] == "POST") {
   $name = $_POST["username"];
   $email = $_POST["email"];
   $phone = $_POST["phone"];
   $gender = $_POST["gender"];
   $password = $_POST["password"];
   $cpassword = $_POST["cpassword"];

   $userid = md5(substr($name, 0, 3).substr($phone, 0, 3).random_int(10000, 99999));

   $filename = $_FILES["image"]["name"];
   $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
   $file = md5("image".$filename).".".$filetype;
   $target = '../db-images/images/';
   $target_file = $target.$file;   

   do {
       if(empty($name) || empty($email) || empty($phone) || empty($gender) || empty($file) || empty($password) || empty($cpassword)){
           header("Location: ../register.php?msg=" . urlencode("All fields are required"));
           exit;
       }
       elseif ($password != $cpassword) {
           header("Location: ../register.php?msg=" . urlencode("Password should match"));
           exit;
       }
       else {
           if($filetype != "jpg" && $filetype != "jpeg" && $filetype != "png"){
               header("Location: ../register.php?msg=" . urlencode("Image Not Accepted"));
               exit;
           }
           if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)){
               $sql = mysqli_query($db,"INSERT INTO users(name, phone, email, gender, image, password, userid) VALUES ('$name','$phone','$email','$gender','$file','$password','$userid')");
               if($sql){
                   header("Location: ../login.php?");  
                   exit;
               }   
               else {
                   header("Location: ../register.php?msg=" . urlencode("Something went wrong!!!".mysqli_error($db)));
                   exit;
               }                              
           }
           else {
               header("Location: ../register.php?msg=" . urlencode("Image Not moved"));
               exit;
           }
       }
   } while(false);
}
?>