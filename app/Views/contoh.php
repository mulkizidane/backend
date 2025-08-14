<?= $this->include('partials/main') ?>

<head>

    <?php echo view('partials/title-meta', array('title' => 'Form layout')); ?>

    <?= $this->include('partials/head-css') ?>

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

                    <?php echo view('partials/page-title', array('pagetitle' => 'Forms', 'title' => 'Form Layout')); ?>

                    <div class="row">
                        <div class="col-xxl-6">
                            <div class="card">
                                <div class="card-header align-items-center d-flex">
                                <h4 class="card-title mb-0 flex-grow-1">Data Pribadi</h4>
                                    
                                </div><!-- end card header -->
                                <div class="card-body">
                                    <div class="live-preview">
                                        <form action="javascript:void(0);">
                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="websiteUrl" class="form-label">Program Studi</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" class="form-control" id="disabledInput" value="<?= $progdi['namabagian'];?>" disabled>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="dateInput" class="form-label">Jenjang</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" class="form-control" placeholder="S1/S2/dll">
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="timeInput" class="form-label">Nama Perguruan Tinggi</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" class="form-control" value="Universitas Nasional">
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="leaveemails" class="form-label">Nama Lengkap</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" class="form-control" value="<?php echo ucwords(user()->fullname); ?>">
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="leaveemails" class="form-label">Jenis Kelamin</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" class="form-control" value="<?php echo ucwords(user()->jenis_kelamin); ?>">
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="leaveemails" class="form-label">Status</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" class="form-control" placeholder="Menikah/Lajang/Pernah Menikah">
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="leaveemails" class="form-label">Kebangsaan</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" class="form-control">
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="leaveemails" class="form-label">Alamat Rumah</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <textarea type="text" class="form-control" > </textarea>
                                                </div>                                                
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="leaveemails" class="form-label">Kode Pos</label>                                                    
                                                </div>
                                                <div class="col-lg-3">
                                                    <input type="number" class="form-control">
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="leaveemails" class="form-label">No. Telepon Rumah</label>                                                    
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="number" class="form-control">
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="leaveemails" class="form-label">No.Telepon Kantor</label>                                                    
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="number" class="form-control">
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="leaveemails" class="form-label">No. Handphone</label>                                                    
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="number" class="form-control" value="<?php echo ucwords(user()->no_telp); ?>">
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="leaveemails" class="form-label">Email</label>                                                    
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="email" class="form-control" value="<?php echo ucwords(user()->email); ?>">
                                                </div>
                                            </div>
                                            <div class="text-end">
                                                <button type="submit" class="btn btn-primary">Submit</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="d-none code-view">
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xxl-6">
                        <div class="card">
                                <div class="card-header align-items-center d-flex">
                                    <h4 class="card-title mb-0 flex-grow-1">Data Pendidikan</h4>
                                    
                                </div><!-- end card header -->
                                <div class="card-body">
                                    <div class="live-preview">
                                        <form action="javascript:void(0);">
                                                
                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="websiteUrl" class="form-label">Pendidikan Terakhir</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" class="form-control">
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="dateInput" class="form-label">Nama Perguruan Tinggi/Sekolah</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" class="form-control">
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label class="form-label">Program Studi</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" class="form-control" >
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="leaveemails" class="form-label">Tahun Lulus</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" class="form-control" >
                                                </div>
                                            </div>
                                            

                                            <div class="text-end">
                                                <button type="submit" class="btn btn-primary">Submit</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="d-none code-view">

                                    </div>
                                </div>
                            </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end row-->

                    

                </div> <!-- container-fluid -->
            </div>
            <!-- End Page-content -->


            <?= $this->include('theme-admin/partials/footer') ?>
        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

    <!-- @@include("partials/right-sidebar") -->




    <?= $this->include('partials/vendor-scripts') ?>

    <!-- prismjs plugin -->
    <script src="/assets/libs/prismjs/prism.js"></script>

    <script src="/assets/js/app.js"></script>

</body>

</html>