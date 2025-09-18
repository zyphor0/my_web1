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
    <title> admin_offers</title>
    <link rel="stylesheet" type="text/css" href="style1.css">
</head>

<body>
    <div class="headerhome">
        <h2>offers</h2>
    </div>


    <form method="post" class="stylehome" action="admin_offers.php">




            <form method="post" action="">


                <table style="font-size: 16px">
                    <tr>
                        <th> No.</th>
                        <th>Name_Country</th>
                        <th>Ticket_price</th>
                        <th>Duration</th>
                        <th>Reservation_level</th>
                        <th>Notes</th>
                        <th>del</th>
                        <th>edit</th>

                    </tr>
                    <tr>
                   <td><?php
      require_once('config.php');
      
      $query= "select * from offers ";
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

      $query= "select * from offers ";
       $result=mysqli_query($db,$query);
       
       if(! $result){
           die("Error in query");
          
       }
   ?>
       <?php
          
           while($row=mysqli_fetch_assoc($result)){
               echo '<li>'.$row['Name_Country'].'</li>';
           }?></td>
<td> <?php  

      $query= "select * from offers ";
       $result=mysqli_query($db,$query);
       
       if(! $result){
           die("Error in query");
          
       }
   ?>
       <?php
          
           while($row=mysqli_fetch_assoc($result)){
               echo '<li>'.$row['Duration'].'</li>';
           }?></td>

<td> <?php

      $query= "select * from offers ";
       $result=mysqli_query($db,$query);
       
       if(! $result){
           die("Error in query");
          
       }
   ?>
       <?php
          
           while($row=mysqli_fetch_assoc($result)){
               echo '<li>'.$row['Ticket_price'].'</li>';
           }?></td>

<td> <?php

      $query= "select * from offers ";
       $result=mysqli_query($db,$query);
       
       if(! $result){
           die("Error in query");
          
       }
   ?>
       <?php
          
           while($row=mysqli_fetch_assoc($result)){
               echo '<li>'.$row['Reservation_level'].'</li>';
           }?></td>
<td> <?php

      $query= "select * from offers ";
       $result=mysqli_query($db,$query);
       
       if(! $result){
           die("Error in query");
          
       }
   ?>
       <?php
          
           while($row=mysqli_fetch_assoc($result)){
               echo '<li>'.$row['Notes'].'</li>';
           }?></td>




<td> <?php

$query= "select * from offers ";
 $result=mysqli_query($db,$query);
 
 if(! $result){
     die("Error in query");
    
 }
?>
 <?php
    
     while($row=mysqli_fetch_assoc($result)){
      $id=$row['id'];
         echo '<li>'."<a href='./i2.php?val=$id'>del</a>".'</li>';
     }?></td>

<td><?php
                        $query = "select * from offers ";
                        $result = mysqli_query($db, $query);
                        if (!$result) {
                            die("Error in query");
                        }
                        while ($row = mysqli_fetch_assoc($result)) {
                            $id = $row['id'];
                            echo '<li>' . "<a href='edits.php?id=$id'>Edit</a>" . '</li>';
                        }
                        ?></td>
                    




                    </tr>

            </form>
            <?php mysqli_close($db); ?>
        </body>

</html>