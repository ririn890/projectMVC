<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test php</title>
</head>
<body>
    <?php
        include "db.php";
        $query = "SELECT * FROM products";
        $db = $connection->query($query);
    ?>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>NAMA TOKO</th>
            <th>HARGA</th>
            <th>STOCK</th>
            <th>JENIS ROTI</th>
        </tr>
        <?php while ($data = mysqli_fetch_assoc($db)) { ?>
            <tr>
                <td><?php echo $data["id"]; ?></td>
                <td><?php echo $data["nama toko"]; ?></td>
                <td><?php echo $data["harga"]; ?><td>
                <td><?php echo $data["stock"]; ?><td>
                <td><?php echo $data["jenis roti"]; ?><td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
