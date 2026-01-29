<h1 style="color: #2c3e50; font-size: 2.2rem; font-weight: 700; margin-bottom: 1rem;">👋 Welcome, <?php echo $_settings->userdata('firstname')." ".$_settings->userdata('lastname') ?>!</h1>
<hr style="border: none; height: 3px; background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); margin-bottom: 2rem;">
<div class="row">
  <div class="col-12 col-sm-4 col-md-4">
    <div class="info-box" style="background: linear-gradient(135deg, rgba(52,152,219,0.1) 0%, rgba(41,128,185,0.1) 100%); border: 2px solid #3498db; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
      <span class="info-box-icon bg-gradient-teal elevation-1" style="background: linear-gradient(135deg, #3498db 0%, #2980b9 100%) !important; border-radius: 8px;"><i class="fas fa-boxes"></i></span>
      <div class="info-box-content">
        <span class="info-box-text" style="color: #7f8c8d; font-weight: 600;">🔧 Services</span>
        <span class="info-box-number text-right h5" style="color: #3498db; font-weight: 700;">
          <?php 
            $service = $conn->query("SELECT * FROM service_list where delete_flag = 0")->num_rows;
            echo format_num($service);
          ?>
        </span>
      </div>
      <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
  </div>
  <!-- /.col -->
  <div class="col-12 col-sm-4 col-md-4">
    <div class="info-box" style="background: linear-gradient(135deg, rgba(52,152,219,0.1) 0%, rgba(41,128,185,0.1) 100%); border: 2px solid #3498db; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
      <span class="info-box-icon bg-gradient-light elevation-1" style="background: linear-gradient(135deg, #1e90ff 0%, #3498db 100%) !important; border-radius: 8px;"><i class="fas fa-file-alt"></i></span>
      <div class="info-box-content">
        <span class="info-box-text" style="color: #7f8c8d; font-weight: 600;">📋 Service Requests</span>
        <span class="info-box-number text-right h5" style="color: #3498db; font-weight: 700;">
          <?php 
            $quotes = $conn->query("SELECT id FROM quote_list")->num_rows;
            echo format_num($quotes);
          ?>
        </span>
      </div>
      <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
  </div>
  <!-- /.col -->
  <div class="col-12 col-sm-4 col-md-4">
    <div class="info-box" style="background: linear-gradient(135deg, rgba(52,152,219,0.1) 0%, rgba(41,128,185,0.1) 100%); border: 2px solid #3498db; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
      <span class="info-box-icon bg-gradient-primary elevation-1" style="background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%) !important; border-radius: 8px;"><i class="fas fa-info-circle"></i></span>
      <div class="info-box-content">
        <span class="info-box-text" style="color: #7f8c8d; font-weight: 600;">💬 Inquiries</span>
        <span class="info-box-number text-right h5" style="color: #3498db; font-weight: 700;">
          <?php 
            $inquiry = $conn->query("SELECT id FROM inquiry_list")->num_rows;
            echo format_num($inquiry);
          ?>
        </span>
        </span>
      </div>
      <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
  </div>
  <!-- /.col -->
</div>
<div class="container">
  <?php 
    $files = array();
      $fopen = scandir(base_app.'uploads/banner');
      foreach($fopen as $fname){
        if(in_array($fname,array('.','..')))
          continue;
        $files[]= validate_image('uploads/banner/'.$fname);
      }
  ?>
  <div id="tourCarousel"  class="carousel slide" data-ride="carousel" data-interval="3000">
      <div class="carousel-inner h-100">
          <?php foreach($files as $k => $img): ?>
          <div class="carousel-item  h-100 <?php echo $k == 0? 'active': '' ?>">
              <img class="d-block w-100  h-100" style="object-fit:contain" src="<?php echo $img ?>" alt="">
          </div>
          <?php endforeach; ?>
      </div>
      <a class="carousel-control-prev" href="#tourCarousel" role="button" data-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="sr-only">Previous</span>
      </a>
      <a class="carousel-control-next" href="#tourCarousel" role="button" data-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="sr-only">Next</span>
      </a>
  </div>
</div>
