<?php
$pro = "simpan";
$id_code = "";
$point = "";"";
$code = "";
$jenis = ""; 
?>
 
 <?php if($_GET["pro"]=="tambah" || $_GET["pro"]=="ubah" ){ ?>	

<?php
if (isset($_GET["pro"]) && $_GET["pro"] == "ubah") {
	$id_code = $_GET["kode"];
	$sql = "select * from `$tbcode` where `id_code`='$id_code'";
	$d = getField($conn, $sql);
	$id_code = $d["id_code"];
	$id_code0 = $d["id_code"];
	$point = $d["point"];
	$jenis = $d["jenis"]; 
	$pro = "ubah";
}
?>

		<div class="row">
			<div class="col-md-12">
			    <div class="card">
					<div class="card-body">
					  <h4 class="card-title">Tambah Data Pelanggaran</h4><hr>
						<form action="#" method="post" enctype="multipart/form-data"> 
						<div class="row">
							<div class="col-md-6"><br>
							  <label for="point">Point</label>
							  <input type="number" class="form-control" required name="point" id="point" value="<?php echo $point;?>" placeholder="">
							</div>
							<div class="col-md-6"><br>
							  <label for="jenis">Jenis</label>
							  <input type="jenis" class="form-control" required  name="jenis"  id="jenis" value="<?php echo $jenis;?>" placeholder="" />
							</div>
						</div> 
						
						
						<div class="row text-center">
							<div class="col-md-12"><br>
								<button type="submit" name="Simpan" class="btn btn-success btn-sm ">Simpan</button>
								<input name="pro" type="hidden" id="pro" value="<?php echo $pro;?>" />
								<input name="id_code" type="hidden" id="id_code" value="<?php echo $id_code;?>" />
								<input name="id_code0" type="hidden" id="id_code0" value="<?php echo $id_code0;?>" />
								<a href="?mnu=code"><button class="btn btn-sm btn-danger">Batal</button></a>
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
	<a href='?mnu=code&pro=tambah'>
	<button type='button' class='btn btn-primary' title='ubah'>
		Tambah Data
	</button></a>
</div>
	
<div class="pd-20 card-box mb-30">
	<div class="clearfix mb-20">
		<div class="pull-left">
			<h4 class="text-blue h4">Data Code</h4>
		</div>
	</div>
	<div class="table-responsive">
		<table class="table table-striped" id="myTable">
			<thead>
				<tr>
					<th width="3%">No</th>
					<th width="5%">Point</th>
					<th width="30%">Jenis</th> 
					<th width="3%">Menu</th>
				</tr>
			</thead>
			    <tbody>
						<?php
				$sql = "select * from `$tbcode`  order by `id_code` asc";
				$jum = getJum($conn, $sql);
				if ($jum > 0) {
					$no=1;
					$arr = getData($conn, $sql);
					foreach ($arr as $d) {
						$id_code = $d["id_code"];
						$point = $d["point"];
						$jenis = $d["jenis"];  
					echo"<tr>
							<td>$no</td>
							<td>$point</td>
							<td>$jenis</td>  
							<td><div align='center'>
<a href='?mnu=code&pro=ubah&kode=$id_code'><img src='ypathicon/ub.png' title='ubah'></a>
<a href='?mnu=code&pro=hapus&kode=$id_code'><img src='ypathicon/ha.png' title='hapus' 
onClick='return confirm(\"Apakah Anda benar-benar akan menghapus \"$id_code\" pada data code ?..\")'></a></div></td>
				    </tr>";
						$no++;
					} //for dalam
				} //if
				else {
					echo "<tr><td colspan='6'><blink>Maaf, Data code belum tersedia...</blink></td></tr>";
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
			$id_code = strip_tags($_POST["id_code"]);
			$id_code0 = strip_tags($_POST["id_code0"]);
			$point = strip_tags($_POST["point"]);
			$jenis = strip_tags($_POST["jenis"]); 

			if ($pro == "simpan") {
				$sql = " INSERT INTO `$tbcode` (
					`point` ,
					`jenis`
					) VALUES (
					'$point',
					'$jenis' 
					)";

				$simpan = process($conn, $sql);
				if ($simpan) {
					echo "<script>alert('Data $id_code berhasil disimpan !');document.location.href='?mnu=code';</script>";
				} else {
					echo "<script>alert('Data $id_code gagal disimpan...');document.location.href='?mnu=code';</script>";
				}
			} else {
				$sql = "update `$tbcode` set 
					`point`='$point',
					`jenis`='$jenis'
					 where `id_code`='$id_code0'";
					 
				$ubah = process($conn, $sql);
				if ($ubah) {
					echo "<script>alert('Data $id_code berhasil diubah !');document.location.href='?mnu=code';</script>";
				} else {
					echo "<script>alert('Data $id_code gagal diubah...');document.location.href='?mnu=code';</script>";
				}
			} //else simpan
		}
		?>

		<?php
		if (isset($_GET["pro"]) && $_GET["pro"] == "hapus") {
			$id_code = $_GET["kode"];
			$sql = "delete from `$tbcode` where `id_code`='$id_code'";
			$hapus = process($conn, $sql);
			if ($hapus) {
				echo "<script>alert('Data $id_code berhasil dihapus !');document.location.href='?mnu=code';</script>";
			} else {
				echo "<script>alert('Data $id_code gagal dihapus...');document.location.href='?mnu=code';</script>";
			}
		}
		?>