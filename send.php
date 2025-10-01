<?php

   $name=$_POST['name'];
   $email=$_POST['email'];
   $mobile=$_POST['phone'];
   $message=$_POST['message'];
   $project=$_POST['project'];
   $source=$_POST['source'];
   $ip = $_SERVER['REMOTE_ADDR'];
  
    
   
   /*Message For Mail */
   if ($_POST)
    {
      $semail = "permanand.yadav@gmail.com,nitinchavhanps2@gmail.com";
      $message="<table><tr><td colspan=3><b>You have got an Enquiry For  </b></td></tr>";
      $message=$message."<tr><td>Name </td><td>:</td><td>".$name."</td></tr>";
      $message=$message."<tr><td>Email </td><td>:</td><td>".$email."</td></tr>";
      $message=$message."<tr><td>Mobile </td><td>:</td><td>".$mobile."</td></tr>";
      $message=$message."<tr><td>Message </td><td>:</td><td>".$message."</td></tr>";
      $message=$message."<tr><td>Project </td><td>:</td><td>".$project."</td></tr>";
      $message=$message."<tr><td>Source </td><td>:</td><td>".$source."</td></tr>";
      $message=$message."<tr><td>My Ip Address </td><td>:</td><td>".$ip."</td></tr>";
      $strFrom= "info@arihantavanti.com";
      $headers  = "From: $strFrom\r\n";
      $headers .= "Content-type: text/html\r\n";  

      $m = mail($semail, 'Quick Enquiry For ', $message, "Content-type: text/html; charset=us-ascii");
  
    if($m)
    {
    header("Location:./thank-you.html");
    }
    else{
        echo "error";
    }
   
  }

?>