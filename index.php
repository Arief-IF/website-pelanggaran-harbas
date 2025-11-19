<?php
if (version_compare(phpversion(), "5.3.0", ">=")  == 1)
	error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
else
	error_reporting(E_ALL & ~E_NOTICE);
?>
<?php
session_start();
//error_reporting(0);
require_once "konmysqli.php";

$mnu = "";
if (isset($_GET["mnu"])) {
	$mnu = $_GET["mnu"];
}

if(!isset($_SESSION["cid"])){
die("<script>location.href='login.php';</script>");
}
	
require_once"layout/head.php";
require_once"layout/navbar.php";
require_once"layout/sidebar.php";
?>
<div class="main-container">
	<div class="pd-ltr-20 xs-pd-20-10">
		<div class="min-height-200px">
			<div class="page-header">
				<div class="row">
					<div class="col-md-12">
						<?php
							if($mnu=="admin"){include"admin/admin.php";}
							else if($mnu=="profile"){include"profile.php";}
							else if($mnu=="siswa"){include"siswa/siswa.php";}
							else if($mnu=="spelanggaran"){include"siswa/spelanggaran.php";}
							else if($mnu=="user"){include"user/user.php";} 
							else if($mnu=="code"){include"code/code.php";}
							else if($mnu=="import"){include"siswa/import.php";}
							else if($mnu=="pelanggaran"){include"pelanggaran/pelanggaran.php";}
							else if($mnu=="logout"){require_once"logout.php";}
                            else{include"home.php";}
						?>
			            </div>
					</div>
				</div>
			</div>
			<div class="footer-wrap pd-20 mb-20 card-box">
				Aplikasi Ini Adalah Media Pelanggaran Siswa/i SMK HARAPAN BANGSA.</a>
		</div>
	</div>
</div>

		
<?php
include"layout/js.php";
?>
 

	

	

	

	
