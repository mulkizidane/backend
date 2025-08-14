<?php session()->get() ?>
<?= $this->include('partials/main') ?>

<head>
    <?php echo view('partials/title-meta', array('title' => $title)); ?>
    <!-- jsvectormap css -->
    <link href="/assets/libs/jsvectormap/css/jsvectormap.min.css" rel="stylesheet" type="text/css" />
    <!--Swiper slider css-->
    <link href="/assets/libs/swiper/swiper-bundle.min.css" rel="stylesheet" type="text/css" />
    <?= $this->include('partials/head-css') ?>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
    <!--datatable responsive css-->
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />

    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">
</head>

<body>
    <!-- Begin page -->
    <div id="layout-wrapper">
        <?= $this->include('theme-admin/partials/menu') ?>
        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col">

                            <div class="h-100">
                                <div class="row mb-3 pb-1">
                                    <div class="col-12">
                                        <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                                            <div class="flex-grow-1">

                                                <div class="card">
                                                    <div class="card-header fs-4">
                                                        <?= $title; ?>
                                                    </div>
                                                    <div class="card-body fs-4 row">

                                                        <?php foreach($fakultas as $fak){ ?>
                                                            <div class="col-12" id="assesor">
                                                                <div class="card border border-1 border-dark">
                                                                    <div class="card-header bg-secondary text-white">
                                                                        <?= $fak['keterangan']; ?>
                                                                    </div>
                                                                    <div class="card-body">
                                                                        <?php 
                                                                            $idbagian = $fak['idbagian'];
                                                                            $dataFakultas = new \App\Models\AdminModel();
                                                                            $progdi = $dataFakultas->getProgdi($idbagian);
                                                                        ?>
                                                                        <?php foreach($progdi as $pro){ ?>
                                                                            <div class="card">
                                                                                <h5 class="card-title bg-warning card-body rounded"><?= $pro['keterangan2']; ?></h5>
                                                                                <?php 
                                                                                    $idbagian2 = $pro['idbagian'];
                                                                                    $namaDosenAsesor1 = $dataFakultas->namaDosenAsesor1($idbagian2);
                                                                                    $namaDosenAsesor2 = $dataFakultas->namaDosenAsesor2($idbagian2);
                                                                                    $namaDosenAsesor3 = $dataFakultas->namaDosenAsesor3($idbagian2);
                                                                                    $namaDosenAsesor4 = $dataFakultas->namaDosenAsesor4($idbagian2);
                                                                                    $namaDosenAsesor5 = $dataFakultas->namaDosenAsesor5($idbagian2);
                                                                                ?>
                                                                                <div class="input-group mb-3">
                                                                                    <?php if($namaDosenAsesor1 == NULL): ?>
                                                                                        <input type="text" class="form-control" id="asesor1" value="-" disabled>
                                                                                    <?php else: ?>
                                                                                        <input type="text" class="form-control" id="asesor1" value="<?= $namaDosenAsesor1['nama'] ?>" disabled>
                                                                                    <?php endif; ?>
                                                                                        <div class="input-group-append">
                                                                                            <a href="" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target=".bd-example-modal-lg<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>1">Edit Asesor</a>
                                                                                        </div>
                                                                                </div>
                                                                                <div class="input-group mb-3">
                                                                                    <?php if($namaDosenAsesor2 == NULL): ?>
                                                                                        <input type="text" class="form-control" id="asesor2" value="-" disabled>
                                                                                    <?php else: ?>
                                                                                        <input type="text" class="form-control" id="asesor2" value="<?= $namaDosenAsesor2['nama'] ?>" disabled>
                                                                                    <?php endif; ?>
                                                                                        <div class="input-group-append">
                                                                                            <a href="" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target=".bd-example-modal-lg<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>2">Edit Asesor</a>
                                                                                        </div>
                                                                                </div>
                                                                                <div class="input-group mb-3">
                                                                                    <?php if($namaDosenAsesor3 == NULL): ?>
                                                                                        <input type="text" class="form-control" id="asesor3" value="-" disabled>
                                                                                    <?php else: ?>
                                                                                        <input type="text" class="form-control" id="asesor3" value="<?= $namaDosenAsesor3['nama'] ?>" disabled>
                                                                                    <?php endif; ?>
                                                                                        <div class="input-group-append">
                                                                                            <a href="" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target=".bd-example-modal-lg<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>3">Edit Asesor</a>
                                                                                        </div>
                                                                                </div>
                                                                                <div class="input-group mb-3">
                                                                                    <?php if($namaDosenAsesor4 == NULL): ?>
                                                                                        <input type="text" class="form-control" id="asesor4" value="-" disabled>
                                                                                    <?php else: ?>
                                                                                        <input type="text" class="form-control" id="asesor4" value="<?= $namaDosenAsesor4['nama'] ?>" disabled>
                                                                                    <?php endif; ?>
                                                                                        <div class="input-group-append">
                                                                                            <a href="" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target=".bd-example-modal-lg<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>4">Edit Asesor</a>
                                                                                        </div>
                                                                                </div>
                                                                                <div class="input-group mb-3">
                                                                                    <?php if($namaDosenAsesor5 == NULL): ?>
                                                                                        <input type="text" class="form-control" id="asesor5" value="-" disabled>
                                                                                    <?php else: ?>
                                                                                        <input type="text" class="form-control" id="asesor5" value="<?= $namaDosenAsesor5['nama'] ?>" disabled>
                                                                                    <?php endif; ?>
                                                                                        <div class="input-group-append">
                                                                                            <a href="" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target=".bd-example-modal-lg<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>5">Edit Asesor</a>
                                                                                        </div>
                                                                                </div>
                                                                            </div>
                                                                        <?php } ?>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php } ?>

                                                    </div>
                                                </div> <!-- .card-->

                                            </div>
                                        </div>
                                    </div> <!-- .col-->
                                </div> <!-- end row-->
                            </div> <!-- end .h-100-->

                        </div> <!-- end col -->
                    </div> <!-- end row -->

                </div> <!-- container-fluid -->
            </div> <!-- End Page-content -->

            <?= $this->include('theme-admin/partials/footer') ?>
        </div> <!-- end main content-->

        <!-- Penentuan Asesor 1 -->
        <?php foreach($fakultas as $fak){ ?>
            <?php 
                $idbagian = $fak['idbagian'];
                $dataFakultas = new \App\Models\AdminModel();
                $progdi = $dataFakultas->getProgdi($idbagian);
            ?>
            <?php foreach($progdi as $pro){ ?>
                <div class="modal fade bd-example-modal-lg<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>1" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="myLargeModalLabel">Penentuan Asesor 1</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="table-responsive">
                                    <table id="example<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>1" class="table table-bordered table-striped table-valign-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th data-ordering scope="col">Nama Dosen</th>
                                                <th scope="col">NID</th>
                                                <th scope="col">Aktifasi</th>                              
                                            </tr>
                                        </thead>
                                        <?php 
                                            $idbagian2 = $pro['idbagian'];
                                            $dataDosen1 = new \App\Models\AdminModel();
                                            $NamaDosen1 = $dataDosen1->getDosen($idbagian2);
                                        ?>
                                        <tbody>
                                            <?php foreach($NamaDosen1 AS $dosen){ ?>
                                                <tr>
                                                    <td><?= $dosen['namalengkap']; ?></td>
                                                    <td><?= $dosen['nidn']; ?></td>
                                                    <td><a href="/Admin/change_aktivasi_asesor/<?= $dosen['idpegawai'] ?>/<?= $pro['idbagian'] ?>/1" class="btn btn-outline-secondary">Jadikan Asesor 1</a></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>   
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } ?>

        <!-- Penentuan Asesor 2 -->
        <?php foreach($fakultas as $fak){ ?>
            <?php 
                $idbagian = $fak['idbagian'];
                $dataFakultas = new \App\Models\AdminModel();
                $progdi = $dataFakultas->getProgdi($idbagian);
            ?>
            <?php foreach($progdi as $pro){ ?>
                <div class="modal fade bd-example-modal-lg<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>2" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="myLargeModalLabel">Penentuan Asesor 2</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="table-responsive">
                                    <table id="example<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>2" class="table table-bordered table-striped table-valign-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th data-ordering scope="col">Nama Dosen</th>
                                                <th scope="col">NID</th>
                                                <th scope="col">Aktifasi</th>                              
                                            </tr>
                                        </thead>
                                        <?php 
                                            $idbagian2 = $pro['idbagian'];
                                            $dataDosen1 = new \App\Models\AdminModel();
                                            $NamaDosen1 = $dataDosen1->getDosen($idbagian2);
                                        ?>
                                        <tbody>
                                            <?php foreach($NamaDosen1 AS $dosen){ ?>
                                                <tr>
                                                    <td><?= $dosen['namalengkap']; ?></td>
                                                    <td><?= $dosen['nidn']; ?></td>
                                                    <td><a href="/Admin/change_aktivasi_asesor/<?= $dosen['idpegawai'] ?>/<?= $pro['idbagian'] ?>/2" class="btn btn-outline-secondary">Jadikan Asesor 2</a></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>   
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } ?>

        <!-- Penentuan Asesor 3 -->
        <?php foreach($fakultas as $fak){ ?>
            <?php 
                $idbagian = $fak['idbagian'];
                $dataFakultas = new \App\Models\AdminModel();
                $progdi = $dataFakultas->getProgdi($idbagian);
            ?>
            <?php foreach($progdi as $pro){ ?>
                <div class="modal fade bd-example-modal-lg<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>3" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="myLargeModalLabel">Penentuan Asesor 3</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="table-responsive">
                                    <table id="example<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>3" class="table table-bordered table-striped table-valign-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th data-ordering scope="col">Nama Dosen</th>
                                                <th scope="col">NID</th>
                                                <th scope="col">Aktifasi</th>                              
                                            </tr>
                                        </thead>
                                        <?php 
                                            $idbagian2 = $pro['idbagian'];
                                            $dataDosen1 = new \App\Models\AdminModel();
                                            $NamaDosen1 = $dataDosen1->getDosen($idbagian2);
                                        ?>
                                        <tbody>
                                            <?php foreach($NamaDosen1 AS $dosen){ ?>
                                                <tr>
                                                    <td><?= $dosen['namalengkap']; ?></td>
                                                    <td><?= $dosen['nidn']; ?></td>
                                                    <td><a href="/Admin/change_aktivasi_asesor/<?= $dosen['idpegawai'] ?>/<?= $pro['idbagian'] ?>/3" class="btn btn-outline-secondary">Jadikan Asesor 3</a></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>   
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } ?>

        <!-- Penentuan Asesor 4 -->
        <?php foreach($fakultas as $fak){ ?>
            <?php 
                $idbagian = $fak['idbagian'];
                $dataFakultas = new \App\Models\AdminModel();
                $progdi = $dataFakultas->getProgdi($idbagian);
            ?>
            <?php foreach($progdi as $pro){ ?>
                <div class="modal fade bd-example-modal-lg<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>4" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="myLargeModalLabel">Penentuan Asesor 4</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="table-responsive">
                                    <table id="example<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>4" class="table table-bordered table-striped table-valign-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th data-ordering scope="col">Nama Dosen</th>
                                                <th scope="col">NID</th>
                                                <th scope="col">Aktifasi</th>                              
                                            </tr>
                                        </thead>
                                        <?php 
                                            $idbagian2 = $pro['idbagian'];
                                            $dataDosen1 = new \App\Models\AdminModel();
                                            $NamaDosen1 = $dataDosen1->getDosen($idbagian2);
                                        ?>
                                        <tbody>
                                            <?php foreach($NamaDosen1 AS $dosen){ ?>
                                                <tr>
                                                    <td><?= $dosen['namalengkap']; ?></td>
                                                    <td><?= $dosen['nidn']; ?></td>
                                                    <td><a href="/Admin/change_aktivasi_asesor/<?= $dosen['idpegawai'] ?>/<?= $pro['idbagian'] ?>/4" class="btn btn-outline-secondary">Jadikan Asesor 4</a></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>   
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } ?>

        <!-- Penentuan Asesor 5 -->
        <?php foreach($fakultas as $fak){ ?>
            <?php 
                $idbagian = $fak['idbagian'];
                $dataFakultas = new \App\Models\AdminModel();
                $progdi = $dataFakultas->getProgdi($idbagian);
            ?>
            <?php foreach($progdi as $pro){ ?>
                <div class="modal fade bd-example-modal-lg<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>5" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="myLargeModalLabel">Penentuan Asesor 5</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="table-responsive">
                                    <table id="example<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>5" class="table table-bordered table-striped table-valign-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th scope="col">Nama Dosen</th>
                                                <th scope="col">NID</th>
                                                <th scope="col">Aktifasi</th>                              
                                            </tr>
                                        </thead>
                                        <?php 
                                            $idbagian2 = $pro['idbagian'];
                                            $dataDosen1 = new \App\Models\AdminModel();
                                            $NamaDosen1 = $dataDosen1->getDosen($idbagian2);
                                        ?>
                                        <tbody>
                                            <?php foreach($NamaDosen1 AS $dosen){ ?>
                                                <tr>
                                                    <td><?= $dosen['namalengkap']; ?></td>
                                                    <td><?= $dosen['nidn']; ?></td>
                                                    <td><a href="/Admin/change_aktivasi_asesor/<?= $dosen['idpegawai'] ?>/<?= $pro['idbagian'] ?>/5" class="btn btn-outline-secondary">Jadikan Asesor 5</a></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>   
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } ?>

    </div>
    <!-- END layout-wrapper -->




    <?= $this->include('partials/vendor-scripts') ?>

    <!-- apexcharts -->
    <!-- <script src="/assets/libs/apexcharts/apexcharts.min.js"></script> -->

    <!-- Vector map-->
    <script src="/assets/libs/jsvectormap/js/jsvectormap.min.js"></script>
    <script src="/assets/libs/jsvectormap/maps/world-merc.js"></script>

    <!--Swiper slider js-->
    <script src="/assets/libs/swiper/swiper-bundle.min.js"></script>

    <!-- Dashboard init -->
    <script src="/assets/js/pages/dashboard-ecommerce.init.js"></script>

    <!-- App js -->
    <script src="/assets/js/app.js"></script>

    <!-- DataTable js -->
    <script src="/plugins/jquery/jquery.min.js"></script>
    <script src="/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="/plugins/jszip/jszip.min.js"></script>
    <script src="/plugins/pdfmake/pdfmake.min.js"></script>
    <script src="/plugins/pdfmake/vfs_fonts.js"></script>
    <script src="/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="/plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
    <!-- <script>
        $(function () {
            bsCustomFileInput.init();
        });
    </script> -->
    <script>
        $(function () {
            <?php foreach($fakultas as $fak){ ?>
                <?php 
                    $idbagian = $fak['idbagian'];
                    $dataFakultas = new \App\Models\AdminModel();
                    $progdi = $dataFakultas->getProgdi($idbagian);
                ?>
                <?php foreach($progdi as $pro){ ?>
                    $("#example<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>1").DataTable({
                        "buttons": ["colvis"]
                    }).buttons().container().appendTo('#example<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>1_wrapper .col-md-6:eq(0)');
                    $("#example<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>2").DataTable({
                        "buttons": ["colvis"]
                    }).buttons().container().appendTo('#example<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>2_wrapper .col-md-6:eq(0)');
                    $("#example<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>3").DataTable({
                        "buttons": ["colvis"]
                    }).buttons().container().appendTo('#example<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>3_wrapper .col-md-6:eq(0)');
                    $("#example<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>4").DataTable({
                        "buttons": ["colvis"]
                    }).buttons().container().appendTo('#example<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>4_wrapper .col-md-6:eq(0)');
                    $("#example<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>5").DataTable({
                        "buttons": ["colvis"]
                    }).buttons().container().appendTo('#example<?= $fak['idbagian'] ?><?= $pro['idbagian'] ?>5_wrapper .col-md-6:eq(0)');
                <?php } ?>
            <?php } ?>
        });
    </script>
</body>

</html>