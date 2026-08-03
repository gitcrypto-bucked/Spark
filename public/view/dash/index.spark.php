<?=template('head') ?>
<!-- Main Content (Scrollable Area) -->
  <main class="container-xxl my-5">
    <?=template('navbar') ?>

    <!-- Hero Section -->
    <div class="p-5 mb-5 bg-white rounded-4 shadow-sm text-center">
      <div class="py-5">
        <h1 class="display-4 fw-bold">Keep it Floating</h1>
        <p class="col-lg-8 mx-auto lead text-muted">
          A clean layout leveraging Bootstrap 5 utility classes paired with minimal CSS overrides. Try scrolling down to see the frosted-glass navbar float effortlessly over the content.
        </p>
        <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
          <button type="button" class="btn btn-primary btn-lg px-4 gap-3 rounded-pill">Primary button</button>
          <button type="button" class="btn btn-outline-secondary btn-lg px-4 rounded-pill">Secondary</button>
        </div>
      </div>
    </div>

    <!-- Scroll Content Blocks to demonstrate scrolling behavior -->
    <div id="features" class="row align-items-md-stretch mb-5 d-none">
      <div class="col-md-6 mb-4 mb-md-0">
        <div class="h-100 p-5 text-white bg-dark rounded-4">
          <h2>Modern Design</h2>
          <p>The navbar uses `backdrop-filter` to blur whatever passes behind it, giving it a native iOS/macOS styled depth.</p>
          <button class="btn btn-outline-light rounded-pill" type="button">Learn more</button>
        </div>
      </div>
      <div class="col-md-6">
        <div class="h-100 p-5 bg-white border rounded-4 shadow-sm">
          <h2>Bootstrap Powered</h2>
          <p>Easily swap out background colors using Bootstrap utilities, or change spacing using responsive grid classes.</p>
          <button class="btn btn-outline-secondary rounded-pill" type="button">Read docs</button>
        </div>
      </div>
    </div>

    <!-- Extra space to allow scrolling -->
    <div id="pricing" class="p-5 mb-5 bg-white rounded-4 shadow-sm text-center d-none" style="margin-top: 100px; margin-bottom: 200px !important;">
      <h2>Pricing Plans</h2>
      <p class="text-muted">Scroll up and down to check out the transition.</p>
      <div class="row row-cols-1 row-cols-md-3 g-4 mt-4">
        <div class="col">
          <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
            <div class="card-body">
              <h5 class="card-title text-muted">Basic</h5>
              <h3 class="card-text">$0</h3>
              <p>Great for starters.</p>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 border-primary border-2 shadow-sm rounded-4 p-3">
            <div class="card-body">
              <h5 class="card-title text-primary">Pro</h5>
              <h3 class="card-text">$19</h3>
              <p>For power users.</p>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
            <div class="card-body">
              <h5 class="card-title text-muted">Enterprise</h5>
              <h3 class="card-text">Custom</h3>
              <p>For scaled teams.</p>
            </div>
          </div>
        </div>
      </div>
    </div>

  </main>
  <?=template('footer') ?>
