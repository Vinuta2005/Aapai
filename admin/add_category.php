<?php require_once __DIR__ . '/guard.php'; ?><?php
include "../php/config.php";


if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

/* ADD CATEGORY */
if(isset($_POST['add'])){
    $name = $_POST['category_name'];
    $icon = $_POST['icon'];

    mysqli_query($conn,
    "INSERT INTO categories(category_name, icon)
    VALUES('$name','$icon')");

    echo "<script>alert('Category Added');</script>";
}

/* DELETE */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM categories WHERE id=$id");
    header("Location: add_category.php");
}

/* EDIT */
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['category_name'];
    $icon = $_POST['icon'];

    mysqli_query($conn,
    "UPDATE categories 
    SET category_name='$name', icon='$icon'
    WHERE id=$id");

    echo "<script>alert('Updated');</script>";
}

/* FETCH FOR EDIT */
$editData = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $res = mysqli_query($conn,"SELECT * FROM categories WHERE id=$id");
    $editData = mysqli_fetch_assoc($res);
}

$categories = mysqli_query($conn,"SELECT * FROM categories ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Category Manager</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
margin:0;
font-family:Poppins;
background:#f3f6fb;
display:flex;
justify-content:center;
padding:40px;
}

.container{
width:800px;
}

.card{
background:#fff;
padding:25px;
border-radius:20px;
box-shadow:0 10px 30px rgba(0,0,0,0.08);
margin-bottom:25px;
}

h2{
margin-bottom:15px;
color:#111827;
}

/* INPUT */
input{
width:100%;
padding:12px;
margin:8px 0;
border:1px solid #ddd;
border-radius:10px;
}

/* BUTTON */
button{
padding:12px 18px;
border:none;
border-radius:10px;
cursor:pointer;
font-weight:600;
background:#2563eb;
color:#fff;
}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
background:#fff;
border-radius:15px;
overflow:hidden;
}

th{
background:#2563eb;
color:#fff;
padding:12px;
text-align:left;
}

td{
padding:12px;
border-bottom:1px solid #eee;
}

/* ACTION BUTTONS */
a{
text-decoration:none;
padding:6px 10px;
border-radius:8px;
font-size:13px;
font-weight:600;
}

.edit{
background:#f59e0b;
color:#fff;
}

.delete{
background:#ef4444;
color:#fff;
}

/* ICON PREVIEW */
.icon-box{
font-size:20px;
color:#2563eb;
}

</style>

</head>

<body>

<div class="container">

<!-- ADD / EDIT FORM -->
<div class="card">

<h2>
<?= $editData ? "Edit Category" : "Add Category" ?>
</h2>

<form method="POST">

<?php if($editData){ ?>
<input type="hidden" name="id" value="<?= $editData['id'] ?>">
<?php } ?>

<input type="text"
name="category_name"
placeholder="Category Name"
value="<?= $editData['category_name'] ?? '' ?>"
required>

<input type="text"
name="icon"
placeholder="FontAwesome Icon (e.g fa-broom)"
value="<?= $editData['icon'] ?? '' ?>"
required>

<button name="<?= $editData ? 'update' : 'add' ?>">
<?= $editData ? "Update" : "Add" ?>
</button>

</form>

</div>

<!-- CATEGORY LIST -->
<div class="card">

<h2>All Categories</h2>

<table>

<tr>
<th>Icon</th>
<th>Name</th>
<th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($categories)){ ?>

<tr>

<td class="icon-box">
<i class="fa-solid <?= $row['icon'] ?>"></i>
</td>

<td>
<?= $row['category_name'] ?>
</td>

<td>

<a class="edit"
href="?edit=<?= $row['id'] ?>">
Edit
</a>

<a class="delete"
href="?delete=<?= $row['id'] ?>"
onclick="return confirm('Delete?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>
