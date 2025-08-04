<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
      <style>
        #form input{
          width:300px;
          height:35px;
          background-color:wheat;
          border-radius: 10px;
          border: none;
        }
        #form{
            background-color: black;
            height:400px;
            width: 500px;
            margin-top:50px;
            padding: 10px;
            border-radius: 20px;
            box-shadow:20p 20px 20px rgba(red, green, blue, alpha);
        }
        #form label{
            color: violet;
        }
        h1{
            color:violet;
        }
        .submit input
        {
            background-color: violet !important;
            color: black !important;
        }
        a{
            text-decoration: none;
        }
        #back{
            background-color: gray;
        }
        #reg
        {
            display: flex;
            align-items: end;
            justify-content: end;
            margin-top:30px;
            margin-right:70px;
         
        }

    </style>
</head>
<body id="back">
    <?php
        echo validation_errors();
    ?>
   <?php if (!empty($message)) : ?>
    <div class="alert alert-info"><?= $message; ?></div>
<?php endif; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
     <div id="reg">
            <button style="background-color:orange; color:black; border-radius:15px; font-size:15px;" class="btn p-2 mx-3"><a href="<?= base_url('register')  ?>">Signup</a></button>
             <button style="background-color:orange; color:blue; border-radius:15px; font-size:15px;"  class="btn p-2"><a href="<?= base_url('Todo/logout')  ?>">Logout</a></button>
        </div>
    <center>
    <div id="form">
        <h1><b>LOGIN FORM</b></h1>
        <form method="post" action="<?= site_url('login_form') ?>" class="form-group">
           <div class="email">
            <label><b>EMAIL </b></label>
            <input name="user_email" type="email" placeholder="Enter email" class="form-control" required><br><br>
           </div>
           <div class="password">
            <label><b>PASSWORD </b></label>
            <input name="user_password" type="password" placeholder="enter password" class="form-control" required> 
           </div>
           <div class="submit">
            <input name="submit" type="submit" value="Login" class="btn  m-4" style="width:100px ; background-color:black; color:#f4f6f8;" required >
           </div>
           <div>
            <a href="" class="forget"><b>Forget password<b></a></span>
           </div>
        </form>
    </div>
    </center>
</body>
</html>