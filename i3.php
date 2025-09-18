<?php
         $id=$_GET['val'];
         require_once('config.php');
         $query="delete from user where id='$id' ";
         $result=mysqli_query($db,$query);
         if(!$result){echo"delte error".mysqli_error($db);}
            header('location:acaunt.php');
            mysqli_close($db)
            
            
            ?>