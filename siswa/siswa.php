<?php
$pro="simpan";
$nisn = "";
$nama_siswa= ""; 
$point= ""; 
$kelas = "";
$tanggal_lahir = "";
$jenis_kelamin = "";
$alamat = "";
$jurusan = "";
$email = "";
$telepon = ""; 
$status = "";
$keterangan = "";
?>

<script type="text/javascript"> 
function PRINT(pk){ 
win=window.open('siswa/siswa_print.php?pk='+pk,'win','width=1000, height=400, menubar=0, scrollbars=1, resizable=0, location=0, toolbar=0, status=0'); } 
</script>

<?php				
if(isset($_GET["pro"]) && $_GET["pro"]=="ubah"){
	$nisn = $_GET["kode"];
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
	$pro="ubah";		
}
?>

<div align="right">
<a href='?mnu=siswa&pro=tambah' class="btn btn-primary btn-sm" >Tambah Data</a> |
<a href='?mnu=import' class="btn btn-success btn-sm" >Import Data</a>
</div>	

<?php if(isset($_GET["pro"]) && ($_GET["pro"]=="tambah" || $_GET["pro"]=="ubah" )){ ?>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
			        <div class="clearfix mb-20">
						<div class="pull-left">
							<h4 class="text-blue h4">Tambah Siswa</h4>
						</div>
					</div><hr>
					<form action="#" method="post" enctype="multipart/form-data">
					<div class="row">
						<div class="col-md-6">
						  <label for="nisn">NISN</label>
						  <input type="text" class="form-control" required name="nisn" id="nisn" value="<?php echo $nisn;?>" placeholder="">
						</div>
						<div class="col-md-6">
						  <label for="nama_siswa">Nama Siswa</label>
						  <input type="text" class="form-control" required name="nama_siswa" id="nama_siswa" value="<?php echo $nama_siswa;?>" placeholder="">
						</div>
					</div>	
					
					<div class="row"> 
						<div class="col-md-6"><br>
						   <label for="tanggal_lahir">Tanggal Lahir</label>
						   <input type="date" class="form-control"  name="tanggal_lahir" id="tanggal_lahir" value="<?php echo $tanggal_lahir;?>" placeholder="">
						</div>
						<div class="col-md-3"><br>
							<label for="kelas">Kelas SMP</label><br>
							<input type="radio" name="kelas" id="kelas" checked="checked" value="Tujuh" <?php if($kelas=="Tujuh"){echo"checked";}?>/>&nbsp Tujuh (7)<br>
							<input type="radio" name="kelas" id="kelas" value="Delapan" <?php if($kelas=="Delapan"){echo"checked";}?>/>&nbsp Delapan (8)<br>
							<input type="radio" name="kelas" id="kelas" value="Sembilan" <?php if($kelas=="Sembilan"){echo"checked";}?>/>&nbsp Sembilan (9)<br>
						</div>
					</div>	
							
					<div class="row">
						<div class="col-md-6">
							<label for="jurusan">Jurusan</label><br>
							<input type="radio" name="jurusan" id="jurusan"  checked="checked" value="Teknik Komputer Jaringan" <?php if($jurusan=="Teknik Komputer Jaringan"){echo"checked";}?>/>&nbsp Teknik Komputer Jaringan <br>
							<input type="radio" name="jurusan" id="jurusan" value="Teknologi Laboratorium Medik" <?php if($jurusan=="Teknologi Laboratorium Medik"){echo"checked";}?>/>&nbsp Teknologi Laboratorium Medik<br>
							<input type="radio" name="jurusan" id="jurusan" value="Akuntansi Komputer" <?php if($jurusan=="Akuntansi Komputer"){echo"checked";}?>/>&nbsp Akuntansi Komputer<br>
							<input type="radio" name="jurusan" id="jurusan" value="Farmasi Kesehatan" <?php if($jurusan=="Farmasi Kesehatan"){echo"checked";}?>/>&nbsp Farmasi Kesehatan<br>
							<input type="radio" name="jurusan" id="jurusan" value="Lainnya" <?php if($jurusan=="Lainnya"){echo"checked";}?>/>&nbsp Lainnya
						</div>
						<div class="col-md-3">
							<label for="kelas">Kelas SMK</label><br> 
							<input type="radio" name="kelas" id="kelas"  checked="checked" value="Sepuluh" <?php if($kelas=="Sepuluh"){echo"checked";}?>/>&nbsp Sepuluh (10)<br>
							<input type="radio" name="kelas" id="kelas" value="Sebelas" <?php if($kelas=="Sebelas"){echo"checked";}?>/>&nbsp Sebelas (11)<br>
							<input type="radio" name="kelas" id="kelas" value="Dua Belas" <?php if($kelas=="Dua Belas"){echo"checked";}?>/>&nbsp Dua Belas (12)<br>
						</div> 
					</div>
							
					<div class="row"> 
						<div class="col-md-6"><br>
						  <label for="jenis_kelamin">Jenis Kelamin</label><br>
						  <input type="radio" name="jenis_kelamin" id="jenis_kelamin"  checked="checked" value="Laki-laki" <?php if($status=="Laki-laki"){echo"checked";}?>/>&nbsp Laki-laki <br>
						  <input type="radio" name="jenis_kelamin" id="jenis_kelamin" value="Perempuan" <?php if($status=="Perempuan"){echo"checked";}?>/>&nbsp Perempuan
						</div>
						<div class="col-md-6"><br>
						  <label for="status">Status</label><br>
						  <input type="radio" name="status" id="status"  checked="checked" value="Aktif" <?php if($status=="Aktif"){echo"checked";}?>/>&nbsp Aktif <br>
						  <input type="radio" name="status" id="status" value="Tidak Aktif" <?php if($status=="Tidak Aktif"){echo"checked";}?>/>&nbsp Tidak Aktif
						</div>
					</div>	
						
					<div class="row">
						<div class="col-md-6"><br>
						  <label for="alamat">Alamat</label>
						  <input type="alamat" class="form-control" required name="alamat" id="alamat" value="<?php echo $alamat;?>" placeholder="">
						</div>
						<div class="col-md-6"><br>
						  <label for="email">Email</label>
						  <input type="email" class="form-control" required name="email" id="email" value="<?php echo $email;?>" placeholder="">
						</div>
					</div>	
						
                    <div class="row">
						<div class="col-md-6"><br>
						  <label for="telepon">Telepon</label>
						  <input type="number" class="form-control" required name="telepon" id="telepon" value="<?php echo $telepon;?>" placeholder="">
						</div> 
						<div class="col-md-6"><br>
						  <label for="point">Point</label>
						  <input type="number" class="form-control" required name="point" id="point" value="<?php echo $point;?>" placeholder="">
						</div>
					</div>
					
					<div class="row">
						<div class="col-md-12"><br>
						  <label>Keterangan</label>
						  <input type="text" class="form-control" required name="keterangan" id="keterangan" value="<?php echo $keterangan;?>" placeholder="">
						</div>
					</div>
					 			
                    <div class="row text-center">
						<div class="col-md-12"><br>
                            <button type="submit" name="Simpan" class="btn btn-success btn-sm ">Simpan</button>
							<input name="pro" type="hidden" id="pro" value="<?php echo $pro;?>" />
							<input name="nisn0" type="hidden" id="nisn0" value="<?php echo $nisn0;?>" />
							<a href="?mnu=siswa"><button class="btn btn-sm btn-danger">Batal</button></a>
						</div>
					</div>
					</form>
                </div>
              </div>
            </div>
		</div>
</div>

<?php  
} if(empty($_GET["pro"])){
?>

<div class="pd-20 card-box mb-30">
					<div class="clearfix mb-20">
						<div class="pull-left">
							<h4 class="text-blue h4">Data Siswa</h4>
							</div>
						</div>
					<div class="table-responsive">
						<table class="table table-hover" id="myTable">
							<thead>
								<tr>
									<th scope="col">No</th>
									<th scope="col">Nama Siswa</th> 
									<th scope="col">Kelas</th>
									<th scope="col">Jurusan</th>
									<th scope="col">Point</th>
									<th scope="col">Menu</th>
								</tr>
							</thead>
						<tbody>
						<?php
				$sql = "select * from `$tbsiswa` order by `nisn` asc";
				$jum = getJum($conn, $sql);
				if ($jum > 0) {
					$no=1;
					$arr = getData($conn, $sql);
					foreach ($arr as $d) {
						$nisn = $d["nisn"];
						$nama_siswa= ucwords($d["nama_siswa"]); 
						$tanggal_lahir = WKT($d["tanggal_lahir"]);
						$jenis_kelamin= $d["jenis_kelamin"];
						$alamat = $d["alamat"];
						$email = $d["email"];
						$telepon = $d["telepon"]; 
						$kelas = $d["kelas"]; 
						$jurusan = $d["jurusan"]; 
						$point= $d["point"]; 
						$status = $d["status"];
						$keterangan = $d["keterangan"];
						
					echo"<tr>
							<td>$no</td>
							<td><b>$nama_siswa | <b>NISN:</b> $nisn</b> | $jenis_kelamin 
							    <br><small><b>Tanggal Lahir:</b> $tanggal_lahir 
								<br><small><b>Telepon:</b> $telepon, <b>Email:</b> $email</b>
								<br><b>Alamat:</b> $alamat</small> 
							</td> 
							<td><small>$kelas</small></td>
							<td><small>$jurusan</small></td>
							<td><small>$point</small></td> 
							<td><div align='center'>
<a href='?mnu=spelanggaran&id=$nisn'><img src='ypathicon/11.png' title='Input Pelanggaran'></a>
<a href='?mnu=siswa&pro=ubah&kode=$nisn'><img src='ypathicon/ub.png' title='ubah'></a>
<a href='?mnu=siswa&pro=hapus&kode=$nisn'><img src='ypathicon/ha.png' title='hapus' 
onClick='return confirm(\"Apakah Anda benar-benar akan menghapus \"$nisn\" pada data siswa ?..\")'></a></div></td>
				</tr>";
						$no++;
					} //for dalam
				} //if
				else {
					echo "<tr><td colspan='6'><blink>Maaf, Data Siswa belum tersedia...</blink></td></tr>";
				}
				?>
							
							</tbody>
						</table>
			
		</div>

<?php } ?>
</div>

<?php
		if (isset($_POST["Simpan"])) {
			$pro = strip_tags($_POST["pro"]);
			$nisn = strip_tags($_POST["nisn"]);
			$nisn0 = strip_tags($_POST["nisn0"]);
			$nama_siswa = strip_tags($_POST["nama_siswa"]); 
			$point = strip_tags($_POST["point"]); 
			$kelas = strip_tags($_POST["kelas"]);
			$jurusan = strip_tags($_POST["jurusan"]);
			$tanggal_lahir = strip_tags($_POST["tanggal_lahir"]);
			$jenis_kelamin = strip_tags($_POST["jenis_kelamin"]);
			$alamat = strip_tags($_POST["alamat"]);
			$email = strip_tags($_POST["email"]);
			$telepon = strip_tags($_POST["telepon"]); 
			$status = strip_tags($_POST["status"]);
			$keterangan = strip_tags($_POST["keterangan"]);

			if ($pro == "simpan") {
				$sql = " INSERT INTO `$tbsiswa` (
					`nisn` ,
					`nama_siswa` , 
					`point` , 
					`kelas` ,`jurusan` ,
					`tanggal_lahir` ,
					`jenis_kelamin` ,
					`alamat` ,
					`email` ,
					`telepon` , 
					`status` ,
					`keterangan`
					) VALUES (
					'$nisn', 
					'$nama_siswa', 
					'$point',
					'$kelas','$jurusan', 
					'$tanggal_lahir',
					'$jenis_kelamin',
					'$alamat',
					'$email',
					'$telepon', 
					'Aktif',
					'-'
					)";

				$simpan = process($conn, $sql);
				if ($simpan) {
					echo "<script>alert('Data $nisn berhasil disimpan !');document.location.href='?mnu=siswa';</script>";
				} else {
					echo "<script>alert('Data $nisn gagal disimpan...');document.location.href='?mnu=siswa';</script>";
				}
			} else {
				$sql = "update `$tbsiswa` set 
					`nama_siswa`='$nama_siswa', 
					`point`='$point',
					`kelas`='$kelas',`jurusan`='$jurusan', 
					`tanggal_lahir`='$tanggal_lahir',
					`jenis_kelamin`='$jenis_kelamin',
					`alamat`='$alamat',
					`email`='$email',
					`telepon`='$telepon', 
					`status`='$status',
					`keterangan`='$keterangan'
					 where `nisn`='$nisn0'";
					 
				$ubah = process($conn, $sql);
				if ($ubah) {
					echo "<script>alert('Data $nisn berhasil diubah !');document.location.href='?mnu=siswa';</script>";
				} else {
					echo "<script>alert('Data $nisn gagal diubah...');document.location.href='?mnu=siswa';</script>";
				}
			} //else simpan
		}
		?>

		<?php
		if (isset($_GET["pro"]) && $_GET["pro"] == "hapus") {
			$nisn = $_GET["kode"];
			$sql = "delete from `$tbsiswa` where `nisn`='$nisn'";
			$hapus = process($conn, $sql);
			if ($hapus) {
				echo "<script>alert('Data $nisn berhasil dihapus !');document.location.href='?mnu=siswa';</script>";
			} else {
				echo "<script>alert('Data $nisn gagal dihapus...');document.location.href='?mnu=siswa';</script>";
			}
		}
		?>

	