<?php 
include "koneksi.php";
include "header.php";

$sql = "SELECT todo.*,category.category as nama_category
        from todo 
        join category on todo.id_category=category.id_category";

$cat = mysqli_query($koneksi, "SELECT * FROM category");

$filter_kategori = isset($_GET['category']) ? $_GET['category'] :'';

if(!empty($filter_kategori)){
    $sql .= "AND todo.id_category = '$filter_kategori'";
}

$query = mysqli_query($koneksi,$sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            background-color: #3333;
            font-family: sans-serif;
        }
        .card{
            padding: 20px;
            justify-content: center;
            
        }
        .form-1{
            padding: 10px;
            align-items: center;
            justify-items: center;
            max-width: 250px;
            border-radius: 20px;
            background-color: #ffff;
        }
        label{
            font-size: 12px;
            font-weight: bolder;
        }
        input{
            border: #ffff;
        }
        textarea{
            border: #ffff;
        }
        .edit{
            color: #ffff;
            text-decoration: none;
            background-color: cornflowerblue;
            padding: 5px;
            border-radius: 15px;
        }
        .hapus{
            color: #ffff;
            text-decoration: none;
            background-color: crimson;
            padding: 5px;
            border-radius: 15px;
        }
    </style>
</head>
<body>
    <form method="GET">
        <select name="category" onchange="this.from.submit()">
            <option value="">Pilih Kategori</option>
            <?php while($k=mysqli_fetch_assoc($cat)){ ?>
            <option value="<?php $k['id_category'];?>">
                <?php ($filter_kategori == $k['id_category']) ? '' : '' ;?>
                <?php $k['category']?>
            </option>
            <?php }?>
        </select>
    </form>
    <a href="tambah.php">tambah</a>
        <?php while($row=mysqli_fetch_assoc($query)){?>
    <form method="get" class="card"><br>
        <div class="form-1">
            <label for="title"></label>
            <input type="text" name="title" value="<?=$row['title'];?>" readonly><br>
            <label for="description"></label>
            <textarea name="description" rows="2" readonly><?=$row['description'];?></textarea><br>
            <label for="">Kategori</label>
            <input type="text" name="category" value="<?=$row['nama_category'];?>"><br>
            <label for="status">Status</label>
            <input type="text" name="status" value="<?=$row['status'];?>" readonly><br><br>
            <a class="edit" href="edit.php?id_todo=<?=$row['id_todo'];?>">Edit</a>
            <a class="hapus" href="hapus.php?id_todo=<?=$row['id_todo'];?>">Hapus</a>
        </div>
    </form>
        <?php }?>
</body>
</html>