
<?php $this->load->view('admin/common/headlink');?>

<style>
    body {
    background-color: #fff;
    overflow-y: hidden;
}
 
#auth {
    height: 100vh;
    overflow-x: hidden
}
 
#auth #auth-right {
    height: 100%;
    background: url(<?php base_url('');?>new-crm-assets/images/bg/contact-image2.png), linear-gradient(90deg, #2d499d, #3f5491);
    background-size: contain;
    background-repeat: no-repeat;
}
 
#auth #auth-left {
    padding: 5rem 8rem
}
 
#auth #auth-left .auth-title {
    font-size: 4rem;
    margin-bottom: 1rem
}
 
#auth #auth-left .auth-subtitle {
    font-size: 1.7rem;
    line-height: 2.5rem;
    color: #a8aebb
}
 
#auth #auth-left .auth-logo {
    margin-bottom: 7rem
}
 
#auth #auth-left .auth-logo img {
    height: 2rem
}
 
@media screen and (max-width:767px) {
    #auth #auth-left {
        padding: 5rem
    }
}
 
</style>


    <!-- login form  Start-->

    <div id="auth">
 
 <div class="row h-100">
     <div class="col-lg-5 col-12">
         <div id="auth-left">
             <div class="auth-logo">
                 <a href="<?php base_url('/') ;?>"><img src="<?php base_url('') ;?>new-crm-assets\images\logo\Allegient.png" alt="Logo" style="height:3vw;"></a>
             </div>
             <h1 class="auth-title">Log in.</h1>
             <!-- <p class="auth-subtitle mb-5">Log in with your data that you entered during registration.</p> -->

             <form class="" method="post" autocomplete="off" action="<?= base_url('users'); ?>">
                 <div class="form-group position-relative has-icon-left mb-4">
                     <input type="text" name= "email" id ="email" class="form-control form-control-xl" placeholder="Enter Username">
                     <div class="form-control-icon">
                         <i class="bi bi-person"></i>
                     </div> <span class = "error text-danger"> <?php echo form_error('email'); ?></span>
                    <span class = "error"></span>
                </div>
                    <?php if ($this->session->flashdata('error')) { ?>
                        <div class="error"><?php echo $this->session->flashdata('email'); ?></div>
                    <?php } ?>

                 
                 <div class="form-group position-relative has-icon-left mb-4">
                     <input type="password" name = "password" id ="password" class="form-control form-control-xl" placeholder="Enter User Password">
                     <div class="form-control-icon">
                         <i class="bi bi-shield-lock"></i>
                     </div><span class = "error text-danger"> <?php echo form_error('password'); ?></span> 
                  <span class = "error"></span> 
                </div>
                <!-- Display flashdata error message -->
                        <?php if ($this->session->flashdata('error')) { ?>
                            <div class="error"><?php echo $this->session->flashdata('password'); ?></div>
                        <?php } ?>
                 <div class="form-check form-check-lg d-flex align-items-end">
                     <input class="form-check-input me-2" type="checkbox" value="" id="flexCheckDefault">
                     <label class="form-check-label text-gray-600" for="flexCheckDefault">
                         Keep me logged in
                     </label>
                 </div>
                 <button class="btn btn-primary btn-block btn-lg shadow-lg mt-5">Log in</button>
             </form>
             <!-- <div class="text-center mt-5 text-lg fs-4">

                 <p><a class="font-bold" href="<?php base_url('/');?>forget">Forgot password?</a>.</p>
             </div> -->
         </div>
     </div>
     <div class="col-lg-7 d-none d-lg-block">
         <div id="auth-right">

         </div>
     </div>
 </div>

</div>



<!-- Start link for ajax -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Start link for toster -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>



<script>

// $(document).ready(function(){

//     function getdata(){
//         // alert('tet');
//       $.ajax({
//       url: '<?= base_url('fetch-category'); ?>',
//       method: 'post',
//       dataType: 'json',
//       data: {},
//       success: function(resp) {

//         // alert(rest.id);
//          var tablebody = '';
//          var serialNumber = 0; // Initialize the serial number variable
//          var selectbox = '<option selected value="0">Parent Itself</option>';


//          if (resp.length > 0) {
//                resp.forEach(function(catog) {
//                   if(catog.parentid == 0){
//                      var type = 'Main-menu'
//                   }else{
//                      var type = 'Sub-menu'
//                   }
//                      serialNumber++; 

//                   tablebody += `
//                      <tr>
//                            <td class="">${serialNumber}</td>
//                            <td class="">${catog.title}</td>
//                            <td class="">${catog.parent_title}</td>
//                            <td class="">${type}</td>
//                            <td class="">${catog.created_at}</td>
                           
//                            <td>
//                               <div class="btn-icon-list d-flex">
//                                  <button data-id="${catog.id}" class="btn btn-ripple btn-danger deletebtn"><i class="fa fa-trash"></i> Delete</button>
//                                  <button data-id="${catog.id}" class="btn btn-ripple btn-success updatebtn"><i class="fa fa-edit"></i> Update </button>
//                               </div>
//                            </td>
//                      </tr>`;
//                      if(catog.parentid==0){
//                         // alert('test');
//                         selectbox +=`<option value="${catog.id +':'+ catog.title}">${catog.title}</option>`;
//                         }
//                   });
//             } else {
//                // If no data found, display a message
//                tablebody = `
//                   <tr>
//                      <th class="sorting text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="6">No Data Found</th>
//                   </tr>`;
//          }
//         //  alert(selectbox);
//          // Append the constructed table body to the table
//          $('#tablebody').html(tablebody);
//          $('#parent_menus').html(selectbox);
//             // $('#exportexample').DataTable();
//             let table1 = document.querySelector('#table1');
//         let dataTable = new simpleDatatables.DataTable(table1);
            

//       }
//       });
//    }

//    getdata();


//     function fetchcategory(id){
//             $.ajax({
//                 url: '<?= base_url('fetch-category'); ?>',
//                 method: 'post',
//                 dataType: 'json',
//                 data: {},
//                 success: function(resp) {
//                 var selectbox = '<option value="0">Parent itself</option>';
//                     var tablebody = '';
//                     if (resp.length > 0) {
//                         resp.forEach(function(catog){
//                             if(catog.parentid == 0){
//                         selectbox +=`   <option value="${catog.id +':'+ catog.title}">${catog.title}</option>`;
//                             }
//                         });
//                         $("#"+id).html(selectbox);
//                     }
//                 }
//             });
//         }





//             $("#savebtn").click(function(e){
//                e.preventDefault();
//                var formdata = new FormData($("#createform")[0]);
//             //    alert('test');
            
//                $.ajax({
//                     url:'<?= base_url('save_categ'); ?>',
//                     method:'post',
//                     contentType:false,
//                     processData:false,
//                     dataType:'json',
//                     data:formdata,
//                     success:function(resp){

//                         // alert(resp.status);
//                         if (resp.success === true) {
//                             toastr.success('New Manu has been Created Successfully.');
//                             $("#createform").modal('hide');
//                             $(".formfield").val('');


//                         } else {
//                             toastr.success('New Manu Created Failed');
//                         }
    
//                     }
//                })
//             });

//  });
          

    //     $(document).on('click', '.deletebtn', function() {
        //       var id = $(this).data('id');
        //       $.ajax({
        //             url:'<?= base_url('delete-category'); ?>',
        //             method:'post',
        //             dataType:'json',
        //             data:{id:id},
        //             success:function(resp){
        //              if(resp.status=='success'){
        //                 $("#modelCreateMenu").modal('hide');
        //                      swal.fire({
        //                       title:'Deleted',
        //                       icon:'success',
        //                       text:resp.message
        //                      });
        //                      getdata();
        //                }
        //                else{
        //                 $("#modelCreateMenu").modal('hide');
        //                      swal.fire({
        //                       title:'Failed',
        //                       icon:'error',
        //                       text:resp.message
        //                      });

        //                }
                        
        //             }
        //        });
        //    });
        // $(document).on('click', '.updatebtn', function() {
        //       var id = $(this).data('id');
        //       var updateform=``;
        //       $.ajax({
        //             url:'<?= base_url('fetch-category'); ?>',
        //             method:'post',
        //             dataType:'json',
        //             data:{id:id},
        //             success:function(resp){
        //              if(resp.length > 0){

        //                  var updateform = `
        //                  <form id="updatingform" enctype='multipart/form-data' >
        //                  <div class="row row-sm" id="">
        //                  <input type="hidden" name="id" value="${resp[0].id}">
        //                 <div class="col-lg-6 form-group">
        //                 <label class="form-label">Title:<span class="tx-danger">*</span></label>
        //                 <input class="form-control formfield" name="title" id="Title" placeholder="Enter Title" type="text" value="${resp[0].title}"/>
        //                 <!-- Add any validation error message or additional styling here if needed -->
        //              </div>
        //           <div class="col-lg-6 form-group">
        //                 <label class="form-label">Icon:</label>
        //                 <input class="form-control formfield" name="icon" id="icon" placeholder="Enter icon" type="text" value="${resp[0].icon}"/>
        //                 <!-- Add any validation error message or additional styling here if needed -->
        //              </div>
                 
                    
        //              <div class="col-lg-6 form-group">
        //                 <label class="form-label">Parent Menu: <span class="tx-danger">*</span></label>
        //                 <select class="form-control select select2" id="category_update" name="parent" aria-label="Default select example">
                          
        //                 </select>
        //                 <span id="error_parent_menu" class="text-danger"></span>
        //              </div>
        //              </div>
        //              </form>`;
        //                $("#formupdatecontainer").html(updateform);
        //                fetchcategory('category_update');
                       
        //            setTimeout(function(){
                          
        //              const selectcat = document.getElementById('category_update');
        //                 Array.from(selectcat.options).forEach(option => {
                         
        //                          if (option.value === (resp[0].parentid+":"+resp[0].parent_title)) {
        //                               option.selected = true;
        //                           }
        //                      });
        //            }, 1000);
                        
                           
        //                    $("#modelUpdateMenu").modal('show');
                        
        //           }
                               
        //             }
        //        });
        //    });

        // $("#updatedata").click(function(e){
        //  e.preventDefault();
        //        var formdata = new FormData($("#updatingform")[0]);
            
            
        //        $.ajax({
        //             url:'<?= base_url('update-category'); ?>',
        //             method:'post',
        //             contentType:false,
        //             processData:false,
        //             dataType:'json',
        //             data:formdata,
        //             success:function(resp){
        //                if(resp.status=='success'){
        //                 $("#modelUpdateMenu").modal('hide');
        //                      swal.fire({
        //                       title:'Success',
        //                       icon:'success',
        //                       text:resp.message
        //                      })
        //                      getdata();
        //                }
        //                else{
                         
        //                 $("#modelUpdateMenu").modal('hide');
        //                      swal.fire({
        //                       title:'Failed',
        //                       icon:'error',
        //                       text:resp.message
        //                      })
        //                }
                        
        //             }
        //        })
        // })  
        
        
   </script>






  
