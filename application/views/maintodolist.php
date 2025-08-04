<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <style>
        #table {
            width: 75rem !important;
            margin: 50px;
            border: 2px solid rebeccapurple;
            background-color: palevioletred;
            color: black;
            padding: 20px;
        }

        h1 {
            color:black;
            margin-bottom: 40px;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
            font-weight: bolder;
        }

        #reg {
            display: flex;
            align-items: end;
            justify-content: end;
            margin-right: 70px;
        }

        a {
            text-decoration: none;
        }
        button
        {
            margin-top: 30px;
        }
        #back{
            background-color:gainsboro;
        }
        .hide{
            display: none;
        }
    </style>
</head>

<body id="back">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <table class="table" id="table">
        <div id="reg">
            <button style="background-color:orange; color:blue; border-radius:15px; font-size:15px;" class="btn p-2 "><a href="<?= site_url('logout')  ?>">Logout</a></button>
        </div>
        <center>
            <h1>TODO-LIST PAGE</h1>
            <a class="btn btn-success" href="<?= base_url('add') ?>">ADD</a>
        </center>
        <thead>
            <tr>
                <th>ID</th>
                <th>ITEM</th>
                <th>QUANTITY</th>
                <th>DONE</th>
                <th>EDIT</th>
                <th>DELETE</th>
            </tr>
        </thead>
        <tbody>
            <?php
             $i=1;
                 foreach ($getting as $row):
            ?>
                <tr>
                    <td><?= $i; ?></td>
                    <td><?= $row->item; ?></td>
                    <td><?= $row->quantity; ?></td>
                    <td>
                        <a href="<?= base_url('markusdone?id=' . $row->id) ?>" style="color:blue;" >
                            <?php if($row->user_status==1): ?>done
                            <?php  else: ?>markusdone
                            <?php endif; ?>
                        </a>

                    </td>
                    <td><a href="<?= base_url('Todo/edit?id=' . $row->id) ?>" class="btn btn-primary">Edit</a></td>
                    <td><a class="btn btn-danger" href="<?= base_url('Todo/delete?id=' . $row->id) ?>">DELETE</a></td>

                </tr>
            <?php 
            $i++;
            endforeach;
            ?>
            
        </tbody>


    </table>

</body>

</html>