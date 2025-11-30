<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>NutriPro - Registrations</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="NutriPro Feedback Page" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Flaticon Font -->
    <link href="lib/flaticon/font/flaticon.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

    <!-- Custom Style for Feedback Page -->
    <style>
        
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #1a1a1a; 
            color: #f9f9f9; 
        }

      
        .topbar, .header {
            background-color: #1a1a1a;
            color: #f9f9f9;
        }

        .header h1 {
            font-size: 48px;
            font-weight: 700;
            color: #FEA116; /* Primary accent color */
        }

        /* Feedback Section */
        .feedback-section {
            background-color: #333333; /* Tertiary color for a modern dark look */
            padding: 50px 0;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .feedback-section h1 {
            color: #FEA116; /* Primary color for headings */
        }

        /* Feedback Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
            font-size: 18px;
            text-align: left;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            background-color: #1a1a1a; /* Secondary background */
        }

        table thead {
            background-color: #FEA116; /* Primary color for contrast */
            color: #1a1a1a; /* Dark text */
        }

        table th, table td {
            padding: 12px 15px;
            border-bottom: 1px solid #333; /* Subtle border */
        }

        table tr:hover {
            background-color: #333333;
        }

        table tr:nth-of-type(even) {
            background-color: #2b2b2b; /* Slight variation for row distinction */
        }

        /* Footer and Contact Info */
        .contact-info div {
            font-size: 16px;
            color: #FEA116; /* Highlight important contact info */
            padding: 10px 0;
        }

        .btn-back {
            background-color: #FEA116; /* Primary color for call-to-action buttons */
            color: #1a1a1a;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .btn-back:hover {
            background-color: #cc880d; /* Slightly darker shade on hover */
        }

        /* Text Links */
        a {
            color: #FEA116; /* Accent links */
        }

        a:hover {
            color: #cc880d;
        }

    </style>
</head>

<body>
    <!-- Topbar Start -->
    <div class="container-fluid">
        <div class="row topbar py-2 px-lg-5">
            <div class="col-lg-6 text-center text-lg-left mb-2 mb-lg-0">
                
                
            </div>
            
        </div>
        <div class="row py-3 px-lg-5 header">
            <div class="col-lg-4">
                <a href="" class="navbar-brand d-none d-lg-block">
                     <h1 class="text-primary m-0"><img class="logoimg" src="img/nutrilogos.jpeg" style="border-radius:30px" width="50" height="50"></i>NutriPro</h1>
                
				</a>
            </div>
            
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Feedback Section Start -->
    <div class="container-fluid feedback-section">
        <div class="container py-5">
            <div class="d-flex flex-column text-center mb-5">
                <h4 class="text-secondary mb-3">USER REGISTRATIONS</h4>
                <h1 class="display-4 m-0">List of Registrations</h1>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Sl.No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Feedback</th>
						<th>Password</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        include 'connects.php';
                        $mysqli = connectdb();
                        if ($mysqli->connect_error) {
                            die("Connection Failed ".$mysqli->connect_error);
                        }

                        $sql = "Select * from ureg";
                        $result = $mysqli->query($sql);
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo '<tr>
                                        <td>'.$row["rid"].'</td>
                                        <td>'.$row["rname"].'</td>
                                        <td>'.$row["remail"].'</td>
                                        <td>'.$row["rphone"].'</td>
                                        <td>'.$row["raddress"].'</td>
										<td>'.$row["rpass"].'</td>
                                    </tr>';
                            }
                        }
                    ?>
                </tbody>
            </table>
            <div class="text-center">
                <a href="index.html" class="btn-back">Back to Dashboard</a>
            </div>
        </div>
    </div>
    <!-- Feedback Section End -->

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
</body>

</html
