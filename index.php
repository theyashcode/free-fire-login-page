    <!DOCTYPE html>
    <html lang="en">
    <head>
    <meta charset="UTF-8">
    <title>Free Fire Login</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom, #000000, #1a1a1a);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
        }

        .login-box {
            background: #111;
            padding: 30px;
            width: 320px;
            border-radius: 10px;
            box-shadow: 0 0 20px #ff9900;
            text-align: center;
        }

        .login-box h1 {
            color: #ff9900;
            margin-bottom: 20px;
            letter-spacing: 2px;
        }

        .login-box input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 5px;
            outline: none;
        }

        .login-box input[type="text"],
        .login-box input[type="password"] {
            background: #222;
            color: white;
        }

        .login-box button {
            width: 100%;
            padding: 12px;
            background: #ff9900;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        .login-box button:hover {
            background: #e68a00;
        }

        .login-box p {
            margin-top: 15px;
            font-size: 14px;
            color: #ccc;
        }
    </style>
    </head>
    <body>

    <div class="login-box">
        <h1>FREE FIRE</h1>
        <form method="post">
            <input type="text" name="name" id="name" placeholder="Username / Email" required>
            <input type="password"  name="pas" id="pas" placeholder="Password" required>
            <button type="submit" name ="submit"> LOGIN</button>
        </form>
        <p>© Garena Free Fire (Demo Page)</p>
    </div>

    </body>
    </html>


    <?php
    $server = 'localhost' ;
    $username = 'root' ;
    $password = '';
    $database = 'login' ;


    $con =  mysqli_connect($server , $username ,$password ,$database) ;
    if(isset($_POST['submit'])){
        $name = $_POST['name'] ;
        $pas = $_POST['pas'] ;

        mysqli_query($con , "INSERT INTO login(name , pas) VALUES ('$name' , '$pas' )") ;

    }

    ?>
