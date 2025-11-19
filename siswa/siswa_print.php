<style type="text/css">body {width: 100%;} </style> 
<body OnLoad="window.print()" OnFocus="window.close()"> 
<?php
include "../konmysqli.php";
echo"<link href='../ypathcss/$css' rel='stylesheet' type='text/css' />";
$YPATH="../ypathfile/";
$pk="";
$field="status";
$TB=$tbsiswa;
$item="Siswa";

  $sql="select * from `$TB` order by `$field` asc";
  if(isset($_GET["pk"])){
	$pk=$_GET["pk"];
		$sql="select * from `$TB` where `$field`='$pk' order by `$field` asc";
  }

  echo "<h3><center>Laporan Data $item $pk</h3>";
  ?>

<table width="98%" border="0">
  <tr>
	<th scope="col">No</th>
	<th scope="col">Nisn</th>
	<th scope="col">Nama Siswa</th> 
	<th scope="col">Point</th>
	<th scope="col">Kelas</th>
	<th scope="col">Jurusan</th>
	<th scope="col">Tanggal Lahir</th>
	<th scope="col">Jenis Kelamin</th>
	<th scope="col">Alamat</th>
  </tr>
<?php  
  $jum=getJum($conn,$sql);
  $no=0;
		if($jum > 0){
	$arr=getData($conn,$sql);
		foreach($arr as $d) {								
		$no++;
		$nisn = $d["nisn"];
						$nisn = ucwords($d["nisn"]);
						$nama_siswa= $d["nama_siswa"]; 
						$point= $d["point"]; 
						$kelas = $d["kelas"]; 
						$jurusan = $d["jurusan"]; 
						$tanggal_lahir = WKT($d["tanggal_lahir"]);
						$jenis_kelamin= $d["jenis_kelamin"];
						$alamat = $d["alamat"];
						$email = $d["email"];
						$telepon = $d["telepon"]; 
						$status = $d["status"];
						$keterangan = $d["keterangan"];
echo"<tr>
		<td>$no</td>
		<td>$nisn</td>
		<td>$nama_siswa</td> 
		<td>$point</td> 
		<td>$kelas</td>
		<td>$jurusan</td>
		<td>$tanggal_lahir</td>	
		<td>$jenis_kelamin</td>
		<td>$alamat</td>
	</tr>";
	  }
	}//if
		else{echo"<tr><td colspan='7'><blink>Maaf, Data $item belum tersedia...</blink></td></tr>";}
	echo"</table>";
	?>