<?php 
if(isset($_POST['btnsubmit']))
{
$username=test_input($_POST['username']);
$useremail=test_input($_POST['useremail']);
$upassword=test_input($_POST['upassword']);
$ucity=test_input($_POST['ucity']);
$uaddress=test_input($_POST['uaddress']);

include 'connects.php';
$mysqli=connectdb();

$sql="select * from ureg";
	$result=$mysqli->query($sql);

	if($result->num_rows>0)
	{
		while($row=$result->fetch_assoc())
		{
			
		echo '<script type="text/javascript">alert("This user ID is already exist!");window.location="registration.html";</script>';
		}
	}
else
{	
$query = "INSERT INTO ureg(username,useremail,upassword,ucity,uaddress) VALUES(?,?,?,?,?)";
$statement = $mysqli->prepare($query);

//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
$statement->bind_param('sssss', $username,$useremail,$upassword,$ucity,$uaddress);



if($statement->execute())
{
	echo '<script type="text/javascript">alert("Your registration done successfully!"); window.location="index.html";</script>';
}
else
{
   echo '<script type="text/javascript">alert("Error... in registration try again!"); window.location="registration.html";</script>';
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
