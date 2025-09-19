<?php
//load LayoutTrangChu.php
$this->layoutPath = "LayoutTrangTrong.php";
?>

<div class="template-cart">
    <form action="index.php?controller=cart&action=update" method="post">
        <div class="table-responsive">
            <table class="table table-cart">
                <thead>
                    <tr>
                        <th class="image">Ảnh sản phẩm</th>
                        <th class="name">Tên sản phẩm</th>
                        <th class="price">Giá bán lẻ</th>
                        <th class="quantity">Số lượng</th>
                        <th class="price">Thành tiền</th>
                        <th>Xóa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($_SESSION["cart"])): ?>
                        <?php foreach ($_SESSION["cart"] as $product): ?>
                            <tr>
                                <td><img src="assets/upload/products/<?php echo $product['photo']; ?>" class="img-responsive" /></td>
                                <td><a href="index.php?controller=products&action=detail&id=<?php echo $product['id']; ?>"><?php echo $product['name']; ?></a></td>
                                <td><?php echo number_format($product['price']); ?>₫</td>
                                <td>
                                    <input type="number" id="quantity" min="1" class="input-control"
                                        value="<?php echo $product['number']; ?>"
                                        name="product_<?php echo $product['id']; ?>"
                                        required="Không thể để trống">
                                </td>
                                <td><b><?php echo number_format($product['number'] * $product['price']); ?>₫</b></td>
                                <td>
                                    <a href="index.php?controller=cart&action=delete&id=<?php echo $product['id']; ?>">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="color: red; text-align: center;">Giỏ hàng của bạn đang trống.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>

                <?php if ($this->cartNumber() > 0): ?>
                    <tfoot>
                        <tr>
                            <td colspan="6">
                                <a href="index.php?controller=cart&action=destroy" class="button pull-left">Xóa toàn bộ</a>
                                <a href="index.php" class="button pull-right black">Tiếp tục mua hàng</a>
                                <input type="submit" class="button pull-right" value="Cập nhật">
                            </td>
                        </tr>
                    </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </form>

    <?php if ($this->cartNumber() > 0): ?>
        <div class="total-cart">
            Tổng tiền thanh toán: <?php echo number_format($this->cartTotal()); ?>₫
            <br>


            <div style="text-align: center; margin-top: 30px;">
                <a href="index.php?controller=cart&action=selectPayment"
                    style="display: inline-block;
                 background-color:rgb(233, 58, 151);
                 color: white;
                 font-size: 20px;
                 font-weight: bold;
                 padding: 15px 40px;
                 border-radius: 8px;
                 text-decoration: none;
                 box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                 transition: 0.3s ease;">
                    Thanh toán
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>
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
<script type="module" src="/MediaMart/vite-project/dist/assets/index-B0ersNw9.js"></script>