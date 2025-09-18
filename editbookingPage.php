<?php include('val.php');?>
<!DOCTYPE html>
<html>

<head>
        <style>
            table,
            td,
            th {
                border: 1px solid black;
            }

            table {
                border-collapse: collapse;
                width: 100%;
            }

            th {
                height: 50px;
            }
        </style>
    <title> admin_Booking edit</title>
    <link rel="stylesheet" type="text/css" href="style1.css">
</head>

<body>
<?php
 $id=$_GET['val'];
 require_once('config.php');
session_start();
if(!isset($_SESSION["id"]) || $_SESSION["id"] == '') 
{
	header('location:admin_Booking.php');
}

$id = $_GET['id'];
$query = "SELECT * FROM  booking WHERE id = '$id'";
$result = mysqli_query($db,$query);
while($row = mysqli_fetch_array($result)){
	$upFullname = $row['Full_Name']; 
	$upPhone_number = $row['Phone_number '];
	$upemail1 = $row['email1']; 
	$upPassport_number = $row['Passport_number ']; 
	$upReservation_level1 = $row['Reservation_level1'];
}

if(empty($_POST['Full_Name']))
{
	echo "";
} else {

	$upFullname = $_POST['Full_Name']; 
	$upPhone_number = $_POST['Phone_numbe']; 
	$upemail1 = $_POST['email1 ']; 
	$upPassport_number = $_POST['Passport_number']; 
	$upReservation_level1 = $_POST['Reservation_level1']; 
	
			$query = "UPDATE  booking SET Full_Name='$upFullname',Phone_numbe='$upPhone_number',email1 ='$upemail1',Passport_number='$upPassport_number',Reservation_level1='$upReservation_level1' where id='".$id."'";
    
			if(!$result){echo"adit error".mysqli_error($db);}
            else{
                header('location:admin_Booking.php'); 
            }
          
           
			

		
	
}
mysqli_close($db);
?>
``````````````````````````````````````````````````````
        </body>

</html>