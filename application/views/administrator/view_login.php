<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo $title; ?></title>
    <meta name="author" content="phpmu.com">
    <!-- Responsive Design -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>/asset/admin/bootstrap/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>/asset/admin/dist/css/AdminLTE.min.css">
    <!-- iCheck -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>/asset/admin/plugins/iCheck/square/blue.css">
  </head>
  <body class="hold-transition login-page">
    <div class="login-box">
      <div class="login-logo">
        <a href="#"><b>ADMIN</b> Login</a>
      </div>
      <!-- /.login-logo -->

      <div class="login-box-body">
        <p class="login-box-msg">Silahkan Login Pada Form di bawah ini</p>

        <!-- Flash Message -->
        <?php if ($this->session->flashdata('message')): ?>
          <div class="alert alert-danger">
            <?php echo $this->session->flashdata('message'); ?>
          </div>
        <?php endif; ?>

        <!-- Login Form -->
        <?php echo form_open($this->uri->segment(1) . '/index'); ?>

        <div class="form-group has-feedback">
          <input type="text" class="form-control" name="a" placeholder="Username" required>
          <span class="glyphicon glyphicon-user form-control-feedback"></span>
        </div>
        <div class="form-group has-feedback">
          <input type="password" class="form-control" name="b" placeholder="Password" required>
          <span class="glyphicon glyphicon-lock form-control-feedback"></span>
        </div>

        <!-- Captcha Section -->
        <div class="form-group">
          <label for="captcha">Captcha:</label>
          <div>
            <?php if (isset($image)): ?>
              <div><?php echo $image; ?></div>
            <?php endif; ?>
          </div>
          <input type="text" class="form-control" name="captcha_code" placeholder="Masukkan kode captcha" required>
        </div>

        <div class="row">
          <div class="col-xs-8">
            <div class="checkbox icheck">
              <label>
                <input type="checkbox"> Remember Me
              </label>
            </div>
          </div>
          <div class="col-xs-4">
            <button name="submit" type="submit" class="btn btn-primary btn-block btn-flat">Sign In</button>
          </div>
        </div>
        </form>

        <hr>
        <a href="#" data-toggle="modal" data-target="#lupapass">Lupa Password?</a>
      </div>
      <!-- /.login-box-body -->
    </div>
    <!-- /.login-box -->

    <!-- Modal for Lupa Password -->
    <div class="modal fade" id="lupapass" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            <h5 class="modal-title" id="myModalLabel">Lupa Password Login?</h5>
          </div>
          <div class="modal-body">
            <form action="<?php echo base_url($this->uri->segment(1) . '/lupapassword'); ?>" method="post" class="form-horizontal">
              <div class="form-group">
                <label for="email" class="col-sm-3 control-label">Email:</label>
                <div class="col-sm-9">
                  <input type="email" name="email" class="form-control" placeholder="Masukkan email terkait" required>
                </div>
              </div>
              <div class="form-group text-center">
                <button type="submit" name="lupa" class="btn btn-primary">Kirimkan Permintaan</button>
                <a href="#" data-dismiss="modal">Kembali Login</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Scripts -->
    <script src="<?php echo base_url(); ?>/asset/admin/plugins/jQuery/jQuery-2.1.4.min.js"></script>
    <script src="<?php echo base_url(); ?>/asset/admin/bootstrap/js/bootstrap.min.js"></script>
    <script src="<?php echo base_url(); ?>/asset/admin/plugins/iCheck/icheck.min.js"></script>
    <script>
      $(function () {
        $('input').iCheck({
          checkboxClass: 'icheckbox_square-blue',
          radioClass: 'iradio_square-blue',
          increaseArea: '20%' // optional
        });
      });
    </script>
  </body>
</html>
