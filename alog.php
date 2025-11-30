<?php
session_start();
// error_reporting(0);
include 'connects.php';
if(isset($_POST['adbtn']))
{
	$adid=test_input($_POST['adid']);
	$adpassword=test_input($_POST['adpassword']);

	//mysql_connect("localhost", "root","");
	$conn=connectdb();

	$sql="select * from adlogin where adid= '".$adid."' and adpassword= '".$adpassword."'";
	$result=$conn->query($sql);
	
	if($result->num_rows>0)
	{
				$_SESSION['ADID']=$row['adid'];	
				$_SESSION['ADPASSWORD']=$row['adpassword'];
				header("location: index.html");
	            
	}
	else
	{
		//header("Location:admin.html");
		echo'<script type="text/javascript">alert("Incorrect Username or Password");window.history.back(); </script>';
	
	}
}
function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
?>
