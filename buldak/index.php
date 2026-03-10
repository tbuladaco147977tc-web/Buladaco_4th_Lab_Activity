<!DOCTYPE html>
<html>

<head>
    <title>Personal Profile Generator</title>
</head>
<style>
    .form {
        justify-content: center;
        font-style: "Times New Roman", Times, serif;
      

    }

    .container {
        border: 8px solid black;
        border-radius: 15px;
        text-align: center;
        justify-content: center;
        padding: 5px;
        margin: 16px auto;
        width: 450px;
        background-color: pink;
        background-size: cover;

    }



    body {
        background-image: url(https://t4.ftcdn.net/jpg/09/10/67/51/360_F_910675101_FYMWjgkuRMouapBgrdVC7RK9o0m9uEz8.jpg);
        margin-top: 100px;



    }

    @keyframes mymove {
        from {
            top: 0px;
        }

        to {
            top: 200px;
        }
    }
</style>

<body>

    <div class="container">
        <div class="form">
            <h1> Personal Profile Form</h1>
            <form action="profile.php" method="POST" enctype="multipart/form-data">

                <label for="fullname"> Enter your Full Name</label>
                <input type="text" name="fullname"><br><br>

                <label for="age">Your Age:</label>
                <input type="number" id="age" name="age"><br><br>

                <label for="course">Enter your Course: </label>
                <input type="text" id="course" name="course"><br><br>

                <label for="email"> Enter your Email: </label>
                <input type="email" id="email" name="email"><br><br>

                <label for="Gender">Gender</label><br>
                <label for="Male">Male</label>

                <input type="radio" id="male" name="gender" value="Male">
                <label for="Female">Female</label>

                <input type="radio" id="female" name="gender" value="Female"><br><br>
             

                <label>Hobbies (Select at least 5):</label><br>
                <label for="hobbies">Hobbies</label><br>
                <input type="checkbox" name="hobbies[]" value="Reading"> Reading<br>
                <input type="checkbox" name="hobbies[]" value="Gaming"> Gaming<br>
                <input type="checkbox" name="hobbies[]" value="Sports"> Sports<br>
                <input type="checkbox" name="hobbies[]" value="Music"> Music<br>
                <input type="checkbox" name="hobbies[]" value="Traveling"> Traveling<br>
                <input type="checkbox" name="hobbies[]" value="Cooking"> Cooking<br>
                <input type="checkbox" name="hobbies[]" value="Photography"> Photography<br>
                <br>

                <input type="text" id="bio" name="bio" placeholder="Your Bio"><br><br>

                <label for="file">Select File:</label>
                <input type="file" id="file" name="file"><br><br>
                <input type="submit" id="submit" name="submit" value="Submit">

            </form>

        </div>
    </div>
</body>

</html>