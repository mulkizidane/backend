<!-- ========== App Menu ========== -->
<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="/" class="logo logo-dark">
            <span class="logo-sm">
                <img src="/assets/images/rpl/logo-rpl.png" alt="" height="22">
            </span>
            <span class="logo-lg">
                <img src="/assets/images/rpl/logo-rpl.png" alt="" height="17">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="/" class="logo logo-light">
           <h2 class="text-white" style="padding-top: 20px;"></h2>
           <span class="logo-lg">
                <img src="/assets/images/rpl/logo-rpl.png" alt="" height="70px">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                <li class="nav-item">
                    <?php if($title == 'Dashboard'){ ?>
                    <a class="nav-link menu-link active" href="/dashboard"  role="button" aria-expanded="false" aria-controls="sidebarFormA">
                        <i class="ri-dashboard-2-line"></i> <span >Dashboards</span>
                    </a>
                    <?php }elseif($title != 'Dashboard'){ ?>
                        <a class="nav-link menu-link" href="/dashboard"  role="button" aria-expanded="false" aria-controls="sidebarFormA">
                            <i class="ri-dashboard-2-line"></i> <span >Dashboards</span>
                        </a>
                        <?php } ?>
                    
                </li> <!-- end Dashboard Menu -->

                    <!-- Sidebar Admin -->

                <?php if($_SESSION['hasil'] == 1): ?>
                    <li class="nav-item">
                        <?php if($title == 'ACC pembayaran'){ ?>
                            <a class="nav-link menu-link active" href="/uploadpembayaran"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                <i class=" ri-upload-cloud-2-line"></i> <span >ACC Pembayaran</span>
                            </a>
                        <?php }elseif($title != 'ACC pembayaran'){ ?>
                            <a class="nav-link menu-link" href="/uploadpembayaran"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                <i class=" ri-upload-cloud-2-line"></i> <span >ACC Pembayaran</span>
                                
                            </a>                               
                        
                        <?php } ?>
                    </li>

                    <li class="nav-item">
                        <?php if($title == 'Input Data Asesor'){ ?>
                            <a class="nav-link menu-link active" href="/penentuanasesor"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                <i class=" ri-upload-cloud-2-line"></i> <span >Input Data Asesor</span>
                            </a>
                        <?php }else{ ?>
                            <a class="nav-link menu-link" href="/penentuanasesor"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                <i class=" ri-upload-cloud-2-line"></i> <span >Input Data Asesor</span>
                                
                            </a>    
                        <?php } ?>
                    </li>

                    <li class="nav-item">
                        <?php if($title == 'Penentuan Asesor'){ ?>
                            <a class="nav-link menu-link active" href="/penentuanasesormhs"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                <i class=" ri-upload-cloud-2-line"></i> <span >Penentuan Asesor</span>
                            </a>
                        <?php }else{ ?>
                            <a class="nav-link menu-link" href="/penentuanasesormhs"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                <i class=" ri-upload-cloud-2-line"></i> <span >Penentuan Asesor</span>
                                
                            </a>    
                        <?php } ?>
                    </li>

                    <li class="nav-item">
                        <?php if($title == 'Lihat Data Mahasiswa'){ ?>
                            <a class="nav-link menu-link active" href="/datamhs_admin"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                <i class="mdi mdi-view-list"></i> <span >List Data Mahasiswa</span>
                            </a>
                        <?php }else{ ?>
                            <a class="nav-link menu-link" href="/datamhs_admin"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                <i class="mdi mdi-view-list"></i> <span >List Data Mahasiswa</span>
                                
                            </a>    
                        <?php } ?>
                    </li>
                    <li class="nav-item">
                        <?php if($title == 'Data Soal Tulis'){ ?>
                            <a class="nav-link menu-link active" href="/data_ujian_tulis"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                <i class="mdi mdi-view-list"></i> <span >Data Soal Tulis</span>
                            </a>
                        <?php }else{ ?>
                            <a class="nav-link menu-link" href="/data_ujian_tulis"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                <i class="mdi mdi-view-list"></i> <span >Data Soal Tulis</span>
                                
                            </a>    
                        <?php } ?>
                    </li>
                    <!-- Sidebar Asesor -->

                <?php elseif($_SESSION['hasil'] == 2): ?>
                    <?php $kaprodi = new App\Models\Kaprodi();
                    $cek_kaprodi = $kaprodi->cek_kaprodi();
                    if($cek_kaprodi != null): ?>
                        <li class="nav-item">
                            <?php if($title == 'Pengisian Evaluasi Diri'){ ?>
                                <a class="nav-link menu-link active" href="#evaluasidiri" data-bs-toggle="collapse" role="button" aria-expanded="true" aria-controls="evaluasidiri">
                                    <i class="bx bxs-user"></i> <span data-key="t-dashboards">Kaprodi</span>
                                </a>
                            <?php }else{ ?>
                                <a class="nav-link menu-link" href="#evaluasidiri" data-bs-toggle="collapse" role="button" aria-expanded="true" aria-controls="evaluasidiri">
                                    <i class="bx bxs-user"></i> <span data-key="t-dashboards">Kaprodi</span>
                                </a>
                            <?php } ?>
                            <div class="collapse menu-dropdown <?php if($title == 'Input  Soal' || $title == 'Lihat Data Mahasiswa' ||$title == 'Daftar Mata Kuliah'){echo 'show';} ?>" id="evaluasidiri">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <?php if($title == 'Input  Soal'){ ?>
                                            <a class="nav-link menu-link active" href="/inputsoal"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="bx bx-edit"></i> <span >Input  Soal</span>
                                            </a>
                                        <?php }else{ ?>
                                            <a class="nav-link menu-link" href="/inputsoal"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="bx bx-edit"></i> <span >Input Soal</span>
                                            </a>                   
                                        <?php } ?>
                                    </li>
                                    <li class="nav-item">
                                        <?php if($title == 'Lihat Data Mahasiswa'){ ?>
                                            <a class="nav-link menu-link active" href="/datamahasiswa"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="mdi mdi-clipboard-list-outline"></i> <span >Lihat Data Mahasiswa</span>
                                            </a>
                                        <?php }else{ ?>
                                            <a class="nav-link menu-link" href="/datamahasiswa"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="mdi mdi-clipboard-list-outline"></i> <span >Lihat Data Mahasiswa</span>
                                            </a>                   
                                        <?php } ?>
                                    </li>
                                    <li class="nav-item">
                                        <?php if($title == 'Daftar Mata Kuliah'){ ?>
                                            <a class="nav-link menu-link active" href="/daftarmatakuliah"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="mdi mdi-clipboard-list-outline"></i> <span >Lihat Daftar Mata Kuliah</span>
                                            </a>
                                        <?php }else{ ?>
                                            <a class="nav-link menu-link" href="/daftarmatakuliah"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="mdi mdi-clipboard-list-outline"></i> <span >Lihat Daftar Mata Kuliah</span>
                                            </a>                   
                                        <?php } ?>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                                <a class="nav-link menu-link <?php if($title == 'Penilaian Evaluasi Diri' || $title == 'Asesmen Lisan/Wawancara' ||$title == 'Asesmen Tulis' || $title == 'Hasil Penilaian'){echo 'active';} ?>" href="#Asesor" data-bs-toggle="collapse" role="button" aria-expanded="true" aria-controls="Asesor">
                                    <i class="bx bxs-user"></i> <span data-key="t-dashboards">Asesor</span>
                                </a>
                            <div class="collapse menu-dropdown <?php if($title == 'Penilaian Evaluasi Diri' || $title == 'Asesmen Lisan/Wawancara' ||$title == 'Asesmen Tulis' || $title == 'Hasil Penilaian'){echo 'show';} ?>" id="Asesor">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <?php if($title == 'Penilaian Evaluasi Diri'){ ?>
                                            <a class="nav-link menu-link active" href="/evaluasidiri"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="bx bx-edit-alt"></i> <span >Penilaian Evaluasi Diri</span>
                                            </a>
                                        <?php }elseif($title != 'Penilaian Evaluasi Diri'){ ?>
                                            <a class="nav-link menu-link" href="/evaluasidiri"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="bx bx-edit-alt"></i> <span >Penilaian Evaluasi Diri</span>
                                            </a>                   
                                        <?php } ?>
                                    </li>

                                    <li class="nav-item">
                                        <?php if($title == 'Asesmen Lisan/Wawancara'){ ?>
                                            <a class="nav-link menu-link active" href="/teswawancara"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="bx bx-edit-alt"></i> <span >Asesmen Lisan/Wawancara (Form 4)</span>
                                            </a>
                                        <?php }else{ ?>
                                            <a class="nav-link menu-link" href="/teswawancara"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="bx bx-edit-alt"></i> <span >Asesmen Lisan/Wawancara (Form 4)</span>
                                            </a>
                                        <?php } ?>
                                    </li>

                                    <li class="nav-item">
                                        <?php if($title == 'Asesmen Tulis'){ ?>
                                            <a class="nav-link menu-link active" href="/asesmentulis"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="bx bx-edit-alt"></i> <span >Asesmen Tulis (Form 5)</span>
                                            </a>
                                        <?php }elseif($title != 'Asesmen Tulis'){ ?>
                                            <a class="nav-link menu-link" href="/asesmentulis"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="bx bx-edit-alt"></i> <span >Asesmen Tulis (Form 5)</span>
                                            </a>                   
                                        <?php } ?>
                                    </li>

                                    <li class="nav-item">
                                        <?php if($title == 'Hasil Penilaian'){ ?>
                                            <a class="nav-link menu-link active" href="/hasilpenilaianasesor"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class=" ri-medal-fill"></i> <span >Hasil Penilaian</span>
                                            </a>
                                        <?php }elseif($title != 'Hasil Penilaian'){ ?>
                                            <a class="nav-link menu-link" href="/hasilpenilaianasesor"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="   ri-medal-fill"></i> <span >Hasil Penilaian</span>
                                            </a>                   
                                        <?php } ?>
                                    </li>
                                </ul>
                            </div>
                    </li>

                    <!-- Sidebar Mahasiswa -->
                <?php elseif($_SESSION['hasil'] == 3):  ?>
                    <?php
                    $payment = new App\Models\Payment();
                    $idpayment = $payment->getStatusPayment(); 
                    $users = new App\Models\UsersModel();
                    $cek_form1 = $users->cek_form1()?>
                    <?php if(session('jenis_rpl') == 1){ ?>

                        <?php if(!$idpayment == null){ ?>
                            <?php if($idpayment['statuspayment'] == 2){ ?>
                                <li class="nav-item">
                                    <?php if($title == 'Formulir Rekognisi Pembelajaran Lampau - Universitas Nasional'){ ?>
                                        <a class="nav-link menu-link active" href="#sidebarFormA" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarFormA">
                                            <i class="ri-upload-cloud-2-line"></i> <span data-key="t-dashboards">Formulir Aplikasi RPL Tipe A</span>
                                        </a>
                                    <?php }else{ ?>
                                        <a class="nav-link menu-link" href="#sidebarFormA" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarFormA">
                                            <i class="ri-upload-cloud-2-line"></i> <span data-key="t-dashboards">Formulir Aplikasi RPL Tipe A</span>
                                    <?php } ?>
                                        </a>
                                        <div class="collapse menu-dropdown <?php if($title == 'Daftar Mata Kuliah' || $title == 'Rincian Data Calon Mahasiswa (Form 1)'){echo 'show';} ?>" id="sidebarFormA">
                                            <ul class="nav nav-sm flex-column">
                                                <?php if($title == 'Rincian Data Calon Mahasiswa (Form 1)'){ ?>
                                                    <li class="nav-item">
                                                        <a href="/rinciandatacm" class="nav-link active" data-key="t-analytics"> Rincian Data Calon Mahasiswa (Form 1)</a>
                                                    </li>
                                                <?php }else{ ?> 
                                                    <li class="nav-item">
                                                        <a href="/rinciandatacm" class="nav-link" data-key="t-analytics"> Rincian Data Calon Mahasiswa (Form 1)</a>
                                                    </li>
                                                <?php } ?> 
                                                <?php if($cek_form1 != null){ ?>
                                                    <?php if($title == 'Daftar Mata Kuliah'){ ?>
                                                        <li class="nav-item">
                                                            <a href="/daftarmk" class="nav-link active" data-key="t-crm"> Daftar Mata Kuliah (Form 2)</a>
                                                        </li>
                                                    <?php }else{ ?>
                                                        <li class="nav-item">
                                                            <a href="/daftarmk" class="nav-link" data-key="t-crm"> Daftar Mata Kuliah (Form 2)</a>
                                                        </li>
                                                    <?php } ?>
                                                <?php } ?>
                                            </ul>
                                        </div>
                                </li> <!-- end Formulir Tipe A Menu -->

                                
                                <!-- upload bukti menu -->
                                <?php 
                                $form3 = new \App\Models\Form3RPL; 
                                $cek_form2 = $form3->cek_form2();
                                if($cek_form2 != NULL) {?>
                                    <li class="nav-item">
                                        <?php if($title == 'Upload Bukti'){ ?>
                                            <a class="nav-link menu-link active" href="/uploadbukti"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="ri-upload-cloud-2-line"></i> <span >Upload Bukti</span>
                                            </a>
                                        <?php }else{ ?>
                                            <a class="nav-link menu-link" href="/uploadbukti"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="ri-upload-cloud-2-line"></i> <span >Upload Bukti</span>
                                            </a>
                                        <?php } ?>
                                    </li>
                                <?php } ?>

                                <?php
                                    $formrpl = new \App\Models\FormRPL_2; 
                                    $data = $formrpl->getId();  ?>

                                <?php if(!$data== null){ ?>
                                    <li class="nav-item">
                                        <?php if($title == 'Pengisian Evaluasi Diri'){ ?>
                                            <a class="nav-link menu-link active" href="/evaluasi_transfer"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="ri-upload-cloud-2-line"></i> <span >Evaluasi Diri (Form 3)</span>
                                            </a>
                                        <?php }else{ ?>
                                            <a class="nav-link menu-link" href="/evaluasi_transfer"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="ri-upload-cloud-2-line"></i> <span >Evaluasi Diri (Form 3)</span>
                                            </a>
                                        <?php } ?>
                                    </li>
                                    <?php } ?>

                                <?php 
                                $iduser_rpl = session('iduser_rpl');
                                $getvatm = new App\Models\Form3VATM();
                                $tulis = $getvatm->gettulis($iduser_rpl);
                                // var_dump($tulis);die;
                                if($tulis != null){ ?>
                                    <li class="nav-item">
                                        <?php if($title == 'Asesmen Tulis'){ ?>
                                            <a class="nav-link menu-link active" href="/asesmentulis"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="ri-upload-cloud-2-line"></i> <span >Asesmen Tulis (Form 5)</span>
                                            </a>
                                        <?php }else{ ?>
                                            <a class="nav-link menu-link" href="/asesmentulis"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="ri-upload-cloud-2-line"></i> <span >Asesmen Tulis (Form 5)</span>
                                            </a>
                                        <?php } ?>
                                    </li>
                                <?php } ?>

                                <!-- Hasil Penilaian -->
                                <?php $vatm = new App\Models\Form3VATM();
                                $lanjutan = $vatm->lanjutan();
                                if($lanjutan != null){ ?>
                                    <?php if($lanjutan['lanjutan'] == 1 || $lanjutan['lanjutan'] == 2){ ?>
                                        <li class="nav-item">
                                            <?php if($title == 'Hasil Penilaian'){ ?>
                                                <a class="nav-link menu-link active" href="/hasilpenilaian"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                    <i class=" ri-medal-fill"></i> <span >Hasil Penilaian</span>
                                                </a>
                                            <?php }elseif($title != 'Hasil Penilaian'){ ?>
                                                <a class="nav-link menu-link" href="/hasilpenilaian"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                    <i class="   ri-medal-fill"></i> <span >Hasil Penilaian</span>
                                                </a>                   
                                            <?php } ?>
                                        </li>
                                    <?php } ?>
                                    <?php         
                                    if($lanjutan['statusterima'] == 1 ){ ?>
                                    <?php 
                                        $db = db_connect();
                                        $iduser_rpl = session('iduser_rpl');
                                        $cek_formulir = $db->query("SELECT formulir, idangkatan from users where iduser_rpl = $iduser_rpl")->getRowArray();
                                        $formulir = $cek_formulir['formulir'];
                                        $idangkatan = $cek_formulir['idangkatan'];
                                        $db2 = db_connect('db2', TRUE);
                                        $testurin = $db2->query("SELECT istesturin from akademik.t_camaru where formulir = '$formulir' and idangkatan = $idangkatan")->getRowArray(); ?>
                                        <?php if($testurin['istesturin'] == NULL || $testurin['istesturin'] == 1){ ?>
                                            <li class="nav-item">
                                                <?php if($title == 'Cetak Kartu'){ ?>
                                                    <a class="nav-link menu-link active" href="/cetak_kartu"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Cetak Kartu Test Urine</span>
                                                    </a>
                                                
                                                
                                                    
                                                <?php }elseif($title != 'Cetak Kartu'){ ?>
                                                    <a class="nav-link menu-link" href="/cetak_kartu"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class="   ri-medal-fill"></i> <span >Cetak Kartu Test Urine</span>
                                                    </a>
                                                                        
                                                <?php } ?>
                                            
                                            </li>
                                        
                                        
                                            <li class="nav-item">
                                                <?php if($title == 'Hasil Test'){ ?>
                                                    <a class="nav-link menu-link active" href="/hasil_test"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Hasil Test Urine</span>
                                                    </a>  
                                                    
                                                <?php }elseif($title != 'Hasil Test'){ ?>
                                                    
                                                    <a class="nav-link menu-link " href="/hasil_test"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Hasil Test Urine</span>
                                                    </a>    
                                                <?php } ?>
                                            </li>
                                        <?php } ?>
                                        <?php if($testurin['istesturin'] == 2){ ?>
                                            <li class="nav-item">
                                                <?php if($title == 'Cetak Kartu'){ ?>
                                                    <a class="nav-link menu-link active" href="/cetak_kartu"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Cetak Kartu Test Urine</span>
                                                    </a>
                                                
                                                
                                                    
                                                <?php }elseif($title != 'Cetak Kartu'){ ?>
                                                    <a class="nav-link menu-link" href="/cetak_kartu"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class="   ri-medal-fill"></i> <span >Cetak Kartu Test Urine</span>
                                                    </a>
                                                                        
                                                <?php } ?>
                                            </li>
                                            <li class="nav-item">
                                                <?php if($title == 'Hasil Test'){ ?>
                                                    <a class="nav-link menu-link active" href="/hasil_test"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Hasil Test Urine</span>
                                                    </a>  
                                                    
                                                <?php }elseif($title != 'Hasil Test'){ ?>
                                                    
                                                    <a class="nav-link menu-link " href="/hasil_test"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Hasil Test Urine</span>
                                                    </a>    
                                                <?php } ?>
                                            </li>
                                            <li class="nav-item">
                                                <?php if($title == 'Hasil Test'){ ?>
                                                    <a class="nav-link menu-link active" href="/input_data_pribadi"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Input Data Pribadi</span>
                                                    </a>  
                                                    
                                                <?php }elseif($title != 'Hasil Test'){ ?>
                                                    
                                                    <a class="nav-link menu-link " href="/input_data_pribadi"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Input Data Pribadi</span>
                                                    </a>    
                                                <?php } ?>
                                            </li>
                                            <li class="nav-item">
                                                <?php if($title == 'Daftar Ulang'){ ?>
                                                    <a class="nav-link menu-link active" href="/daftar_ulang"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Daftar Ulang</span>
                                                    </a>  
                                                    
                                                <?php }elseif($title != 'Daftar Ulang'){ ?>
                                                    
                                                    <a class="nav-link menu-link " href="/daftar_ulang"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Daftar Ulang</span>
                                                    </a>    
                                                <?php } ?>
                                            </li>
                                        <?php } ?>
                                    <?php } ?>
                                <?php } ?>
                            <?php } ?>
                        <?php } ?>

                    <?php }elseif(session('jenis_rpl') == 2){ ?>
                        
                        <?php
                        $payment = new App\Models\Payment();
                        $idpayment = $payment->getStatusPayment(); ?>

                        <?php if(!$idpayment == null){ ?>
                            <?php if($idpayment['statuspayment'] == 2){ ?>
                                <li class="nav-item">
                                    <?php if($title == 'Formulir Rekognisi Pembelajaran Lampau - Universitas Nasional'){ ?>
                                        <a class="nav-link menu-link active" href="#sidebarFormA" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarFormA">
                                            <i class="ri-upload-cloud-2-line"></i> <span data-key="t-dashboards">Formulir Aplikasi RPL Tipe A</span>
                                        </a>
                                    <?php }else{ ?>
                                        <a class="nav-link menu-link" href="#sidebarFormA" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarFormA">
                                            <i class="ri-upload-cloud-2-line"></i> <span data-key="t-dashboards">Formulir Aplikasi RPL Tipe A</span>
                                    <?php } ?>
                                        </a>
                                        <div class="collapse menu-dropdown <?php if($title == 'Daftar Mata Kuliah' || $title == 'Rincian Data Calon Mahasiswa (Form 1)'){echo 'show';} ?>" id="sidebarFormA">
                                            <ul class="nav nav-sm flex-column">
                                                <?php if($title == 'Rincian Data Calon Mahasiswa (Form 1)'){ ?>
                                                    <li class="nav-item">
                                                        <a href="/rinciandatacm" class="nav-link active" data-key="t-analytics"> Rincian Data Calon Mahasiswa (Form 1)</a>
                                                    </li>
                                                <?php }else{ ?> 
                                                    <li class="nav-item">
                                                        <a href="/rinciandatacm" class="nav-link" data-key="t-analytics"> Rincian Data Calon Mahasiswa (Form 1)</a>
                                                    </li>
                                                <?php } ?> 
                                                <?php if($cek_form1 != null){ ?>
                                                    <?php if($title == 'Daftar Mata Kuliah'){ ?>
                                                        <li class="nav-item">
                                                            <a href="/daftarmk" class="nav-link active" data-key="t-crm"> Daftar Mata Kuliah (Form 2)</a>
                                                        </li>
                                                    <?php }else{ ?>
                                                        <li class="nav-item">
                                                            <a href="/daftarmk" class="nav-link" data-key="t-crm"> Daftar Mata Kuliah (Form 2)</a>
                                                        </li>
                                                    <?php } ?>
                                                <?php } ?>
                                            </ul>
                                        </div>
                                </li> <!-- end Formulir Tipe A Menu -->

                                <!-- upload menu -->
                                <?php 
                                $form3 = new \App\Models\Form3RPL; 
                                $cek_form2 = $form3->cek_form2();
                                if($cek_form2 != NULL) {?>
                                    <li class="nav-item">
                                        <?php if($title == 'Upload Bukti'){ ?>
                                            <a class="nav-link menu-link active" href="/uploadbukti"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="ri-upload-cloud-2-line"></i> <span >Upload Bukti</span>
                                            </a>
                                        <?php }else{ ?>
                                            <a class="nav-link menu-link" href="/uploadbukti"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="ri-upload-cloud-2-line"></i> <span >Upload Bukti</span>
                                            </a>
                                        <?php } ?>
                                    </li>
                                <?php } ?>

                            <?php } ?>
                        <?php } ?>

                         


                        <?php
                            $formrpl = new \App\Models\FormRPL_2; 
                            $data = $formrpl->getId();  ?>

                        <?php if(!$data== null){ ?>
                            <li class="nav-item">
                                <?php if($title == 'Evaluasi Diri'){ ?>
                                    <a class="nav-link menu-link active" href="/evaluasi_perolehan"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                        <i class="ri-upload-cloud-2-line"></i> <span >Evaluasi Diri (Form 3)</span>
                                    </a>
                                <?php }else{ ?>
                                    <a class="nav-link menu-link" href="/evaluasi_perolehan"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                        <i class="ri-upload-cloud-2-line"></i> <span >Evaluasi Diri (Form 3)</span>
                                    </a>
                                <?php } ?>
                            </li>
                    
                            <?php 
                                $iduser_rpl = session('iduser_rpl');
                                $getvatm = new App\Models\Form3VATM();
                                $tulis = $getvatm->gettulis($iduser_rpl);
                                // var_dump($tulis);die;
                                if($tulis != null){ ?>
                                    <li class="nav-item">
                                        <?php if($title == 'Asesmen Tulis'){ ?>
                                            <a class="nav-link menu-link active" href="/asesmentulis"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="ri-upload-cloud-2-line"></i> <span >Asesmen Tulis (Form 5)</span>
                                            </a>
                                        <?php }else{ ?>
                                            <a class="nav-link menu-link" href="/asesmentulis"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="ri-upload-cloud-2-line"></i> <span >Asesmen Tulis (Form 5)</span>
                                            </a>
                                        <?php } ?>
                                    </li>
                                <?php } ?>
                        <?php } ?>
                        <?php $vatm = new App\Models\Form3VATM();
                            $lanjutan = $vatm->lanjutan();
                            if($lanjutan != null){ ?>
                                <?php if($lanjutan['lanjutan'] == 1 || $lanjutan['lanjutan'] == 2){ ?>
                                    <li class="nav-item">
                                        <?php if($title == 'Hasil Penilaian'){ ?>
                                            <a class="nav-link menu-link active" href="/hasilpenilaian"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class=" ri-medal-fill"></i> <span >Hasil Penilaian</span>
                                            </a>
                                        <?php }elseif($title != 'Hasil Penilaian'){ ?>
                                            <a class="nav-link menu-link" href="/hasilpenilaian"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="   ri-medal-fill"></i> <span >Hasil Penilaian</span>
                                            </a>                   
                                        <?php } ?>
                                    </li>
                                <?php } ?>
                                <?php         
                                    if($lanjutan['statusterima'] == 1 ){ ?>
                                    <?php 
                                        $db = db_connect();
                                        $iduser_rpl = session('iduser_rpl');
                                        $cek_formulir = $db->query("SELECT formulir, idangkatan from users where iduser_rpl = $iduser_rpl")->getRowArray();
                                        $formulir = $cek_formulir['formulir'];
                                        $idangkatan = $cek_formulir['idangkatan'];
                                        $db2 = db_connect('db2', TRUE);
                                        $testurin = $db2->query("SELECT istesturin from akademik.t_camaru where formulir = '$formulir' and idangkatan = $idangkatan")->getRowArray(); ?>
                                        <?php if($testurin['istesturin'] == NULL || $testurin['istesturin'] == 1){ ?>
                                            <li class="nav-item">
                                                <?php if($title == 'Cetak Kartu'){ ?>
                                                    <a class="nav-link menu-link active" href="/cetak_kartu"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Cetak Kartu Test Urine</span>
                                                    </a>
                                                
                                                
                                                    
                                                <?php }elseif($title != 'Cetak Kartu'){ ?>
                                                    <a class="nav-link menu-link" href="/cetak_kartu"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class="   ri-medal-fill"></i> <span >Cetak Kartu Test Urine</span>
                                                    </a>
                                                                        
                                                <?php } ?>
                                            
                                            </li>
                                        
                                        
                                            <li class="nav-item">
                                                <?php if($title == 'Hasil Test'){ ?>
                                                    <a class="nav-link menu-link active" href="/hasil_test"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Hasil Test Urine</span>
                                                    </a>  
                                                    
                                                <?php }elseif($title != 'Hasil Test'){ ?>
                                                    
                                                    <a class="nav-link menu-link " href="/hasil_test"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Hasil Test Urine</span>
                                                    </a>    
                                                <?php } ?>
                                            </li>
                                        <?php } ?>
                                        <?php if($testurin['istesturin'] == 2){ ?>
                                            <li class="nav-item">
                                                <?php if($title == 'Cetak Kartu'){ ?>
                                                    <a class="nav-link menu-link active" href="/cetak_kartu"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Cetak Kartu Test Urine</span>
                                                    </a>
                                                
                                                
                                                    
                                                <?php }elseif($title != 'Cetak Kartu'){ ?>
                                                    <a class="nav-link menu-link" href="/cetak_kartu"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class="   ri-medal-fill"></i> <span >Cetak Kartu Test Urine</span>
                                                    </a>
                                                                        
                                                <?php } ?>
                                            </li>
                                            <li class="nav-item">
                                                <?php if($title == 'Hasil Test'){ ?>
                                                    <a class="nav-link menu-link active" href="/hasil_test"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Hasil Test Urine</span>
                                                    </a>  
                                                    
                                                <?php }elseif($title != 'Hasil Test'){ ?>
                                                    
                                                    <a class="nav-link menu-link " href="/hasil_test"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Hasil Test Urine</span>
                                                    </a>    
                                                <?php } ?>
                                            </li>
                                            <li class="nav-item">
                                                <?php if($title == 'Hasil Test'){ ?>
                                                    <a class="nav-link menu-link active" href="/input_data_pribadi"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Input Data Pribadi</span>
                                                    </a>  
                                                    
                                                <?php }elseif($title != 'Hasil Test'){ ?>
                                                    
                                                    <a class="nav-link menu-link " href="/input_data_pribadi"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Input Data Pribadi</span>
                                                    </a>    
                                                <?php } ?>
                                            </li>
                                            <li class="nav-item">
                                                <?php if($title == 'Daftar Ulang'){ ?>
                                                    <a class="nav-link menu-link active" href="/daftar_ulang"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Daftar Ulang</span>
                                                    </a>  
                                                    
                                                <?php }elseif($title != 'Daftar Ulang'){ ?>
                                                    
                                                    <a class="nav-link menu-link " href="/daftar_ulang"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Daftar Ulang</span>
                                                    </a>    
                                                <?php } ?>
                                            </li>
                                        <?php } ?>
                                    <?php } ?>
                            <?php } ?>
                        



                    <?php }elseif(session('jenis_rpl') == 3){ ?>
                        <!--<li class="nav-item">
                            <?php if($title == 'Upload Bukti Pembayaran'){ ?>
                                <a class="nav-link menu-link active" href="/uploadpembayaran"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                    <i class=" ri-upload-cloud-2-line"></i> <span >Upload Pembayaran</span>
                                </a>
                            <?php }else{ ?>
                                <a class="nav-link menu-link" href="/uploadpembayaran"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                    <i class=" ri-upload-cloud-2-line"></i> <span >Upload Pembayaran</span>
                                </a>                  
                            <?php } ?>
                        </li> -->
                        <?php
                        $payment = new App\Models\Payment();
                        $idpayment = $payment->getStatusPayment(); ?>

                        <?php if(!$idpayment == null){ ?>
                            <?php if($idpayment['statuspayment'] == 2){ ?>
                                <li class="nav-item">
                                    <?php if($title == 'Formulir Rekognisi Pembelajaran Lampau - Universitas Nasional'){ ?>
                                        <a class="nav-link menu-link active" href="#sidebarFormA" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarFormA">
                                            <i class="ri-upload-cloud-2-line"></i> <span data-key="t-dashboards">Formulir Aplikasi RPL Tipe A</span>
                                        </a>
                                    <?php }else{ ?>
                                        <a class="nav-link menu-link" href="#sidebarFormA" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarFormA">
                                            <i class="ri-upload-cloud-2-line"></i> <span data-key="t-dashboards">Formulir Aplikasi RPL Tipe A</span>
                                    <?php } ?>
                                        </a>
                                        <div class="collapse menu-dropdown <?php if($title == 'Daftar Mata Kuliah' || $title == 'Rincian Data Calon Mahasiswa (Form 1)'){echo 'show';} ?>" id="sidebarFormA">
                                            <ul class="nav nav-sm flex-column">
                                                <?php if($title == 'Rincian Data Calon Mahasiswa (Form 1)'){ ?>
                                                    <li class="nav-item">
                                                        <a href="/rinciandatacm" class="nav-link active" data-key="t-analytics"> Rincian Data Calon Mahasiswa (Form 1)</a>
                                                    </li>
                                                <?php }else{ ?> 
                                                    <li class="nav-item">
                                                        <a href="/rinciandatacm" class="nav-link" data-key="t-analytics"> Rincian Data Calon Mahasiswa (Form 1)</a>
                                                    </li>
                                                <?php } ?> 
                                                <?php if($cek_form1 != null){ ?>
                                                    <?php if($title == 'Daftar Mata Kuliah'){ ?>
                                                        <li class="nav-item">
                                                            <a href="/daftarmk" class="nav-link active" data-key="t-crm"> Daftar Mata Kuliah (Form 2)</a>
                                                        </li>
                                                    <?php }else{ ?>
                                                        <li class="nav-item">
                                                            <a href="/daftarmk" class="nav-link" data-key="t-crm"> Daftar Mata Kuliah (Form 2)</a>
                                                        </li>
                                                    <?php } ?>
                                                <?php } ?>
                                            </ul>
                                        </div>
                                </li> <!-- end Formulir Tipe A Menu -->
                                <!-- upload menu -->
                                <?php 
                                $form3 = new \App\Models\Form3RPL; 
                                $cek_form2 = $form3->cek_form2();
                                if($cek_form2 != NULL) {?>
                                    <li class="nav-item">
                                        <?php if($title == 'Upload Bukti'){ ?>
                                            <a class="nav-link menu-link active" href="/uploadbukti"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="ri-upload-cloud-2-line"></i> <span >Upload Bukti</span>
                                            </a>
                                        <?php }else{ ?>
                                            <a class="nav-link menu-link" href="/uploadbukti"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="ri-upload-cloud-2-line"></i> <span >Upload Bukti</span>
                                            </a>
                                        <?php } ?>
                                    </li>
                                <?php } ?>



                            <?php } ?>
                        <?php } ?>

                         
                        <?php
                            $formrpl = new \App\Models\FormRPL_2; 
                            $data = $formrpl->getId();  ?>

                        <?php if(!$data== null){ ?>

                            <li class="nav-item">
                                    <?php if($title == 'Pengisian Evaluasi Diri'){ ?>
                                        <a class="nav-link menu-link active" href="#evaluasidiri" data-bs-toggle="collapse" role="button" aria-expanded="true" aria-controls="evaluasidiri">
                                            <i class="ri-upload-cloud-2-line"></i> <span data-key="t-dashboards">Evaluasi Diri (Form 3)</span>
                                        </a>
                                    <?php }else{ ?>
                                        <a class="nav-link menu-link" href="#evaluasidiri" data-bs-toggle="collapse" role="button" aria-expanded="true" aria-controls="evaluasidiri">
                                            <i class="ri-upload-cloud-2-line"></i> <span data-key="t-dashboards">Evaluasi Diri (Form 3)</span>
                                    <?php } ?>
                                        </a>
                                        <div class="collapse menu-dropdown <?php if($title == 'Transfer SKS' || $title == 'Perolehan SKS'){echo 'show';} ?>" id="evaluasidiri">
                                            <ul class="nav nav-sm flex-column">
                                                <?php if($title == 'Transfer SKS'){ ?>
                                                    <li class="nav-item">
                                                        <a href="/evaluasi_transfer" class="nav-link menu-link active" data-key="t-analytics">Transfer SKS</a>
                                                    </li>
                                                <?php }else{ ?>
                                                    <li class="nav-item">
                                                        <a href="/evaluasi_transfer" class="nav-link" data-key="t-analytics">Transfer SKS</a>
                                                    </li>
                                                <?php } ?>
                                                <?php if($title == 'Perolehan SKS'){ ?>
                                                    <li class="nav-item">
                                                        <a href="/evaluasi_perolehan" class="nav-link menu-link active" data-key="t-crm">Perolehan SKS</a>
                                                    </li>
                                                <?php }else{ ?>
                                                    <li class="nav-item">
                                                        <a href="/evaluasi_perolehan" class="nav-link" data-key="t-crm">Perolehan SKS</a>
                                                    </li>
                                                <?php } ?>
                                            </ul>
                                        </div>
                                </li> <!-- end Evaluasi Diri Menu -->
                    
                                <?php 
                                $iduser_rpl = session('iduser_rpl');
                                $getvatm = new App\Models\Form3VATM();
                                $tulis = $getvatm->gettulis($iduser_rpl);
                                // var_dump($tulis);die;
                                if($tulis != null){ ?>
                                    <li class="nav-item">
                                        <?php if($title == 'Asesmen Tulis'){ ?>
                                            <a class="nav-link menu-link active" href="/asesmentulis"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="ri-upload-cloud-2-line"></i> <span >Asesmen Tulis (Form 5)</span>
                                            </a>
                                        <?php }else{ ?>
                                            <a class="nav-link menu-link" href="/asesmentulis"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="ri-upload-cloud-2-line"></i> <span >Asesmen Tulis (Form 5)</span>
                                            </a>
                                        <?php } ?>
                                    </li>
                                <?php } ?>
                        <?php } ?>

                        <?php $vatm = new App\Models\Form3VATM();
                            $lanjutan = $vatm->lanjutan();
                            if($lanjutan != null ){ ?>
                                <?php if($lanjutan['lanjutan'] == 1 || $lanjutan['lanjutan'] == 2){ ?>
                                    <li class="nav-item">
                                        <?php if($title == 'Hasil Penilaian'){ ?>
                                            <a class="nav-link menu-link active" href="/hasilpenilaian"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class=" ri-medal-fill"></i> <span >Hasil Penilaian</span>
                                            </a>
                                           
                                           
                                            
                                        <?php }elseif($title != 'Hasil Penilaian'){ ?>
                                            <a class="nav-link menu-link" href="/hasilpenilaian"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                <i class="   ri-medal-fill"></i> <span >Hasil Penilaian</span>
                                            </a>
                                                               
                                        <?php } ?>
                                       
                                    </li>
                                    <?php         
                                    if($lanjutan['statusterima'] == 1 ){ ?>
                                    <?php 
                                        $db = db_connect();
                                        $iduser_rpl = session('iduser_rpl');
                                        $cek_formulir = $db->query("SELECT formulir, idangkatan from users where iduser_rpl = $iduser_rpl")->getRowArray();
                                        $formulir = $cek_formulir['formulir'];
                                        $idangkatan = $cek_formulir['idangkatan'];
                                        $db2 = db_connect('db2', TRUE);
                                        $testurin = $db2->query("SELECT istesturin from akademik.t_camaru where formulir = '$formulir' and idangkatan = $idangkatan")->getRowArray(); ?>
                                        <?php if($testurin['istesturin'] == NULL || $testurin['istesturin'] == 1){ ?>
                                            <li class="nav-item">
                                                <?php if($title == 'Cetak Kartu'){ ?>
                                                    <a class="nav-link menu-link active" href="/cetak_kartu"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Cetak Kartu Test Urine</span>
                                                    </a>
                                                
                                                
                                                    
                                                <?php }elseif($title != 'Cetak Kartu'){ ?>
                                                    <a class="nav-link menu-link" href="/cetak_kartu"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class="   ri-medal-fill"></i> <span >Cetak Kartu Test Urine</span>
                                                    </a>
                                                                        
                                                <?php } ?>
                                            
                                            </li>
                                        
                                        
                                            <li class="nav-item">
                                                <?php if($title == 'Hasil Test'){ ?>
                                                    <a class="nav-link menu-link active" href="/hasil_test"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Hasil Test Urine</span>
                                                    </a>  
                                                    
                                                <?php }elseif($title != 'Hasil Test'){ ?>
                                                    
                                                    <a class="nav-link menu-link " href="/hasil_test"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Hasil Test Urine</span>
                                                    </a>    
                                                <?php } ?>
                                            </li>
                                        <?php } ?>
                                        <?php if($testurin['istesturin'] == 2 || $testurin['istesturin'] == 4 ){ ?>
                                            <li class="nav-item">
                                                <?php if($title == 'Cetak Kartu'){ ?>
                                                    <a class="nav-link menu-link active" href="/cetak_kartu"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Cetak Kartu Test Urine</span>
                                                    </a>
                                                
                                                
                                                    
                                                <?php }elseif($title != 'Cetak Kartu'){ ?>
                                                    <a class="nav-link menu-link" href="/cetak_kartu"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class="   ri-medal-fill"></i> <span >Cetak Kartu Test Urine</span>
                                                    </a>
                                                                        
                                                <?php } ?>
                                            </li>
                                            <li class="nav-item">
                                                <?php if($title == 'Hasil Test'){ ?>
                                                    <a class="nav-link menu-link active" href="/hasil_test"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Hasil Test Urine</span>
                                                    </a>  
                                                    
                                                <?php }elseif($title != 'Hasil Test'){ ?>
                                                    
                                                    <a class="nav-link menu-link " href="/hasil_test"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Hasil Test Urine</span>
                                                    </a>    
                                                <?php } ?>
                                            </li>
                                            <li class="nav-item">
                                                <?php if($title == 'Hasil Test'){ ?>
                                                    <a class="nav-link menu-link active" href="/input_data_pribadi"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Input Data Pribadi</span>
                                                    </a>  
                                                    
                                                <?php }elseif($title != 'Hasil Test'){ ?>
                                                    
                                                    <a class="nav-link menu-link " href="/input_data_pribadi"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Input Data Pribadi</span>
                                                    </a>    
                                                <?php } ?>
                                            </li>
                                            <li class="nav-item">
                                                <?php if($title == 'Daftar Ulang'){ ?>
                                                    <a class="nav-link menu-link active" href="/daftar_ulang"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Daftar Ulang</span>
                                                    </a>  
                                                    
                                                <?php }elseif($title != 'Daftar Ulang'){ ?>
                                                    
                                                    <a class="nav-link menu-link " href="/daftar_ulang"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                                        <i class=" ri-medal-fill"></i> <span >Daftar Ulang</span>
                                                    </a>    
                                                <?php } ?>
                                            </li>
                                        <?php } ?>
                                    <?php } ?>

                                <?php } ?>
                            <?php } ?>

                    <?php } ?>

                <?php endif; ?>

                <li class="nav-item">
                        <a class="nav-link menu-link" href="/logout"  role="button" aria-expanded="false" aria-controls="sidebarApps">
                                <i class="ri-logout-circle-line"></i> <span >Logout</span>
                            </a>
                </li>

            </ul>
        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->
<!-- Vertical Overlay-->
<div class="vertical-overlay"></div>

<!-- <script>
    document.addEventListener("DOMContentLoaded", function() {
        // Get the active link element
        const activeLink = document.querySelector(".menu-link.active");

        // If there's an active link, find its parent collapse and show it
        if (activeLink) {
            const activeCollapse = activeLink.closest(".collapse");
            if (activeCollapse) {
                activeCollapse.classList.add("show");
            }
        }
    });
</script> -->