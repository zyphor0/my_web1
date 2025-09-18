<?php
         $id=$_GET['val'];
 include('config.php');
         $query="delete from booking where id='$id' ";
         $result=mysqli_query($db,$query);
         if(!$result){echo"delte error".mysqli_error($db);}
            header('location:admin_Booking.php');
            mysqli_close($db)
            
            
            ?>




