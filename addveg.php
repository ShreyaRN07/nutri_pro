 <?php 
session_start();



if(isset($_POST['addveg']))
{
$target_dir = "uploads/";
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));	

// Check if image file is a actual image or fake image

  $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
  if($check !== false) 
  {
    echo "File is an image - " . $check["mime"] . ".";
    $uploadOk = 1;
  } else 
  {
    echo "File is not an image.";
    $uploadOk = 0;
  }

move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file);
//$ano=test_input($_POST['ano']);
$aid=$_SESSION['USERID'];
$vname=test_input($_POST['vname']);
$vvit=test_input($_POST['vvit']);
$vtype=test_input($_POST['vtype']);
$vdes=test_input($_POST['vdes']);


include 'connects.php';
$mysqli=connectdb();

$query = "INSERT INTO addveg(aid, vname, vvit, vtype, vdes, pic) VALUES(?,?,?,?,?,?)";
$statement = $mysqli->prepare($query);

//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
$statement->bind_param('ssssss',$aid,$vname,$vvit,$vtype,$vdes,$target_file);



if($statement->execute())
{
	echo '<script type="text/javascript">alert("Vegetable added successfully!!"); window.location="userlogin.php";</script>';
}
else
{
   echo '<script type="text/javascript">alert("Error... in adding vegetable !"); window.location="userlogin.php";</script>';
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