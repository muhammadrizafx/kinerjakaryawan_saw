<?php
switch($_GET[mod]){
	default:
		include "modul/mod_user/";
		break;
	case "home":
		 echo "Selamat Datang di Halaman admin <br />Silahkan gunakan fasilitas menu untuk mengakses module2";
		break;
	case "alternatif":
		include "alternatif.php";
	case "prediksi":
		include "prediksi.php";
		break;
	case "basispengetahuan":
		include "basispengetahuan.php";
		break;

	case "riwayat":
		include "modul/mod_riwayat/cari.php";
		break;
	case "logout":
		include "logout.php";
		break;
	case "input_pasien":
		include "input.php";
		break;
	case "input_penyakit":
		include "input_penyakit.php";
		break;
	
	case "input_basis":
		include "input_basis.php";
		break;





}
?>
