<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Karyadut | Login</title>

    <link href="<?= base_url('assets/admin/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/admin/font-awesome/css/font-awesome.css') ?>" rel="stylesheet">

    <link href="<?= base_url('assets/admin/css/animate.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/admin/css/style.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/admin/main.css') ?>" rel="stylesheet">
</head>

<body class="gray-bg" style="background: url('assets/admin/img/bg.jpg');background-position: center;background-size: cover;">

    <div class="loginColumns animated fadeInDown">
        <div class="row">

            
            <div class="col-md-6">
                <div class="ibox-content animated bounceInRight box-form">
                    <h2 class="font-bold">Welcome to Karyadut</h2>
                    <p>Admin dashboard login </p>
                    <hr>

                    <?php if(session()->getFlashdata('error')): ?>
                        <p style="color:red"><?= session()->getFlashdata('error') ?></p>
                    <?php endif; ?>

                    <?php if(session()->getFlashdata('success')): ?>
                        <p style="color:green"><?= session()->getFlashdata('success') ?></p>
                    <?php endif; ?>

                    <form class="m-t" role="form" action="<?= base_url('auth/login') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="form-group">
                            <input type="email" class="form-control" placeholder="Username" required="" name="email">
                        </div>
                        <div class="form-group">
                            <input type="password" class="form-control" placeholder="Password" required="" name="password">
                        </div>
                        <button type="submit" class="btn btn-primary block full-width m-b">Login</button>

                        <a href="<?php echo base_url('/auth/forgot');?>">
                            <small>Forgot password?</small>
                        </a>
                    </form>
                    <p class="m-t">
                        <small>Powered By Karyadut Pvt Ltd &copy; <?= date('Y') ?></small>
                    </p>
                     <hr/>
                    <div class="row">
                        <div class="col-md-6">
                            Karyadut  
                        </div>
                        <div class="col-md-6 text-right">
                           <small>© <?= date('Y') ?></small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
             
            </div>
        </div>
       
    </div>

</body>

</html>