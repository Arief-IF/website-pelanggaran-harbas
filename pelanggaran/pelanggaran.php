<?php
$pro = "simpan";
$id_pelanggaran= ""; 
$nisn= "";
$kelas = "";
$id_ta = "";
$id_code = "";
$tanggal = "";
$jam = ""; 
$catatan = "";
?>

<link type="text/css" href="<?php echo "$PATH/base/"; ?>ui.all.css" rel="stylesheet" />
<script type="text/javascript" src="<?php echo "$PATH/"; ?>jquery-1.3.2.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/"; ?>ui/ui.core.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/"; ?>ui/ui.datepicker.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/"; ?>ui/i18n/ui.datepicker-id.js"></script>

<script type="text/javascript">
	function PRINT() {
		win = window.open('pelanggaran/pelanggaran_print.php', 'win', 'width=1000, height=400, menubar=0, scrollbars=1, resizable=0, location=0, toolbar=0, status=0');
	}
</script>

<script type="text/javascript"> 
function PRINTS(v){ 
win=window.open('pelanggaran/prints.php?v='+v,'win','width=1000, height=400, menubar=0, scrollbars=1, resizable=0, location=0, toolbar=0, jenis_kelamin=0'); } 
</script>

<div class="pd-20 card-box mb-30">
	<div class="clearfix mb-20">
		<div class="pull-left">
			<h4 class="text-blue h4">Data Pelanggaran : | <img src='ypathicon/print.png' title='PRINT' OnClick="PRINT()"> | </h4>
		</div>
	</div>
				<div class="table-responsive">
						<table class="table table-striped" id="myTable">
						<thead>
							<tr>
								<th width="3%">No</th>
								<th width="30%">Pelanggaran</th>
								<th width="3%">Point</th>
								<th width="3%">Cetak</th>
							</tr>
						</thead>
						<tbody>
				<?php
				$sqld = "select * from `$tbsiswa` ";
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
						$spoint = 100;
						$total=0;
						
											$sql = "select * from `$tbpelanggaran` where `nisn`='$nisn'";
											$gab="<ol>";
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
					
													$total=$spoint - $spoin;
													$jam = $d["jam"];
													$waktu= WKT($tanggal)." ". $jam." Wib";
													$catatan = $d["catatan"];
													$gab.="<li>$pelanggaran ($catatan $waktu) @ $point Point</li>"; 
											}
											$gab.="</ol>";
											}
											else{
												$gab="[Null pelanggaran]";
											}
											$sisa=$spoint - $spoin;
					
					echo"<tr><td>$no</td>
					<td><b>Nama Siswa: $nama | Kelas: $kelas</b><br><small><i>$gab<br></small></i></td>	
                            <td><label title='$spoint-$total'>$sisa</label></td>	
                            <td><img src='ypathicon/print.png' alt='PRINT' OnClick='PRINTS(\"$nisn\")'></td>							
						</tr>";
						$no++;
					}
				} 
				else {
					echo "<tr><td colspan='6'><blink>Maaf, Data Pelanggaran belum tersedia...</blink></td></tr>";
				}
				?>
			</tbody>
		</table>
	</div>
</div>
		