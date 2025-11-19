<h3>Masukan Data Siswa </h3>
<form name="import_export_form" method="post" action="" enctype="multipart/form-data">
    <label>Pilih File Excel (.xls) : </label>
	<input type="file" required id="excelfile"  name="excelfile"  class="btn btn-light"/>
    <input  class="btn btn-success" type="submit" id="import" value="Import Now" name="IMPORT2"/>
	<a href="downloadget.php?nf=datasisiswa.xls"><input class="btn btn-danger" class="btn btn-danger" name="Download" type="button" id="Download" value="Download" /></a>
</form>

<?php 
if(isset($_POST["IMPORT2"])){
//$sql="Truncate `$tbsiswa`";
//$hapus=process($conn,$sql);
		require_once 'Excel/reader.php';
		$data = new Spreadsheet_Excel_Reader();
		$data->setOutputEncoding('CP1251');
		$filename = $_FILES['excelfile']['tmp_name'];
		$nf = $_FILES['excelfile']['name'];
	
	$data->read($filename);
		
	$n=0;  
	for($x =2; $x <=count ($data->sheets[0]["cells"]); $x++){
		$NO = $data->sheets[0]["cells"][$x][1];
		$nisn= $data->sheets[0]["cells"][$x][1];
		$nama_siswa= $data->sheets[0]["cells"][$x][2];
		$point= $data->sheets[0]["cells"][$x][3];
		$kelas= $data->sheets[0]["cells"][$x][4];
		$jurusan= $data->sheets[0]["cells"][$x][5];
		$tanggal_lahir= $data->sheets[0]["cells"][$x][6];
		$jenis_kelamin= $data->sheets[0]["cells"][$x][7];
		$alamat= $data->sheets[0]["cells"][$x][8];
		$email= $data->sheets[0]["cells"][$x][9];
		$telepon= $data->sheets[0]["cells"][$x][10];
		$status= $data->sheets[0]["cells"][$x][11];
		$keterangan="Import Datalatih File $nf ke $no";

    $sql=" INSERT INTO `$tbsiswa` (
					`nisn` ,
					`nama_siswa` , 
					`point` ,
					`kelas` ,
					`jurusan` ,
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
					'$kelas',
                    '$jurusan', 					
					'$tanggal_lahir',
					'$jenis_kelamin',
					'$alamat',
					'$email',
					'$telepon', 
					'$status',
					'$keterangan'
					)";
	$simpan=process($conn,$sql);$n++;
	if ($simpan) {
		echo "<script>alert('Data $nisn berhasil disimpan !');document.location.href='?mnu=siswa';</script>";
				} else {
		echo "<script>alert('Data $nisn gagal disimpan...');document.location.href='?mnu=siswa';</script>";
				}
	}	
}
?>