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
    <li class='active'><a href='mod.php?mod=input_pasien'>Tambah Gejala</a></li>
    <li class='active' style="margin-left:10px;"><a onclick='self.history.back()'>Back</a></li>
    </ul>
    </div>
    </div>
<h3><center><i  class="icon-plus-sign"></i>Tambah Gejala</center></h3>
<span class="content">
<?php
mysql_connect("localhost", "root", "");
mysql_select_db("db_penyakitkelinci");

$tampil=mysql_query("SELECT * FROM tbl_gejala");
	$baris=mysql_num_rows($tampil);
	if($baris>0){
		$kodeid= $baris+1;
		$autoid = "GA00".$kodeid;
		
	}else{
		$autoid="GA001";
	}
//	echo "$baris";

$query = "SELECT max(*) FROM tbl_gejala";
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

<form action="aksi.php?act=simpan" method="post" name="fValidate">

        <table class="datatable" style="padding-left:30px">
        
		 <tr>
         <td width="10%"></td>
            <td width="29%"><font size="2" face="verdana"><p>No Registrasi</p></font></td>
            <td>:</td>
            <td><input type="text" class="text" name="id_gejala" size="45" readonly="" value="<?php echo $autoid; ?>"></td>
        </tr>
      <tr>
      
      <td></td>
            <td width="29%"><font size="2" face="verdana"><p>Nama Rumah</p></font></td>
            <td>:</td>
            <td><input type="text" class="text" name="nama_rumah" size="45" maxlength="45"/></td>
        </tr>
    
        <tr><td></td>
            <td width="29%" valign="middle"><font size="2" face="verdana">
            <p>Luas Rumah</p>
            </font></td>
            <td>:</td>
            <td>
            	<select class="smallInput" name="luas_rumah">
                <option> --Luas Rumah-- </option>
        	<option>> 500 m2</option>
        	<option>250 m2 > 500 m2</option>
        	<option>200 m2 > 250 m2</option>
        	<option>150 m2 > 200 m2</option>
        	<option>> 100 m2</option>
         
        </select>
            </td>
        </tr>
		
		 <tr><td></td>
            <td width="29%" valign="middle"><font size="2" face="verdana">
            <p>Harga</p>
            </font></td>
            <td>:</td>
            <td>
            	<select class="smallInput" name="harga">
                <option> --Harga-- </option>
        	<option>> Rp. 1.500.000.000</option>
        	<option>Rp. 1.000.000.000 > Rp. 1.500.000.000</option>
        	<option>Rp. 500.000.000 > Rp. 1.000.000.000</option>
        	<option>Rp. 250.000.000 > Rp. 500.000.000</option>
        	<option>< Rp. 250.000.000</option>
         
        </select>
            </td>
        </tr>
		
		<tr><td></td>
            <td width="29%" valign="middle"><font size="2" face="verdana">
            <p>Sertifikat</p>
            </font></td>
            <td>:</td>
            <td>
            	<select class="smallInput" name="sertifikat">
                <option> --sertifikat-- </option>
        	<option>Surat hak milik</option>
        	<option>Hak Guna Bangunan</option>
        	<option>lainnya (ppjb, girik, adat dll)</option>
               </select>
            </td>
        </tr>
		
		<td></td>
            <td width="29%"><font size="2" face="verdana"><p>Jumlah Kamar</p></font></td>
            <td>:</td>
            <td><input type="text" class="text" name="jumlah_kamar" size="45" maxlength="45"/></td>
        </tr>
		
		<tr><td></td>
            <td width="29%" valign="middle"><font size="2" face="verdana">
            <p>Sumber Air</p>
            </font></td>
            <td>:</td>
            <td>
            	<select class="smallInput" name="sumber_air">
                <option> --Sumber air-- </option>
        	<option>PAM</option>
        	<option>Sumur</option>
               </select>
            </td>
        </tr>
		
		<tr><td></td>
            <td width="29%" valign="middle"><font size="2" face="verdana">
            <p>Fasilitas</p>
            </font></td>
            <td>:</td>
            <td>
            	<select class="smallInput" name="fasilitas">
                <option> --fasilitas-- </option>
        	<option>AC</option>
        	<option>Garasi</option>
			<option>Kolam Renang</option>
        	<option>Taman</option>
			<option>Telepon</option>
               </select>
            </td>
        </tr>
		
		<tr><td></td>
            <td width="29%" valign="middle"><font size="2" face="verdana">
            <p>akses pasar</p>
            </font></td>
            <td>:</td>
            <td>
            	<select class="smallInput" name="akses_pasar">
                <option> --akses Pasar-- </option>
        	<option>> 1 km</option>
        	<option>500 - 750 m</option>
			<option>250 - 500 m</option>
        	<option>50 - 250 m</option>
			<option>< 50 m</option>
               </select>
            </td>
        </tr>
		
		<tr><td></td>
            <td width="29%" valign="middle"><font size="2" face="verdana">
            <p>akses rumah sakit</p>
            </font></td>
            <td>:</td>
            <td>
            	<select class="smallInput" name="akses_rumahsakit">
                <option> --akses rumah sakit-- </option>
        	<option>> 1 km</option>
        	<option>500 - 750 m</option>
			<option>250 - 500 m</option>
        	<option>50 - 250 m</option>
			<option>< 50 m</option>
               </select>
            </td>
        </tr>
		
		<tr><td></td>
            <td width="29%" valign="middle"><font size="2" face="verdana">
            <p>akses jalan raya</p>
            </font></td>
            <td>:</td>
            <td>
            	<select class="smallInput" name="akses_jalanraya">
                <option> --akses jalan raya-- </option>
        	<option>> 1 km</option>
        	<option>500 - 750 m</option>
			<option>250 - 500 m</option>
        	<option>50 - 250 m</option>
			<option>< 50 m</option>
               </select>
            </td>
        </tr>
		
        <tr><td></td>
            <td>&nbsp;</td>
			<td></td>
            <td width="71%"><span><input name="simpan" value="simpan" type="submit" onClick="cekForm()"/></span>&nbsp;<input name="reset" class="buttonblue" type="reset" value="Reset" /></span></td>
        </tr>
        </table>
        </form>
       

</body>
</html>
