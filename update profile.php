<!DOCTYPE html>
<html>

<head>
    <?php include 'head.php' ?>
    <title>Update user</title>
</head>

<body>
    <div class="main-div">
        <?php include 'aside.php' ?>
        <div class="update-profile">
            <div class="form container">
                <h3>Update Profile</h3>
                <form name="update_profile_form" method="POST" action='' >
                    <input type="text" name="username" placeholder="Enter username" required/>
                    <input type="password" name="old_password" placeholder="Type old password" required/>
                    <input type="password" name="new_password" placeholder="Type new password" required/>
                    <input type="password" name="confarm_password" placeholder="Confarm password" required/>
                    <input type="submit" value='Update'/>
                </form>
            </div>
        </div>
    </div>

</body>

</html>