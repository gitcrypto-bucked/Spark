<?=template('head') ?>
<div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-sm-10 col-md-8 col-lg-5 col-xl-4">
       
        <!-- Floating Login Card -->
        <div class="card floating-card p-4 p-sm-5">
          <!-- Brand / Logo Area -->
          <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-gradient text-white rounded-3 mb-3" style="width: 48px; height: 48px;">
              <i class="bi bi-layers-half fs-4"></i>
            </div>
            <h3 class="fw-bold text-dark">Bem vindo</h3>
            <p class="text-muted small">Por favor, insira seus dados para fazer login.</p>
          </div>
          <!-- Form Start -->
           <form  method="POST" autocomplete="off" action="<?= url('login'); ?>">
              <?php if(isset($_SESSION['error']) && !is_null($_SESSION['error'])): ?>
                  <div class="alert alert-danger" id='error'>
                      <?php echo $_SESSION['error']; ?>
                      <?php $_SESSION['error'] = null ;?>
                      <?php unset($_SESSION['error']); ?>
                  </div>
              <?php endif; ?>
              <?php if(isset($_SESSION['success']) && !is_null($_SESSION['success'])): ?>
                  <div class="alert alert-success" id='success'>
                      <?php echo $_SESSION['success']; ?>
                      <?php $_SESSION['success'] = null; ?>
                      <?php unset($_SESSION['success']); ?>
                  </div>                    
              <?php endif; ?>
              <?php if(isset($_SESSION['info']) && !is_null($_SESSION['info'])): ?>
                  <div class="alert alert-warning" id='info'>
                      <?php echo $_SESSION['info']; ?>
                      <?php $_SESSION['info'] = null; ?>
                      <?php unset($_SESSION['info']); ?>
                  </div>
              <?php endif; ?>
              <?=csrf_token();?>
            <!-- Email (Floating Label) -->
            <div class="form-floating mb-3">
              <input type="email" class="form-control" id="floatingEmail" name='email' placeholder="name@example.com" required>
              <span id="errorMessage" class="error-text fs-6">Please enter a valid email.</span>
              <label for="floatingEmail" class="text-muted">Email</label>
            </div>

            <!-- Password (Floating Label) -->
            <div class="form-floating mb-3">
              <input type="password" class="form-control" name='password' id='floatingPassword'  placeholder="Password" required>
              <label for="floatingPassword" class="text-muted" >Password</label>
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="d-flex justify-content-between align-items-center mb-4 small d-none">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="rememberMe">
                <label class="form-check-label text-secondary" for="rememberMe">
                  Remember me
                </label>
              </div>
              <a href="#" class="text-decoration-none fw-semibold text-primary">Forgot password?</a>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-custom w-100 mb-4">Sign in</button>

            <!-- Divider -->
            <div class="d-flex align-items-center my-3 d-none">
              <hr class="flex-grow-1 text-muted">
              <span class="mx-3 text-muted small text-uppercase">or continue with</span>
              <hr class="flex-grow-1 text-muted">
            </div>

            <!-- Social Logins -->
            <div class="row g-2 mb-4 d-none">
              <div class="col">
                <a href="#" class="btn btn-social w-100 text-dark text-decoration-none">
                  <i class="bi bi-google me-2 text-danger"></i> Google
                </a>
              </div>
              <div class="col">
                <a href="#" class="btn btn-social w-100 text-dark text-decoration-none">
                  <i class="bi bi-github me-2"></i> GitHub
                </a>
              </div>
            </div>

          </form>
          <!-- Form End -->

          <!-- Footer Link -->
          <div class="text-center small d-none">
            <span class="text-muted">Don't have an account?</span>
            <a href="#" class="text-decoration-none fw-semibold text-primary ms-1">Sign up</a>
          </div>

        </div> <!-- /Card -->

      </div>
    </div>
  </div>
  
  <?=template('footer') ?>
