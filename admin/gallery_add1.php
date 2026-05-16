<?php 
session_start();
if(isset($_SESSION['admin_logged']) && $_SESSION['admin_logged']!='' )
{
include('header.php');?>
<div class="content-wrapper">
  <section class="content-header">
   <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
       <h1>Add New Image</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">Add Image</li>
        </ol>
       </div>
      </div>
     </div>
   </section>

   <section class="content">
     <div class="container-fluid">
       <div class="card card-default">
         <div class="card-header">
           <h3 class="card-title">Add</h3>
         </div>
         <div class="card-body">
            <form action="add1.php" method="post" enctype="multipart/form-data">
            <div class="row">
               <div class="col-md-6">
                  <div class="form-group">
                    <label>Title<span style="color:red">*</span></label>
                    <input type="text" class="form-control" name="title" required>
                 </div>
                </div>
                <div class="col-md-6">
                   <div class="form-group">
                     <label>Image<span style="color:red">*</span></label>
                     <input type="file" class="form-control" name="file" required>
                     <input type="hidden" name="type" value="add">
                   </div>
                </div>
              <button type="submit" class="btn btn-primary">Submit</button>
            </div>
           </form>
          </div>
        </div>
      </div>
    </section>
</div>
<?Php include('footer.php');
}
else
{
    header("Location: login.php");
}

?>