<?php
session_start();
error_reporting(0);
include "../../timeout.php";
include "koneksi.php";
if($_SESSION[login]==1){
	if(!cek_login()){
		$_SESSION[login] = 0;
	}
}
if($_SESSION[login]==0){
  header('location:../../logout.php');
}

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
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
    <link rel="stylesheet" href="../../css/demos.css">
<script src="js/jquery-1.8.2.js"></script>
	<script src="js/ui.core.js"></script>
	<script src="js/ui.datepicker.js"></script>
	<script>
	$(function() {
		$( "#datepicker1" ).datepicker({
			changeMonth: true,
			changeYear: true
		});
		$("#datepicker1").datepicker("option","dateFormat","yy-mm-dd");
	});
	</script>

	<script type="text/javascript" src="../../js/wysiwyg/jquery.wysiwyg.js"></script>
    <script type="text/javascript">
	var $konf = jQuery.noConflict();
	$konf(document).ready(function() {
		$konf('#wysiwyg').wysiwyg();
		 
	});
    </script>    
   <script>
   function cekForm(){
        if (document.fValidate.namapasien.value == "") {
            alert("Nama tidak boleh kosong");
            document.forms['fValidate'].namapasien.focus();
            return true;
        } else if (document.fValidate.tgllhr.value == "") {
            alert("tanggal lahir tidak boleh kosong");
            document.forms['fValidate'].tgllhr.focus();
            return false;
        } else if (document.fValidate.pekerjaan.value == "") {
            alert("nama pekerjaan tidak boleh kosong");
            document.forms['fValidate'].pekerjaan.focus();
            return false;
       } else if (document.fValidate.alamat.value == "") {
            alert("nama pekerjaan tidak boleh kosong");
            document.forms['fValidate'].alamat.focus();
            return false;
       } else if (document.fValidate.tgldaftar.value == "") {
            alert("tanggal tidak boleh kosong");
           document.forms['fValidate'].tgldaftar.focus();
            return false;
        } else {
				simpan();
        }

    }


   
   </script>

    <script type="text/javascript" src="../../js/blend/jquery.blend.js"></script>
	<script type="text/javascript" src="../../js/ui.core.js"></script>
	<script type="text/javascript" src="../../js/ui.sortable.js"></script>    
    <script type="text/javascript" src="../../js/ui.dialog.js"></script>
    <script type="text/javascript" src="../../js/effects.js"></script>
	<link rel="stylesheet" href="../../css/themes/base/jquery.ui.all.css">
	<script src="../../js/jquery-1.8.2.js"></script>
	<script src="../../js/ui/jquery.ui.core.js"></script>
	<script src="../../js/ui/jquery.ui.widget.js"></script>
	<script src="../../js/ui/jquery.ui.datepicker.js"></script>
    <link rel="stylesheet" href="../../css/demos.css">
	<script>
	var $konf=jQuery.noConflict();
	$konf(function() {
		$konf( "#datepicker" ).datepicker();
	});
	</script>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<title>Input Pasien</title>
</head>

<body>
<div class='navbar'>
    <div class='navbar-inner'>
    
    <ul class='nav'>
    <li class='active'><a href='mod.php?mod=input_pasien'>Tambah Penyakit</a></li>
    <li class='active' style="margin-left:10px;"><a onclick='self.history.back()'>Back</a></li>
    </ul>
    </div>
    </div>
<h3><center><i  class="icon-plus-sign"></i>Tambah Penyakit</center></h3>
<span class="content">
<?php
mysql_connect("localhost", "root", "");
mysql_select_db("db_penyakitkelinci");

$tampil=mysql_query("SELECT * FROM tbl_penyakit");
	$baris=mysql_num_rows($tampil);
	if($baris>0){
		$kodeid= $baris+1;
		$autoid = "GA00".$kodeid;
		
	}else{
		$autoid="GA001";
	}
//	echo "$baris";

$query = "SELECT max(*) FROM tbl_penyakit";
$hasil = mysql_query($query);
$data  = mysql_fetch_array($hasil);
$idMax = $data['maxID'];
$noUrut = (int) substr($idMax, 4, 4);

$noUrut++;
$char = "GA00";
$newID = $char . sprintf("%01s", $noUrut);
$newID2 = $char . (sprintf("%01s", $noUrut)+1);

?>
</span>

<form action="aksi.php?act=simpan_penyakit" method="post" name="fValidate">

        <table class="datatable" style="padding-left:30px">
        
		 <tr>
         <td width="10%"></td>
            <td width="29%"><font size="2" face="verdana"><p>No Registrasi</p></font></td>
            <td>:</td>
            <td><input type="text" class="text" name="id_penyakit" size="45" readonly="" value="<?php echo $autoid; ?>"></td>
        </tr>
      <tr>
      
      <td></td>
            <td width="29%"><font size="2" face="verdana"><p>Nama penyakit</p></font></td>
            <td>:</td>
            <td><input type="text" class="text" name="nama_penyakit" size="45" maxlength="45"/></td>
        </tr>
<tr><td></td>
  <tr>
      
      <td></td>
            <td width="29%"><font size="2" face="verdana"><p>Penanganan</p></font></td>
            <td>:</td>
            <td><input type="text" class="text" name="penanganan" size="45" maxlength="245"/></td>
        </tr>
<tr><td></td>

  <tr>
      
      <td></td>
            <td width="29%"><font size="2" face="verdana"><p>Penyebab</p></font></td>
            <td>:</td>
            <td><input type="text" class="text" name="penyebab" size="45" maxlength="255"/></td>
        </tr>
<tr><td></td>
   
        <tr><td></td>
            <td>&nbsp;</td>
			<td></td>
            <td width="71%"><span><input name="simpan_penyakit" value="simpan" type="submit" onClick="cekForm()"/></span>&nbsp;<input name="reset" class="buttonblue" type="reset" value="Reset" /></span></td>
        </tr>
        </table>
        </form>
       

</body>
</html>
