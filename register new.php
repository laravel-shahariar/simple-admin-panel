<!DOCTYPE html>
<html>

<head>
    <?php include 'head.php' ?>
    <title>Resgister user</title>
</head>

<body>
    <div class="main-div">
        <?php include 'aside.php' ?>
        <div class="registration">
            <div class="form container">
                <h3>Register New</h3>
                <form name="registration_form" method="POST" action='' >
                    <input type="text" name="username" placeholder="Enter username" required/>
                    <input type="password" name="password" placeholder="Type password" required/>
                    <input type="password" name="confarm_password" placeholder="Confarm password" required/>
                    <input type="submit" value='Register'/>
                </form>
            </div>
        </div>
    </div>

</body>

</html>