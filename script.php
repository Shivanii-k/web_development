<?php
include("config/db.php");

$query = "";

if(isset($_GET['query'])){
    $query = trim($_GET['query']);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Search Results - Martigo</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    font-family:'Poppins', sans-serif;
    background:#f4f8f5;
}

.container{
    width:90%;
    margin:40px auto;
}

.products{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(220px,1fr));
    gap:20px;
}

.card{
    background:#fff;
    padding:15px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
    text-align:center;
}

.card img{
    width:100%;
    height:180px;
    object-fit:contain;
}

.price{
    color:#2e7d32;
    font-weight:600;
}
</style>
</head>
<body>

<div class="container">

<h2>Search Results for "<?php echo htmlspecialchars($query); ?>"</h2>

<div class="products">

<?php

if($query != ""){

    $search = mysqli_real_escape_string($conn, $query);

    // Normal LIKE search
   
    $sql = "SELECT * FROM products 
        WHERE LOWER(product_name) LIKE LOWER('%$search%')";


    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){

        while($row = mysqli_fetch_assoc($result)){
?>

        <div class="card">
            <img src="image/<?php echo $row['product_image']; ?>">
            <h4><?php echo $row['product_name']; ?></h4>
            <div class="price">₹<?php echo $row['price']; ?></div>
        </div>

<?php
        }

    } else {

        // Fuzzy search
        $all = mysqli_query($conn,"SELECT * FROM products");
        $found = false;

        while($row = mysqli_fetch_assoc($all)){

            $product_words = explode(" ", strtolower($row['product_name']));

            foreach($product_words as $word){

                similar_text(strtolower($search), $word, $percent);

                if($percent > 60){

                    $found = true;
?>
        <div class="card">
            <img src="image/<?php echo $row['product_image']; ?>">
            <h4><?php echo $row['product_name']; ?></h4>
            <div class="price">₹<?php echo $row['price']; ?></div>
        </div>
<?php
                    break;
                }
            }
        }

        if(!$found){
            echo "<p>No similar products found.</p>";
        }
    }

} else {
    echo "<p>Please enter a search term.</p>";
}
?>

</div>
</div>

</body>
</html>
