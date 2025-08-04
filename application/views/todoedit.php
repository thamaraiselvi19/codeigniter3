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
            color:green;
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
        <h1><b>EDIT PAGE</b></h1>
        <form method="post" action="<?= site_url('edit_row') ?>" class="form-group">
          <input type="hidden" name="id" value="<?= $row->id ?>">

           <div>
            <label><b>ITEM </b></label>
            <input name="item" type="text" placeholder="Enter item" class="form-control" value="<?= $row->item; ?>"><br><br>
           </div>
           <div>
            <label><b>QUANTITY</b></label>
            <input name="quantity" type="text" placeholder="enter quantity" class="form-control" value="<?= $row->quantity; ?>"> 
           </div>
           <div class="submit">
            <input name="submit" type="submit" value="EDIT" class="btn  m-4" style="width:100px ; background-color:green; color:#f4f6f8;"  >
           </div>
           
        </form>
    </div>
    </center>
</body>
</html>