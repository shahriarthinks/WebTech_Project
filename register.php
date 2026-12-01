<?php
// Blood Connect (Group 04) | Registration - done by Sadib

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

class User {
    public string $role;
    public string $username;
    public string $email;

    public function __construct($role, $username, $email) {
        $this->role     = $role;
        $this->username = $username;
        $this->email    = $email;
    }
}

$role = $username = $email = "";
$roleErr = $usernameErr = $emailErr = $passwordErr = $confirmErr = "";
$user = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role     = test_input($_POST["role"] ?? "");
    $username = test_input($_POST["username"] ?? "");
    $email    = test_input($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm  = $_POST["confirm_password"] ?? "";

    if ($role === "") {
        $roleErr = "Role is required";
    } elseif ($role !== "Donor" && $role !== "Receiver" && $role !== "Staff" && $role !== "Medical Officer") {
        $roleErr = "Invalid role";
    }

    if ($username === "") {
        $usernameErr = "Username is required";
    } elseif (!preg_match("/^[a-zA-Z][a-zA-Z0-9_]{4,11}$/", $username)) {
        $usernameErr = "5-12 characters, start with a letter, only letters, digits and _";
    }

    if ($email === "") {
        $emailErr = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format";
    }

    if ($password === "") {
        $passwordErr = "Password is required";
    } elseif (strlen($password) < 8) {
        $passwordErr = "At least 8 characters";
    } elseif (!preg_match("/[A-Z]/", $password)) {
        $passwordErr = "Add at least one uppercase letter";
    } elseif (!preg_match("/[a-z]/", $password)) {
        $passwordErr = "Add at least one lowercase letter";
    } elseif (!preg_match("/[0-9]/", $password)) {
        $passwordErr = "Add at least one digit";
    } elseif (!preg_match("/[^a-zA-Z0-9]/", $password)) {
        $passwordErr = "Add at least one special character";
    }

    if ($confirm === "") {
        $confirmErr = "Please confirm your password";
    } elseif ($confirm !== $password) {
        $confirmErr = "Passwords do not match";
    }

    if (!$roleErr && !$usernameErr && !$emailErr && !$passwordErr && !$confirmErr) {
        $user = new User($role, $username, $email);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Connect | Create Account</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

    <div class="container reverse">

        <div class="image-side"></div>

        <div class="form-side">

            <h3 class="brand">&#129656; Blood Bank</h3>

            <?php if ($user) { ?>

                <p class="small-text">Registration successful</p>
                <h1>Account <br>created <span class="arrow">&#8595;</span></h1>

                <ul class="summary">
                    <li>Username: <?php echo htmlspecialchars($user->username); ?></li>
                    <li>Email: <?php echo htmlspecialchars($user->email); ?></li>
                    <li>Registered as: <?php echo htmlspecialchars($user->role); ?></li>
                </ul>

                <p class="signin">Next step: <a href="login.html">Sign in</a></p>

            <?php } else { ?>

                <p class="small-text">Join Blood Connect &middot; * required field</p>
                <h1>Create new <br>account <span class="arrow">&#8595;</span></h1>

                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" novalidate>

                    <p class="role-title">Register as *</p>
                    <div class="roles">
                        <label class="role"><input type="radio" name="role" value="Donor"
                            <?php if ($role == "Donor") echo "checked"; ?>><span>Donor</span></label>
                        <label class="role"><input type="radio" name="role" value="Receiver"
                            <?php if ($role == "Receiver") echo "checked"; ?>><span>Receiver</span></label>
                        <label class="role"><input type="radio" name="role" value="Staff"
                            <?php if ($role == "Staff") echo "checked"; ?>><span>Staff</span></label>
                        <label class="role"><input type="radio" name="role" value="Medical Officer"
                            <?php if ($role == "Medical Officer") echo "checked"; ?>><span>Medical Officer</span></label>
                    </div>
                    <span class="error"><?php echo $roleErr; ?></span>

                    <div class="input-box">
                        <span class="icon">&#128100;</span>
                        <input type="text" name="username" placeholder="Username *"
                            value="<?php echo htmlspecialchars($username); ?>"
                            class="<?php echo $usernameErr ? "errorBorder" : ""; ?>">
                        <span class="error"><?php echo $usernameErr; ?></span>
                    </div>

                    <div class="input-box">
                        <span class="icon">&#9993;</span>
                        <input type="email" name="email" placeholder="Email Address *"
                            value="<?php echo htmlspecialchars($email); ?>"
                            class="<?php echo $emailErr ? "errorBorder" : ""; ?>">
                        <span class="error"><?php echo $emailErr; ?></span>
                    </div>

                    <div class="row">
                        <div class="input-box">
                            <span class="icon">&#128274;</span>
                            <input type="password" name="password" placeholder="Password *"
                                class="<?php echo $passwordErr ? "errorBorder" : ""; ?>">
                            <span class="error"><?php echo $passwordErr; ?></span>
                        </div>
                        <div class="input-box">
                            <span class="icon">&#128274;</span>
                            <input type="password" name="confirm_password" placeholder="Confirm Password *"
                                class="<?php echo $confirmErr ? "errorBorder" : ""; ?>">
                            <span class="error"><?php echo $confirmErr; ?></span>
                        </div>
                    </div>

                    <input type="submit" name="submit" value="Create Account" class="btn">

                </form>

                <p class="signin">Already have an account? <a href="login.html">Sign in</a></p>

            <?php } ?>

        </div>

    </div>

</body>
</html>
