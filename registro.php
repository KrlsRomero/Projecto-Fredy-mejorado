<?php
$servername = "sql210.infinityfree.com";
$database = "if0_37239381_sistemas";
$username = "if0_37239381";
$password = "bnSdZiSZhg";
// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);
// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully";
    
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];
	$mensaje = $_POST["mensaje"];
 // Captura más campos si es necesario

    $sql = "INSERT INTO registro (nombre, correo, mensaje) 
	VALUES ('$nombre', '$correo', '$mensaje')";
    
    if (mysqli_query($conn, $sql)) {
        echo '<script> alert ("Gracias por su registro");</script>';
	    echo '<script type="text/javascript">
	    window.location="index.html";
	    </script>';
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
mysqli_close($conn);
    
?>
