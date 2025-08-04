<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
     <style>
        #form input
        {
          width:400px;
          height:60px;
          border:2px solid black;
          margin-top:20px;
        }
        h1{
            color:blue;
        }
         #back{
            margin: 30px;
         }
    </style>
</head>
<body id="back">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <center>
    <div id="form">
        <h1><b>ADD PAGE</b></h1>
        <form method="post" action="<?= site_url('add_form') ?>" class="form-group">
           <div>
            <label><b>ITEM </b></label>
            <input name="item" type="text" placeholder="Enter item" class="form-control" required><br><br>
           </div>
           <div>
            <label><b>QUANTITY</b></label>
            <input name="quantity" type="text" placeholder="enter quantity" class="form-control" required> 
           </div>
           <div class="submit">
            <input name="submit" type="submit" value="ADD" class="btn  m-4" style="width:100px ; background-color:blue; color:#f4f6f8;" required >
           </div>
        </form>
    </div>
    </center>
</body>
</html>