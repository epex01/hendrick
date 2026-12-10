<?php
session_start();
include('tracks/database/dbconfig.php');


if(isset($_POST['registerbtn']))
{
    $firstname = $_POST['firstname'];
	$lastname = $_POST['lastname'];
	$username = $_POST['username'];
    $email = $_POST['email'];
	$number = $_POST['number'];
	$gender = $_POST['gender'];
	$country = $_POST['country'];
    $password = $_POST['password'];
    $cpassword = $_POST['confirmpassword'];
	$date = $_POST['date'];
	$ip = $_POST['ip'];
	$usertype = $_POST['usertype'];
   
        if($password === $cpassword)
        {
            $query = "INSERT INTO register (first_name,last_name,username,email,number,gender,country,password,usertype,date,ip) VALUES ('$firstname','$lastname','$username','$email','$number','$gender','$country','$password','user','$date','$ip')";
            $query_run = mysqli_query($connection, $query);
			
			if ($connection->connect_error) {
				die("Connection failed: " . $connection->connect_error);
}
            if($query_run)
            {
                // echo "Saved";
                $_SESSION['success'] = "Profile Added";
                header('Location: manual_add_user.php');
            }
            else 
            {
                $_SESSION['status'] = "Admin Profile Not Added";
                header('Location: edit_user.php');  
            }
        }
        else 
        {
            $_SESSION['status'] = "Password and Confirm Password Does Not Match";
            header('Location: edit_user.php');  
        }
}

if(isset($_POST['editparceldetail_btn']))
{
    $id = $_POST['edit_id'];
    $arrival_location = $_POST['arrival_location'];
	$arrival_date = $_POST['arrival_date'];
	$status = $_POST['status'];
	$prices = $_POST['prices'];
	$progess_bar = $_POST['progess_bar'];

	
	$querys = "UPDATE register SET arrival_location='$arrival_location',arrival_date='$arrival_date',status='$status',
	price='$prices',progess_bar='$progess_bar' WHERE id ='$id'";
    $query_runs = mysqli_query($connection, $querys);

    if($query_runs)
    {
        $_SESSION['success'] = "Your Data is Updated";
        //$_SESSION['status_code'] = "success";
        header('Location: update_parcel.php'); 
    }
    else
    {
        $_SESSION['status'] = "Your Data Is NOT Updated";
        //$_SESSION['status_code'] = "error trying to update";
        header('Location: update_parcel.php'); 
    }	
}


 
 if(isset($_POST['save_btc']))
 {
	 $btckey = $_POST['btckey'];
	 
	 $query = "UPDATE btc SET btckey='$btckey' WHERE id=1";
	 $query_run = mysqli_query($connection, $query);
	 
	 if($query_run)
	 {
		 $_SESSION['success'] = "BTC Updated Successful";
		 header('Location: btc address.php');
	 }
	 else
	 {
		 $_SESSION['status'] = "BTC Update Not Successful";
		 header('Location: btc address.php');
	 }
 }
 

 
if(isset($_POST['editparcel_btn']))
{
    $id = $_POST['edit_id'];
    $name = $_POST['name'];
	$address = $_POST['address'];
	$contact = $_POST['contact'];
	$names = $_POST['names'];
	$addresss = $_POST['addresss'];
	$contacts = $_POST['contacts'];
	$name_item = $_POST['name_item'];
	$dec_item = $_POST['dec_item'];
	$weight = $_POST['weight'];
	$height = $_POST['height'];
	$lenght = $_POST['lenght'];
	$width = $_POST['width'];
	$price = $_POST['price'];
	$arrival_date = $_POST['arrival_date'];
	$status = $_POST['status'];
	$arrival_location = $_POST['deliver_by'];


    $query = "UPDATE register SET name='$name', address='$address', contact='$contact', names='$names', addresss='$addresss', 
	contacts='$contacts', name_item='$name_item', dec_item='$dec_item', weight='$weight', height='$height', width='$width',
	price='$price', arrival_date='$arrival_date', status='$status', deliver_by='$deliver_by' WHERE id ='$id' ";
    $query_run = mysqli_query($connection, $query);

    if($query_run)
    {
        $_SESSION['success'] = "Your Data is Updated";
        $_SESSION['status_code'] = "success";
        header('Location: admin.php'); 
    }
    else
    {
        $_SESSION['status'] = "Your Data is NOT Updated";
        $_SESSION['status_code'] = "error trying to update";
        header('Location: admin.php'); 
    }
	
}


if(isset($_POST['editparceldelete_btn']))
 {
	 $id = $_POST['delete_id'];
	 
	 $query = "DELETE FROM register WHERE id='$id' ";
	 $query_run = mysqli_query($connection, $query);
	 
	 if($query_run)
	 {
		 $_SESSION['success'] = "Your Data is Deleted";
		 header('Location: admin.php');
	 }
	 else
	 {
		 $_SESSION['status'] = "Your Data is not Deleted";
		 header('Location: admin.php');
	 }
	 
 } 



if(isset($_POST['track_btn']))
{
	$ref = $_POST['ref'];
    $amount = $_POST['amount'];
	
		$sql_u = "SELECT * FROM register WHERE ref='$ref'";
		$res_u = mysqli_query($connection, $sql_u);
	
		if (mysqli_num_rows($res_u) > 0)
			{
					// echo "Saved";
					
					$_SESSION['ref'] = $ref;
					header('Location: tracks/track_parcel.php');
			}
			else
			{	
				$_SESSION['status'] = "Invalid Tracking ID";
					header('Location: index.php'); 
			}
}


if(isset($_POST['track_btns']))
{
	$ref = $_POST['ref'];
    $amount = $_POST['amount'];
	
		$sql_u = "SELECT * FROM register WHERE ref='$ref'";
		$res_u = mysqli_query($connection, $sql_u);
	
		if (mysqli_num_rows($res_u) > 0)
			{
					// echo "Saved";
					
					$_SESSION['ref'] = $ref;
					header('Location: tracks/track_details.php');
			}
			else
			{	
				$_SESSION['status'] = "Invalid Tracking ID";
					header('Location: index.php'); 
			}
}



if(isset($_POST['add_parcel']))
{
	$name = $_POST['name'];
    $address = $_POST['address'];
	$contact = $_POST['contact'];
	$names = $_POST['names'];
	$addresss = $_POST['addresss'];
	$contacts = $_POST['contacts'];
	$branch = $_POST['branch'];
	$height = $_POST['height'];
	$weight = $_POST['weight'];
	$lenght = $_POST['lenght'];
	$width = $_POST['width'];
	$deliver_by = $_POST['deliver_by'];
	$delivery_country = $_POST['delivery_country'];
	$dispatch_from = $_POST['dispatch_from'];
	$dispatch_date = $_POST['dispatch_date'];
	$price = $_POST['price'];
	$status = $_POST['status'];
	$arrival_date = $_POST['arrival_date'];
	$arrival_location = $_POST['arrival_location'];
	$package_content = $_POST['package_content'];
	
	$ref = mt_rand(100000000000,999999999999);
	
	
	if(is_numeric($price))
	{
				$query = "INSERT INTO `register`( `name`, `address`,`contact`, `names`, `addresss`, `contacts`, `package_content`,
				 `weight`, `height`, `lenght`, `width`, `price`, `arrival_location`, `ref`, `status`, `date`, `deliver_by`,`delivery_country`,
				 `dispatch_from`,`dispatch_date`, `arrival_date`, `branch`) 
				
				VALUES ('$name','$address','$contact','$names','$addresss','$contacts','$package_content',
				'$weight','$height','$lenght','$width','$price','$arrival_location',
				'$ref','$status',now(),'$deliver_by','$delivery_country','$dispatch_from','$dispatch_date','$arrival_date','$branch')";
				
				$query_run = mysqli_query($connection, $query);
				
				if ($connection->connect_error) 
				{
					die("Connection failed: " . $connection->connect_error);
				}
				
				if($query_run)
				{
					// echo "Saved";
					$_SESSION['success'] = "Item Added Successfull";
					header('Location: add_parcel.php');
				}
				else 
				{
					 $_SESSION['status'] = "Item Added Failed";
					header('Location: add_parcel.php'); 
				}
			}
	else
	{
		$_SESSION['status'] = "Please input numeric value";
					header('Location: add_parcel.php'); 
	}			
}







if(isset($_POST['withdrawbtn']))
{
	$user_name = $_POST['user_name'];
    $amount = $_POST['amount'];
	$date = $_POST['date'];
	
	
	if(is_numeric($amount))
	{
		$sql_u = "SELECT * FROM register WHERE username='$user_name'";
		$res_u = mysqli_query($connection, $sql_u);
	
		if (mysqli_num_rows($res_u) > 0)
			{
				$query = "INSERT INTO `withdraw` (`username`, `date`, `withdraw`) VALUES ('$user_name', '$date', '$amount');";
				$query_run = mysqli_query($connection, $query);
				
				if ($connection->connect_error) 
				{
					die("Connection failed: " . $connection->connect_error);
				}
				
				if($query_run)
				{
					// echo "Saved";
					$_SESSION['success'] = "withdraw Successfull";
					header('Location: withdraw.php');
				}
				else 
				{
					 $_SESSION['status'] = "Deposit Failed";
					header('Location: withdraw.php'); 
				}
			}
		
		else{	
				$_SESSION['status'] = "Username Not Found";
					header('Location: withdraw.php'); 
			}
		
	}
	else
	{
		$_SESSION['status'] = "Please input numeric value";
					header('Location: withdraw.php'); 
	}	
}





if(isset($_POST['userwithdrawalbtn']))
{
	$user_name = $_POST['user_name'];
    $amount = $_POST['amount'];
	$status = $_POST['status'];
	$date = $_POST['date'];
	
	
	if(is_numeric($amount))
	{
		$sql_u = "SELECT * FROM register WHERE username='$user_name'";
		$res_u = mysqli_query($connection, $sql_u);
	
		if (mysqli_num_rows($res_u) > 0)
			{
				$query = "INSERT INTO `withdraw` (`username`, `date`, `withdraw`, `status`) VALUES ('$user_name', '$date', '$amount', '$status');";
				$query_run = mysqli_query($connection, $query);
				
				if ($connection->connect_error) 
				{
					die("Connection failed: " . $connection->connect_error);
				}
				
				if($query_run)
				{
					// echo "Saved";
					$_SESSION['success'] = "Suceess";
					header('Location: withdrawfund.php');
				}
				else 
				{
					 $_SESSION['status'] = "Deposit Failed";
					header('Location: withdrawfund.php'); 
				}
			}
		
		else{	
				$_SESSION['status'] = "Username Not Found";
					header('Location: withdrawfund.php'); 
			}
		
	}
	else
	{
		$_SESSION['status'] = "Please input numeric value on amount";
					header('Location: withdrawfund.php'); 
	}	
}





if(isset($_POST['annulty_btn']))
{
	$full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $plan = "Annuity Insurance";
	$date = "";
	
				$query = "INSERT INTO `insurance`(`name`, `email`, `plan`, `date`) VALUES ('$full_name','$email','$plan',now());";
				$query_run = mysqli_query($connection, $query);
				
				if($query_run)
				{
					// echo "Saved";
					$_SESSION['success'] = "Quote Added Suceessful you will receive an email shortly";
					header('Location: annuity insurance.php');
				}
				else 
				{
					 $_SESSION['status'] = "Quote Not Suceessful";
					header('Location: annuity insurance.php'); 
				}
		
}



if(isset($_POST['auto-insurance_btn']))
{
	$full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $plan = "Auto Insurance";
	$date = "";
	
				$query = "INSERT INTO `insurance`(`name`, `email`, `plan`, `date`) VALUES ('$full_name','$email','$plan',now());";
				$query_run = mysqli_query($connection, $query);
				
				if($query_run)
				{
					// echo "Saved";
					$_SESSION['success'] = "Quote Added Suceessful you will receive an email shortly";
					header('Location: annuity insurance.php');
				}
				else 
				{
					 $_SESSION['status'] = "Quote Not Suceessful";
					header('Location: annuity insurance.php'); 
				}
		
}



if(isset($_POST['covid_btn']))
{
	$full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $plan = "Covid-19 Insurance";
	$date = "";
	
				$query = "INSERT INTO `insurance`(`name`, `email`, `plan`, `date`) VALUES ('$full_name','$email','$plan',now());";
				$query_run = mysqli_query($connection, $query);
				
				if($query_run)
				{
					// echo "Saved";
					$_SESSION['success'] = "Quote Added Suceessful you will receive an email shortly";
					header('Location: annuity insurance.php');
				}
				else 
				{
					 $_SESSION['status'] = "Quote Not Suceessful";
					header('Location: annuity insurance.php'); 
				}
		
}





if(isset($_POST['updatebtn']))
{
    $id = $_POST['edit_id'];
	$firstname = $_POST['edit_firstname'];
	$lastname = $_POST['edit_lastname'];
    $username = $_POST['edit_username'];
    $email = $_POST['edit_email'];
	$balance = $_POST['edit_balance'];
	$profit = $_POST['edit_profit'];
	$pending = $_POST['edit_pending'];
	$total = $_POST['edit_total'];
    $password = $_POST['edit_password'];
	$usertypeupdate = $_POST['Update_usertype'];

    $query = "UPDATE register SET first_name= '$firstname', last_name= '$lastname', username= '$username', email='$email', password='$password', usertype='$usertypeupdate', balance='$balance', profit='$profit', pending='$pending', total='$total' WHERE id='$id' ";
    $query_run = mysqli_query($connection, $query);

    if($query_run)
    {
        $_SESSION['success'] = "Your Data is Updated";
        $_SESSION['status_code'] = "success";
        header('Location: edit_user.php'); 
    }
    else
    {
        $_SESSION['status'] = "Your Data is NOT Updated";
        $_SESSION['status_code'] = "error trying to update";
        header('Location: edit_user.php'); 
    }
}






if(isset($_POST['depositupdatebtn']))
{
    $id = $_POST['edit_id'];
    $email = $_POST['edit_email'];
	$balance = $_POST['edit_balance'];
	$profit = $_POST['edit_profit'];
	$pending = $_POST['edit_pending'];
	$total = $_POST['edit_total'];
	$st = $_POST['edit_st'];

    $query = "UPDATE register SET balance='$balance', profit='$profit', pending='$pending', total='$total' WHERE email ='$id' ";
    $query_run = mysqli_query($connection, $query);

    if($query_run)
    {
        $_SESSION['success'] = "Your Data is Updated";
        $_SESSION['status_code'] = "success";
        header('Location: fund user account.php'); 
    }
    else
    {
        $_SESSION['status'] = "Your Data is NOT Updated";
        $_SESSION['status_code'] = "error trying to update";
        header('Location: fund user account.php'); 
    }
	
}




if(isset($_POST['withdrawupdatebtn']))
{
    $id = $_POST['edit_id'];
    $email = $_POST['edit_email'];
	$balance = $_POST['edit_balance'];
	$profit = $_POST['edit_profit'];
	$pending = $_POST['edit_pending'];
	$total = $_POST['edit_total'];
	$st = $_POST['edit_st'];
	
	
    $query = "UPDATE register SET balance='$balance', profit='$profit', pending='$pending', total='$total' WHERE email ='$id' ";
    $query_run = mysqli_query($connection, $query);

    if($query_run)
    {
        $_SESSION['success'] = "Your Data is Updated";
        $_SESSION['status_code'] = "success";
        header('Location: withdraw request.php'); 
    }
    else
    {
        $_SESSION['status'] = "Your Data is NOT Updated";
        $_SESSION['status_code'] = "error trying to update";
        header('Location: withdraw request.php'); 
    }
	
}





if(isset($_POST['deposit']))
{
    $id = $_POST['id'];
    $username = $_POST['username'];
    $password = $_POST['deposit'];


    $query = "UPDATE register SET first_name= '$firstname', last_name= '$lastname', username= '$username', email='$email', password='$password', usertype='$usertypeupdate' WHERE id='$id' ";
    $query_run = mysqli_query($connection, $query);

    if($query_run)
    {
        $_SESSION['success'] = "Your Data is Updated";
        $_SESSION['status_code'] = "success";
        header('Location: edit_user.php'); 
    }
    else
    {
        $_SESSION['status'] = "Your Data is NOT Updated";
        $_SESSION['status_code'] = "error trying to update";
        header('Location: edit_user.php'); 
    }
}



 if(isset($_POST['delete_btn']))
 {
	 $id = $_POST['delete_id'];
	 
	 $query = "DELETE FROM register WHERE id='$id' ";
	 $query_run = mysqli_query($connection, $query);
	 
	 if($query_run)
	 {
		 $_SESSION['success'] = "Your Data is Deleted";
		 header('Location: edit_user.php');
	 }
	 else
	 {
		 $_SESSION['status'] = "Your Data is not Deleted";
		 header('Location: edit_user.php');
	 }
	 
 }
 
 if(isset($_POST['insurance_delete_id']))
 {
	 $id = $_POST['delete_id'];
	 
	 $query = "DELETE FROM insurance WHERE id='$id' ";
	 $query_run = mysqli_query($connection, $query);
	 
	 if($query_run)
	 {
		 $_SESSION['success'] = "Your Data is Deleted";
		 header('Location: insurance_edit.php');
	 }
	 else
	 {
		 $_SESSION['status'] = "Your Data is not Deleted";
		 header('Location: insurance_edit.php');
	 }
	 
 }
 
 

 if(isset($_POST['depositdelete_btn']))
 {
	 $id = $_POST['delete_id'];
	 
	 $query = "DELETE FROM faculty WHERE id='$id' ";
	 $query_run = mysqli_query($connection, $query);
	 
	 if($query_run)
	 {
		 $_SESSION['success'] = "Your Data is Deleted";
		 header('Location: fund%20user account.php');
	 }
	 else
	 {
		 $_SESSION['status'] = "Your Data is not Deleted";
		 header('Location: fund%20user account.php');
	 }
	 
 } 
 
 
 
  if(isset($_POST['withdrawdelete_btn']))
 {
	 $id = $_POST['delete_id'];
	 
	 $query = "DELETE FROM withdraw WHERE id='$id' ";
	 $query_run = mysqli_query($connection, $query);
	 
	 if($query_run)
	 {
		 $_SESSION['success'] = "Your Data is Deleted";
		 header('Location: withdraw request.php');
	 }
	 else
	 {
		 $_SESSION['status'] = "Your Data is not Deleted";
		 header('Location: withdraw request.php');
	 }
	 
 } 
 
 


if(isset($_POST['login_btn']))
{
    $email_login = $_POST['emaill']; 
    $password_login = $_POST['passwordd'];
	$user_name = $_POST['user'];	

    $query = "SELECT * FROM register WHERE email='$email_login' AND password='$password_login' LIMIT 1";
    $query_run = mysqli_query($connection, $query);

   if(mysqli_fetch_array($query_run))
   {
        $_SESSION['username'] = $email_login;
        header('Location: index.php');
   } 
   else
   {
        $_SESSION['status'] = "Invalid Email or Password";
        header('Location: login.php');
   }
    
}







if(isset($_POST['register_btn']))
{
    $firstname = $_POST['firstname'];
	$sur_name = $_POST['sur_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
 
 
   // $cpassword = $_POST['confirmpassword'];
	$date = $_POST['date'];
	$ip = $_POST['ip'];
	$usertype = $_POST['usertype'];
    $token = mt_rand(10000,99999);
    $password = "$token";	
	
        
		$email_query = "SELECT * FROM register WHERE email='$email'";

		$email_query_run = mysqli_query($connection, $email_query );
		
		if(mysqli_num_rows($email_query_run) > 0)
		{
			$_SESSION['status'] = "Email Already Exist";
			header('Location: signup.php');  
		}
		
		else{

			
				$query = "INSERT INTO register (first_name,last_name,email,password,number,gender,usertype,token,statusx,date,ip) 
				VALUES ('$firstname','$sur_name','$email','$token','$phone','$gender','user','$token','0',now(),'$ip')";
				$query_run = mysqli_query($connection, $query);
				
				if ($connection->connect_error) {
					die("Connection failed: " . $connection->connect_error);
				}
				if($query_run)
				{
						  
$subject = "Successful Registration";

$message = '<table style="border-spacing:0;border-collapse:collapse;vertical-align:top;height:100%;width:100%;table-layout:fixed" cellpadding="0" cellspacing="0" width="100%" border="0">
        <tbody>
            <tr style="vertical-align:top">
                <td style="word-break:break-word;border-collapse:collapse!important;vertical-align:top;text-align:center;background-color:#ffffff" align="center" valign="top">
                    <table style="border-spacing:0;border-collapse:collapse;vertical-align:top;background-color:transparent" cellpadding="0" cellspacing="0" align="center" width="100%" border="0">
                        <tbody>
                            <tr style="vertical-align:top">
                                <td style="word-break:break-word;border-collapse:collapse!important;vertical-align:top" width="100%">
                                    
                                    
                                    <table style="border-spacing:0;border-collapse:collapse;vertical-align:top;max-width:500px;margin:0 auto;text-align:inherit" cellpadding="0" cellspacing="0" align="center" width="100%" border="0">
                                        <tbody>
                                            <tr style="vertical-align:top">
                                                <td style="word-break:break-word;border-collapse:collapse!important;vertical-align:top" width="100%">
                                                    <table style="border-spacing:0;border-collapse:collapse;vertical-align:top;width:100%;max-width:500px;color:#000000;background-color:transparent" cellpadding="0" cellspacing="0" width="100%" bgcolor="transparent">
                                                        <tbody>
                                                            <tr style="vertical-align:top">
                                                                <td style="word-break:break-word;border-collapse:collapse!important;vertical-align:top;text-align:center;font-size:0">
                                                                    
                                                                    
                                                                    <div style="display:inline-block;vertical-align:top;width:500px">
                                                                        <table style="border-spacing:0;border-collapse:collapse;vertical-align:top" cellpadding="0" cellspacing="0" align="center" width="100%" border="0">
                                                                            <tbody>
                                                                                <tr style="vertical-align:top">
                                                                                    <td style="word-break:break-word;border-collapse:collapse!important;vertical-align:top;background-color:transparent;padding-top:5px;padding-right:0px;padding-bottom:5px;padding-left:0px;border-top:0px solid transparent;border-right:0px solid transparent;border-bottom:0px solid transparent;border-left:0px solid transparent">
                                                                                        <table style="border-spacing:0;border-collapse:collapse;vertical-align:top" cellpadding="0" cellspacing="0" width="100%" border="0">
                                                                                            <tbody>
                                                                                                <tr style="vertical-align:top">
                                                                                                    <td style="word-break:break-word;border-collapse:collapse!important;vertical-align:top;width:100%;padding-top:10px;padding-right:30px;padding-bottom:10px;padding-left:30px" align="center">
                                                                                                        <div align="center">
                                                                                                            <img style="outline:none;text-decoration:none;clear:both;display:block;border:0;height:auto;line-height:100%;margin:0 auto;float:none;max-height:40px" align="center" border="0" src="https://www.linkpicture.com/q/unnamed_65.png" alt="Image" title="Image" class="CToWUd">
                                                                                                        </div>
                                                                                                    </td>
                                                                                                </tr>
                                                                                            </tbody>
                                                                                        </table>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                    
                                                                    
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    
                                    
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <table style="border-spacing:0;border-collapse:collapse;vertical-align:top;background-color:transparent" cellpadding="0" cellspacing="0" align="center" width="100%" border="0">
                        <tbody>
                            <tr style="vertical-align:top">
                                <td style="word-break:break-word;border-collapse:collapse!important;vertical-align:top" width="100%">
                                    
                                    
                                    <table style="border-spacing:0;border-collapse:collapse;vertical-align:top;max-width:500px;margin:0 auto;text-align:inherit" cellpadding="0" cellspacing="0" align="center" width="100%" border="0">
                                        <tbody>
                                            <tr style="vertical-align:top">
                                                <td style="word-break:break-word;border-collapse:collapse!important;vertical-align:top" width="100%">
                                                    <table style="border-spacing:0;border-collapse:collapse;vertical-align:top;width:100%;max-width:500px;color:#000000;background-color:transparent" cellpadding="0" cellspacing="0" width="100%" bgcolor="transparent">
                                                        <tbody>
                                                            <tr style="vertical-align:top">
                                                                <td style="word-break:break-word;border-collapse:collapse!important;vertical-align:top;text-align:center;font-size:0">
                                                                    
                                                                    
                                                                    <div style="display:inline-block;vertical-align:top;width:500px">
                                                                        <table style="border-spacing:0;border-collapse:collapse;vertical-align:top" cellpadding="0" cellspacing="0" align="center" width="100%" border="0">
                                                                            <tbody>
                                                                                <tr style="vertical-align:top">
                                                                                    <td style="word-break:break-word;border-collapse:collapse!important;vertical-align:top;background-color:transparent;padding-top:0;padding-right:20px;padding-bottom:20px;padding-left:20px">
                                                                                        <div style="font-size:12px;line-height:14px;text-align:center;color:#555555;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","Roboto","Oxygen","Ubuntu","Cantarell","Fira Sans","Droid Sans","Helvetica Neue",sans-serif">
                                                                                            
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr style="vertical-align:top">
                                                                                    <td style="word-break:break-word;border-collapse:collapse!important;vertical-align:top;background-color:transparent;padding-top:0;padding-right:0;padding-bottom:30px;padding-left:0;border-top:1px solid #ededed;border-right:1px solid #ededed;border-bottom:1px solid #ededed;border-left:1px solid #ededed">
                                                                                        
                                                                                        <table style="border-spacing:0;border-collapse:collapse;vertical-align:top;background:#0d3e65" cellpadding="0" cellspacing="0" width="100%">
                                                                                            <tbody>
                                                                                                <tr style="vertical-align:top">
                                                                                                    <td style="word-break:break-word;border-collapse:collapse!important;vertical-align:top;padding-top:40px;padding-right:10px;padding-bottom:0px;padding-left:10px">
                                                                                                        <div style="color:#fdfffe;line-height:150%;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","Roboto","Oxygen","Ubuntu","Cantarell","Fira Sans","Droid Sans","Helvetica Neue",sans-serif">
                                                                                                            <div style="padding-bottom:40px">
                                                                                                                <p style="margin:0 auto;max-width:300px;color:white;font-size:12px;line-height:18px;text-align:center">
                                                                                                                    <span style="font-size:18px;line-height:20px">Thanks for your Successful Registration </span>
                                                                                                                </p>
                                                                                                                <p style="margin:0;font-size:14px;line-height:17px;text-align:center;padding-top:10px">
                                                                                                                    <span style="font-size:36px;line-height:43px">
                                                                                                                        <strong>
                                                                                                                            <span style="line-height:43px;font-size:36px; color:white;">Password: '.$password.' </span>
                                                                                                                        </strong>
                                                                                                                    </span>
                                                                                                                    <br>
                                                                                                                </p>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                </tr>
                                                                                            </tbody>
                                                                                        </table>
                                                                                        <table style="border-spacing:0;border-collapse:collapse;vertical-align:top" cellpadding="0" cellspacing="0" width="100%">
                                                                                            <tbody>
                                                                                                
                                                                                                <tr style="vertical-align:top">
                                                                                                    <td style="word-break:break-word;border-collapse:collapse!important;vertical-align:top;padding-top:10px;padding-right:10px;padding-bottom:20px;padding-left:10px">
                                                                                                        <div style="color:#555555;line-height:120%;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","Roboto","Oxygen","Ubuntu","Cantarell","Fira Sans","Droid Sans","Helvetica Neue",sans-serif">
                                                                                                            <div style="font-size:14px;line-height:17px;text-align:center;color:#555555;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","Roboto","Oxygen","Ubuntu","Cantarell","Fira Sans","Droid Sans","Helvetica Neue",sans-serif">
                                                                                                                <p style="margin:20px 0 0;font-size:14px;line-height:17px;text-align:center">
                                                                                                                    <strong>
                                                                                                                        <span style="font-size:16px;line-height:19px">Dear '.$name.' <br></span>
                                                                                                                    </strong>
                                                                                                                    <br>
                                                                                                                    <span>
                                                                                                                                From the entire futureincomemetaverse we like to thank you for your successful registration <br><br>
                                                                                                                                Your account has been setup and you can now login to your client area using your email and password.
                                                                                                                                Have a nice investment with us.
                                                                                                                                <br><br>
                                                                                                                                
                                                                                                                    </span>
                                                                                                                                <a href="https://futureincomemetaverse.com/account/login.php">LOGIN</a>
                                                                                                                </p>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                </tr>
                                                                                            </tbody>
                                                                                        </table>
                                                                                        <table style="border-spacing:0;border-collapse:collapse;vertical-align:top" cellpadding="0" cellspacing="0" width="100%">
                                                                                            <tbody>
                                                                                                
                                                                                            </tbody>
                                                                                        </table>
                                                                                        <table style="border-spacing:0;border-collapse:collapse;vertical-align:top" align="center" width="100%" border="0" cellpadding="0" cellspacing="0">
                                                                                            <tbody>
                                                                                                <tr style="vertical-align:top">
                                                                                                    <td style="word-break:break-word;border-collapse:collapse!important;vertical-align:top;padding-top:30px;padding-right:10px;padding-bottom:10px;padding-left:10px" align="center">
                                                                                                        <div style="height:1px">
                                                                                                            <table style="border-spacing:0;border-collapse:collapse;vertical-align:top;border-top:1px solid #d9d9d9;width:20px" align="center" border="0" cellspacing="0">
                                                                                                                <tbody>
                                                                                                                    <tr style="vertical-align:top">
                                                                                                                        <td style="word-break:break-word;border-collapse:collapse!important;vertical-align:top" align="center"></td>
                                                                                                                    </tr>
                                                                                                                </tbody>
                                                                                                            </table>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                </tr>
                                                                                            </tbody>
                                                                                        </table>
                                                                                        <table style="border-spacing:0;border-collapse:collapse;vertical-align:top" cellpadding="0" cellspacing="0" width="100%">
                                                                                            <tbody>
                                                                                                <tr style="vertical-align:top">
                                                                                                    <td style="word-break:break-word;border-collapse:collapse!important;vertical-align:top;padding-top:20px;padding-right:10px;padding-bottom:20px;padding-left:10px">
                                                                                                        <div style="color:#555555;line-height:150%;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","Roboto","Oxygen","Ubuntu","Cantarell","Fira Sans","Droid Sans","Helvetica Neue",sans-serif">
                                                                                                            <div style="font-size:14px;line-height:21px;text-align:center;color:#555555;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","Roboto","Oxygen","Ubuntu","Cantarell","Fira Sans","Droid Sans","Helvetica Neue",sans-serif">
                                                                                                                <p style="margin:0;font-size:14px;line-height:21px;text-align:center">
                                                                                                                    <span style="font-size:16px;line-height:24px">FUTUREINCOMEMETAVERSE </span>
                                                                                                                </p>
                                                                                                            </div>
                                                                                                            <div style="font-size:14px;line-height:21px;text-align:center;color:#555555;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","Roboto","Oxygen","Ubuntu","Cantarell","Fira Sans","Droid Sans","Helvetica Neue",sans-serif">
                                                                                                                <p style="margin:0;font-size:14px;line-height:21px;text-align:center">
                                                                                                                    <a style="font-size:14px;line-height:21px;text-align:center;color:#50a1f7" href="mailto:support@futureincomemetaverse.com" rel="noreferrer" target="_blank">support@futureincomemetaverse.com</a>
                                                                                                                    <a style="font-size:14px;line-height:21px;text-align:center;color:#50a1f7" title="email" href="mailto:support@futureincomemetaverse.com" rel="noreferrer" target="_blank"></a>
                                                                                                                </p>
                                                                                                            </div>
                                                                                                            
                                                                                                        </div>
                                                                                                    </td>
                                                                                                </tr>
                                                                                            </tbody>
                                                                                        </table>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                    
                                                                    
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    
                                    
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <table style="border-spacing:0;border-collapse:collapse;vertical-align:top;background-color:transparent" cellpadding="0" cellspacing="0" align="center" width="100%" border="0">
                        <tbody>
                            <tr style="vertical-align:top">
                                <td style="word-break:break-word;border-collapse:collapse!important;vertical-align:top" width="100%">
                                    
                                    
                                    <table style="border-spacing:0;border-collapse:collapse;vertical-align:top;max-width:500px;margin:0 auto;text-align:inherit" cellpadding="0" cellspacing="0" align="center" width="100%" border="0">
                                        <tbody>
                                            <tr style="vertical-align:top">
                                                <td style="word-break:break-word;border-collapse:collapse!important;vertical-align:top" width="100%">
                                                    <table style="border-spacing:0;border-collapse:collapse;vertical-align:top;width:100%;max-width:500px;color:#000000;background-color:transparent" cellpadding="0" cellspacing="0" width="100%" bgcolor="transparent">
                                                        <tbody>
                                                            <tr style="vertical-align:top">
                                                                <td style="word-break:break-word;border-collapse:collapse!important;vertical-align:top;text-align:center;font-size:0">
                                                                    
                                                                    
                                                                    <div style="display:inline-block;vertical-align:top;width:500px">
                                                                        <table style="border-spacing:0;border-collapse:collapse;vertical-align:top" cellpadding="0" cellspacing="0" align="center" width="100%" border="0">
                                                                            <tbody>
                                                                                <tr style="vertical-align:top">
                                                                                    <td style="word-break:break-word;border-collapse:collapse!important;vertical-align:top;background-color:transparent;padding-top:30px;padding-right:0px;padding-bottom:30px;padding-left:0px;border-top:0px solid transparent;border-right:0px solid transparent;border-bottom:0px solid transparent;border-left:0px solid transparent">
                                                                                        <table style="border-spacing:0;border-collapse:collapse;vertical-align:top" cellpadding="0" cellspacing="0" width="100%">
                                                                                            <tbody>
                                                                                                <tr style="vertical-align:top">
                                                                                                    <td style="word-break:break-word;border-collapse:collapse!important;vertical-align:top;padding-top:10px;padding-right:10px;padding-bottom:10px;padding-left:10px">
                                                                                                        <div style="color:#555555;line-height:120%;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","Roboto","Oxygen","Ubuntu","Cantarell","Fira Sans","Droid Sans","Helvetica Neue",sans-serif">
                                                                                                            <div style="font-size:12px;line-height:14px;text-align:center;color:#555555;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","Roboto","Oxygen","Ubuntu","Cantarell","Fira Sans","Droid Sans","Helvetica Neue",sans-serif">
                                                                                                                <p style="margin:0;font-size:12px;line-height:14px;text-align:center">+1 (301) 245-1668
                                                                                                                    <br>Copyright © 2018 All Rights reserved
                                                                                                                    <br>
                                                                                                                      <a href="https://futureincomemetaverse.com/">Home</a>
                                                                                                                    <br>
                                                                                                                </p>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                </tr>
                                                                                            </tbody>
                                                                                        </table>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                    
                                                                    
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    
                                    
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>';


// Always set content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

// More headers
$headers .= 'From: <support@futureincomemetaverse.com>' . "\r\n";

mail($email,$subject,$message,$headers);

				   
					$_SESSION['status'] = "Login password has been Sent to $email";
					header('Location: signup.php');
					
				}
				else 
				{
					$_SESSION['status'] = "Registration Not Successful";
					header('Location: signup.php');  
				}
			}
			
			
		}



?>















