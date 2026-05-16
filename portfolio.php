<?php  include('header1.php');
$host = 'localhost';
// $username = 'amanasae_amanasae';
// $password = 'amanas@123';
// $database = 'amanasae_website';
$username = 'root';
$password = '';
$database = 'amanasae_website';
$conn = mysqli_connect($host, $username, $password,$database);

$sql = "SELECT *  FROM gallery WHERE status='1' order by id desc";
$result = mysqli_query($conn,$sql);
$path = 'admin/uploads/';
?>

        <!-- page-title -->
        <div class="cmt-page-title-row">
            <div class="container">
                <div class="row">
                    <div class="col-md-12"> 
                        <div class="title-box">
                            <div class="page-title-heading">
                                <h1 class="title">Portfolio</h1>
                            </div><!-- /.page-title-captions -->
                            <div class="breadcrumb-wrapper">
                                <span>
                                    <a title="Homepage" href="index.php"><i class="ti ti-home"></i> Home</a>
                                </span>
                                <span class="cmt-bread-sep"><i class="fa fa-angle-double-right" aria-hidden="true"></i></span>
                                <span><span>Portfolio</span></span>
                            </div>
                        </div>
                    </div><!-- /.col-md-12 -->  
                </div><!-- /.row -->  
            </div><!-- /.container -->
        </div><!-- page-title end-->


    <!--site-main start-->
    <div class="site-main">

        <!--broken-section-->
        <section class="cmt-row portfolio-style-2-section clearfix">
            <div class="container">
                <div class="row multi-columns-row cmt-boxes-spacing-10px cmt-bgcolor-white">
                    <!-- row -->
                    <?php if($result){ 
                      foreach($result as $ress)
                        {?>
                         <div class="cmt-box-col-wrapper col-lg-4 col-md-6 col-sm-6">
                           <!-- featured-imagebox -->
                           <div class="featured-imagebox featured-imagebox-portfolio style2">
                            <!-- featured-thumbnail -->
                            <div class="featured-thumbnail">
                                <img src="<?php  echo $path.$ress['image']?>" alt="image">
                            </div><!-- featured-thumbnail end-->
                            <!-- cmt-box-view-overlay -->
                            <div class="cmt-box-view-overlay cmt-portfolio-box-view-overlay">
                                <div class="cmt-box-view-content-inner">
                                    <div class="cmt-media-link">
                                        <a class="ttm_prettyphoto ttm_image" data-gal="prettyPhoto[gallery1]" title="portfolio-img" href="<?php  echo $path.$ress['image']?>" data-rel="prettyPhoto" tabindex="0"><i class="fa fa-search"></i></a>
                                    </div>
                                    <div class="featured-content">
                                        <div class="category">
                                            <!-- <p>interior</p> -->
                                        </div>
                                        <div class="featured-title">
                                            <h5><a href="#"><?php  echo $ress['title']?></a></h5>
                                        </div>
                                    </div>
                                </div>
                            </div><!-- cmt-box-view-overlay end-->
                        </div><!-- featured-imagebox -->
                    </div> 
                   <?php } } ?>
          
                </div><!-- row end -->
            </div>
        </section>
        <!--broken-section end-->

    </div><!--site-main end-->
    <?php echo include('footer.php');?>

