
<?php $this->load->view('header');?>
 <style>
     .prdbx {
  display: none;
}

.prdbx.show {
  display: block;
}
.home-section ul.pagination li {
margin: 0 20px 0 0;
	background: #fd7a2a;
	padding: 5px 15px;
	font-size: 14px;
	font-weight: 600;
}
.home-section ul.pagination li a {
text-decoration: none;
	color: #fff;
}
.home-section ul.pagination li.active {
background: #fd7a2a;
}
.home-section ul.pagination li {margin: 0 20px 0 0;
	background: #ababab;
	padding: 5px 15px;
	font-size: 14px;
	font-weight: 600;
}


 </style>
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
 <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
 <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
<!-- header -->

<!--Carousel Wrapper-->
<div id="carousel-example-2" class="carousel slide carousel-fade" data-ride="carousel">
  <!--Indicators-->
  <ol class="carousel-indicators">
    <li data-target="#carousel-example-2" data-slide-to="0" class="active"></li>
    <li data-target="#carousel-example-2" data-slide-to="1"></li>
    <li data-target="#carousel-example-2" data-slide-to="2"></li>
  </ol>
  <!--/.Indicators-->
  <!--Slides-->
  <div class="carousel-inner" role="listbox">
      <?php 
      $i=1;
      foreach($slider as $rst){
      ?>
    <div class="carousel-item <?php if($i==1){ ?> active <?php } ?>">
      <div class="view">
        <img class="d-block w-100" src="<?= base_url('admin/upload/slider/'.$rst['slider_img']);?>">            
        <div class="mask rgba-black-light"></div>
      </div>
      <div class="carousel-caption">
        <h3 class="h3-responsive"><?php echo $rst['slider_heading'];?></h3>
        <p><?php echo $rst['slider_quotation'];?></p>
      </div>
    </div>
    <?php $i++; } ?>
  </div>
  <!--/.Slides-->
  <!--Controls-->
  <a class="carousel-control-prev" href="#carousel-example-2" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#carousel-example-2" role="button" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="sr-only">Next</span>
  </a>  
  <!--/.Controls-->
</div>
<!--/.Carousel Wrapper-->

<!-- animation -->
<div class="animation text-center">
    <div class="container">
        <p>Scroll Down</p><a href="#slip"><i class="fas fa-angle-double-down"></i></a>
    </div>
</div>
<!-- animation -->

<!-- main-section -->
<div class="home-section" id="slip">
    <div class="container">
        <h2>Products</h2>
        <div class="row mt-5">
            <div class="col-lg-3 col-md-3 col-sm-12 col-12" style="border-right: 1px solid #ccc; height: 600px;">
                <div class="home-section-fixed">
                    <div class="first-cat mainCat">
                        
                    <h4>Categories</h4>
                    <ul>
                         <?php 
                         $i=1;
                         foreach ($category as $row){ ?>
                        <li>
                            <div class="form-check">
                              <label class="form-check-label" for="check2">
                                <input type="checkbox" class="form-check-input common_selector category" data-cat="<?php echo $row['Cat_Name'];?>"  id='catid<?php echo $i++; ?>' value="<?php echo $row['id'];?>" name="check2"><?php echo $row['Cat_Name'];?>
                              </label>
                            </div>
                        </li>
                        <?php } ?>
                    </ul>
                </div>
                
                <hr>
                <div class="first-cat">
                    <h4>Sub-Categories <a href="#">See All</a></h4>
                     <?php foreach ($subcategory as $rows){ ?>
                    <ul>
                        <li>
                            <div class="form-check">
                              <label class="form-check-label" for="check4">
                                <input type="checkbox" class="form-check-input common_selector subcategory" id="subcat" value="<?php echo $rows['Id'];?>" name="check4" ><?php echo $rows['Subcat_name'];?>
                              </label>
                            </div>
                        </li>
                        <?php } ?>
                        <li>
                    </ul>
                </div>
                <hr>
                <div class="first-cat adobeCl">
                    <h4>Subscription (Adobe)</h4>
                     <?php
                     $i=1;
                     foreach ($product as $rst50) { ?>
                     
                    <ul>
                        <li>
                            <div class="form-check">
                              <label class="form-check-label" for="check6">
                                <input type="checkbox" class="form-check-input common_selector subscriptionadob" name="check6"  value="<?php echo $rst50['id'];?>"><?php echo $rst50['Product_name'];?>
                              </label>
                            </div>
                        </li>
                        <?php }  ?>
                    </ul>
                </div>
                <hr>
                <div class="first-cat microCl" id="subct2">
                    <h4>Perpectual (Windows)</h4>
                    <?php foreach ($products as $rst51) { ?>
                    <ul>
                        <li>
                            <div class="form-check">
                              <label class="form-check-label" for="check7">
                                <input type="checkbox" class="form-check-input common_selector submicrosoft" id="ms_perpect"  name="check7" value="<?php echo $rst51['id'];?>"><?php echo $rst51['Product_name'];?>
                              </label>
                            </div>
                        </li><?php }  ?>
                    </ul>
                </div>
                <hr>
                <div class="first-cat microCl" id="wndw3">
                    <h4>Subscription (Windows)</h4>
                    <?php foreach ($productmicro as $rst52) { ?>
                    <ul>
                        <li>
                            <div class="form-check">
                              <label class="form-check-label" for="check10">
                                <input type="checkbox" class="form-check-input common_selector subscriptionms" id="ms_subsc" name="check10" value="<?php echo $rst52['id'];?>"><?php echo $rst52['Product_name'];?>
                              </label>
                            </div>
                        </li><?php }  ?>
                    </ul>
                </div>
                
                </div>
            </div>
            <div class="col-lg-9 col-md-9 col-sm-12 col-12 product-cat">
                <div align="center" id="pagination_link"></div>
                <!--<div class="">
                    <div class="row">-->
                        <!-------load product-------->
                        
                        <div id="filter_data"></div>
                        <div id="filter_data_message"></div>
                        <br />
                        <br />   
            </div>
        </div>
    </div>
</div>
<!-- main-section -->
<style>
#loading
{
 text-align:center; 
 background: url('<?php echo base_url(); ?>assets/img/loading.gif') no-repeat center; 
 height: 150px;
}
</style>


<!-- footer -->
<?php $this->load->view('footer');?>
<!----------loading page scroll with ajax ------------>
<script>
$(document).ready(function(){
filter_data(1);
 //var limit = 10;
 //var start = 0;
 
 //var action = 'inactive';
    function filter_data(page)
    {
        $('#filter_data').html('<div id="loading" style="" ></div>');
        var action = 'fetch_data';
        
        var category = get_filter('category');
        var subcategory = get_filter('subcategory');
        var subscriptionadob=get_filter('subscriptionadob');
        var submicrosoft=get_filter('submicrosoft');
        var subscriptionms=get_filter('subscriptionms');
        
         $.ajax({
         url:"<?php echo base_url() ?>Home/loadScrollProduct/"+page,
         
         method:"POST",
          data:{action:action, category:category,subcategory:subcategory,subscriptionadob:subscriptionadob,submicrosoft:submicrosoft,subscriptionms:subscriptionms,},
         dataType:"JSON",
        
            success:function(data)
            
            {
                 //alert(data);
               // alert(data.product_list);
               // $('#load_product').html(data);
               //$('#pagination_link').html(data.pagination_link);
               
               $('#filter_data').html(data.product_list);
                $('#pagination_link').html(data.pagination_link);

               /*if(data == '')
                {
                 $('#load_product_message').html("<button type='button' class='btn btn-info'>No Data Found</button>");
                 action = 'active';
                }
                else
                {
                 $('#load_product_message').html("<button type='button' class='btn btn-warning'>Please Wait....</button>");
                 action = "inactive";
                }*/
            }
        })
    }
    function get_filter(class_name)
    {
        var filter = [];
        $('.'+class_name+':checked').each(function(){
            filter.push($(this).val());
        });
        return filter;
    }
    $(document).on('click', '.pagination li a', function(event){
        event.preventDefault();
        var page = $(this).data('ci-pagination-page');
        filter_data(page);
    });
    $('.common_selector').click(function(){
        filter_data(1);
    });
    
    
    $(".category").click(function(){
   if($(this).prop('checked') == true){ 
       var ctcl=$(this).data('cat');
       if(ctcl=='Adobe'){
           $('.microCl').hide();
           $('.adobeCl').show();  
       }else if(ctcl=='Microsoft'){
            $('.adobeCl').hide(); 
           $('.microCl').show();
       }else{
           $('.adobeCl').show(); 
           $('.microCl').show();
       }
     
    } 
    
    var chkCk='not';
    $(".category").each(function(){
        if ($(this).prop('checked')==true){ 
            chkCk='checked';
        }
        
    });
    if(chkCk=='not'){
            $('.adobeCl').show(); 
           $('.microCl').show();
        }
    
})
    /*if(action == 'inactive')
     {
        // alert("okcheck");
      action = 'active';
      filter_data(limit, start);
     }
     
      $(window).scroll(function(){
	
  if($(window).scrollTop() + $(window).height() > $("#load_product").height() && action == 'inactive')
  {
	   //alert("ok");
   action = 'active';
   start = start + limit;
   setTimeout(function(){
    filter_data(limit, start);
   }, 2000);
  }
 });*/
});
</script>

    <script>
     
  
       // $('.add_cart').click(function(){
        function addCart(productid) {
           // alert("hello");
            //var product_id    = $('.add_cart').data("productid");
            //var product_name  = $('.add_cart').data("productname");
           // var product_price = $('.add_cart').data("productprice");
           // var quantity      = $('.quantity').val();
            //alert(productid);
            $.ajax({
                url : "<?php echo site_url('home/savecart');?>",
                method : "POST",
                data : {pro_id: productid},
                success: function(data){
                    // alert(data);
                     if(data == 200){
                         //alert("product added to cart");
                        //location.replace("<?php echo base_url('buy_now');?>");
                         window.location.href = "<?php echo base_url('buy_now');?>";
                     }else{
                         alert('Not Add to Cart');
                     }
                    //$('#detail_cart').html(data);
                }
            });
        }
       // });

 </script>
   <script>      
      //  $('#detail_cart').load("<?php echo site_url('home/load_cart');?>");
 
         
        $(document).on('click','.romove_cart',function(){
            var row_id=$(this).attr("id"); 
            $.ajax({
                url : "<?php echo site_url('home/delete_cart');?>",
                method : "POST",
                data : {row_id : row_id},
                success :function(data){
                    $('#detail_cart').html(data);
                }
            });
        });
    //});
</script>