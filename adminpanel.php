<?php  include('config.php');
include('val.php');?>
<!DOCTYPE html>
<html>

<head>
   <title> Admin_Panel</title>
   <link rel="stylesheet" type="text/css" href="stylehome.css">
</head>

<body>

   <div class="header">
      <h2>Admin_Panel</h2>
   </div>
   <?php include('errors.php');?>
   <form method="post" action="adminpanel.php">



      <div class="input">
         <label>Name_Countryame</label>
         <input type="text" name="Name_Country">
      </div>
      <div class="input">
         <label>Ticket_price</label>
         <input type="text" name="Ticket_price">
      </div>
      <div class="input">
         <label> Duration</label>
         <input type="text" name="Duration">
      </div>
      <div>

         <p>

            <label>Reservation_level</label>

            <select id="myList" name="Reservation_level" style="font-size:18px;" dir="rtl">
               <option value="--">Select_Item</option>
               <option value="high">high </option>
               <option value="middle">middle</option>
               <option value="low">low</option>

            </select>
         </p>

      </div>


      <div class="inputs">
         <label>Notes</label>
         <input type="text" name="Notes" style="margin-bottom: 20px">
      </div>

      <input type="submit" class="btn" value="Send" name="send">
      <br>
      Have Acount?<a href="admin_Booking.php">admin_Booking</a>
      <br>
      Have Acount?<a href="admin_offers.php">admin_offers</a>
   <br>
   Have Acount?<a href="acaunt.php">acaunts</a>
   </form>
   <?php
        
        ?>

</body>

</html>