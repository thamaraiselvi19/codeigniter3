<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        h1{
            color:rebeccapurple;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
            font-size: 70px;
            font-weight: bold;
            margin:100px;
        }
        body{
            background-color: violet;
        }
        a{
            text-decoration: none;
            color:white;
        }
        button{
            background-color:black;
            border: 1px solid black;
            border-radius: 10px;
            width: 110px;
            height:40px;
        }
        h3{
            color: red;
        }
    </style>
</head>
<body>
    <center>
        <h1>REGISTRATION SUCCESSFUL</h1><br><br>
        <h3>After Register Goto Login Page</h3><br>
        <button><a href="<?= site_url('login') ?>">LOGIN</a></button>
    </center>
</body>
</html>