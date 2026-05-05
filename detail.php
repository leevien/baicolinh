<?php include 'db.php'; ?>

<?php
$id = $_GET['id'];
$sql = "SELECT * FROM t_food WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Chi tiết</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
        }

        .box {
            width: 400px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        img {
            width: 100%;
            border-radius: 10px;
        }

        .price {
            color: red;
            font-size: 20px;
            font-weight: bold;
        }

        .btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 15px;
            background: #ff6600;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="box">
    <img src="images/<?php echo $row['image']; ?>">

    <h2><?php echo $row['name']; ?></h2>

    <p>
        <?php 
        if($row['category'] == "hoaqua"){
            echo "🍎 Hoa quả";
        } else {
            echo "🥬 Thực phẩm";
        }
        ?>
    </p>

    <p class="price"><?php echo $row['price']; ?> đ</p>

    <p><?php echo $row['description']; ?></p>

    <a class="btn" href="baikt1.php">⬅ Quay lại</a>
</div>

</body>
</html>