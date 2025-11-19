<?php   
    $gid_ta = "";
	$gnama_ta = "";
	$gdeskripsi = "";
	$gstatus = "";
	
	$sql = "select * from `$tbta` where `status`='Aktif'";
	$ada = getJum($conn, $sql);
	if($ada>0){
	$d = getField($conn, $sql);
	$gid_ta = $d["id_ta"];
	$gnama_ta = $d["nama_ta"];
	$gdeskripsi = $d["deskripsi"];
	$gstatus = $d["status"];
	}
	?>
        <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-body">
				
                  <h4 class="card-title">Data Tahun Ajaran </h4><hr>
					<div class="row">
						<div class="col-md-6">
						  <?php echo $gnama_ta;?>
						</div>
					</div>	
                    <div class="row">
					    <div class="col-md-12">
						  <label for="deskripsi">Deskripsi : </label>
						  <?php echo $gdeskripsi;?></div> 
					</div>
                </div>
            </div>
		   </div>	
		</div>