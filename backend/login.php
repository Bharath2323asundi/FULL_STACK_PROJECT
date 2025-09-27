<?php
// database connection//
$db = mysqli_connect("localhost","root","","myblogs_2025");


if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = $_POST["email"];
    $password = $_POST["password"];
    //echo $email."<br>";
    //echo $password."<br>";
    
    do{

        if(empty($email) || empty($password)){
            header("Location: ../login.php?msg=" . urlencode("All fields are required"));
           exit;

        }

        else{
            $sql = mysqli_query($db, "SELECT * FROM `users` WHERE email='$email'");
           // print_r($sql);


            echo "<br>";

            $row = mysqli_fetch_assoc($sql);
           // print_r($row);

            echo "<br>";


            if(mysqli_num_rows($sql) > 0){
                if($password != $row['password']){
                   // echo "wrong password";
                   header("Location: ../login.php?msg=" . urlencode("WRONG PASSWORD"));
                  exit;
                }
                else{
                    //echo "SUCCESS";
                    session_start();
                    $_SESSION["id"] = $row["id"];



                    header("Location: ../index.php");
                     exit;
                }


            }
            else{
                //echo "User Not Registered";
                 header("Location: ../login.php?msg=" . urlencode("USER NOT REGISTERED"));
                  exit;
            }


        }







    }while(false);




}














?>