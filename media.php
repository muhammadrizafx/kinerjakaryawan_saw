<?php
session_start();
error_reporting(0);
include "timeout.php";
include "config/koneksi.php";

if($_SESSION[login]==1){
	if(!cek_login()){
		$_SESSION[login] = 0;
	}
}
if($_SESSION[login]==0){
  header('location:/logout.php');
}

?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Selamat Datang Di Aplikasi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="rocklinux" >
		<script src="js/jquery.js"></script>
    <script src="js/bootstrap-transition.js"></script>
    <script src="js/bootstrap-alert.js"></script>
    <script src="js/bootstrap-modal.js"></script>
    <script src="js/bootstrap-dropdown.js"></script>
    <script src="js/bootstrap-scrollspy.js"></script>
    <script src="js/bootstrap-tab.js"></script>
    <script src="js/bootstrap-tooltip.js"></script>
    <script src="js/bootstrap-popover.js"></script>
    <script src="js/bootstrap-button.js"></script>
    <script src="js/bootstrap-collapse.js"></script>
    <script src="js/bootstrap-carousel.js"></script>
    <script src="js/bootstrap-typeahead.js"></script>
    <script src="js/bootstrap-affix.js"></script>

    <script src="js/holder/holder.js"></script>
    <script src="js/google-code-prettify/prettify.js"></script>

    <!-- Le styles -->
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/template.css" rel="stylesheet">
    <link href="js/google-code-prettify/prettify.css" rel="stylesheet">
    <style type="text/css">
      body {
        padding-top: 60px;
        padding-bottom: 40px;
      }
      .sidebar-nav {
        padding: 9px 0;
      }

      @media (max-width: 980px) {
        /* Enable use of floated navbar text */
        .navbar-text.pull-right {
          float: none;
          padding-left: 5px;
          padding-right: 5px;
        }
      }
    </style>
</head>

<body>
<!-- WRAPPER START -->
    <div class="navbar navbar-inverse navbar-fixed-top">
      <div class="navbar-inner">
        <div class="container-fluid">
          <button type="button" class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse">
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <a class="brand" href="#">Penilaian Karyawan</a>
          <div class="nav-collapse collapse">
            <p class="navbar-text pull-right">
              Selamat Datang <a href="#" class="navbar-link"> <?php echo $_SESSION['user'];?> |  <a href="logout.php" class="btn-small btn-danger">Logout</a></a>
            </p>
            <ul class="nav">
              <li class="active"><a href="media.php?mod=home">Beranda</a></li>
              <li><a href="mod.php?mod=alternatif" >Alternatif</a></li>
			    <li><a href="mod.php?mod=prediksi" >Perhitungan</a></li>

              
            </ul>
          </div><!--/.nav-collapse -->
        </div>
      </div>
    </div>
	<div class="bungkusisi">
	<div class="headjudul">
			<h2>Sistem Pendukung keputusan Penilaian Kinerja Karyawan Terbaik</h2>
	
	
	</div>
	
	<div class="kiriisi">
	<table border="0" width="80%">
	<tr>
	<td></td>
	<td> </td>
	<td> 
		
<h6><p>Menurut Undang-Undang Nomor 14 Tahun 1969 tentang Ketentuan Ketentuan Pokok Mengenai Tenaga Kerja dalam pasal 1 bahwa tenaga kerja adalah tiap orang yang mampu melakukan pekerjaan baik di dalam maupun di luar hubungan keja guna menghasilkan jasa atau barang untuk memenuhi kebutuhan masyarakat. Sama halnya Berdasarkan Ketentuan Pasal 1 Angka 2 UU No. 13 Tahun 2003, tenaga kerja adalah setiap orang yang mampu melakukan pekerjaan guna menghasilkan barang dan atau jasa, baik untuk memenuhi kebutuhan sendiri maupun untuk masyarakat (Wijayanti, 2010:01).</p>
	Karyawan merupakan kekayaan dalam suatu perusahaan. Aktivitas perusahaan tidak dapat berjalan apabila tanpa adanya keikutsertaan karyawan. Salah satu yang harus dilakukan karyawan dalam melakukan pekerjaannya  yaitu komunikasi. Karyawan perusahaan bertanggung jawab dalam menjelaskan tindakan perusahaan kepada khalayak yang memiliki kepentingan dengan organisasi atau perusahaan tersebut. Karyawan yang memiliki tugas berkaitan dengan publiknya harus memberikan perhatian serta menjadi saluran arus bolak-balik antara organisasi dan khalayak, karena khalayak yang berkepentingan akan selalu tertarik dengan apa saja yang dilakukan perusahaan. Khalayak dapat dibagi menjadi khalayak internal yaitu mereka yang terlibat dalam pekerjaan internal organisasi yaitu karyawan itu sendiri dan keluarganya serta khalayak eksternal, yaitu khalayak yang berada di luar organisasi misalnya masyarakat sekitar, konsumen, pemerhati lingkungan dan investor. 

	</td>
	</tr>


	</div>
	
	</div>



</div>

<footer class="footer">
      <div class="container">

     
      </div>
    </footer>
</body>
</html>
