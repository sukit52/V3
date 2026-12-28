
<?php
session_start();

require_once "conn.php";
require_once "function.php";

// ========================================
// ตรวจสอบการเพิ่มสินค้าลงตะกร้า
// ========================================
if (($_REQUEST['data'] ?? '') === 'cart') {

    if (!empty($_SESSION['ses_user_id'])) {

        $pro_id = $_REQUEST['pro_id'] ?? 0;

        if (is_numeric($pro_id) && (int)$pro_id > 0) {
            Add_Cart((int)$pro_id);
        }

    } else {

        Alert('กรุณาเข้าสู่ระบบก่อน!', 'login.php');

    }
}

// ========================================
// ตรวจสอบการออกจากระบบ
// ========================================
if (($_REQUEST['logout'] ?? '') === 'chk') {

    Logout($_SESSION['ses_user_id'] ?? null, 'index.php');

}

?>

<!doctype html>
<html lang="th">

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title><?php echo htmlspecialchars($title_web ?? 'Yeti Shop', ENT_QUOTES, 'UTF-8'); ?></title>

<!-- Bootstrap -->
<link href="css/bootstrap.css" rel="stylesheet" type="text/css">

<!-- Theme Style -->
<link href="css/style.css" rel="stylesheet" type="text/css" media="all">

<!-- Owl Carousel -->
<link href="css/owl.carousel.css" rel="stylesheet">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700,800" rel="stylesheet">

<!-- Favicon -->
<link rel="shortcut icon" href="images/shortcut_icon/logo.png">

<!-- jQuery -->
<script src="js/jquery.min.js"></script>

<!-- Bootstrap -->
<script src="js/bootstrap.js"></script>
<script src="js/bootstrap.min.js"></script>

<!-- Owl Carousel -->
<script src="js/owl.carousel.js"></script>

<!-- CKEditor -->
<script src="plugins/ckeditor/ckeditor.js"></script>

<!-- Hide URL Bar -->
<script>
window.addEventListener("load", function() {
    setTimeout(hideURLbar, 0);
}, false);

function hideURLbar() {
    window.scrollTo(0, 1);
}
</script>

<!-- Owl Carousel -->
<script>
$(document).ready(function() {

    $("#owl-demo").owlCarousel({

        items: 5,
        lazyLoad: true,
        autoPlay: true,
        navigation: true,
        navigationText: true,
        pagination: false

    });

});
</script>

</head>

<body>

<!-- ================================== -->
<!-- Header -->
<!-- ================================== -->

<div class="line"></div>

<div class="header">

    <!-- Logo -->
    <div class="logo">
        <h1><b>Y</b>eti Shop</h1>
    </div>

    <div class="header-top">

        <div class="header-grid">

            <!-- User Information -->
            <ul class="header-in">

                <?php if (!empty($_SESSION['ses_user_id'])) { ?>

                    <li class="text-info" style="font-size:18px;">

                        Welcome:
                        <b>
                        <?php
                        echo htmlspecialchars(
                            $_SESSION['ses_user_user'] ?? '',
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        ?>
                        </b>

                    </li>

                    <li class="small">
                        <a href="edit_profile.php" class="text-danger">
                            แก้ไขข้อมูลส่วนตัว
                        </a>
                    </li>

                    <li class="small">
                        <a href="history_order.php" class="text-danger">
                            ประวัติการสั่งซื้อ
                        </a>
                    </li>

                    <li class="small">
                        <a href="?logout=chk" class="text-danger">
                            ออกจากระบบ
                        </a>
                    </li>

                <?php } ?>

            </ul>

            <!-- Search Box -->
            <div class="search-box">

                <div id="sb-search" class="sb-search">

                    <form action="search_product.php" method="get">

                        <input
                            class="sb-search-input"
                            placeholder="ค้นหาข้อมูลสินค้า..."
                            type="search"
                            name="txt_search"
                            id="search"
                            required
                        >

                        <input
                            class="sb-search-submit"
                            type="submit"
                            value=""
                        >

                        <span class="sb-icon-search"></span>

                    </form>

                </div>

            </div>

            <!-- Search Scripts -->
            <script src="js/classie.js"></script>
            <script src="js/uisearch.js"></script>

            <script>
            if (document.getElementById('sb-search')) {
                new UISearch(document.getElementById('sb-search'));
            }
            </script>

            <!-- Cart -->
            <div class="online">

                <a href="cart.php">
                    สินค้าในตะกร้า:
                    <?php Total_Cart(); ?>
                </a>

            </div>

            <div class="clearfix"></div>

        </div>

        <!-- ================================== -->
        <!-- Navigation -->
        <!-- ================================== -->

        <div class="header-bottom">

            <div class="h_menu4">

                <a class="toggleMenu" href="#">Menu</a>

                <ul class="nav">

                    <li class="active">
                        <a href="index.php">หน้าแรก</a>
                    </li>

                    <?php if (empty($_SESSION['ses_user_id'])) { ?>

                        <li>
                            <a href="register.php">สมัครสมาชิก</a>
                        </li>

                        <li>
                            <a href="login.php">เข้าสู่ระบบ</a>
                        </li>

                    <?php } ?>

                    <li>

                        <a href="#">
                            วิธีการ <i></i>
                        </a>

                        <ul>

                            <li>
                                <a href="howto_buy.php">
                                    วิธีการสั่งซื้อ
                                </a>
                            </li>

                            <li>
                                <a href="howto_pay.php">
                                    วิธีการชำระเงิน
                                </a>
                            </li>

                        </ul>

                    </li>

                    <li>
                        <a href="all_product.php">
                            สินค้าทั้งหมด
                        </a>
                    </li>

                    <li>
                        <a href="contact.php">
                            ติดต่อเรา
                        </a>
                    </li>

                </ul>

                <script src="js/nav.js"></script>

            </div>

            <div class="clearfix"></div>

        </div>

    </div>

    <div class="clearfix"></div>

</div>

<!-- ================================== -->
<!-- Banner -->
<!-- ================================== -->

<div class="banner">

    <div class="container">

        <div class="banner-matter">
        </div>

    </div>

</div>

<!-- ================================== -->
<!-- Content -->
<!-- ================================== -->

<div class="content">

    <div class="sport-your">

        <!-- Product Slider -->

        <div class="line1"></div>

        <div id="example1">

            <div id="owl-demo" class="owl-carousel text-center">

                <?php

                // ดึงข้อมูลสินค้า
                $sql = $conn->query("
                    SELECT *
                    FROM product
                    ORDER BY Pro_ID ASC
                ");

                if ($sql) {

                    while ($show = $sql->fetch_assoc()) {

                        $pro_id = (int)$show['Pro_ID'];

                        $pro_name = $show['Pro_Name'] ?? '';

                        $pro_img = $show['Pro_Img'] ?? '';

                        $pro_price = $show['Pro_Price'] ?? 0;

                ?>

                    <div class="thumbnail">

                        <a
                            href="view_product.php?id=<?php echo $pro_id; ?>"
                            title="image"
                            rel="title1"
                        >

                            <img
                                class="img-responsive"
                                width="200"
                                height="200"
                                src="images/product/<?php echo htmlspecialchars($pro_img, ENT_QUOTES, 'UTF-8'); ?>"
                                alt="<?php echo htmlspecialchars($pro_name, ENT_QUOTES, 'UTF-8'); ?>"
                            >

                            <div class="run">

                                <p>
                                    <?php
                                    echo htmlspecialchars(
                                        iconv_substr($pro_name, 0, 20, 'UTF-8'),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) . '...';
                                    ?>
                                </p>

                                <label class="add-to">

                                    <?php
                                    echo number_format((float)$pro_price, 0);
                                    ?>
                                    บาท

                                </label>

                            </div>

                        </a>

                    </div>

                <?php

                    }

                    Chk_Row($sql);

                }

                ?>

            </div>

        </div>

        <h6 class="your-in">รายการสินค้า</h6>

        <div class="line2"></div>

    </div>

</div>

<!-- End Content -->
</body>
</html>
