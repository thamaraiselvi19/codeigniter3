<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
     <style>
        #back{
            background-color: #f4f6f8;
        }
          #form{
            width:600px;
            height:480px;
            background-color:plum;
            border: 2px solid black;
            border-radius: 25px;
            padding: 30px;
            margin-top: 70px;
          }
          #form input{
            width: 350px;
            height: 40px;
            border: none;
            background-color:powderblue;
            border-bottom: black !important;
            border-radius: 20px;
          }
          .forget
          {
            text-decoration:none;
            color: blue !important;
          }
          h1{
            color:navy;
            font-family: sans-serif;
            margin-bottom: 20px;
          }
          
     </style>
</head>
<body id="back">
    <?php
        echo validation_errors();
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <center>
    <div id="form">
        <h1><b>REGISTRATION FORM</b></h1>
        <form method="post" action="<?= site_url('register_form') ?>" class="form-group">
           <div class="name">
            <label><b>NAME </b></label>
            <input name="user_name" type="text" placeholder="Ener name" class="form-control" required><br><br>
           </div>
           <div class="email">
            <label><b>EMAIL </b></label>
            <input name="user_email" type="email" placeholder="Enter email" class="form-control" required><br><br>
           </div>
           <div class="password">
            <label><b>PASSWORD </b></label>
            <input name="user_password" type="password" placeholder="enter password" class="form-control" required> 
           </div>
           <div class="submit">
            <input name="submit" type="submit" value="Register" class="btn  m-4" style="width:100px ; background-color:black; color:#f4f6f8;" required >
           </div>
        </form>
    </div>
    </center>
</body>
</html>