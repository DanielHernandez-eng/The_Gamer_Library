<?PHP
	session_start();
	$conex = mysqli_connect("localhost","root","LAvecina99","mx_tgl");
	mysqli_set_charset($conex, "utf8");
	$sql = "SELECT comentario FROM tbl_sugerencias";
	$ejec = mysqli_query($conex, $sql);
?>
<!DOCTYPE html>
<html>
	<head>
		<?php require 'Recursos/head.html' ?>
		<title>Descargas</title>
		<script type="text/javascript">
			function mensaje(){
				alert("Comentario Publicado correctamente");
			}
		</script>
	</head>
	<body>
		<?php require "Recursos/header.html"; ?>
		<section>
			
		<p class="texto_pagina">Aqui podras encontrar distintos juegos de distintas consolas que puedes descargar y utilizar mediante distintos emuladores ya existentes en la RED.</p>
		<h1 class="titulos">Roms de NES</h1>
		<table border= "5px" align= "center" bgcolor="gray">
			<tr>
				<th>Nombre del Juego</th>
				<th>Caratula</th>
				<th>Año de lanzamiento</th>
				<th>Extension del archivo</th>
				<th>Archivo</th>
			</tr>
			<tr>
				<th>Duck Hunt</th>
				<th><img src="Imagenes/Duck_Hunt_NES.webp"></th>
				<th>1984</th>
				<th>.NES</th>
				<th><button onclick="window.location.href='Archivos_Juegos/NES/Duck_Hunt.nes'">Descargar</button></th>
			</tr>
			<tr>
				<th>Contra</th>
				<th><img src="Imagenes/Contra.webp"></th>
				<th>1988</th>
				<th>.NES</th>
				<th><button onclick="window.location.href='Archivos_Juegos/NES/Contra.nes'">Descargar</button></th>
			</tr>
			<tr>
				<th>Super Mario Bros 2</th>
				<th><img src="Imagenes/Super_Mario_Bros._2.webp"></th>
				<th>1988</th>
				<th>.NES</th>
				<th><button onclick="window.location.href='Archivos_Juegos/NES/Super_Mario_Bros 2.nes'">Descargar</button></th>
			</tr>
			<tr>
				<th>Teenage Mutant Ninja Turtles</th>
				<th><img src="Imagenes/Teenage_Mutant_Ninja_Turtles.webp"></th>
				<th>1989</th>
				<th>.NES</th>
				<th><button onclick="window.location.href='Archivos_Juegos/NES/Teenage_Mutant_Ninja_Turtles.nes'">Descargar</button></th>
			</tr>
			<tr>
				<th>The Legend of zelda</th>
				<th><img src="Imagenes/The_Legend_of_Zelda.webp"></th>
				<th>1986</th>
				<th>.NES</th>
				<th><button onclick="window.location.href='Archivos_Juegos/NES/The_Legend_of_Zelda.nes'">Descargar</button></th>
			</tr>
		</table>
		<h1 class="titulos">Roms de SNES</h1>
		<table border= "5px" align= "center" bgcolor="#884EA0">
			<tr>
				<th>Nombre del Juego</th>
				<th>Caratula</th>
				<th>Año de lanzamiento</th>
				<th>Extension del archivo</th>
				<th>Archivo</th>
			</tr>
			<tr>
				<th>Street Figther 2: The new Challengers</th>
				<th><img src="Imagenes/ssf2_c.jpg"></th>
				<th>1993</th>
				<th>.SMC</th>
				<th><button onclick="window.location.href='Archivos_Juegos/SNES/Street Fighter_2-The_new_challengers.zip'">Descargar</button></th>
			</tr>
			<tr>
				<th>Sunset Riders</th>
				<th><img src="Imagenes/Sunset-Riders-SNES-EEUU.jpg"></th>
				<th>1991</th>
				<th>.SMC</th>
				<th><button onclick="window.location.href='Archivos_Juegos/SNES/Sunset_Riders_SNES.zip'">Descargar</button></th>
			</tr>
			<tr>
				<th>Top Gear</th>
				<th><img src="Imagenes/SNES_Top_Gear_cover_art.jpg"></th>
				<th>1992</th>
				<th>.SMC</th>
				<th><button onclick="window.location.href='Archivos_Juegos/SNES/Top_Gear.zip'">Descargar</button></th>
			</tr>
		</table>
		<h1 class="titulos">Roms de GBA</h1>
		<table border= "5px" align= "center" bgcolor="blue">
			<tr>
				<th>Nombre del Juego</th>
				<th>Caratula</th>
				<th>Año de lanzamiento</th>
				<th>Extension del archivo</th>
				<th>Archivo</th>
			</tr>
			<tr>
				<th>Castlevania: Harmony of Dissonance</th>
				<th><img src="Imagenes/CSTLV.jpg"></th>
				<th>2002</th>
				<th>.GBA</th>
				<th><button onclick="window.location.href='Archivos_Juegos/GBA/Castlevania-Harmony_Of_Dissonance.zip'">Descargar</button></th>
			</tr>
			<tr>
				<th>Contra Advance: The alien wars EX</th>
				<th><img src="Imagenes/cntr.jpg"></th>
				<th>2002</th>
				<th>.GBA</th>
				<th><button onclick="window.location.href='Archivos_Juegos/GBA/Contra_Advance-The_Alien_Wars_Ex.zip'">Descargar</button></th>
			</tr>
			<tr>
				<th>The legend of zelda: The minish cap</th>
				<th><img src="Imagenes/gba_zelda-minish-cap_caja.jpg"></th>
				<th>2004</th>
				<th>.GBA</th>
				<th><button onclick="window.location.href='Archivos_Juegos/GBA/The_legend_of_Zelda-The_Minish_Cap.zip'">Descargar</button></th>
			</tr>
			<tr>
				<th>Super Mario Advance 4</th>
				<th><img src="Imagenes/super Mario Advance 4-gameboy-advance.jpg"></th>
				<th>2003</th>
				<th>.GBA</th>
				<th><button onclick="window.location.href='Archivos_Juegos/GBA/Super_Mario_Advance_4.zip'">Descargar</button></th>
			</tr>
			<tr>
				<th>Pokemon Rojo Fuego</th>
				<th><img src="Imagenes/pkred.jpg"></th>
				<th>2004</th>
				<th>.GBA</th>
				<th><button onclick="window.location.href='Archivos_Juegos/GBA/Pokemon_Rojo_Fuego.zip'">Descargar</button></th>
			</tr>			
		</table>
		</section>
		<aside>
			<h2 align="center">Sugerencias:</h2>
			<form id="cuadro_sug" action="subir_comentario.php" method="post">
			<?PHP while($row=mysqli_fetch_assoc($ejec)) { ?>
				
				<div id="comentario"><?php echo $row["comentario"];?></div>
			<?PHP }?>
				<input type="text" name="txtsug" placeholder="¿Que juego deseas que subamos?">
				<button onclick="mensaje()">Enviar</button>
			</form>
		</aside>
		<footer>
			<!img class="imgfooter" src="Imagenes/pie.png">
			<hr>
			<small><p>👾🎮 Esta pagina fue desarollada unicamente con fines de entretenimiento © 2020.</p></small>
			<hr>
		</footer>
	</body>
</html>