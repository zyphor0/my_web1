
<?php
 $id=$_GET['val'];
 require_once('config.php');
session_start();
if(!isset($_SESSION["id"]) || $_SESSION["id"] == '') 
{
	header('location:.edits.php');
}

$id = $_GET['id'];
$sql = "SELECT * FROM  offer WHERE id = '$id'";
$result = mysqli_query($db,$query);
while($row = mysqli_fetch_array($result)){
	$upName_Country = $row['Name_Country']; 
	$upTicket_price = $row['Ticket_price'];
	$upDuration = $row['Duration']; 
	$upReservation_level = $row['Reservation_level']; 
	$upnotes = $row['Notes'];
}

if(empty($_POST['Name_Country']))
{
	echo "";
} else {

	$upName_Country = $_POST['Name_Country']; 
	$upTicket_price = $_POST['Ticket_price']; 
	$upDuration  = $_POST['Duration ']; 
	$upReservation_level = $_POST['Reservation_level']; 
	$upnotes = $_POST['Notes']; 
	
			$query = "UPDATE  offers SET Name_Country='$upName_Country',Ticket_price='$upTicket_price',Duration ='$upDuration ',Reservation_level='$upReservation_level',Notes='$upnotes' where id='".$id."'";
    
			if(!$result){echo"adit error".mysqli_error($db);}
            header('location:edits.php');
            mysqli_close($db);
			

		
	
}
?>