<?php
$id=$_GET['id'];
   
   include "koneksi.php";
   
   	$w="delete from tbl_rangking";
	mysql_query($w)or die(mysql_error());
	
	
	$data=mysql_query("SELECT max(produktifitas_pekerjaan) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k1 = $d[0];
	
	$data=mysql_query("SELECT max(komunikasi) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k2 = $d[0];
	$data=mysql_query("SELECT max(kerjasama) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k3 = $d[0];
	$data=mysql_query("SELECT min(tanggung_jawab) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k4 = $d[0];
	$data=mysql_query("SELECT max(kehadiran) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k5 = $d[0];
	

	
$result = mysql_query("SELECT * FROM tbl_alternatif");
 while($data = mysql_fetch_array($result)) {   
 $nama_rumah = $data[1];
 $produktifitas_pekerjaan = $data[2];
 $komunikasi = $data[3];
 $kerjasama = $data[4];
 $tanggung_jawab = $data[5];
 $kehadiran = $data[6];

 	
$c1= $produktifitas_pekerjaan/$k1;
$c2= $komunikasi/$k2;
$c3= $kerjasama/$k3;
$c4= $k4/$tanggung_jawab;
$c5= $kehadiran/$k5;

//echo "$c2 <br></br>";
 
$nilaiakhir= ($c1*0.3)+($c2*0.2)+($c3*0.2)+($c4*0.1)+($c5*0.2);
	//echo $nilaiakhir;

	$tampil=mysql_query("SELECT * FROM tbl_rangking");
	$baris=mysql_num_rows($tampil);
	if($baris>0){
		$kodeid= $baris+1;
		$autoid = "P000".$kodeid;
	}else{
		$autoid="P0001";
	}
	
	mysql_query("INSERT INTO tbl_rangking VALUES('$autoid','$nama_rumah','$nilaiakhir')");

 }
	

	
	
	
	//header("location:report.php?kode_id=$autoid");

?>