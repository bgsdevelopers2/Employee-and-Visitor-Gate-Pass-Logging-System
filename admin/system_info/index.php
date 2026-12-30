<style>
  img#cimg {
    height: 15vh;
    width: 15vh;
    object-fit: scale-down;
    border-radius: 100%;
  }
  img#cimg2 {
    height: 40vh;
    width: 100%;
    object-fit: contain;
  }
</style>
<div class="col-lg-12">
  <div class="card card-outline card-primary">
    <div class="card-header">
      <h5 class="card-title">System Information</h5>
    </div>
    <div class="card-body">
      <form action="" id="system-frm" enctype="multipart/form-data">
        <div id="msg" class="form-group"></div>
        <div class="form-group">
          <label for="name" class="control-label">System Name</label>
          <input type="text" class="form-control form-control-sm" name="name" id="name" value="<?php echo e($_settings->info('name')); ?>" required>
        </div>
        <div class="form-group">
          <label for="short_name" class="control-label">System Short Name</label>
          <input type="text" class="form-control form-control-sm" name="short_name" id="short_name" value="<?php echo e($_settings->info('short_name')); ?>" required>
        </div>
        <div class="form-group">
          <label for="logoFile" class="control-label">System Logo</label>
          <div class="custom-file">
            <input type="file" class="custom-file-input" id="logoFile" name="img" accept="image/png,image/jpeg" onchange="displayImg(this, $(this))">
            <label class="custom-file-label" for="logoFile">Choose logo image (PNG/JPG)</label>
          </div>
        </div>
        <div class="form-group d-flex justify-content-center">
          <img src="<?php echo e(validate_image($_settings->info('logo'))); ?>" alt="System Logo" id="cimg" class="img-fluid img-thumbnail">
        </div>
        <div class="form-group">
          <label for="coverFile" class="control-label">Cover Image</label>
          <div class="custom-file">
            <input type="file" class="custom-file-input" id="coverFile" name="cover" accept="image/png,image/jpeg" onchange="displayImg2(this, $(this))">
            <label class="custom-file-label" for="coverFile">Choose cover image (PNG/JPG)</label>
          </div>
        </div>
        <div class="form-group d-flex justify-content-center">
          <img src="<?php echo e(validate_image($_settings->info('cover'))); ?>" alt="Cover Image" id="cimg2" class="img-fluid img-thumbnail">
        </div>
      </form>
    </div>
    <div class="card-footer">
      <button class="btn btn-sm btn-primary" type="submit" form="system-frm">Update</button>
    </div>
  </div>
</div>
<script>
  function displayImg(input, _this) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function (e) {
        $('#cimg').attr('src', e.target.result);
        _this.siblings('.custom-file-label').text(input.files[0].name);
      };
      reader.readAsDataURL(input.files[0]);
    }
  }
  function displayImg2(input, _this) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function (e) {
        _this.siblings('.custom-file-label').text(input.files[0].name);
        $('#cimg2').attr('src', e.target.result);
      };
      reader.readAsDataURL(input.files[0]);
    }
  }
</script>
