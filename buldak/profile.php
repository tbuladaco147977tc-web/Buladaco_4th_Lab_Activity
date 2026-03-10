<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>

    <style>
        body {
            font-family: Arial, sans-serif;

        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-image: url(https://img.freepik.com/premium-vector/bunny-seamless-pattern-background_42349-2.jpg?semt=ais_rp_50_assets&w=740&q=80);

        }

        .profile-card {

            width: 500px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            text-align: center;
            background-color: pink;
            border: 6px solid black;
            box-shadow: #333;
            display: flex;
            flex-direction: column;

        }

        .profile-info {
            text-align: left;
            margin-top: 15px;
            flex-grow: 1;
        }

        .back-btn {
            margin-top: 20px;
            padding: 10px;
            border: none;
            border-radius: 6px;
            background: #333;
            color: white;
            cursor: pointer;
        }

        .back-btn:hover {
            background: black;
        }

        .profile-info p {
            margin: 6px 0;
            font-size: 15px;
        }
    </style>

</head>

<body>

    <div class="container">
        <?php
        if (isset($_POST['submit'])) {
            if (
                !empty($_POST['fullname']) && !empty($_POST['age']) &&
                !empty($_POST['course']) && !empty($_POST['email']) &&
                !empty($_POST['gender'])
            ) {

                $name = $_POST['fullname'];
                $age = $_POST['age'];
                $course = $_POST['course'];
                $email = $_POST['email'];
                $gender = $_POST['gender'];
                $bio = $_POST['bio'];
                $hobby = implode(", ", $_POST['hobbies']);
                $file_name = $_FILES['file']['name'];
                $uploads_folder = "uploads/";
                $destination = $uploads_folder . basename($file_name);
                if ($_FILES['file']['error'] !== 0) {
                    $message = "Error uploading file: " . $_FILES['file']['error'];
                } else {
                    $message = "File uploaded successfully";
                }
                echo "
        <div class='profile-card'>

            <h2>I'm $name</h2>

            <div class='profile-info'>
                <p><strong>Age:</strong> $age</p>
                <p><strong>Course:</strong> $course</p>
                <p><strong>Email:</strong> $email</p>
                <p><strong>Gender:</strong> $gender</p>
                <p><strong>Hobbies:</strong> $hobby</p>
                <p><strong>Bio:</strong> $bio</p>
                <p><strong>File Name:</strong> $file_name</p>
                <p><strong>File Path:</strong> $destination</p>
                <p><strong>Upload Status:</strong> $message</p>
            </div>

                <a href=\"index.php\"><button class=\"back-btn\">Back to Form</button></a>
            </div>
        </div>
        ";
            } else {
                echo "<h2 style='color:red'>Put some information</h2>";
            }
        }
        ?>

    </div>
</body>

</html>