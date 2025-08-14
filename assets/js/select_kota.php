<?php
if (!empty($_GET['q'])){
	if (ctype_digit($_GET['q'])) {
		$query = pg_query("SELECT * FROM akademik.tbl_kabupaten left JOIN akademik.tbl_provinsi ON akademik.tbl_kabupaten.id_prov = akademik.tbl_provinsi.id_prov where akademik.tbl_provinsi.id_prov=$_GET[q] order by nama");
		?>
        <?php $idkota_mhs=$tamp['idkota_mhs'];?>
        <option data-subtext="option subtext" value="<?php echo $idkota_mhs;?>" selected="selected">
        <?php if($idkota_mhs!=""){
  $q1 = pg_query("SELECT * FROM akademik.tbl_kabupaten where id_kab=$idkota_mhs");
  $tampil = pg_fetch_array($q1);
  echo $tampil['nama_kab'];

} 
		else if($idkota_mhs=="") {
		echo"<option selected value=''>Pilih Kota/Kab</option>";
		while($d = pg_fetch_array($query)){
			echo "<option value='$d[id_kab]&prop=$_GET[q]'>$d[nama_kab]</option>";
		}
		}

	}
}

if (empty($_GET['kel'])){

	if (!empty($_GET['kec']) and !empty($_GET['prop'])){
		if (ctype_digit($_GET['kec']) and ctype_digit($_GET['prop'])) {
			$query = pg_query("SELECT * FROM akademik.tbl_kecamatan left JOIN akademik.tbl_kabupaten ON akademik.tbl_kecamatan.id_kab = akademik.tbl_kabupaten.id_kab where akademik.tbl_kabupaten.id_kab=$_GET[kec] ORDER BY nama_kec");
			echo"<option selected value=''>Pilih Kecamatan</option>";
			while($d = pg_fetch_array($query)){
				echo "<option value='$d[id_kec]&kec=$d[id_kab]&prop=$d[id_prov]''>$d[nama_kec]</option>";
			}
		}
	}
} else {
	if (!empty($_GET['kec']) and !empty($_GET['prop'])){
		if (ctype_digit($_GET['kec']) and ctype_digit($_GET['prop'])) {
			$query = pg_query("SELECT * FROM akademik.tbl_kelurahan left JOIN akademik.tbl_kecamatan ON akademik.tbl_kelurahan.id_kec = akademik.tbl_kecamatan.id_kec where akademik.tbl_kecamatan.id_kec=$_GET[kel] ORDER BY nama_kel");
			echo"<option selected value=''>Pilih Kelurahan</option>";
			while($d = pg_fetch_array($query)){
				echo "<option value='$d[id_kel]'>$d[nama_kel]</option>";
			}
		}
	}
}
?>
