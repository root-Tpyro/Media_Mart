<?php
//load LayoutTrangChu.php
$this->layoutPath = "LayoutTrangChu.php";
?>
<div class="special-collection">
  <div class="tabs-container">
    <div class="row" style="margin-top:10px;">
      <div class="col-lg-10">
        <h2>SẢN PHẨM HOT</h2>
      </div>
      <div class="clearfix"></div>
    </div>
  </div>
  <div class="tabs-content row">
    <div id="content-tabb1" class="content-tab content-tab-proindex" style="display:none">
      <div class="clearfix">
        <?php
        $products = $this->modelHotProducts();
        ?>
        <?php foreach ($products as $rows): ?>
          <!-- box product -->
          <div class="col-xs-6 col-md-2 col-sm-6 " style="position: relative;">
            <div style="position: absolute; width: 30px; line-height: 30px; border-radius: 30px; background: black; color:white; text-align: center;"><?php echo $rows->discount; ?>%</div>
            <div style="position: absolute; right: 10px; top: 60px;">
              <a href="index.php?controller=wishlist&action=create&id=<?php echo $rows->id; ?>"
                style="display: inline-block; width: 36px; height: 36px; background-color: red; color: white; border-radius: 50%; text-align: center; line-height: 36px; font-size: 18px;">
                <i class="fas fa-heart"></i>
              </a>
            </div>

            <div class="product-grid" id="product-1168979" style="height: 350px; overflow: hidden;">
              <div class="image"> <a href="#"><img src="assets/upload/products/<?php echo $rows->photo; ?>" title="<?php echo $rows->name; ?>" alt="<?php echo $rows->name; ?>" class="img-responsive"></a> </div>
              <div class="info">
                <h3 class="name"><a href="index.php?controller=products&action=detail&id=<?php echo $rows->id; ?>"><?php echo $rows->name; ?></a></h3>
                <p class="price-box"> <span class="special-price"> <span style="text-decoration:line-through;"> <?php echo number_format($rows->price); ?></span> ₫ </span> </p>
                <p class="price-box"> <span class="special-priceg"> <span class="price product-priceg"> <?php echo number_format($rows->price - ($rows->price * $rows->discount) / 100); ?> </span>₫ </span> </p>
                <p class="price-box"> <a href="index.php?controller=products&action=rating&id=<?php echo $rows->id; ?>&star=1"><img src="assets/frontend/images/star.jpg"></a> <a href="index.php?controller=products&action=rating&id=<?php echo $rows->id; ?>&star=2"><img src="assets/frontend/images/star.jpg"></a> <a href="index.php?controller=products&action=rating&id=<?php echo $rows->id; ?>&star=3"><img src="assets/frontend/images/star.jpg"></a> <a href="index.php?controller=products&action=rating&id=<?php echo $rows->id; ?>&star=4"><img src="assets/frontend/images/star.jpg"></a> <a href="index.php?controller=products&action=rating&id=<?php echo $rows->id; ?>&star=5"><img src="assets/frontend/images/star.jpg"></a> </p>
                <div class="action-btn">
                  <form>
                    <a href="index.php?controller=cart&action=create&id=<?php echo $rows->id; ?>" class="button">Thêm vào giỏ hàng</a>
                  </form>
                </div>
              </div>
            </div>
          </div>
          <!-- end box product -->
        <?php endforeach; ?>

      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-xs-12 col-md-12"> <img src="assets/frontend/images/adv1.jpg" class="img-thumbnail"> </div>
</div>
<?php
$categories = $this->modelGetCategories();
?>
<?php foreach ($categories as $rowsCategories): ?>
  <!-- category product -->
  <div class="special-collection">
    <div class="tabs-container">
      <div class="row" style="margin-top:10px;">
        <div class="head-tabs head-tab1 col-lg-11">
          <h2><?php echo $rowsCategories->name; ?></h2>
        </div>
        <div class="clearfix"></div>
      </div>
    </div>
    <div class="tabs-content row">
      <div id="content-taba4" class="content-tab content-tab-proindex">

        <?php
        $products = $this->modelGetProducts($rowsCategories->id);
        ?>
        <?php foreach ($products as $rows): ?>
          <!-- box product -->
          <div class="col-xs-6 col-md-2 col-sm-6 ">
            <div style="position: absolute; width: 30px; line-height: 30px; border-radius: 30px; background: black; color:white; text-align: center;"><?php echo $rows->discount; ?>%</div>
            <div style="position: absolute; right: 10px; top: 60px;">
              <a href="index.php?controller=wishlist&action=create&id=<?php echo $rows->id; ?>"
                style="display: inline-block; width: 36px; height: 36px; background-color: red; color: white; border-radius: 50%; text-align: center; line-height: 36px; font-size: 18px;">
                <i class="fas fa-heart"></i>
              </a>
            </div>

            <div class="product-grid" id="product-1168979" style="height: 350px; overflow: hidden;">
              <div class="image"> <a href="#"><img src="assets/upload/products/<?php echo $rows->photo; ?>" title="<?php echo $rows->name; ?>" alt="<?php echo $rows->name; ?>" class="img-responsive"></a> </div>
              <div class="info">
                <h3 class="name"><a href="index.php?controller=products&action=detail&id=<?php echo $rows->id; ?>"><?php echo $rows->name; ?></a></h3>
                <p class="price-box"> <span class="special-price"> <span style="text-decoration:line-through;"> <?php echo number_format($rows->price); ?></span> ₫ </span> </p>
                <p class="price-box"> <span class="special-priceg"> <span class="price product-priceg"> <?php echo number_format($rows->price - ($rows->price * $rows->discount) / 100); ?> </span>₫ </span> </p>
                <p class="price-box"> <a href="index.php?controller=products&action=rating&id=<?php echo $rows->id; ?>&star=1"><img src="assets/frontend/images/star.jpg"></a> <a href="index.php?controller=products&action=rating&id=<?php echo $rows->id; ?>&star=2"><img src="assets/frontend/images/star.jpg"></a> <a href="index.php?controller=products&action=rating&id=<?php echo $rows->id; ?>&star=3"><img src="assets/frontend/images/star.jpg"></a> <a href="index.php?controller=products&action=rating&id=<?php echo $rows->id; ?>&star=4"><img src="assets/frontend/images/star.jpg"></a> <a href="index.php?controller=products&action=rating&id=<?php echo $rows->id; ?>&star=5"><img src="assets/frontend/images/star.jpg"></a> </p>
                <div class="action-btn">
                  <form>
                    <a href="index.php?controller=cart&action=create&id=<?php echo $rows->id; ?>" class="button">Thêm vào giỏ hàng</a>
                  </form>
                </div>
              </div>
            </div>
          </div>
          <!-- end box product -->
        <?php endforeach; ?>

      </div>
    </div>
  </div>
  <!-- /category product -->
<?php endforeach; ?>

<!-- adv -->
<div class="widebanner"> <a href="#"><img src="assets/frontend/100/047/633/themes/517833/assets/widebanner221b.jpg" alt="#" class="img-responsive"></a> </div>
<!-- end adv -->

<!-- hot news -->
<div class="home-blog">
  <h2 class="title"> <span>Tin tức</span></h2>
  <div class="row">
    <div class="owl-home-blog owl-home-blog-bottompage">
      <?php
      $hotNews = $this->modelGetHotNews();
      ?>
      <?php foreach ($hotNews as $rows): ?>
        <!-- new item -->
        <div class="item">
          <div class="article"> <a href="index.php?controller=news&action=detail&id=<?php echo $id; ?>" class="image"> <img src="assets/upload/news/<?php echo $rows->photo; ?>" alt="<?php echo $rows->name; ?>" title="<?php echo $rows->name; ?>" class="img-responsive"> </a>
            <div class="info">
              <h3><a class="text3line" href="index.php?controller=news&action=detail&id=<?php echo $rows->id; ?>" style="font-weight: bold;"><?php echo $rows->name; ?></a></h3>
              <p class="desc"><?php echo $rows->description; ?></p>
            </div>
          </div>
        </div>
        <!-- /news item -->
      <?php endforeach; ?>


    </div>
  </div>
</div>


<footer>

</footer>

</footer>



<?php
// Lấy từ session
$toastMessage = $_SESSION['toast_message'] ?? null;
unset($_SESSION['toast_message']);
?>

<!-- Gán toastMessage từ PHP -->
<script>
  window.toastMessage = <?= json_encode($toastMessage); ?>;
</script>


<!-- Div mount React -->
<div id="toast-root"></div>

<!-- Nhúng đúng file React đã build -->
<script type="module" src="/vite-project/dist/assets/index-B0ersNw9.js"></script>


<?php if (isset($_SESSION["customer_name"])): ?>
  <div style="padding:10px; background:#d4edda; color:#155724; border:1px solid #c3e6cb; border-radius:5px; margin-bottom:10px;">
    👋 Xin chào, <strong><?= htmlspecialchars($_SESSION["customer_name"]) ?></strong>! Bạn đã đăng nhập thành công.
  </div>
<?php else: ?>
  <div style="padding:10px; background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; border-radius:5px; margin-bottom:10px;">
    ❌ Bạn chưa đăng nhập.
  </div>
<?php endif; ?>