<?php 
include "include/header.php";  

$sql = "SELECT * FROM `tbl_contactus_inquiry` WHERE `status` IN (1,2)";
$result =$conn-> query($sql);

include "include/topnavbar.php"; 
?>
<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <?php include "include/menubar.php"; ?>
    </div>
    <div id="layoutSidenav_content">
        <main>
            <div class="page-header bg-body-background shadow">
                <div class="container-fluid">
                    <div class="page-header-content py-3">
                        <h1 class="page-header-title">
                            <div class="page-header-icon"><i class="fas fa-envelope"></i></div>
                            <span>Contact Inquiry</span>
                        </h1>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-2 p-0 p-2">
                <div class="card bg-body-background shadow-none">
                    <div class="card-body p-0 p-2">
                        <div class="row">
                            <div class="col-12">
                                <div class="scrollbar pb-3" id="style-2">
                                    <table id="datatable" class="table table-sm table-striped table-bordered table-dark">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Contact No</th>
                                                <th>Message</th>
                                                <th>Date</th>
                                                <!-- <th class="text-right">View</th> -->
                                            </tr>
                                        </thead>
                                        
                                        <tbody>
                                            <?php if($result->num_rows>0){ while($row=$result->fetch_assoc()){ ?>
                                            <tr>
                                                <td><?php echo $row['idtbl_contactus_inquiry']; ?></td>
                                                <td><?php echo $row['username']; ?></td>
                                                <td><?php echo $row['email']; ?></td>
                                                <td><?php echo $row['contact']; ?></td>
                                                <td><?php echo $row['message']; ?></td>
                                                <td><?php echo $row['insertdatetime']; ?></td>
                                                <!-- <td class="text-right">
                                                    <button type="button" class="btn btn-primary btn-sm btnView" data-toggle="tooltip" data-placement="bottom" title="View Request" id="<?php echo $row['idtbl_contactus_inquiry']; ?>"><i class="fa fa-file-o"></i></button>
                                                </td> -->
                                            </tr>
                                            <?php }} ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <?php include "include/footerbar.php"; ?>
    </div>
</div>
<?php include "include/footerscripts.php"; ?>
<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-striped">
                    <tbody id="imglistbody"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('#datatable').DataTable();
        $('#datatable tbody').on('click', '.btnView', function () {
            var id = $(this).attr('id'); //$(this) refers the clicked button element
            $.ajax({ 
                type: "POST",
                data: {recordID:id},
                url: 'getprocess/getinquiry.php',
                success: function(result) {//alert(result);
                    var obj=JSON.parse(result);
                    var html='';
                    html+='<tr><td>Request Id: '+obj.id+'</td></tr>'; 
                    html+='<tr><td>Name: '+obj.name+'</td></tr>'; 
                    html+='<tr><td>Email: '+obj.email+'</td></tr>'; 
                    html+='<tr><td>Tour Start: '+obj.startdate+'</td></tr>'; 
                    html+='<tr><td>Tour End: '+obj.enddate+'</td></tr>'; 
                    html+='<tr><td>Adult Count: '+obj.adult+'</td></tr>'; 
                    html+='<tr><td>Child Count: '+obj.child+'</td></tr>'; 
                    html+='<tr><td>Round Tour: '+obj.roundtour+'</td></tr>'; 
                    html+='<tr><td>Message: '+obj.othermsg+'</td></tr>'; 
                    
                    $('#exampleModalCenter').modal({
                        keyboard:false,
                        backdrop: 'static'
                    });
                    $('#exampleModalCenter').on('shown.bs.modal', function (e) {
                        $('#imglistbody').html(html);
                    });
                }
            });
        });
    });
</script>
<?php include "include/footer.php"; ?>
