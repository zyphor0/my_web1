<?php  include('config.php');include('val.php');?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Booking</title>
    <link rel="stylesheet" type="text/css" href="style1.css">
</head>

<body>

    <div class="header">
        <h2> Booking</h2>
    </div>
    <?php include('errors.php');?>
    <form method="post" action="Booking.php">
        <div class="input">
            <label>Full_Name</label>
            <input type="text" name="Full_Name1">
        </div>
        <div class="input">
            <label>Phone_number</label>
            <input type="tel" name="Phone_number">
        </div>
        <div class="input">
            <label>E_Mail</label>
            <input type="email" name="email1">
        </div>
        <div class="input">
            <label>Passport_number</label>
            <input type="text" name="Passport_number">
        </div>
        </div>

        <div>

            <p>

                <label>Reservation_level</label>

                <select id="myList" name="Reservation_level1" style="font-size:18px;">
                    <option value="--">Select_Item</option>
                    <option value="high">high </option>
                    <option value="middle">middle</option>
                    <option value="low">low</option>

                </select>
            </p>

        </div>
        <div>
        <button type="submit"class="btn" name="Booking">Booking</button>
        </div>
        <p>
            Have Acount?<a href="index.php">HOME</a>
        </p>
    </form>
    
</body>

</html>