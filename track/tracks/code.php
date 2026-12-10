<?php


include('security.php');
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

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
					header('Location: track_parcel.php');
			}
			else
			{	
				$_SESSION['status'] = "Invalid Tracking ID";
					header('Location: track.php'); 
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
					header('Location: track_details.php');
			}
			else
			{	
				$_SESSION['status'] = "Invalid Tracking ID";
					header('Location: tracking.php'); 
			}
}



if(isset($_POST['add_parcel']))
{
	$name = $_POST['name'];
    $address = $_POST['address'];
	$contact = $_POST['contact'];
	$email = $_POST['email'];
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
	
	
	$file = $_FILES["faculty_image"]['name'];
	//$edit_id = $_POST['edit_id'];
	
	$fileName = $_FILES['faculty_image']['name'];
	$fileTepName = $_FILES['faculty_image']['tmp_name'];
	$fileSize = $_FILES['faculty_image']['size'];
	$fileError = $_FILES['faculty_image']['error'];
	$fileType = $_FILES['faculty_image']['type'];
	
	$fileExt = explode('.', $fileName);
	$fileActualExt = strtolower(end($fileExt));
	
	$allowed = array('gif', 'png', 'jpg', 'jpeg');
	$ext = pathinfo($fileName, PATHINFO_EXTENSION);
	
	
	
	
	$ref = mt_rand(100000000000,999999999999);
	
	
				$query = "INSERT INTO `register`( `name`, `address`,`contact`, `email`, `names`, `addresss`, `contacts`, `package_content`,
				 `weight`, `height`, `lenght`, `width`, `price`, `arrival_location`, `ref`, `status`, `date`, `deliver_by`,`delivery_country`,
				 `dispatch_from`,`dispatch_date`, `arrival_date`, `branch`,`parcel_img`) 
				
				VALUES ('$name','$address','$contact','$email','$names','$addresss','$contacts','$package_content',
				'$weight','$height','$lenght','$width','$price','$arrival_location',
				'$ref','$status',now(),'$deliver_by','$delivery_country','$dispatch_from','$dispatch_date','$arrival_date','$branch','$fileName')";
				
				$query_run = mysqli_query($connection, $query);
				
				if ($connection->connect_error) 
				{
					die("Connection failed: " . $connection->connect_error);
				}
				
				if($query_run)
				{
					if(in_array($fileActualExt, $allowed)) {
				
							if($fileError === 0) {
									if ($fileSize < 1000000) {
										
										if(file_exists("upload/" . $_FILES["faculty_image"]["name"] ))
										{
											$store = $_FILES["faculty_image"]["name"];
											$_SESSION['status']= "Image already exist Please upload a different file";
											header('Location: add_parcel.php');
										}
										
										else{
												
												$querys = "UPDATE `register` SET `parcel_img`='$file' WHERE id='$ref' ";
												$query_runs = mysqli_query($connection, $querys);
												
												if($query_runs)
												{
													move_uploaded_file($fileTepName, "upload/".$_FILES["faculty_image"]["name"]);
													$_SESSION['success']= "Updated Successful";
													header('Location: add_parcel.php');
												}
												else
												{
													$_SESSION['status']= "Update Not Successful";
													header('Location: add_parcel.php');
												}
										}
									} 
									else {
											$_SESSION['status']= "Your file is too big";
											header('Location: add_parcel.php');
										   }
								} 
							else {
							$_SESSION['status']= "there was an error uploading your file!";
							header('Location: add_parcel.php');
							}
						
					}	else {
						$_SESSION['status']= "You can't upload files of this type!";
						header('Location: add_parcel.php');
						}
			
					
					
					// echo "Saved";
					$mail = new PHPMailer(true);
					
					$mail->isSMTP();
                    $mail->Host = 'maxitransit.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'no-reply@maxitransit.com';
                    $mail->Password = 'Sendthiswmail12';
                    $mail->SMTPSecure = 'ssl';
                    $mail->Port = 465;
                    
                    $mail->setFrom('no-reply@maxitransit.com', 'Maxi Transit');
                    $mail->addAddress($email, $name);
                    
                    $mail->isHTML(true);
                    $mail->ContentType = 'text/html'; // Ensure Content-Type is set
                    
                    $mail->Subject = 'Package Registered';
                    $mail->Body = '
                    <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"><html dir="ltr" xmlns="http://www.w3.org/1999/xhtml" xmlns:o="urn:schemas-microsoft-com:office:office" lang="en" style="padding:0;Margin:0"><head><meta charset="UTF-8"><meta content="width=device-width, initial-scale=1" name="viewport"><meta name="x-apple-disable-message-reformatting"><meta http-equiv="X-UA-Compatible" content="IE=edge"><meta content="telephone=no" name="format-detection"><title>New Message 2</title> <!--[if (mso 16)]><style type="text/css">     a {text-decoration: none;}     </style><![endif]--> <!--[if gte mso 9]><style>sup { font-size: 100% !important; }</style><![endif]--> <!--[if gte mso 9]><xml> <o:OfficeDocumentSettings> <o:AllowPNG></o:AllowPNG> <o:PixelsPerInch>96</o:PixelsPerInch> </o:OfficeDocumentSettings> </xml>
<![endif]--><style type="text/css">#outlook a { padding:0;}.ExternalClass { width:100%;}.ExternalClass,.ExternalClass p,.ExternalClass span,.ExternalClass font,.ExternalClass td,.ExternalClass div { line-height:100%;}.es-button { mso-style-priority:100!important; text-decoration:none!important;}a[x-apple-data-detectors] { color:inherit!important; text-decoration:none!important; font-size:inherit!important; font-family:inherit!important; font-weight:inherit!important; line-height:inherit!important;}.es-desk-hidden { display:none; float:left; overflow:hidden; width:0; max-height:0; line-height:0; mso-hide:all;}@media only screen and (max-width:600px) {p, ul li, ol li, a { line-height:150%!important } h1, h2, h3, h1 a, h2 a, h3 a { line-height:120%!important } h1 { font-size:30px!important; text-align:center } h2 { font-size:26px!important; text-align:center } h3 { font-size:20px!important; text-align:center }
 .es-header-body h1 a, .es-content-body h1 a, .es-footer-body h1 a { font-size:30px!important } .es-header-body h2 a, .es-content-body h2 a, .es-footer-body h2 a { font-size:26px!important } .es-header-body h3 a, .es-content-body h3 a, .es-footer-body h3 a { font-size:20px!important } .es-header-body p, .es-header-body ul li, .es-header-body ol li, .es-header-body a { font-size:16px!important } .es-content-body p, .es-content-body ul li, .es-content-body ol li, .es-content-body a { font-size:16px!important } .es-footer-body p, .es-footer-body ul li, .es-footer-body ol li, .es-footer-body a { font-size:16px!important } .es-infoblock p, .es-infoblock ul li, .es-infoblock ol li, .es-infoblock a { font-size:12px!important } *[class="gmail-fix"] { display:none!important } .es-m-txt-c, .es-m-txt-c h1, .es-m-txt-c h2, .es-m-txt-c h3 { text-align:center!important }
 .es-m-txt-r, .es-m-txt-r h1, .es-m-txt-r h2, .es-m-txt-r h3 { text-align:right!important } .es-m-txt-l, .es-m-txt-l h1, .es-m-txt-l h2, .es-m-txt-l h3 { text-align:left!important } .es-m-txt-r img, .es-m-txt-c img, .es-m-txt-l img { display:inline!important } .es-button-border { display:block!important } a.es-button, button.es-button { font-size:20px!important; display:block!important; padding:10px 20px 10px 20px!important } .es-btn-fw { border-width:10px 0px!important; text-align:center!important } .es-adaptive table, .es-btn-fw, .es-btn-fw-brdr, .es-left, .es-right { width:100%!important } .es-content table, .es-header table, .es-footer table, .es-content, .es-footer, .es-header { width:100%!important; max-width:600px!important } .es-adapt-td { display:block!important; width:100%!important } .adapt-img { width:100%!important; height:auto!important } .es-m-p0 { padding:0px!important } .es-m-p0r { padding-right:0px!important }
 .es-m-p0l { padding-left:0px!important } .es-m-p0t { padding-top:0px!important } .es-m-p0b { padding-bottom:0!important } .es-m-p20b { padding-bottom:20px!important } .es-mobile-hidden, .es-hidden { display:none!important } tr.es-desk-hidden, td.es-desk-hidden, table.es-desk-hidden { width:auto!important; overflow:visible!important; float:none!important; max-height:inherit!important; line-height:inherit!important } tr.es-desk-hidden { display:table-row!important } table.es-desk-hidden { display:table!important } td.es-desk-menu-hidden { display:table-cell!important } .es-menu td { width:1%!important } table.es-table-not-adapt, .esd-block-html table { width:auto!important } table.es-social { display:inline-block!important } table.es-social td { display:inline-block!important } .es-desk-hidden { display:table-row!important; width:auto!important; overflow:visible!important; max-height:inherit!important } }
@media screen and (max-width:384px) {.mail-message-content { width:414px!important } }</style>
 </head> <body data-new-gr-c-s-loaded="14.1110.0" style="font-family:Arial, sans-serif;width:100%;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0"><div dir="ltr" class="es-wrapper-color" lang="en" style="background-color:#555555"> <!--[if gte mso 9]><v:background xmlns:v="urn:schemas-microsoft-com:vml" fill="t"> <v:fill type="tile" color="#555555"></v:fill> </v:background><![endif]--><table class="es-wrapper" width="100%" cellspacing="0" cellpadding="0" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;padding:0;Margin:0;width:100%;height:100%;background-repeat:repeat;background-position:center top;background-color:#555555"><tr style="border-collapse:collapse">
<td valign="top" style="padding:0;Margin:0"><table class="es-content" cellspacing="0" cellpadding="0" align="center" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%"><tr style="border-collapse:collapse"><td align="center" style="padding:0;Margin:0"><table class="es-content-body" cellspacing="0" cellpadding="0" align="center" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#F8F8F8;width:600px"><tr style="border-collapse:collapse">
<td style="Margin:0;padding-left:10px;padding-right:10px;padding-top:20px;padding-bottom:20px;background-color:#efefef" bgcolor="#efefef" align="left"><table width="100%" cellspacing="0" cellpadding="0" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px"><tr style="border-collapse:collapse"><td valign="top" align="center" style="padding:0;Margin:0;width:580px"><table width="100%" cellspacing="0" cellpadding="0" role="presentation" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px"><tr style="border-collapse:collapse">
<td align="center" style="padding:0;Margin:0;font-size:0px"><a target="_blank" href="https://viewstripo.email/" style="-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;text-decoration:none;color:#3CA7F1;font-size:14px"><img class="adapt-img" src="https://rsbdef.stripocdn.email/content/guids/CABINET_341938a78d9ed09b412aa3a3f6b0041767d3e833a3b1d1f7ce881b616ef5a06d/images/logo2_1.png" alt width="220" style="display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic" height="37"></a> </td></tr></table></td></tr></table></td></tr> <tr style="border-collapse:collapse">
<td style="Margin:0;padding-top:20px;padding-bottom:20px;padding-left:20px;padding-right:20px;background-color:#ffcc99" bgcolor="#ffcc99" align="left"><table width="100%" cellspacing="0" cellpadding="0" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px"><tr style="border-collapse:collapse"><td valign="top" align="center" style="padding:0;Margin:0;width:560px"><table width="100%" cellspacing="0" cellpadding="0" role="presentation" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px"><tr style="border-collapse:collapse"><td align="center" style="padding:0;Margin:0;padding-top:15px;padding-bottom:15px"><div><h2 style="Margin:0;line-height:36px;mso-line-height-rule:exactly;font-family:Arial, sans-serif;font-size:30px;font-style:normal;font-weight:normal;color:#242424"><strong>Your package is now registered.</strong></h2> </div></td></tr>
<tr style="border-collapse:collapse"><td align="center" style="padding:0;Margin:0;padding-left:10px"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#242424;font-size:14px">Hi '.$names.', Exciting news! Your package is now registered with Maxitransit.</p></td></tr> <tr style="border-collapse:collapse">
<td align="center" style="Margin:0;padding-left:10px;padding-right:10px;padding-top:15px;padding-bottom:15px"><span class="es-button-border" style="border-style:solid;border-color:#2cb543;background:#191919;border-width:0px;display:inline-block;border-radius:20px;width:auto"><a href="#" class="es-button" style="mso-style-priority:100 !important;text-decoration:none;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;color:#ffffff;font-size:18px;display:inline-block;background:repeat #191919;border-radius:20px;font-family:"lucida sans unicode", "lucida grande", sans-serif;font-weight:normal;font-style:normal;line-height:22px;width:auto;text-align:center;padding:10px 35px;mso-padding-alt:0;mso-border-alt:10px solid repeat #191919">Here are the details</a></span></td></tr></table></td></tr></table></td> </tr> <tr style="border-collapse:collapse">
<td style="Margin:0;padding-top:10px;padding-bottom:10px;padding-left:10px;padding-right:10px;background-color:#f8f8f8" bgcolor="#f8f8f8" align="left"><table width="100%" cellspacing="0" cellpadding="0" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px"><tr style="border-collapse:collapse"><td valign="top" align="center" style="padding:0;Margin:0;width:580px"><table width="100%" cellspacing="0" cellpadding="0" role="presentation" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px"><tr style="border-collapse:collapse"><td align="center" style="padding:0;Margin:0;padding-bottom:15px"><table class="cke_show_border" height="101" cellspacing="1" cellpadding="1" border="0" role="presentation" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;width:240px"><tr style="border-collapse:collapse">
<td style="padding:0;Margin:0"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#333333;font-size:14px"><br></p> </td><td style="padding:0;Margin:0;text-align:right"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#333333;font-size:14px"><br></p></td></tr>
<tr style="border-collapse:collapse"><td style="padding:0;Margin:0"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#333333;font-size:14px"><strong>Tracking ID::</strong></p></td>
<td style="padding:0;Margin:0;text-align:right"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#333333;font-size:14px"><strong>'.$ref.'</strong></p></td></tr>
<tr style="border-collapse:collapse"><td style="padding:0;Margin:0"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#333333;font-size:14px"><strong>Shipment Date:</strong></p></td>
<td style="padding:0;Margin:0;text-align:right"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#333333;font-size:14px"><strong>'.$dispatch_date.'</strong></p></td></tr>
<tr style="border-collapse:collapse"><td style="padding:0;Margin:0"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#333333;font-size:14px"><strong>Origin:</strong></p></td><td style="padding:0;Margin:0;text-align:right"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#333333;font-size:14px"><strong>'.$delivery_country.'</strong></p></td></tr><tr style="border-collapse:collapse">
<td style="padding:0;Margin:0;font-size:18px;line-height:36px"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#333333;font-size:14px"><strong>Destination:</strong></p> <p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#333333;font-size:14px"><br></p></td><td style="padding:0;Margin:0;text-align:right;font-size:18px;line-height:36px"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#333333;font-size:14px"><strong>'.$delivery_country.'</strong></p>
<p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#333333;font-size:14px"><strong></strong></p></td></tr></table></td></tr> <tr style="border-collapse:collapse"><td align="left" style="Margin:0;padding-top:10px;padding-bottom:10px;padding-right:10px;padding-left:30px"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#333333;font-size:14px">Track your package anytime using the provided tracking number on our website or app.
 <br> We are here for any questions at info@maxitransit.com</p></td></tr><tr style="border-collapse:collapse">
<td align="left" style="padding:0;Margin:0;padding-left:30px"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:24px;color:#333333;font-size:14px">Best regards,<br><span style="font-size:16px"><strong>Maxitransit</strong></span></p></td></tr></table></td></tr></table></td></tr></table></td></tr></table></td></tr></table></div></body></html>
                    ';
                    
                    $mail->send();
                    $_SESSION['success'] = "Item Added Successfull";
					 header('Location: add_parcel.php');
                    
					
					
				}
				else 
				{
					 $_SESSION['status'] = "Item Added Failed";
					header('Location: add_parcel.php'); 
				}
				
}




if(isset($_POST['add_history']))
{
	$postreg = $_POST['postreg'];
	$arrival_date = $_POST['arrival_date'];
	$statuss = $_POST['statuss'];
    $arrival_location = $_POST['arrival_location'];
    $email = $_POST['email'];
  
				$query = "INSERT INTO `history`(`history_id`, `date`, `status`, `location`) 
					VALUES ('$postreg','$arrival_date','$statuss','$arrival_location')";
				$query_run = mysqli_query($connection, $query);
				
				if($query_run)
				{
				    $mail = new PHPMailer(true);
					
					$mail->isSMTP();
                    $mail->Host = 'maxitransit.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'no-reply@maxitransit.com';
                    $mail->Password = 'Sendthiswmail12';
                    $mail->SMTPSecure = 'ssl';
                    $mail->Port = 465;
                    
                    $mail->setFrom('no-reply@maxitransit.com', 'Maxi Transit');
                    $mail->addAddress($email, $name);
                    
                    $mail->isHTML(true);
                    $mail->ContentType = 'text/html'; // Ensure Content-Type is set
                    
                    $mail->Subject = 'Shipment Update';
                    $mail->Body = '
                    <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"><html dir="ltr" xmlns="http://www.w3.org/1999/xhtml" xmlns:o="urn:schemas-microsoft-com:office:office" lang="en" style="padding:0;Margin:0"><head><meta charset="UTF-8"><meta content="width=device-width, initial-scale=1" name="viewport"><meta name="x-apple-disable-message-reformatting"><meta http-equiv="X-UA-Compatible" content="IE=edge"><meta content="telephone=no" name="format-detection"><title>New Message 2</title> <!--[if (mso 16)]><style type="text/css">     a {text-decoration: none;}     </style><![endif]--> <!--[if gte mso 9]><style>sup { font-size: 100% !important; }</style><![endif]--> <!--[if gte mso 9]><xml> <o:OfficeDocumentSettings> <o:AllowPNG></o:AllowPNG> <o:PixelsPerInch>96</o:PixelsPerInch> </o:OfficeDocumentSettings> </xml>
<![endif]--><style type="text/css">#outlook a { padding:0;}.ExternalClass { width:100%;}.ExternalClass,.ExternalClass p,.ExternalClass span,.ExternalClass font,.ExternalClass td,.ExternalClass div { line-height:100%;}.es-button { mso-style-priority:100!important; text-decoration:none!important;}a[x-apple-data-detectors] { color:inherit!important; text-decoration:none!important; font-size:inherit!important; font-family:inherit!important; font-weight:inherit!important; line-height:inherit!important;}.es-desk-hidden { display:none; float:left; overflow:hidden; width:0; max-height:0; line-height:0; mso-hide:all;}@media only screen and (max-width:600px) {p, ul li, ol li, a { line-height:150%!important } h1, h2, h3, h1 a, h2 a, h3 a { line-height:120%!important } h1 { font-size:30px!important; text-align:center } h2 { font-size:26px!important; text-align:center } h3 { font-size:20px!important; text-align:center }
 .es-header-body h1 a, .es-content-body h1 a, .es-footer-body h1 a { font-size:30px!important } .es-header-body h2 a, .es-content-body h2 a, .es-footer-body h2 a { font-size:26px!important } .es-header-body h3 a, .es-content-body h3 a, .es-footer-body h3 a { font-size:20px!important } .es-header-body p, .es-header-body ul li, .es-header-body ol li, .es-header-body a { font-size:16px!important } .es-content-body p, .es-content-body ul li, .es-content-body ol li, .es-content-body a { font-size:16px!important } .es-footer-body p, .es-footer-body ul li, .es-footer-body ol li, .es-footer-body a { font-size:16px!important } .es-infoblock p, .es-infoblock ul li, .es-infoblock ol li, .es-infoblock a { font-size:12px!important } *[class="gmail-fix"] { display:none!important } .es-m-txt-c, .es-m-txt-c h1, .es-m-txt-c h2, .es-m-txt-c h3 { text-align:center!important }
 .es-m-txt-r, .es-m-txt-r h1, .es-m-txt-r h2, .es-m-txt-r h3 { text-align:right!important } .es-m-txt-l, .es-m-txt-l h1, .es-m-txt-l h2, .es-m-txt-l h3 { text-align:left!important } .es-m-txt-r img, .es-m-txt-c img, .es-m-txt-l img { display:inline!important } .es-button-border { display:block!important } a.es-button, button.es-button { font-size:20px!important; display:block!important; padding:10px 20px 10px 20px!important } .es-btn-fw { border-width:10px 0px!important; text-align:center!important } .es-adaptive table, .es-btn-fw, .es-btn-fw-brdr, .es-left, .es-right { width:100%!important } .es-content table, .es-header table, .es-footer table, .es-content, .es-footer, .es-header { width:100%!important; max-width:600px!important } .es-adapt-td { display:block!important; width:100%!important } .adapt-img { width:100%!important; height:auto!important } .es-m-p0 { padding:0px!important } .es-m-p0r { padding-right:0px!important }
 .es-m-p0l { padding-left:0px!important } .es-m-p0t { padding-top:0px!important } .es-m-p0b { padding-bottom:0!important } .es-m-p20b { padding-bottom:20px!important } .es-mobile-hidden, .es-hidden { display:none!important } tr.es-desk-hidden, td.es-desk-hidden, table.es-desk-hidden { width:auto!important; overflow:visible!important; float:none!important; max-height:inherit!important; line-height:inherit!important } tr.es-desk-hidden { display:table-row!important } table.es-desk-hidden { display:table!important } td.es-desk-menu-hidden { display:table-cell!important } .es-menu td { width:1%!important } table.es-table-not-adapt, .esd-block-html table { width:auto!important } table.es-social { display:inline-block!important } table.es-social td { display:inline-block!important } .es-desk-hidden { display:table-row!important; width:auto!important; overflow:visible!important; max-height:inherit!important } }
@media screen and (max-width:384px) {.mail-message-content { width:414px!important } }</style>
 </head> <body data-new-gr-c-s-loaded="14.1110.0" style="font-family:Arial, sans-serif;width:100%;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0"><div dir="ltr" class="es-wrapper-color" lang="en" style="background-color:#555555"> <!--[if gte mso 9]><v:background xmlns:v="urn:schemas-microsoft-com:vml" fill="t"> <v:fill type="tile" color="#555555"></v:fill> </v:background><![endif]--><table class="es-wrapper" width="100%" cellspacing="0" cellpadding="0" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;padding:0;Margin:0;width:100%;height:100%;background-repeat:repeat;background-position:center top;background-color:#555555"><tr style="border-collapse:collapse">
<td valign="top" style="padding:0;Margin:0"><table class="es-content" cellspacing="0" cellpadding="0" align="center" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;table-layout:fixed !important;width:100%"><tr style="border-collapse:collapse"><td align="center" style="padding:0;Margin:0"><table class="es-content-body" cellspacing="0" cellpadding="0" align="center" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;background-color:#F8F8F8;width:600px"><tr style="border-collapse:collapse">
<td style="Margin:0;padding-left:10px;padding-right:10px;padding-top:20px;padding-bottom:20px;background-color:#efefef" bgcolor="#efefef" align="left"><table width="100%" cellspacing="0" cellpadding="0" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px"><tr style="border-collapse:collapse"><td valign="top" align="center" style="padding:0;Margin:0;width:580px"><table width="100%" cellspacing="0" cellpadding="0" role="presentation" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px"><tr style="border-collapse:collapse">
<td align="center" style="padding:0;Margin:0;font-size:0px"><a target="_blank" href="https://viewstripo.email/" style="-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;text-decoration:none;color:#3CA7F1;font-size:14px"><img class="adapt-img" src="https://rsbdef.stripocdn.email/content/guids/CABINET_341938a78d9ed09b412aa3a3f6b0041767d3e833a3b1d1f7ce881b616ef5a06d/images/logo2_1.png" alt width="220" style="display:block;border:0;outline:none;text-decoration:none;-ms-interpolation-mode:bicubic" height="37"></a> </td></tr></table></td></tr></table></td></tr> <tr style="border-collapse:collapse">
<td style="Margin:0;padding-top:20px;padding-bottom:20px;padding-left:20px;padding-right:20px;background-color:#ffcc99" bgcolor="#ffcc99" align="left"><table width="100%" cellspacing="0" cellpadding="0" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px"><tr style="border-collapse:collapse"><td valign="top" align="center" style="padding:0;Margin:0;width:560px"><table width="100%" cellspacing="0" cellpadding="0" role="presentation" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px"><tr style="border-collapse:collapse"><td align="center" style="padding:0;Margin:0;padding-top:15px;padding-bottom:15px"><div><h2 style="Margin:0;line-height:36px;mso-line-height-rule:exactly;font-family:Arial, sans-serif;font-size:30px;font-style:normal;font-weight:normal;color:#242424"><strong>Shipment Update.</strong></h2> </div></td></tr>
<tr style="border-collapse:collapse"><td align="center" style="padding:0;Margin:0;padding-left:10px"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#242424;font-size:14px"> We hope this message finds you well. We are thrilled to provide an update on your package with Maxitransit:</p></td></tr> <tr style="border-collapse:collapse">
<td align="center" style="Margin:0;padding-left:10px;padding-right:10px;padding-top:15px;padding-bottom:15px"><span class="es-button-border" style="border-style:solid;border-color:#2cb543;background:#191919;border-width:0px;display:inline-block;border-radius:20px;width:auto"></span></td></tr></table></td></tr></table></td> </tr> <tr style="border-collapse:collapse">
<td style="Margin:0;padding-top:10px;padding-bottom:10px;padding-left:10px;padding-right:10px;background-color:#f8f8f8" bgcolor="#f8f8f8" align="left"><table width="100%" cellspacing="0" cellpadding="0" role="none" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px"><tr style="border-collapse:collapse"><td valign="top" align="center" style="padding:0;Margin:0;width:580px"><table width="100%" cellspacing="0" cellpadding="0" role="presentation" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px"><tr style="border-collapse:collapse"><td align="center" style="padding:0;Margin:0;padding-bottom:15px"><table class="cke_show_border" height="101" cellspacing="1" cellpadding="1" border="0" role="presentation" style="mso-table-lspace:0pt;mso-table-rspace:0pt;border-collapse:collapse;border-spacing:0px;width:240px"><tr style="border-collapse:collapse">
<td style="padding:0;Margin:0"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#333333;font-size:14px"><br></p> </td><td style="padding:0;Margin:0;text-align:right"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#333333;font-size:14px"><br></p></td></tr>
<tr style="border-collapse:collapse"><td style="padding:0;Margin:0"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#333333;font-size:14px"><strong>Tracking ID::</strong></p></td>
<td style="padding:0;Margin:0;text-align:right"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#333333;font-size:14px"><strong>'.$postreg.'</strong></p></td></tr>
<tr style="border-collapse:collapse"><td style="padding:0;Margin:0"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#333333;font-size:14px"><strong>Current Status:</strong></p></td>
<td style="padding:0;Margin:0;text-align:right"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#333333;font-size:14px"><strong>'.$statuss.'</strong></p></td></tr>
<tr style="border-collapse:collapse"><td style="padding:0;Margin:0"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#333333;font-size:14px"><strong>Estimated Arrival:</strong></p></td><td style="padding:0;Margin:0;text-align:right"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#333333;font-size:14px"><strong>'.$arrival_location.'</strong></p></td></tr>

<tr style="border-collapse:collapse">
<td style="padding:0;Margin:0;font-size:18px;line-height:36px">
<p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#333333;font-size:14px"><strong></strong></p></td></tr></table></td></tr> <tr style="border-collapse:collapse"><td align="left" style="Margin:0;padding-top:10px;padding-bottom:10px;padding-right:10px;padding-left:30px"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:21px;color:#333333;font-size:14px">
You can easily track your package(s) in real-time progress on our website using the provided tracking number.
<br>
 <br> We are committed to ensuring a smooth delivery experience for you. If you have any questions or need assistance, feel free to reach out to our customer support at info@maxitransit.com.
 <br>
 <br>
 Thank you for choosing Maxitransit.
</p></td></tr>
 <tr style="border-collapse:collapse">
<td align="left" style="padding:0;Margin:0;padding-left:30px"><p style="Margin:0;-webkit-text-size-adjust:none;-ms-text-size-adjust:none;mso-line-height-rule:exactly;font-family:Arial, sans-serif;line-height:24px;color:#333333;font-size:14px">Best regards,<br><span style="font-size:16px"><strong>Maxitransit</strong></span></p></td></tr></table></td></tr></table></td></tr></table></td></tr></table></td></tr></table></div></body></html>
                    ';
                    
                    $mail->send();
					// echo "Saved";
					$_SESSION['success'] = " Added Successful";
					header('Location: update_parcel.php');
				}
				else 
				{
					 $_SESSION['status'] = "Not Successful";
					header('Location: update_parcel.php'); 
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















