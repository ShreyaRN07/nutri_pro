<?php
session_start();
include 'connects.php';
if(isset($_POST['loginbtn']))
{
$uemail=test_input($_POST['uname']);
$upassword=test_input($_POST['psw1']);



//mysql_connect("localhost", "root","");
session_start();
$conn=connectdb();

	$sql="Select * from ureg where remail= '".$uemail."' and rpass= '".$upassword."'";
	$result=$conn->query($sql);
	if($result->num_rows>0)
	{
			
				while($row=$result->fetch_assoc())
				{
				$_SESSION['REMAIL']=$uemail;	
				$_SESSION['RPASS']=$upassword;	
				}
				header("location: uindex.html");
	}
	else
	{
		//header("Location:login.html");
		echo'<script type="text/javascript">alert("Incorrect Username or Password");window.history.back(); </script>';
	
	}
}

function test_input($data) 
{
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
?>
