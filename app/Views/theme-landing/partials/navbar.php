<?php

use CodeIgniter\Database\Query;
?>

    <!-- Begin page -->
    <div class="layout-wrapper landing">
        <nav class="navbar navbar-expand-lg bg-dark navbar-landing fixed-top " id="navbar">
            <div class="container">
                <a class="navbar-brand" href="/">
                    <img src="/assets/images/rpl/logo-rpl.png" class="card-logo card-logo-dark" alt="logo dark" height="50">
                </a>
                <button class="navbar-toggler py-0 fs-20 text-body " type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="mdi mdi-menu text-light"></i>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav mx-auto mt-2 mt-lg-0" id="navbar-example">
                        <li  class="nav-item">
                            <a  class="nav-link text-light" href="/">Home</a>
                        </li>
                       
                        <li class="nav-item">
                            <a class="nav-link text-light" href="#pendaftaran"  >Alur Pendaftaran</a> 
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-light" href="<?= base_url() ?>#informasiumum"  >Informasi Umum</a>
                        </li>
                        <?php //if($_POST): ?>
                            <li class="nav-item">
                                <a class="nav-link text-light" href="#transfer-sks">Data Mata Kuliah</a>
                            </li>
                        <?php //endif; ?>
                        
                    </ul>
                    <?php if(session('logged_in')){ ?>
                        <div class="">
                            <a href="/dashboard" class="btn btn-primary">Dashboard</a>
                        </div>
                    <?php }else{ ?>
                        <div class="">
                            <a href="/login" class="btn btn-link fw-medium text-decoration-none text-light">Login</a>
                            <a href="/auth/register" class="btn btn-primary">Register</a>
                        </div>
                    <?php } ?>
                </div>

            </div>
        </nav>
        <!-- end navbar -->
        <div class="vertical-overlay" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent.show"></div>