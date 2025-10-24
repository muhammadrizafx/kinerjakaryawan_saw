<?php
session_start();

$act=$_GET['act'];
include "koneksi.php";

	



$tampil=mysql_query("SELECT * FROM tbl_alternatif");
	$baris1=mysql_num_rows($tampil);
	if($baris1>0){
		$kodeid= $baris1;
		$autoid = "".($baris1);
		$kodeya = "".($baris1-1);
		$kodeid = "".($baris1+1);
	}else{
		$kodeid="";
	}
	
//	echo $kodeid;

	//echo "$baris";
$nama=mysql_real_escape_string ($_POST['nama']);

$k1=mysql_real_escape_string ($_POST['k1']);
$k2=mysql_real_escape_string ($_POST['k2']);
$k3=mysql_real_escape_string ($_POST['k3']);

$k4=mysql_real_escape_string ($_POST['k4']);
$k5=mysql_real_escape_string ($_POST['k5']);
//$ya=mysql_real_escape_string($_POST['ya']);
//$kdhapus=mysql_real_escape_string($_POST['id_gejala']);
$kodehapus = $_GET['kodehapus'];

if($_POST['simpan']){
	include "koneksi.php";

	//$q="UPDATE tbl_gejala set ya = '$kodeid' WHERE id_gejala = '$autoid'";
	//mysql_query($q)or die(mysql_error());
	mysql_query("insert into tbl_alternatif values('$kodeid','$nama','$k1','$k2','$k3','$k4','$k5')") or die (mysql_error());	
	
header("location:mod.php?mod=alternatif");
	
//	$z="UPDATE tbl_gejala set ya = '$kodeid' WHERE id_gejala = '$autoid'";
//	mysql_query($z)or die(mysql_error());
}elseif($_POST['simpan_penyakit']) {
mysql_query("insert into tbl_penyakit values('$kodeidpenyakit','$namapenyakit','$penanganan','$penyebab')") or die (mysql_error());	
header("location:mod.php?mod=prediksi");

}elseif($_POST['simpan_basispengetahuan']) {
mysql_query("insert into tbl_basispengetahuan values('$nm_penyakit','$nm_gejala','$nilaicf')") or die (mysql_error());	
header("location:mod.php?mod=basispengetahuan");
	}elseif($_POST['ubah']) {
	$q="update tbl_gejala set  nm_gejala='$nm_gejala' where id_gejala	='$id_gejala'";
	mysql_query($q)or die(mysql_error());
	header("location:mod.php?mod=pasien");

	}elseif($act=='hapus'){
	//$z="UPDATE tbl_gejala set ya = 'F001' WHERE id_gejala = '$kodeya'";
//	mysql_query($z)or die(mysql_error());	
	
		
	$w="delete from tbl_alternatif WHERE kode = '$kodehapus'";
	mysql_query($w)or die(mysql_error());	
	header("location:mod.php?mod=alternatif");
	}elseif($act=='hapus_penyakit'){
		
	$w="delete from tbl_penyakit WHERE id_penyakit = '$kodehapus'";
	mysql_query($w)or die(mysql_error());	
	header("location:mod.php?mod=penyakit");
	}elseif($act=='hapus_basis'){
		
	$w="delete from tbl_basispengetahuan WHERE nama_penyakit = '$kodehapus'";
	mysql_query($w)or die(mysql_error());	
	header("location:mod.php?mod=basispengetahuan");
		}elseif($_POST['edit_penyakit']) {
	$q="update tbl_penyakit set  nama_penyakit='$namapenyakit',penanganan='$penanganan',penyebab='$penyebab' where id_penyakit	='$id_penyakit'";
	mysql_query($q)or die(mysql_error());
	header("location:mod.php?mod=penyakit");
		}elseif($_POST['edit_basis']) {
	$q="update tbl_basispengetahuan set gejala='$nm_gejala',nilai='$nilaicf' where nama_penyakit = '$namapenyakit'";
	mysql_query($q)or die(mysql_error());
	header("location:mod.php?mod=basispengetahuan");

	}


?>
