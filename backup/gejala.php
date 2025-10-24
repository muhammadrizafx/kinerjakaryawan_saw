<?php
session_start();
error_reporting(0);
include "../../timeout.php";

if($_SESSION[login]==1){
	if(!cek_login()){
		$_SESSION[login] = 0;
	}
}
if($_SESSION[login]==0){
  header('location:../../logout.php');
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"><head>
 <meta http-equiv="content-type" content="text/html; charset=utf-8" />
<?php include "../koneksi.php";
include"class_paging.php";
?>
<link href="../../css/bootstrap.css" rel="stylesheet">
    <link href="../../css/template.css" rel="stylesheet">
    <link href="../../js/google-code-prettify/prettify.css" rel="stylesheet">
    <script type="text/javascript" src="../../js/ui.dialog.js"></script>
    <script type="text/javascript" src="../../js/effects.js"></script>
	<link rel="stylesheet" href="../../css/themes/base/jquery.ui.all.css">
	<script src="../../js/jquery-1.8.2.js"></script>
	<script src="../../js/ui/jquery.ui.core.js"></script>
	<script src="../../js/ui/jquery.ui.widget.js"></script>
	<script src="../../js/ui/jquery.ui.datepicker.js"></script>
<script src="js/jquery-1.8.2.js"></script>
	<script src="js/ui.core.js"></script>
	<script src="js/ui.datepicker.js"></script>
	<script>
	$(function() {
		$( "#datepicker2" ).datepicker({
			changeMonth: true,
			changeYear: true
		});
		$("#datepicker2").datepicker("option","dateFormat","yy-mm-dd");
	});
	</script>

<?php
session_start();
error_reporting(0);
include "../../timeout.php";

if($_SESSION[login]==1){
	if(!cek_login()){
		$_SESSION[login] = 0;
	}
}
if($_SESSION[login]==0){
  header('location:../../logout.php');
}

?>

   	<script>
	var $konf=jQuery.noConflict();
	$konf(function() {
		$konf( "#datepicker" ).datepicker();
	});
	</script>
    <script type="text/javascript" src="../../js/blend/jquery.blend.js"></script>
	<script type="text/javascript" src="../../js/ui.core.js"></script>
	<script type="text/javascript" src="../../js/ui.sortable.js"></script>    
    <script type="text/javascript" src="../../js/ui.dialog.js"></script>
    <script type="text/javascript" src="../../js/effects.js"></script>
    <!--[if IE6]>
	<link rel="stylesheet" type="text/css" href="css/iefix.css" />
    <![endif]-->
    <!--[if IE 6]>
	<link rel="stylesheet" type="text/css" href="css/iefix.css" />
	<script src="js/pngfix.js"></script>
    <script>
        DD_belatedPNG.fix('#menu ul li a span span');
    </script>    
    <![endif]-->
</head>   
</head><body>
 <?php
    $aksi="aksi.php";
switch($_GET['act']){
  // Tampilkan pd tabel
  default:
    echo "
	    <div class='navbar'>
    <div class='navbar-inner'>
    
    <ul class='nav'>
    <li class='active'><a href='mod.php?mod=input_pasien&act=simpan'>Tambah Gejala</a></li>

    </ul>
    </div>
    </div>
	<table  class='table table-striped'>
	
          <tr style=' align:center; valign='middle'>
		  <td>No</td>
			 <td>No Reg</td>
    <td >Nama Rumah</td>
    <td >Luas Rumah</td>
    <td >Harga</td>
    <td >Sertifikat</td>
    <td >Jumlah Kamar</td>
    <td >Sumber Air</td>
    <td >fasilitas</td>
    <td >akses pasar</td>
    <td >akses rumahsakit</td>
    <td >akses jalanraya</td>

		  <td>Aksi</td>
		  </tr>";

    $p      = new Paging;
    $batas  = 10;
    $posisi = $p->cariPosisi($batas);
    $tampil=mysql_query("SELECT * FROM tbl_alternatif ORDER BY id_rumah DESC LIMIT $posisi,$batas");
    $no = $posisi+1;
    while ($r=mysql_fetch_array($tampil)){
      echo "
	  			<tr align=center>
				<td width=20>$no</td>
                <td width=70>$r[0]</td>
                <td width=70>$r[1]</td>
                <td width=70>$r[2]</td>
                <td width=70>$r[3]</td>
                <td width=70>$r[4]</td>
                <td width=70>$r[5]</td>
                <td width=70>$r[6]</td>
                <td width=70>$r[7]</td>
                <td width=70>$r[8]</td>
                <td width=70>$r[9]</td>
                <td width=70>$r[10]</td>
          
				
                <td width=75>
	    <div class='btn-group'>
     <a href=mod.php?mod=pasien&act=edit&noreg=$r[id_rumah] class='btn' >Edit</a>

    <a class='btn' href='aksi.php?mod=pasien&act=hapus&kodehapus=$r[id_rumah]' onClick=\"return confirm('Apakah Anda akan menghapusnya?')\">Hapus</a>
    </div>   
                
                
             
		        </tr>";
      $no++;
    }
    echo "</table>";
    $jmldata=mysql_num_rows(mysql_query("SELECT * FROM tbl_alternatif "));
    $jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
    $linkHalaman = $p->navHalaman($_GET[halaman], $jmlhalaman);
	echo "";
    echo "<div id=paging>Halaman: 

<a> $linkHalaman</a></div><br>";
    break;

  case "edit":
    $edit = mysql_query("SELECT * FROM tbl_alternatif WHERE id_rumah='$_GET[noreg]'");
    $r    = mysql_fetch_array($edit);
	
    echo "
<div class='navbar'>
    <div class='navbar-inner'>
    
    <ul class='nav'>
    <li class='active'><a href='#'>Edit Pasien</a></li>
    <li onclick='self.history.back()'><a href='#'>Cancel</a></li>
    
    </ul>
    </div>
    </div>    
    <h2 >Edit Gejala</h2>
          <form style='margin-left:30px;' method='POST' action='aksi.php?mod=pasien&act=edit'>
          <input type=hidden name=id_gejala value=$r[id_gejala]>
           <table>
          <tr><td>Nama Gejala</td><td>     :</td><td> <input type=text name='nm_gejala' size=40 value='$r[nm_gejala]'></td></tr>
          
  



        
  ";
    echo "<tr><td></td><td><td colspan='2'><input type='submit' value='update' name=ubah>
                            <input type='button' value='Batal' onclick='self.history.back()'></td></tr>
          </table>
		  </form>";
    break;  
}
?>

</body>
</html>
