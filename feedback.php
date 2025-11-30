<?php 
if(isset($_POST['btnsubmit']))
{
$fname=test_input($_POST['fname']);
$femail=test_input($_POST['femail']);
$fsubject=test_input($_POST['fsubject']);
$ffeedback=test_input($_POST['ffeedback']);


include 'connects.php';
$mysqli=connectdb();

$query = "INSERT INTO feedback(fname,femail,fsubject,ffeedback) VALUES(?,?,?,?)";
$statement = $mysqli->prepare($query);

//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
$statement->bind_param('ssss', $fname,$femail,$fsubject,$ffeedback);



if($statement->execute())
{
	echo '<script type="text/javascript">alert("Posted your feedback Successfully"); window.location="contact.html";</script>';
}
else
{
   echo '<script type="text/javascript">alert("Error... in posting feedback !"); window.location="contact.html";</script>';
}
$statement->close();
}



function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
?>
