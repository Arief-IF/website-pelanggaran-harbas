<?php
$pro = "simpan";
$id_ta = "";
$nama_ta = "";
$deskripsi = "";
$status = "Aktif";
$keterangan = "";
?>

<link type="text/css" href="<?php echo "$PATH/base/"; ?>ui.all.css" rel="stylesheet" />
<script type="text/javascript" src="<?php echo "$PATH/"; ?>jquery-1.3.2.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/"; ?>ui/ui.core.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/"; ?>ui/ui.datepicker.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/"; ?>ui/i18n/ui.datepicker-id.js"></script>

<link rel="stylesheet" href="assets/jsacordeon/jquery-ui.css">
<link rel="stylesheet" href="resources/demos/style.css">
<script src="assets/jsacordeon/jquery-1.12.4.js"></script>
<script src="assets/jsacordeon/jquery-ui.js"></script>
<script>
	$(function() {
		$("#accordion").accordion({
			collapsible: true
		});
	});
</script>

 <?php if($_GET["pro"]=="tambah" || $_GET["pro"]=="ubah" ){ ?>	

<?php
if (isset($_GET["pro"]) && $_GET["pro"] == "ubah") {
	$id_ta = $_GET["kode"];
	$sql = "select * from `$tbta` where `id_ta`='$id_ta'";
	$d = getField($conn, $sql);
	$id_ta = $d["id_ta"];
	$id_ta0 = $d["id_ta"];
	$nama_ta = $d["nama_ta"];
	$deskripsi = $d["deskripsi"];
	$status = $d["status"];
	$keterangan = $d["keterangan"];
}
?>



		<div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-body">
				
                  <h4 class="card-title">Tambah Data Tahun Ajaran</h4><hr>
                    <form action="#" method="post" enctype="multipart/form-data">
					
					<div class="row">
						<div class="col-md-6">
						  <label for="nama_ta">Nama Tahun Ajar</label>
						  <input type="text" class="form-control" required name="nama_ta" id="nama_ta" value="<?php echo $nama_ta;?>" placeholder="">
						</div>
						<div class="col-md-6">
						  <label for="status">Status</label><br>
						  <input type="radio" name="status" id="status"  checked="checked" value="Aktif" <?php if($status=="Aktif"){echo"checked";}?>/>Aktif 
						  <input type="radio" name="status" id="status" value="Tidak Aktif" <?php if($status=="Tidak Aktif"){echo"checked";}?>/>Tidak Aktif
						</div>
					</div>	
					
                    <div class="row">
					    <div class="col-md-6">
						  <label for="deskripsi">Deskripsi</label>
						  <textarea name="deskripsi" class="form-control" placeholder="deskripsi"><?php echo $deskripsi;?></textarea>
						</div>
						<div class="col-md-6">
						  <label for="keterangan">Keterangan</label>
						  <textarea name="keterangan" class="form-control" placeholder="keterangan"><?php echo $keterangan;?></textarea>
						</div>
					</div>
					
                    <div class="row text-center">
						<div class="col-md-12"><br>
                            <button type="submit" name="Simpan" class="btn btn-success btn-sm ">Simpan</button>
							<input name="pro" type="hidden" id="pro" value="<?php echo $pro;?>" />
							<input name="id_ta0" type="hidden" id="id_ta0" value="<?php echo $id_ta0;?>" />
							<a href="?mnu=ta"><button class="btn btn-sm btn-danger">Batal</button></a>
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
	<a href='?mnu=ta&pro=tambah'>
	<button type='button' class='btn btn-primary' title='Tambah Data'>
		Tambah Data
	</button></a></div>
	<hr>		
    <div class="pd-20 card-box mb-30">
					<div class="clearfix mb-20">
						 <h4 class="text-blue h4">Data Tahun Ajar</h4>
						</div>
					<div class="table-responsive">
						<table class="table table-striped" id="myTable">
						<thead>
							<tr>
								<th scope="col">No</th>
								<th scope="col">Nama Ta</th>
								<th scope="col">Deskripsi</th>
								<th scope="col">Status</th>
								<th scope="col">Keterangan</th>
								<th scope="col">Menu</th>
							</tr>
						</thead>
						<tbody>
						<?php
				$sql = "select * from `$tbta`  order by `id_ta` desc";
				$jum = getJum($conn, $sql);
				if ($jum > 0) {
					$no=1;
					$arr = getData($conn, $sql);
					foreach ($arr as $d) {
						$id_ta = $d["id_ta"];
						$nama_ta = ucwords($d["nama_ta"]);
						$deskripsi = $d["deskripsi"];
						$status = $d["status"];
						$keterangan = $d["keterangan"];
					echo"<tr>
							<td>$no</td>
							<td>$nama_ta</td>
							<td>$deskripsi</td>
							<td>$status</td>	
							<td>$keterangan</td>
							<td><div align='center'>
<a href='?mnu=ta&pro=ubah&kode=$id_ta'><img src='ypathicon/ub.png' title='ubah'></a>
<a href='?mnu=ta&pro=hapus&kode=$id_ta'><img src='ypathicon/ha.png' title='hapus' 
onClick='return confirm(\"Apakah Anda benar-benar akan menghapus \"$nama_ta\" pada data ta ?..\")'></a></div></td>
				</tr>";
						$no++;
					} //for dalam
				} //if
				else {
					echo "<tr><td colspan='6'><blink>Maaf, Data ta belum tersedia...</blink></td></tr>";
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
			$id_ta = strip_tags($_POST["id_ta"]);
			$id_ta0 = strip_tags($_POST["id_ta0"]);
			$nama_ta = strip_tags($_POST["nama_ta"]);
			$deskripsi = strip_tags($_POST["deskripsi"]);
			$status = strip_tags($_POST["status"]);
			$keterangan = strip_tags($_POST["keterangan"]);

			if ($pro == "simpan") {
				$sql = " INSERT INTO `$tbta` (
					`id_ta` ,
					`nama_ta` ,
					`deskripsi` ,
					`status` ,
					`keterangan`
					) VALUES (
					'$id_ta', 
					'$nama_ta',
					'$deskripsi',
					'$status',
					'$keterangan'
					)";

				$simpan = process($conn, $sql);
				if ($simpan) {
					echo "<script>alert('Data $nama_ta berhasil disimpan !');document.location.href='?mnu=ta';</script>";
				} else {
					echo "<script>alert('Data $nama_ta gagal disimpan...');document.location.href='?mnu=ta';</script>";
				}
			} else {
				$sql = "update `$tbta` set 
					`nama_ta`='$nama_ta',
					`deskripsi`='$deskripsi',
					`status`='$status',
					`keterangan`='$keterangan'
					 where `id_ta`='$id_ta0'";
					 
				$ubah = process($conn, $sql);
				if ($ubah) {
					echo "<script>alert('Data $nama_ta berhasil diubah !');document.location.href='?mnu=ta';</script>";
				} else {
					echo "<script>alert('Data $nama_ta gagal diubah...');document.location.href='?mnu=ta';</script>";
				}
			} //else simpan
		}
		?>

		<?php
		if (isset($_GET["pro"]) && $_GET["pro"] == "hapus") {
			$id_ta = $_GET["kode"];
			$sql = "delete from `$tbta` where `id_ta`='$id_ta'";
			$hapus = process($conn, $sql);
			if ($hapus) {
				echo "<script>alert('Data $id_ta berhasil dihapus !');document.location.href='?mnu=ta';</script>";
			} else {
				echo "<script>alert('Data $id_ta gagal dihapus...');document.location.href='?mnu=ta';</script>";
			}
		}
		?>