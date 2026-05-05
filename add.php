<?php include 'db.php'; ?>

<?php
$error = "";

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    if($name == "" || $price == "" || $category == ""){
        $error = "Không được để trống!";
    } else {
        $sql = "INSERT INTO t_food(name, price, category) 
                VALUES('$name','$price','$category')";
        mysqli_query($conn, $sql);
        header("Location: baikt1.php");
    }
}
?>

<h2>Thêm sản phẩm</h2>

<p style="color:red;"><?php echo $error; ?></p>

<form method="post">
    Tên: <input type="text" name="name"><br><br>
    Giá: <input type="number" name="price"><br><br>

    Loại:
    <select name="category">
        <option value="">--Chọn--</option>
        <option value="hoaqua">Hoa quả</option>
        <option value="rau">Thực phẩm</option>
    </select>

    <br><br>
    <button name="submit">Thêm</button>
</form>