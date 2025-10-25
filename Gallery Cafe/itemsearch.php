<?php
include 'connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Food Items | GALLERY VIEW</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
    background-color: #f8f9fa;
}

.container {
    max-width: 800px;
}

.search-bar {
    padding: 10px;
    background-color: #ffffff;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

.search-bar .form-control {
    border-radius: 0;
    border: 1px solid #ced4da;
}

.search-bar .btn-primary {
    border-radius: 0;
}

.table {
    margin-top: 20px;
}

.table thead th {
    background-color: #007bff;
    color: #ffffff;
}

.table tbody td {
    vertical-align: middle;
}

.table tbody td img {
    max-width: 100px;
}

.btn-secondary {
    margin-bottom: 20px;
}

</style>

</head>
<body>
<form action="" method="GET">     
    <div class="input-group mb-3"> <br>
        <input type="text" name="search" required value="<?php if(isset($_GET['search'])){ echo htmlspecialchars($_GET['search']); } ?>" class="form-control" placeholder="Search Food">
        <button type="submit" class="btn btn-primary">Search</button>
    </div>
</form>

<div class="col-md-12">
    <div class="card mt-4">
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Food Name</th>
                        <th>Food Type</th>
                        <th>Price</th>
                        <th>Image</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                if(isset($_GET['search'])) {
                    $filtervalues = mysqli_real_escape_string($conn, $_GET['search']);
                    $query = "SELECT * FROM food_item WHERE CONCAT(foodname, foodtype, price, image) LIKE '%$filtervalues%'";
                    $query_run = mysqli_query($conn, $query);

                    if(mysqli_num_rows($query_run) > 0) {
                        foreach($query_run as $items) {
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($items['foodname']); ?></td>
                                <td><?= htmlspecialchars($items['foodtype']); ?></td>
                                <td><?= htmlspecialchars($items['price']); ?></td>
                                <td><img src="uploads/<?= htmlspecialchars($items['image']); ?>" alt="<?= htmlspecialchars($items['foodname']); ?>" class="img-fluid" style="max-width: 100px;"></td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="4">No Record Found</td>
                        </tr>
                        <?php
                    }
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
