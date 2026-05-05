<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Food Store</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
            margin: 0;
        }

        header {
            background: #ff6600;
            color: white;
            padding: 15px;
            text-align: center;
        }

        .menu {
            text-align: center;
            margin: 20px;
        }

        .menu a {
            padding: 10px 15px;
            margin: 5px;
            background: white;
            border-radius: 5px;
            text-decoration: none;
            color: black;
            border: 1px solid #ddd;
        }

        .menu a:hover {
            background: #ff6600;
            color: white;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        .card {
            background: white;
            width: 220px;
            margin: 10px;
            padding: 10px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            text-align: center;
        }

        .card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
        }

        .price {
            color: red;
            font-weight: bold;
        }

        .btn {
            display: inline-block;
            padding: 5px 10px;
            background: #ff6600;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn:hover {
            background: #cc5200;
        }
    </style>
</head>
<body>

<header>
    <h2>🍔 Food Store</h2>
</header>

<div class="menu">
    <a href="?cat=hoaqua">Hoa quả</a>
    <a href="?cat=rau">Thực phẩm</a>
    <a href="?">Tất cả</a>
</div>

<div class="container">

<?php
$cat = isset($_GET['cat']) ? $_GET['cat'] : "";

if($cat != ""){
    $sql = "SELECT * FROM t_food WHERE category='$cat'";
} else {
    $sql = "SELECT * FROM t_food";
}

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)){
?>
    <div class="card">
        <img src="images/<?php echo $row['image']; ?>">
        <h3><?php echo $row['name']; ?></h3>
        <p class="price"><?php echo $row['price']; ?> đ</p>
        <a class="btn" href="detail.php?id=<?php echo $row['id']; ?>">Chi tiết</a>
    </div>
<?php } ?>

</div>

<div style="text-align:center; margin:20px;">
    <a class="btn" href="add.php">➕ Thêm sản phẩm</a>
</div>

</body>
</html>