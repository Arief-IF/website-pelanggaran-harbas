<style type="text/css">body {width: 90%;} </style> 
<body OnLoad="window.print()" OnFocus="window.close()"> 
<?php
error_reporting(0);
include "../konmysqli.php";
echo"<link href='../ypathcss/$css' rel='stylesheet' type='text/css' />";
$nisn=$_GET["v"];
$sql = "select * from `$tbsiswa` where `nisn`='$nisn'";
	$d = getField($conn, $sql);
	$nisn = $d["nisn"];
	$nisn0 = $d["nisn"];
	$nama_siswa= $d["nama_siswa"]; 
	$point= $d["point"]; 
	$kelas = $d["kelas"]; 
	$jurusan = $d["jurusan"]; 
	$tanggal_lahir = $d["tanggal_lahir"];
	$jenis_kelamin= $d["jenis_kelamin"];
	$alamat = $d["alamat"];
	$email = $d["email"];
	$telepon = $d["telepon"]; 
	$status = $d["status"];
	$keterangan = $d["keterangan"];
?>
<div class="table-responsive">
	<table class="table table-striped" id="myTable">
	<thead>
		<tr>
			<th width="3%"><center>No</th>
			<th width="10%">Waktu</th>
			<th width="35%">Pelanggaran</th>
			<th width="3%"><center>Point</th>
		</tr>
	</thead>
	<tbody>
			<?php
				$sqld = "select * from `$tbsiswa` where `nisn`='$nisn'";
				$jumd = getJum($conn, $sqld);
				if ($jumd > 0) {
					$no=1;
					$arrd = getData($conn, $sqld);
					foreach ($arrd as $dc) {
						$nisn = $dc["nisn"];
						$spoin = $dc["point"];
						$kelas = $dc["kelas"];
						$nama = getSiswa($conn,$dc["nisn"]); 
						$spoint = $spoin;
						$total=0;
						
											$sql = "select * from `$tbpelanggaran` where `nisn`='$nisn'"; 
											$jumc = getJum($conn, $sql);
											if($jumc>0){
												$arr = getData($conn, $sql);
												foreach ($arr as $d) {
													$id_pelanggaran = $d["id_pelanggaran"];
													$pelanggaran = getCode($conn,$d["id_code"]); 
													$tanggal = $d["tanggal"];
													$id_code = $d["id_code"];
													
														$sql = "select * from `$tbcode` where `id_code`='$id_code'";
														$d = getField($conn, $sql);
														$id_code = $d["id_code"];
														$point = $d["point"];
					
													$total+= $point;
													$jam = $d["jam"];
													$waktu= WKT($tanggal)." ". $jam." Wib";
													$catatan = $d["catatan"];
													$gab="$pelanggaran  <small>$catatan</small>"; 
													
													
		echo"<tr><td><center>$no</td>
				<td>$waktu
				<td>$gab</small></i></td>	
                <td><label title='$spoint-$total'><center>$point</label></td>							
			</tr>";
			
				$no++;
											    } 
											} 
											$sisa=$spoint-$total;
								
					}
				} 
		    ?>
	</tbody>
	</table>
	<?php echo"SISA POINT: $spoint Point"; ?>
</div>