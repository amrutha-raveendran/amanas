<?php 
session_start();
if(isset($_SESSION['admin_logged']) && $_SESSION['admin_logged']!='' )
{
    include('header.php');
    include('config.php');

$host = 'localhost';
$username = 'amanasae_amanasae';
$password = 'amanas@123';
$database = 'amanasae_website';
$conn = mysqli_connect($host, $username, $password,$database);

$sql = "SELECT *  FROM enquiry  order by id desc";
$result = mysqli_query($conn,$sql);

?>
<div class="content-wrapper">

   <section class="content-header">
      <div class="container-fluid">
       <div class="row mb-2">
         <div class="col-sm-6">
           <h1>Enquiry</h1>
         </div>
         <div class="col-sm-6">
           <ol class="breadcrumb float-sm-right">
             <li class="breadcrumb-item"><a href="#">Home</a></li>
             <li class="breadcrumb-item active">Enquiry</li>
            </ol>
         </div>
      </div>
     </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Amanas</h3>
    
              </div>

            <div class="card-body">
             <table id="example1" class="table table-bordered table-striped">
                 <thead>
                   <tr>
                       <th>Sl No:</th>
                      <th>Name</th>
                      <th>Contact Details</th>
                      <th>Message</th>
                      <th>Date</th>
                   </tr>
                </thead>
                <tbody>
                    <?Php 
                    $path ='uploads/';
                    if($result) { $i=1;
                        foreach($result as $res){?>
                        <tr>
                            <td><?php echo $i++;?></td>
                            <td><?php echo $res['name'];?></td>
                            <td><?php echo $res['email'];?><br><?php echo $res['phone'];?></td>
                            <td><?php echo $res['message'];?></td>
                            <td><?php echo $res['created_date'];?></td>
                        </tr>
  
                    <?php } }?>
                  
                </tbody>
            </table>
           </div>
         </div>
       </div>
     </div>
   </div>
</section>

</div>
<script src="js/jquery-1.11.3.min.js"></script>
<script type="text/javascript">
    $(".remove").click(function(){
        var id = $(this).parents("tr").attr("id");
        if(confirm('Are you sure to remove this record ?'))
        {
            $.ajax({
               url: 'add.php',
               type: 'POST',
               data: {id: id, type :'delete'},
               error: function() {
                  alert('Something is wrong');
               },
               success: function(data) {
                    $("#"+id).remove();
                    alert("Record removed successfully");  
               }
            });
        }
    });


</script>
<?Php include('footer.php');
}
else
{
    header("Location: login.php");
}

?>

