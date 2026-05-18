<!DOCTYPE html>
<html>
<head>
    <title>Konversi Berat</title>
</head>
<body>

<div class="container">
    <h2>Program Konversi Gram ke Kilogram</h2>

    <form method="post">
        Masukkan Berat dalam Gram :
        <input type="number" name="gram">
        <input type="submit" value="Konversi">
    </form>

    <?php
    if(isset($_POST['gram'])) {

        $gram = $_POST['gram'];

        $kilogram = $gram / 1000;

        echo "<h3>Hasil Konversi :</h3>";
        echo $gram . " g = " . $kilogram . " kg";
    }
    ?>

</body>
</html>

<style>
    body {
    font-family: Arial, sans-serif;
    background: linear-gradient(to left, #1d549cff, #ffffff);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    }
    
    .container{
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    width: 400px;
    text-align: center;
    }

    h2 {
        color: #333;
    }

    form {
        margin-top: 20px;
    }

    input[type="number"] {
        padding: 5px;
        margin-right: 10px;
    }

    input[type="submit"] {
        padding: 5px 10px;
        background-color: #4CAF50;
        color: white;
        border: none;
        cursor: pointer;
    }

    input[type="submit"]:hover {
        background-color: #45a049;
    }
</style>