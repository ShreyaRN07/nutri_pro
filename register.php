<?php 
if(isset($_POST['rbtn']))
{
	include 'connects.php';
	$rname=test_input($_POST['rname']);
    $remail=test_input($_POST['remail']);
	$rphone=test_input($_POST['rphone']);
	$raddress=test_input($_POST['raddress']);
	$rpass=test_input($_POST['rpass']);

//mysql_connect("localhost", "root","");
	$mysqli = connectdb();
	$sql="select * from ureg where remail='".$remail."'";
	$result=$mysqli->query($sql);
	if($result->num_rows>0)
	{
		echo '<script type="text/javascript">alert("Email  already exists. Please spcify another emailID.!"); window.history.back();</script>';
	}
	else
	{
	$query = "INSERT INTO ureg(rname,remail,rphone,raddress,rpass) VALUES(?,?,?,?,?)";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('sssss',$rname,$remail,$rphone,$raddress,$rpass);
	
	if($statement->execute())
	{
		echo '<script type="text/javascript">alert("Your registration is successfull!"); window.history.back(); </script>';
	}
	else
	{
	   echo '<script type="text/javascript">alert("Error... in Signing up Please try again!"); </script>';
	}
	$statement->close();
	}
}

function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
?>
