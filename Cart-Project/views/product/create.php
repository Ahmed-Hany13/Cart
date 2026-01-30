<?php require_once __DIR__ ."/../layouts/header.php"; ?>

<form action="index.php?page=store-product" method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        <label for="name" class="form-label">Product Name:</label>
        <input type="text" id="name" name="name" class="form-control">
    </div>
    <div class="mb-3">
        <label for="price" class="form-label">Price:</label>
        <input type="number" id="price" name="price" class="form-control">
    </div>
    <div class="mb-3">
        <label for="image">Upload Image:</label><br>
        <input type="file" id="image" name="image" multiple><br><br>
    </div>

    <button type="submit" class="btn btn-success">Add</button>
</form>

