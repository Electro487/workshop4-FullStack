        <?php

        $error = "";
        $success = "";

        // Only run PHP when form is submitted
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $name = $_POST["name"];
            $email = $_POST["email"];
            $password = $_POST["password"];
            $confirm_password = $_POST["confirm_password"];


            if ((empty($name)) || (empty($email)) || (empty($password)) || (empty($confirm_password))) {
                $error = "Who is going to fill all of it?";
            } elseif (!(filter_var($email, FILTER_VALIDATE_EMAIL))) {
                $error = "Wrong email";
            } elseif (strlen($password) < 8) {
                $error = "Make password more than 7";
            } elseif (!preg_match("/[^a-zA-Z0-9]/", $password)) {
                $error = "At least add a special character in password. Its almost 2026.";
            } elseif ($password != $confirm_password) {
                $error = "Are passwords reallyy the same??";
            } else {

                $filename = "users.json";

                if (!file_exists($filename)) {
                    $error = "The file does not exists. So automatically creating a users.json file with []....";
                    file_put_contents($filename, json_encode([]));
                }

                $jsonData = file_get_contents($filename);
                if ($jsonData === false) {
                    $error = "Error reading file.";
                }
                if (empty($error)) {
                    $users = json_decode($jsonData, true);
                    if (!is_array($users)) {
                        $error = "Invalid JSON data.";
                    }
                }
                if (empty($error)) {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $newUser = [
                        "name" => $name,
                        "email" => $email,
                        "password" => $hashed_password
                    ];

                    $users[] = $newUser;

                    $result = file_put_contents($filename, json_encode($users, JSON_PRETTY_PRINT));
                    if ($result === false) {
                        $error = "Error writing to file.";
                    } else {
                        // $success = "Registration Successful!<br>Name: $name<br>Email: $email<br>Hashed Password: $hashed_password";
                        $success = "Registration Successful!";
                    }
                }
            }
        }


        ?>

        <!DOCTYPE html>

        <html>

        <head>
            <title>User Registration</title>
        </head>

        <style>
            body {
                font-family: Arial, sans-serif;
                background-color: #f5f5f5;
                padding: 20px;
            }

            h2 {
                text-align: center;
                color: #333;
            }

            form {
                background-color: #fff;
                max-width: 400px;
                margin: 0 auto;
                padding: 30px;
                border-radius: 8px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            }

            label {
                display: block;
                margin-bottom: 5px;
                font-weight: bold;
                color: #555;
            }

            input[type="text"],
            input[type="email"],
            input[type="password"] {
                width: 100%;
                padding: 10px;
                margin-bottom: 15px;
                border: 1px solid #ccc;
                border-radius: 4px;
                box-sizing: border-box;
            }

            button {
                width: 100%;
                padding: 12px;
                background-color: #28a745;
                color: white;
                font-size: 16px;
                border: none;
                border-radius: 4px;
                cursor: pointer;
            }

            button:hover {
                background-color: #218838;
            }

            p {
                text-align: center;
                font-weight: bold;
            }

            p[style*="color:red"] {
                color: #dc3545;
            }

            p[style*="color:green"] {
                color: #28a745;
            }
        </style>


        <body>
            <h2>Registration Form</h2>

            <form method="post">
                <label for="name">Name:</label><br>
                <input type="text" id="name" name="name"><br><br>

                <label for="email">Email Address:</label><br>
                <input type="email" id="email" name="email"><br><br>

                <label for="password">Password:</label><br>
                <input type="password" id="password" name="password"><br><br>

                <label for="confirm_password">Confirm Password:</label><br>
                <input type="password" id="confirm_password" name="confirm_password"><br><br>

                <button type="submit">Register</button>

                <?php if (!empty($error)) : ?>
                    <p style="color:red;"><?php echo $error; ?></p>
                <?php endif; ?>

                <?php if (!empty($success)) : ?>
                    <p style="color:green;"><?php echo $success; ?></p>
                <?php endif; ?>

            </form>
        </body>

        </html>