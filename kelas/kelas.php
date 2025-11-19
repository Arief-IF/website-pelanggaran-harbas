<?php
$pro = "simpan";
$id_kelas = "";
$kelas = "";
$jurusan = "";
$nama_wali_kelas = ""; 
$keterangan = "";
?>

 <?php if($_GET["pro"]=="tambah" || $_GET["pro"]=="ubah" ){ ?>	
 
 <?php
if (isset($_GET["pro"]) && $_GET["pro"] == "ubah") {
	$id_kelas = $_GET["kode"];
	$sql = "select * from `$tbkelas` where `id_kelas`='$id_kelas'";
	$d = getField($conn, $sql);
		$id_kelas = $d["id_kelas"];
		$id_kelas0 = $d["id_kelas"];
		$kelas = $d["kelas"];
		$jurusan = $d["jurusan"];
		$nama_wali_kelas= ucwords($d["nama_wali_kelas"]); 
		$keterangan = $d["keterangan"];
		$pro = "ubah";
}
?>
<?php
//require_once"getPeriode.php";
//?>
		<div class="row">
            <div class="col-md-12">
                <div class="card">
					<div class="card-body">
						<h4 class="card-title">Tambah Data Kelas</h4><hr>
						<form action="#" method="post" enctype="multipart/form-data">
						
							<div class="row">
								<div class="col-md-6">
								  <label for="nama_wali_kelas">Nama Wali Kelas </label>
								  <input type="text" class="form-control" required name="nama_wali_kelas" id="nama_wali_kelas" value="<?php echo $nama_wali_kelas;?>" placeholder="">
								</div>
								<div class="col-md-3"><br>
								  <label for="kelas">Kelas SMP</label><br>
								  <input type="radio" name="kelas" id="kelas"  checked="checked" value="Tujuh" <?php if($kelas=="Tujuh"){echo"checked";}?>/>&nbsp Tujuh (7)<br>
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
								<div class="col-md-12"><br>
								  <label for="keterangan">Keterangan</label>
								  <textarea name="keterangan" class="form-control" placeholder="keterangan"><?php echo $keterangan;?></textarea>
								</div>
							</div>
							
							<div class="row text-center">
								<div class="col-md-12"><br>
									<button type="submit" name="Simpan" class="btn btn-success btn-sm ">Simpan</button>
									<input name="pro" type="hidden" id="pro" value="<?php echo $pro;?>" />
									<input name="id_kelas0" type="hidden" id="id_kelas0" value="<?php echo $id_kelas0;?>" />
									<a href="?mnu=kelas"><button class="btn btn-sm btn-danger">Batal</button></a>
								</div>
							</div>
					    </form>
					</div>
				</div>
			</div>
		</div>

<?php  
} if(empty($_GET["pro"])){
?>

<div class='d-flex align-items-center'>
	<a href='?mnu=kelas&pro=tambah'>
	<button type='button' class='btn btn-primary' title='Tambah Data'>
		Tambah Data
	</button></a></div>
	<hr>
	<div class="pd-20 card-box mb-30">
					<div class="clearfix mb-20">
						 <h4 class="text-blue h4">Data Kelas</h4>
						</div>
	            <div class="table-responsive">
					<table class="table table-striped" id="myTable">
						<thead>
							<tr>
								<th scope="col">No</th>
								<th scope="col">Kelas</th>
								<th scope="col">Jurusan</th>
								<th scope="col">Nama Wali Kelas</th> 
								<th scope="col">Menu</th>
							</tr>
							</thead>
						<tbody>
						<?php
				$sql = "select * from `$tbkelas` order by `id_kelas` desc";
				$jum = getJum($conn, $sql);
				if ($jum > 0) {
					$no=1;
					$arr = getData($conn, $sql);
					foreach ($arr as $d) {
						$id_kelas = $d["id_kelas"];
						$kelas = $d["kelas"];
						$jurusan = $d["jurusan"];
						$nama_wali_kelas= ucwords($d["nama_wali_kelas"]); 
						$keterangan = $d["keterangan"];
						
					echo"<tr>
							<td>$no</td>
							<td>$kelas</td>
							<td>$jurusan</td>
							<td>$nama_wali_kelas</td> 
							<td><div align='center'>
<a href='?mnu=kelas&pro=ubah&kode=$id_kelas'><img src='ypathicon/ub.png' title='ubah'></a>
<a href='?mnu=kelas&pro=hapus&kode=$id_kelas'><img src='ypathicon/ha.png' title='hapus' 
onClick='return confirm(\"Apakah Anda benar-benar akan menghapus $kelas pada data kelas ?..\")'></a></div></td>
				</tr>";
						$no++;
					} //for dalam
				} //if
				else {
					echo "<tr><td colspan='6'><blink>Maaf, Data kelas belum tersedia...</blink></td></tr>";
				}
				?>
							
					</tbody>
				</table>
		</div>
</div>
<?php
  }//for atas
?>	

		<?php
		if (isset($_POST["Simpan"])) {
			$pro = strip_tags($_POST["pro"]);
			$id_kelas = strip_tags($_POST["id_kelas"]);
			$id_kelas0 = strip_tags($_POST["id_kelas0"]);
			$kelas = strip_tags($_POST["kelas"]);
			$jurusan = strip_tags($_POST["jurusan"]);
			$nama_wali_kelas= strip_tags($_POST["nama_wali_kelas"]); 
			$keterangan = strip_tags($_POST["keterangan"]);

			if ($pro == "simpan") {
				$sql = " INSERT INTO `$tbkelas` (
					`kelas` ,
					`jurusan` ,
					`nama_wali_kelas`,  
					`keterangan`
					) VALUES (
					'$kelas',
					'$jurusan',
					'$nama_wali_kelas', 
					'$keterangan'
					)";

				$simpan = process($conn, $sql);
				if ($simpan) {
					echo "<script>alert('Data $id_kelas berhasil disimpan !');document.location.href='?mnu=kelas';</script>";
				} else {
					echo "<script>alert('Data $id_kelas gagal disimpan...');document.location.href='?mnu=kelas';</script>";
				}
			} else {
				$sql = "update `$tbkelas` set 
					`kelas`='$kelas',
					`jurusan`='$jurusan',
					`nama_wali_kelas`='$nama_wali_kelas', 
					`keterangan`='$keterangan'
					 where `id_kelas`='$id_kelas0'";
					 
				$ubah = process($conn, $sql);
				if ($ubah) {
					echo "<script>alert('Data $id_kelas berhasil diubah !');document.location.href='?mnu=kelas';</script>";
				} else {
					echo "<script>alert('Data $id_kelas gagal diubah...');document.location.href='?mnu=kelas';</script>";
				}
			} //else simpan
		}
		?>

		<?php
		if (isset($_GET["pro"]) && $_GET["pro"] == "hapus") {
			$id_kelas = $_GET["kode"];
			$sql = "delete from `$tbkelas` where `id_kelas`='$id_kelas'";
			$hapus = process($conn, $sql);
			if ($hapus) {
				echo "<script>alert('Data $id_kelas berhasil dihapus !');document.location.href='?mnu=kelas';</script>";
			} else {
				echo "<script>alert('Data $id_kelas gagal dihapus...');document.location.href='?mnu=kelas';</script>";
			}
		}
		?>