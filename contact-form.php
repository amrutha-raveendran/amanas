<?php  include('header1.php');
session_start();?>

        <!-- page-title -->
        <div class="cmt-page-title-row">
            <div class="container">
                <div class="row">
                    <div class="col-md-12"> 
                        <div class="title-box">
                            <div class="page-title-heading">
                                <h1 class="title">Contact Us</h1>
                            </div><!-- /.page-title-captions -->
                            <div class="breadcrumb-wrapper">
                                <span>
                                    <a title="Homepage" href="index.php"><i class="ti ti-home"></i> Home</a>
                                </span>
                                <span class="cmt-bread-sep"><i class="fa fa-angle-double-right" aria-hidden="true"></i></span>
                                <span><span>Contact Us</span></span>
                            </div>
                        </div>
                    </div><!-- /.col-md-12 -->  
                </div><!-- /.row -->  
            </div><!-- /.container -->
        </div><!-- page-title end-->


    <!--site-main start-->
    <div class="site-main">
        
        <!--contact-box-section-->
        <section class="cmt-row contact-box-section clearfix">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <div class="contact-box text-center">
                            <h5>Visit Our Place</h5>
                            <span>Our Branch </span>
                            <div class="contact-detail-box">
                                <div class="featured-icon">
                                    <div class="cmt-icon cmt-icon_element-color-skincolor cmt-icon_element-size-md"> 
                                        <i class="fa fa-map-marker"></i>
                                    </div>
                                </div>
                                <span>Amanas Technical Services LLC<br>Dubai, UAE</span>

                                <!--<h6><a href="#">Locate us on map</a></h6>-->
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="contact-box text-center">
                            <h5>Quick Contact</h5>
                            <span>Get Quick Touch With Us</span>
                            <div class="contact-detail-box">
                                <div class="featured-icon">
                                    <div class="cmt-icon cmt-icon_element-color-skincolor cmt-icon_element-size-md"> 
                                        <i class="fa fa-life-ring"></i>
                                    </div>
                                </div>
                                <span><a href="mailto:iinfo.amanasuae@gmail.com">iinfo.amanasuae@gmail.com</a></span><br>
                                <span><a href="tel:+971 52 812 3142">+971 52 812 3142</a>,<br><a href="tel:+971 52 767 4109">+971 52 767 4109</a> ,<a href="tel:+971 55 459 5258">+971 55 459 5258</a></span>
                                
                                <!--<h6><a href="#">Get call back</a></h6>-->
                            </div>
                        </div>
                    </div>
                    
                </div><!-- row end -->
            </div>
        </section>
        <!--contact-box-section end-->
        <!--map-section end-->
        <div class="cmt-row map-section cmt-bgcolor-white">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="map-wrapper">
                            <div id="map_canvas">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d36089.45116940166!2d55.476212447058735!3d25.36495762069024!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x19f066395e53f294!2zMjXCsDIyJzE4LjUiTiA1NcKwMjknMDUuMCJF!5e1!3m2!1sen!2sae!4v1675854464080!5m2!1sen!2sae" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="spacing-12 box-shadow cmt-bgcolor-white">
                            <!-- section title -->
                            <div class="section-title clearfix">
                                <div class="title-header">
                                    <h4 class="title">Call us or fill the Form</h4>
                                </div>
                            </div><!-- section title end -->
                            <?php 
                      
                           if(isset($_SESSION['status']) && $_SESSION['status']!='')
                              {
                                  
                                ?>
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <strong>Hey!</strong> <?php echo $_SESSION['status']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                             <?php
                              
                               }
                             ?>
                            <form id="cmt-quote-form" class="cmt-quote-form clearfix" method="post" action="contact-form.php">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <input name="name" type="text"  class="form-control"  placeholder="Full Name" required="required">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <input name="email" type="email"   placeholder="Email Address" required="required" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <input name="phone"  type="text"placeholder="Phone Number" required="required" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <textarea name="message" name="message" rows="3" placeholder="Message" class="form-control" required="required"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group text-left">
                                            <button type="submit" id="submit" class="cmt-btn cmt-btn-size-md cmt-btn-bgcolor-skincolor w-100" value="">
                                                Submit quote
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--map-section-->

    </div><!--site-main end-->
    <script src="https://maps.google.com/maps/api/js?sensor=false"></script>
    <!--<script>-->

    <!--    function initialize() {-->
    <!--        var latlng = new google.maps.LatLng(25.3718162, 55.4847263);-->
    <!--        var myOptions = {-->
    <!--            zoom: 8,-->
    <!--            center: latlng,-->
    <!--            mapTypeId: google.maps.MapTypeId.ROADMAP-->
    <!--        };-->
    <!--        var map = new google.maps.Map(document.getElementById("map_canvas"),-->
    <!--                myOptions);-->
    <!--    }-->
    <!--    google.maps.event.addDomListener(window, "load", initialize);-->

    <!--</script>-->

    <?php echo include('footer.php');?>