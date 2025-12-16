<?php 
include "koneksi.php";
$cat = mysqli_query($koneksi, "SELECT * FROM category");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="index.php">Kembali</a>
    <form action="proses_tambah.php" method="post">
        <label for="title">Judul</label><br>
        <input type="text" name="title" ><br><br>
        <label for="description">Deskripsi</label><br>
        <textarea name="description" id="" rows="3"></textarea><br>
        <label for="category">Kategori</label><br>
        <select name="category" onchange="this.from.submit()";>
            <option value="">Kategori</option>
            <?php while($k=mysqli_fetch_assoc($cat)){ ?>
            <option value="<?php $k['id_category']?>">
                <?php ($k['id_category'] == ($k['id_category'])) ? 'selected ' : ''?>>
                <?php ($k['category'])?>
            </option>
            <?php }?>
        </select><br><br>
        <label for="status">Status</label><br>
        <select name="status" >
            <option value="<?php $data['status']?>" id="1">work</option>
            <option value="<?php $data['status']?>" id="2">other</option>
        </select><br>
        <input type="submit" value="Simpan">
    </form>
</body>
</html>