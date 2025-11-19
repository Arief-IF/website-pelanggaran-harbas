<style type="text/css">body {width: 100%;} </style> 
<body OnLoad="window.print()" OnFocus="window.close()"> 
<?php
error_reporting(0);
include "../konmysqli.php";
echo"<link href='../ypathcss/$css' rel='stylesheet' type='text/css' />";
$YPATH="../ypathfile/";
$pk="";
$field="nisn";
$TB=$tbpelanggaran;
$item="Pelanggaran";


  $sql="select * from `$TB` order by `$field` asc";
  if(isset($_GET["pk"])){
	$pk=$_GET["pk"];
		$sql="select * from `$TB` where `$field`='$pk' order by `$field` asc";
  }
  echo "<h3><center>Laporan Data $item $pk</h3>";
  ?>


<table width="98%" border="0">
  <tr>
	<th width="3%"><center>No</td>
	<th width="50%">Pelanggaran</td>
	<th width="5%"><center>Point</td>
  </tr>
  <?php
				$sql = "select * from `$tbsiswa`";
				$jum = getJum($conn, $sql);
					$no=1;
					$arr = getData($conn, $sql);
					foreach ($arr as $d) {
						$nisn = $d["nisn"];
						$spoin = $d["point"];
						$kelas = $d["kelas"];
						
					echo"<tr>
							<td align='center'>$no</td>";
							$sql = "select * from `$tbpelanggaran` where `nisn`='$nisn'";
							$gab="<ol>";
							$jum = getJum($conn, $sql);
								$arr = getData($conn, $sql);
								foreach ($arr as $d) {
									$id_pelanggaran = $d["id_pelanggaran"];
									$pelanggaran = getCode($conn,$d["id_code"]); 
									$tanggal = $d["tanggal"];
									$nama = getSiswa($conn,$d["nisn"]); 
									
									$sqla = "select * from `$tbsiswa` where `nisn`='$nisn'";
										$da = getField($conn, $sqla);
										$nisn = $da["nisn"];
										$spoint = 100;
									
									$id_code = $d["id_code"];
									$sql = "select * from `$tbcode` where `id_code`='$id_code'";
										$d = getField($conn, $sql);
										$id_code = $d["id_code"];
										$point = $d["point"];
	
									$subpoint=$spoint - $spoin;
									$jam = $d["jam"];
									$waktu= WKT($tanggal)." ". $jam." Wib";
									$catatan = $d["catatan"];
									$gab.="<li>$pelanggaran ($catatan $waktu) @ $point Point</li>"; 
						    }
					   echo"<td><b>Nama Siswa: $nama | Kelas: $kelas</b><br>$gab</td>	
                            <td align='center'>$subpoint</td>						
						</tr>";
						$no++;
					} 
				?>
</table>