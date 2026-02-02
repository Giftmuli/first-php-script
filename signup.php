<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
</head>
<body>
    <h1>Sign Up Page</h1>
    <form method="post">
        <div>Username: <input type="text" name="username"></div>
        <div>Password: <input type="password" name="password"></div>
        <div>Fullname: <input type="text" name="fullname"></div>
        <div>Usertype: <select name="usertype">
                         <option value="admin">Admin</option>
                         <option value="user">User</option>
                         </select> </div>
    <div>
        <input type="Submit" name="save" value="Save">
    </div>
    </form>
</body>
</html>