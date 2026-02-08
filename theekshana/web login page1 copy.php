<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Elegant Collection</title>
    <style>
        body {
            background-color: #b8860b; /* Dark gold background color */
            color: #fff; /* Text color */
            text-align: center;
            margin: 0;
            padding: 0;
        }
        form {
            display: inline-block;
            text-align: left;
            margin-top: 20px;
        }
        .logo {
            width: 100px; /* Adjust as needed */
            height: 100px; /* Adjust as needed */
        }
    </style>
</head>
<body>
<img src="C:\Users\User\Downloads\New folder (3)\logo.jpg" width="120" height="106">
<h1>The Elegant Collection</h1>
    <h1><s>Welcome†ºø</s></h1>
    <form action="display_data.php" method="post">
        <p><!-- First and Last Name -->
          <label for="first_name"><u>Create</u> Account<br>
            <br>
          First Name:</label>
          <input type="text" id="first_name" name="first_name" required>
          
          <label for="last_name">Last Name:</label>
          <input type="text" id="last_name" name="last_name" required><br>
          
          <!-- Address, Email, Gender -->
          <label for="address">Address:</label>
          <input type="text" id="address" name="address" required>
        </p>
        <p>Use my current email address instead<br>
          
          <label for="email">Email:</label>
          <input type="email" id="email" name="email" required>
        </p>
        <p>ss<br>
          
          <label for="gender">Gender:</label>
          <input name="gender" type="radio" autofocus="autofocus" id="male" value="Male" checked>
          <label for="male">Male</label>
          <input type="radio" id="female" name="gender" value="Female">
          <label for="female">Female</label>
        </p>
        <p><br>
          
          <!-- Username, Password, Anti-bot -->
          <label for="username">Username:</label>
          <input type="text" id="username" name="username" required><br>
          
          <label for="password">Password:</label>
          <input type="password" id="password" name="password" required>
          <br>
          
          <label for="not_a_robot">I'm not a robot:</label>
          <input type="checkbox" id="not_a_robot" name="not_a_robot" required>
        </p>
        <p><br>
          
          <input type="submit" value="Submit">
        </p>
    </form>
</body>
</html>