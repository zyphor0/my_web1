<?php
$server = 'localhost';//127.0.0.1 or ip for hosting
$username = 'root';
$password = '';
$db_name = 'mywebsite';
$errors = array();
            
$db = @mysqli_connect($server,$username,$password,$db_name) or die ("Connect Error");
// لدعم اللغة العربية
$db->query("SET NAMES utf8");
$db->query("SET CHARACTER SET utf8");
$db->set_charset("utf8");


//'Booking
        if(isset($_POST['Booking'])){
           
           
            
            $Full_Name1 = mysqli_real_escape_string($db, $_POST['Full_Name1']);
					$Phone_number = mysqli_real_escape_string($db, $_POST['Phone_number']);
					$email1 = mysqli_real_escape_string($db, $_POST['email1']);
					$Passport_number = mysqli_real_escape_string($db, $_POST['Passport_number']);
					$Reservation_level2 = mysqli_real_escape_string($db, $_POST['Reservation_level1']); 

                    if(empty($Full_Name1)){ array_push($errors, "Full name is requiered");}
                    if(empty($Passport_number)){ array_push($errors, "Passport_number is requiered");}
                    if(empty($Phone_number)){ array_push($errors, "Phone_number is required");}
                     if(empty($email1)){ array_push($errors, "Email is required");}
                     if ($Reservation_level2 =='Select_Item') {array_push($errors, " Reservation_level  is required");}

                      if (count($errors) == 0){
            $query = "insert into booking(Full_Name,Phone_number,email1,Passport_number,Reservation_level1)values
            ('$Full_Name1','$Phone_number','$email1','$Passport_number','$Reservation_level2')";
            $result = mysqli_query($db,$query);
            if(!$result){
                echo "Erorr" . mysqli_error($db);
                
            }
            mysqli_close($db);
            
        }
        }
        




        //'
        if(isset($_POST['send'])){
            require_once('config.php');
            include "errors.php";
            $Name_Country = mysqli_real_escape_string($db, $_POST['Name_Country']);
					$Ticket_price = mysqli_real_escape_string($db, $_POST['Ticket_price']);
					$Duration = mysqli_real_escape_string($db, $_POST['Duration']);
					$Reservation_level = mysqli_real_escape_string($db, $_POST['Reservation_level']);
					$Notes = mysqli_real_escape_string($db, $_POST['Notes']); 

                    
                    if(empty($Name_Country)){ array_push($errors, "Name_Country is requiered");}
                    if(empty($Ticket_price)){ array_push($errors, "Ticket_price is requiered");}
                    if(empty($Duration)){ array_push($errors, "Duration is required");}
                     if ($Reservation_level =='Select_Item') {array_push($errors, " Reservation_level  is required");}

                    if (count($errors) == 0){
            $query = "insert into offers(Name_Country,Ticket_price,Duration,Reservation_level,Notes)values
            ('$Name_Country','$Ticket_price','$Duration','$Reservation_level','$Notes')";
            $result = mysqli_query($db,$query);
            if(!$result){
                echo "Erorr" . mysqli_error($db);
            }
            mysqli_close($db);}
        }
    
       
?>