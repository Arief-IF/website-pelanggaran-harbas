  
<?php
	$nisn = $_GET["id"];
	$sql = "select * from `$tbsiswa` where `nisn`='$nisn'";
	$d = getField($conn, $sql);
	$nisn = $d["nisn"];
	$nama_siswa= $d["nama_siswa"]; 
	$kelas= $d["kelas"]; 
?>	
<h5>NISN: <?php echo $nisn; ?></h5>		
<big>Nama Siswa: <?php echo $nama_siswa; ?> | Kelas: <?php echo $kelas; ?></big>	

<form action="" method="post" enctype="multipart/form-data"><hr>
<div class="pd-20 card-box mb-30">
	<div class="clearfix mb-20">
		<div class="pull-left">
			<h4 class="text-blue h4">Data Pelanggaran</h4>
		</div>
	</div>
	<div class="table-responsive">
		<table class="table table-striped" id="myTable">
		    <thead>
				 <tr>
					<td width="3%">No</td>
					<td width="35%">Nama Pelanggaran</td> 
					<td width="3%">Point</td> 
					<td width="3%">Pilih</th>
					<td width="5%">Catatan</td> 
				  </tr>
			</thead>
				<tbody>
				    <?php
						$no=1;
						$sql = "select * from `$tbcode` order by `id_code` asc";
						$arr = getData($conn, $sql);
						foreach ($arr as $d) {
							$id_code = $d["id_code"];
							$point = $d["point"];
							$jenis = $d["jenis"]; 
						$color = "#fff";
						if ($no % 2 == 0) {
						$color = "#fff";
						}

						$sqly = "select `catatan` from `$tbpelanggaran`";
						$jumy=getJum($conn, $sqly);
						$catatan0 = "";
						$ck="";
						if($jumy>0){
						$dy = getField($conn, $sqly);
						$catatan0 = $dy["catatan"];
						$ck="checked";
						}
						$incr=$no-1;
				echo"<tr>
							<td>$no</td>
							<td>$jenis</td>
							<td>$point</td>
							<td align='center'> 
							<input type='checkbox' value='1' name='pil$incr' >
							</td>
							<td>
							<input type='hidden' name='id_code$incr' value='$id_code'>
							<input type='text' value=''  name='catatan$incr'>
							</td>
						</tr>";
						$no++;
						} //while
						?>
			</tbody>
		</table>
	</div>
</div>
<tr>
<td>
<td>
<td colspan="2">
<input name="Simpan" type="submit" class="btn btn-success" id="Simpan" value="Simpan" />
<input name="pro" type="hidden" id="pro" value="<?php echo $pro; ?>" />
<input name="incr" type="hidden" id="incr" value="<?php echo $incr; ?>" /> 
<input name="nisn" type="hidden" id="nisn" value="<?php echo $nisn; ?>" />
<input name="id_code" type="hidden" id="id_code" value="<?php echo $id_code; ?>" />
<a href="?mnu=spelanggaran&id=<?php echo $nisn;?>"><input name="Batal" class="btn btn-warning" type="button" id="Batal" value="Batal" /></a>
</td>
</tr>
</form>


<?php
if (isset($_POST["Simpan"])) {
	$incr = strip_tags($_POST["incr"]);
	$nisn = strip_tags($_POST["nisn"]);
	$id_code = strip_tags($_POST["id_code"]);
	$tanggal = Date("Y-m-d");
	$jam = date("H:i:s");
	
	$total=$incr+1;
	$banyak=0;
for($i=0;$i<=$incr;$i++){	
	$id_code = strip_tags($_POST["id_code$i"]);
	$catatan = strip_tags($_POST["catatan$i"]);
	$pil = strip_tags($_POST["pil$i"]);
	
	if(isset($_POST["pil$i"]) && $_POST["pil$i"]==1){
		$banyak++;
		
	$point= 5;
	$jumlah = $banyak;
	$subpoint = $point * $jumlah;
	
	$sql = "select * from `$tbsiswa` where `nisn`='$nisn'";
	$d = getField($conn, $sql);
	$nisn = $d["nisn"];
	$poin = $d["point"];
	
	$kurangpoint=$poin - 5;
	$sqlx="UPDATE `$tbsiswa` set `point`='$kurangpoint' where `nisn`='$nisn'";
	$up=process($conn,$sqlx);
		
		 $sql = " INSERT INTO `$tbpelanggaran` (
					`nisn` ,
					`id_code` , 
					`point` ,
					`jumlah` ,
					`subpoint` ,
					`tanggal` ,
					`jam` , 
					`catatan`
					) VALUES (
					'$nisn',
					'$id_code',
					'$point',
					'$jumlah',
					'$subpoint',
					'$tanggal',
					'$jam', 
					'$catatan'
					)";
		$simpan = process($conn, $sql);
	}
}
		
echo "<script>alert('Data Sebanyak $banyak berhasil disimpan !');document.location.href='?mnu=pelanggaran&id=$nisn';</script>";
		
}
?>
