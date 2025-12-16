<?php 
include "koneksi.php";
$id_todo = $_GET['id_todo'];
$sql = "SELECT * FROM todo WHERE id_todo='$id_todo'";
$query = mysqli_query($koneksi,$sql);
$data = mysqli_fetch_assoc($query);
$cat = mysqli_query($koneksi, "SELECT * FROM category");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="form.css">
</head>
<body>
    <div class="container">
    <form action="proses_edit.php" method="post">
        <input type="hidden" name="id_todo" value="<?php $data['id_todo']?>">
        <label for="title">Judul</label><br>
        <input type="text" name="title" value="<?php $data['title']?>"><br><br>
        <label for="description">Deskripsi</label><br>
        <input type="text" name="description" value="<?php $data['description']?>"><br><br>
        <label for="category">Kategori</label><br>
        <select name="category" onechange=>
            <option value="">Kategori</option>
            <?php while($k=mysqli_fetch_assoc($cat)){ ?>
            <option value="<?php $k['id_category']?>">
                <?php ($k['id_category'] == ($data['id_category'])) ? 'selected ' : '';?>>
                <?php ($k['category'])?>
            </option>
            <?php }?>
        </select><br><br>
        <label for="status">Status</label><br>
        <select name="status" >
            <option value="work" id="">work</option>
            <option value="other" id="">other</option>
        </select>
        <input type="submit" value="Simpan">
    </form>
</div>
</body>
</html>