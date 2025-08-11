<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    
</body>
</html>
<?php
session_start();
session_unset();
session_destroy();
?>



<script>
Swal.fire({
        position: 'center',
        icon: 'success',
        title: 'خرید موفقیت آمیز بود',
        showConfirmButton: false,
        timer: 1500
    }).then(() => {
    location.replace("menu.php")
});
</script>