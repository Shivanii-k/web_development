<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$admin_name = $_SESSION['admin_name'] ?? "Admin";
$edit_id="";
$edit_name="";
$edit_image="";

/* ADD CATEGORY */
if(isset($_POST['add'])){
    $name = mysqli_real_escape_string($conn,$_POST['category_name']);

    $image = $_FILES['category_image']['name'];
    $temp = $_FILES['category_image']['tmp_name'];
    $folder = "../image/".$image;
move_uploaded_file($temp,$folder);


    mysqli_query($conn,"INSERT INTO categories(category_name,category_image) 
    VALUES('$name','$image')");
}

/* DELETE */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    $get_img = mysqli_query($conn,"SELECT category_image FROM categories WHERE id='$id'");
    $img_row = mysqli_fetch_assoc($get_img);
    if(file_exists("../image/".$img_row['category_image'])){
        unlink("../image/".$img_row['category_image']);
    }

    mysqli_query($conn,"DELETE FROM categories WHERE id='$id'");
}

if(isset($_GET['edit'])){
    $edit_id=$_GET['edit'];
    $result_edit=mysqli_query($conn,"SELECT * FROM categories WHERE id='$edit_id'");
    $row_edit=mysqli_fetch_assoc($result_edit);
    $edit_name=$row_edit['category_name'];
    $edit_image=$row_edit['category_image'];
}

/* UPDATE */
if(isset($_POST['update'])){
    $id=$_POST['edit_id'];
    $name=mysqli_real_escape_string($conn,$_POST['category_name']);

    if($_FILES['category_image']['name']!=""){
        $image=$_FILES['category_image']['name'];
        $temp=$_FILES['category_image']['tmp_name'];
        move_uploaded_file($temp,"../image/".$image);

        mysqli_query($conn,"UPDATE categories 
        SET category_name='$name', category_image='$image' 
        WHERE id='$id'");
    } else {
        mysqli_query($conn,"UPDATE categories 
        SET category_name='$name' 
        WHERE id='$id'");
    }
}

$result=mysqli_query($conn,"SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Categories</title>
<style>
body{margin:0;font-family:'Segoe UI';background:#f1f8f4;}
.navbar{height:65px;background:#2e7d32;color:#fff;
display:flex;justify-content:space-between;
align-items:center;padding:0 30px;}
.wrapper{display:flex;}
.sidebar{width:230px;background:#1b5e20;
min-height:calc(100vh - 65px);padding-top:20px;}
.sidebar a{display:block;padding:14px 20px;color:#fff;text-decoration:none;}
.sidebar a:hover{background:#2e7d32;}
.main{flex:1;padding:40px;}
h2{color:#2e7d32;}

.form-box{
background:#fff;padding:20px;border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.05);
margin-bottom:30px;
}

input[type="text"],input[type="file"]{
padding:10px;margin-bottom:10px;
border:1px solid #ccc;border-radius:6px;width:250px;
}

button{
padding:10px 15px;border:none;
border-radius:6px;cursor:pointer;color:#fff;
}

.add-btn{background:#2e7d32;}
.update-btn{background:#1565c0;}
.delete-btn{background:#c62828;padding:5px 10px;
color:#fff;text-decoration:none;border-radius:5px;}
.edit-btn{background:#1565c0;padding:5px 10px;
color:#fff;text-decoration:none;border-radius:5px;}

table{
width:100%;background:#fff;border-collapse:collapse;
border-radius:10px;overflow:hidden;
box-shadow:0 5px 15px rgba(0,0,0,0.05);
}
th{background:#2e7d32;color:#fff;padding:12px;}
td{padding:12px;text-align:center;border-bottom:1px solid #eee;}

img{width:60px;height:60px;border-radius:8px;object-fit:cover;}

</style>
</head>
<body>

<div class="navbar">
<h3>🌿 Martigo Admin</h3>
<div>Welcome <?php echo $admin_name; ?></div>
</div>

<div class="wrapper">

<div class="sidebar">
<a href="dashboard.php">Dashboard</a>
<a href="categories.php">Categories</a>
<a href="brands.php">Brands</a>
<a href="products.php">Products</a>
<a href="contact_messages.php">Messages</a>
<a href="admin_feedback.php">Customer Feedback</a>
<a href="orders.php">Orders</a>
<a href="logout.php">Logout</a>
</div>

<div class="main">
<h2>Manage Categories</h2>

<div class="form-box">
<form method="POST" enctype="multipart/form-data">

<input type="text" name="category_name"
value="<?php echo $edit_name; ?>"
placeholder="Enter Category Name" required><br>

<input type="file" name="category_image" <?php echo ($edit_id=="")?"required":""; ?>><br>

<?php if($edit_id==""){ ?>
<button type="submit" name="add" class="add-btn">Add Category</button>
<?php } else { ?>
<input type="hidden" name="edit_id" value="<?php echo $edit_id; ?>">
<button type="submit" name="update" class="update-btn">Update Category</button>
<?php } ?>

</form>
</div>

<table>
<tr>
<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td>
<?php if($row['category_image']!=""){ ?>
<img src="../image/<?php echo $row['category_image']; ?>">
<?php } ?>
</td>
<td><?php echo $row['category_name']; ?></td>
<td>
<a href="?edit=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>
<a href="?delete=<?php echo $row['id']; ?>" class="delete-btn">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</div>
</div>
</body>
</html>
