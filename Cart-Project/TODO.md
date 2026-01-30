# TODO: Fix Undefined Array Key "image" Error

- [ ] Update views/product/create.php to add enctype="multipart/form-data" to the form
- [ ] Update App/Controllers/ProductController.php to properly handle $_FILES['image'] and call uploadFile
- [ ] Implement ManageFile::uploadFile in App/Traits/ManageFile.php to upload the file and return the path
- [ ] Update App/Product.php create method to use the uploaded image path
