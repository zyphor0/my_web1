
<?php
$id = $_GET['val'];
include('config.php');

// مثال: لازم تكون معرف هذي المتغيرات قبل (من POST مثلاً)
// $upFullname = $_POST['Full_Name'];
// $upPhone_number = $_POST['Phone_number'];
// $upemail1 = $_POST['email1'];
// $upPassport_number = $_POST['Passport_number'];
// $upReservation_level1 = $_POST['Reservation_level1'];

$query = "UPDATE booking 
          SET Full_Name='$upFullname',
              Phone_numbe='$upPhone_number',
              email1='$upemail1',
              Passport_number='$upPassport_number',
              Reservation_level1='$upReservation_level1' 
          WHERE id='".$id."'";  // ← هنا كان ناقص ; قبل

$result = mysqli_query($db, $query);

if(!$result){
    echo "edits error: " . mysqli_error($db);
} else {
    header('Location: admin_Booking.php');
    exit;
}

mysqli_close($db); // ← هنا كان ناقص ;
?>
