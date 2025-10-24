<?php
$id=$_GET['id'];
   
   include "koneksi.php";
   
   	$w="delete from tbl_rangking";
	mysql_query($w)or die(mysql_error());
	
	
	$data=mysql_query("SELECT min(luas_rumah) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k1 = $d[0];
	$data=mysql_query("SELECT max(harga) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k2 = $d[0];
	$data=mysql_query("SELECT max(sertifikat) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k3 = $d[0];
	$data=mysql_query("SELECT min(jumlah_kamar) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k4 = $d[0];
	$data=mysql_query("SELECT min(sumber_air) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k5 = $d[0];
	$data=mysql_query("SELECT min(fasilitas) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k6 = $d[0];
	$data=mysql_query("SELECT max(akses_pasar) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k7 = $d[0];
	$data=mysql_query("SELECT min(akses_rumahsakit) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k8 = $d[0];
	$data=mysql_query("SELECT max(akses_jalanraya) FROM tbl_alternatif ");
	$d=mysql_fetch_array($data);
	$k9 = $d[0];
	
	
$result = mysql_query("SELECT * FROM tbl_alternatif");
 while($data = mysql_fetch_array($result)) {   
 $nama_rumah = $data[1];
 $luas_rumah = $data[2];
 $harga = $data[3];
 $sertifikat = $data[4];
 $jumlah_kamar = $data[5];
 $sumber_air = $data[6];
 $fasilitas = $data[7];
 $akses_pasar = $data[8];
 $akses_rumahsakit = $data[9];
 $akses_jalanraya = $data[10];
 
$c1= $k1/$luas_rumah;
$c2 =$harga/$k2;
$c3= $sertifikat/$k3;
$c4= $k4/$jumlah_kamar;
$c5= $k5/$sumber_air;
$c6= $k6/$fasilitas;
$c7= $akses_pasar/$k7;
$c8= $k8/$akses_rumahsakit;
$c9= $akses_jalanraya/$k9;

 
$nilaiakhir= ($c1*0.09)+($c2*0.13)+($c3*0.12)+($c4*0.09)+($c5*0.11)+($c6*0.1)+($c7*0.14)+($c8*0.1)+($c9*0.12);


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
	

	
	
	
	header("location:report.php?kode_id=$autoid");

?>