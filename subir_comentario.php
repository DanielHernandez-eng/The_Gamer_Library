<?PHP
	$comentario = $_POST["txtsug"];
	session_start();
	$conex = mysqli_connect("localhost","root","LAvecina99","mx_tgl");
	mysqli_set_charset($conex, "utf8");
	$sql = "INSERT INTO tbl_sugerencias (id_comentario, comentario) VALUES (NULL, '".$comentario."')";
	$ejec = mysqli_query($conex, $sql);
	header("Location: Downloads.php");
?>