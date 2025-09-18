<?php 
session_start();
	// variable declaration
    $name="";
	$username = "";
    $password="";
	$email    = "";
    $errors = array(); 
	$_SESSION['success'] = "";
	
	$Full_Name1="";
	$Phone_number="";
	$email1="";
	$Passport_number="";
	$Reservation_level1="";

	$db=mysqli_connect('localhost','root','','mywebsite');
    

    if (isset($_POST['reg_user'])) {
    
// receive all input values from the form
        $name = mysqli_real_escape_string($db, $_POST['name']);
		$username = mysqli_real_escape_string($db, $_POST['username']);
		$email = mysqli_real_escape_string($db, $_POST['email']);
		$password_1 = mysqli_real_escape_string($db, $_POST['password_1']);
		$password_2 = mysqli_real_escape_string($db, $_POST['password_2']);
        
      
        //check empty stack
        if(empty($name)){ array_push($errors, "Fullname is requiered");}
         if(empty($username)){ array_push($errors, "Username is required");}
          if(empty($email)){ array_push($errors, "Email is required");}
           if(empty($password_1)){ array_push($errors, "Passwoed is required");}

           
		if ($password_1 != $password_2) {
			 array_push($errors, "Password not match");
		}

         if (count($errors) == 0){
        

        $password=md5($password_1);
        $query="insert into user(name,username,email,password)Values('$name','$username','$email','$password')";
        mysqli_query($db,$query);
        
        $_SESSION['username'] = $username;
			$_SESSION['success'] = "Register Successfull";
			header('location: index.php');
}
}



// LOGIN USER

	if (isset($_POST['login'])) {
		$username = mysqli_real_escape_string($db, $_POST['username']);
		$password = mysqli_real_escape_string($db, $_POST['password']);

		if (empty($username)) {
			array_push($errors, "Username is required");
		}
		if (empty($password)) {
			array_push($errors, "Password is required");
		}

		if (count($errors) == 0) {
			$password = md5($password);
			$query = "SELECT * FROM user WHERE username='$username' AND password='$password'";
			$results = mysqli_query($db, $query);
			/*while($row=mysqli_fetch_assoc($results)){
				if($username==$row['username']&&$password==$row['password'])
				{
					$_SESSION['username'] = $row['username'];
				$_SESSION['password'] = $row['password'];
				header('location: index.php');
				}
			}*/
			
			if (mysqli_num_rows($results) == 1) {
				include_once('val.php');
				$_SESSION['username'] = $username;
				$_SESSION['success'] = "Login is succesed  ";
				header('location: index.php');
			}else {
				array_push($errors, " Error in username or password");
			}
		}
	}
    

// Add 
    


		   //Booking
		   if (isset($_POST['Booking'])) {
    
			// receive all input values from the form
					$Full_Name1 = mysqli_real_escape_string($db, $_POST['Full_Name1']);
					$Phone_number = mysqli_real_escape_string($db, $_POST['Phone_number']);
					$email1 = mysqli_real_escape_string($db, $_POST['email1']);
					$Passport_number = mysqli_real_escape_string($db, $_POST['Passport_number']);
					$Reservation_level1 = mysqli_real_escape_string($db, $_POST['Reservation_level1']);
					
				  
					//check empty stack
					if(empty($Full_Name1)){ array_push($errors, "Full_Name1 is requiered");}
					 if(empty($Phone_number)){ array_push($errors, "Phone_number is required");}
					  if(empty($email1)){ array_push($errors, "Email is required");}
					   if(empty($Passport_number)){ array_push($errors, "Passport_number is required");}
					   if ($Reservation_level1 =='Select_Item') {array_push($errors, " Reservation_level  is required");}
					   
					   
					
			
					 if (count($errors) == 0){
					
					$query="insert into booking(Full_Name1,Phone_number,email1,Passport_number,Reservation_level1)Values('$Full_Name1','$Phone_number','$email1','$Passport_number','$Reservation_level1')";
					mysqli_query($db,$query);
					
					
						header('location: home.html');
			}
			else{
			echo"<h1>Error</h1>";
			}
			}

		
	   ?>


    