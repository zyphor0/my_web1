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
    <title> admin_Booking</title>
    <link rel="stylesheet" type="text/css" href="style1.css">
</head>

<body>
    <div class="headerhome">
        <h2>admin_Booking</h2>
    </div>


    <form method="post" class="stylehome" action="admin_Booking.php">
         

    

            <form method="post" action="">


                <table style="font-size: 16px">
                    <tr>
                        <th> No.</th>
                        <th>Name</th>
                        <th>username</th>
                        <th>email1</th>
                        <th>password</th>
                       
                        <th>delet</th>
                       

                    </tr>
                    <tr>
                   <td><?php
      require_once('config.php');
      
      $query= "select * from booking ";
       $result=mysqli_query($db,$query);
       
       if(! $result){
           die("Error in query");
          
       }
   ?>
       <?php
          
           while($row=mysqli_fetch_assoc($result)){
               echo '<li>'.$row['id'].'</li>';
           }?></td> 


<td> <?php  

      $query= "select * from user ";
       $result=mysqli_query($db,$query);
       
       if(! $result){
           die("Error in query");
          
       }
   ?>
       <?php
          
           while($row=mysqli_fetch_assoc($result)){
               echo '<li>'.$row['name'].'</li>';
           }?></td>
<td> <?php  

      $query= "select * from user ";
       $result=mysqli_query($db,$query);
       
       if(! $result){
           die("Error in query");
          
       }
   ?>
       <?php
          
           while($row=mysqli_fetch_assoc($result)){
               echo '<li>'.$row['username'].'</li>';
           }?></td>

<td> <?php

      $query= "select * from user ";
       $result=mysqli_query($db,$query);
       
       if(! $result){
           die("Error in query");
          
       }
   ?>
       <?php
          
           while($row=mysqli_fetch_assoc($result)){
               echo '<li>'.$row['email'].'</li>';
           }?></td>

<td> <?php

$query= "select * from user ";
 $result=mysqli_query($db,$query);
 
 if(! $result){
     die("Error in query");
    
 }
?>
 <?php
    
     while($row=mysqli_fetch_assoc($result)){
         echo '<li>'.$row['password'].'</li>';
     }?></td>



<td> <?php

      $query= "select * from user ";
       $result=mysqli_query($db,$query);
       
       if(! $result){
           die("Error in query");
          
       }
   ?>
       <?php
          
           while($row=mysqli_fetch_assoc($result)){
            $id=$row['id'];
               echo '<li>'."<a href='./i3.php?val=$id'>del</a>".'</li>';
           }?></td>




                    </tr>

            </form>
            
            <?php mysqli_close($db); ?>
        </body>

</html>