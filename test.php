<form method="POST" action="./router.php">
    <div class="d-flex flex-row align-items-center justify-content-center justify-content-lg-start">
        <p class=" fs-1 fw-normal mb-5 me-3">Đăng kí tài khoản</p>



    </div>



    <!-- Email input -->
    <div data-mdb-input-init class="form-outline mb-4">
        <input name="fullname" type="text" class="form-control form-control-lg" placeholder="Họ tên" />

    </div>

    <div>
        <input name="email" type="text" class="form-control form-control-lg" placeholder="Địa chỉ email" />

    </div>



    <!-- Password input -->
    <div data-mdb-input-init class="form-outline mb-3">
        <input name="password" type="password" id="form3Example4" class="form-control form-control-lg"
            placeholder="Mật khẩu" />

    </div>




    <div class="text-center text-lg-start mt-4 pt-2">
        <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg"
            style="padding-left: 2.5rem; padding-right: 2.5rem;">Đăng kí</button>
        <p class="small fw-bold mt-2 pt-1 mb-0">Bạn đã có tài khoản <a
                href="<?php echo _HOST_URL   ?>?modules=auth&action=login" class="link-danger">Đăng
                kí</a></p>
    </div>

</form>