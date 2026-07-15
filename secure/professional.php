<?php 
include "include/header.php";  

$sql = "SELECT * FROM `tbl_professional` WHERE `status` IN (1,2)";
$result =$conn-> query($sql);

include "include/topnavbar.php"; 
?>
<style>
    .description-popup {
        position: absolute;
        background-color: #fff;
        border: 1px solid #ccc;
        padding: 10px;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        display: none;
        z-index: 1000;
        max-width: 300px;
        word-wrap: break-word;
    }

    .description-cell {
        position: relative;
        cursor: pointer;
    }
</style>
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
                            <div class="page-header-icon"><i class="fas fa-users"></i></div>
                            <span>Professional</span>
                        </h1>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-2 p-0 p-2">
                <div class="card bg-body-background shadow-none">
                    <div class="card-body p-0 p-2">
                        <div class="row">
                            <div class="col-5">
                                <form action="process/professionalprocess.php" method="post" enctype="multipart/form-data" autocomplete="off">
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Name*</label>
                                        <input type="text" id="name" name="name" class="form-control form-control-sm" required />
                                    </div>
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Designaton*</label>
                                        <input type="text" id="designation" name="designation" class="form-control form-control-sm" required />
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col">
                                            <label class="small font-weight-bold">Images</label><br>
                                            <input type="file" class="form-control form-control-sm" name="file" id="file" style="padding-bottom:32px;">
                                        </div>
                                    </div>
                                    <!-- <div class="alert alert-info" role="alert">
                                        <p>Image Sizes,</p>
                                        <ul>
                                        <li> 438 * 479  (pixcels)</li>
                                        </ul>
                                    </div>
                                    <div id="error-message" style="color: red;"></div> -->
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Description :</label>
                                        <textarea id="desc" name="desc" class="form-control form-control-sm texteditor"></textarea>
                                    </div>
                                    <div class="form-group mt-3 text-right">
                                    <button type="submit" id="submitBtn" class="btn btn-primary btn-sm px-3" <?php if ($addcheck == 0) {
                                                                                                                        echo 'disabled';
                                                                                                                    } ?>><i class="far fa-save"></i>&nbsp;Add</button>
                                    </div>
                                    <input type="hidden" id="recordOption" name="recordOption" value="1">
                                    <input type="hidden" id="recordID" name="recordID" value="">
                                </form>
                            </div>
                            <div class="col-7">
                                <div class="scrollbar pb-3" id="style-2">
                                    <table id="datatable" class="table table-sm table-striped table-bordered nowrap table-dark">
                                        <thead>
                                            <tr>
                                                <th class="border-top-0 border-bottom-0">#</th>
                                                <th class="border-top-0 border-bottom-0">Name</th>
                                                <th class="border-top-0 border-bottom-0">Designation</th>
                                                <th class="border-top-0 border-bottom-0">Description</th>
                                                <th class="border-top-0 border-bottom-0">Action</th>
                                            </tr>
                                        </thead>
                                        
                                        <tbody>
                                            <?php if($result->num_rows>0){ while($row=$result->fetch_assoc()){ ?>
                                            <tr>
                                                <td><?php echo $row['idtbl_professional']; ?></td>
                                                <td><?php echo $row['member_name']; ?></td>
                                                <td><?php echo $row['designation']; ?></td>
                                                <td class="description-cell" data-description="<?php echo $row['description']; ?>">
                                                            <?php echo substr($row['description'], 0, 50) . '...'; ?>
                                                </td>
                                                <td class="text-right">
                                                    <button type="button" class="btn btn-dark btn-sm btnImageView" data-toggle="tooltip" data-placement="bottom" title="Preview Image" id="<?php echo $row['idtbl_professional']; ?>"><i class="fa fa-image"></i></button>
                                                    <button type="button" class="btn btn-primary btn-sm btnEdit" data-toggle="tooltip" data-placement="bottom" title="Edit" id="<?php echo $row['idtbl_professional']; ?>"><i class="fas fa-pen"></i></button>
                                                    <?php if($row['status']==1){ ?>
                                                    <a href="process/professionalstatus.php?record=<?php echo $row['idtbl_professional']; ?>&type=2"><button type="button" class="btn btn-success btn-sm" onclick="return confirm('Are you sure you want to deactive this?');" data-toggle="tooltip" data-placement="bottom" title="Active"><i class="fa fa-check"></i></button></a>
                                                    <?php }else{ ?>
                                                    <a href="process/professionalstatus.php?record=<?php echo $row['idtbl_professional']; ?>&type=1"><button type="button" class="btn btn-warning btn-sm" onclick="return confirm('Are you sure you want to active this?');" target="_self" data-toggle="tooltip" data-placement="bottom" title="Deactive"><i class="fa fa-times"></i></button></a>
                                                    <?php } ?>
                                                    <a href="process/professionalstatus.php?record=<?php echo $row['idtbl_professional']; ?>&type=3"><button type="button" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to remove this?');" target="_self" data-toggle="tooltip" data-placement="bottom" title="Delete"><i class="fa fa-trash-alt"></i></button></a>
                                                </td>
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
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <div id="viewimage"></div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {        
        $('#datatable').DataTable();
        $('#datatable tbody').on('click', '.btnEdit', function () {
            var r=confirm("Are you sure, You want to Edit this ? ");
		    if(r==true){
                var id = $(this).attr('id'); 
                $.ajax({ 
                    type: "POST",
                    data: {recordID:id},
                    url: 'getprocess/getprofessional.php',
                    success: function(result) { //alert(result);
                        var obj=JSON.parse(result);
                        $('#recordID').val(obj.id);
                        $('#name').val(obj.member_name);
                        $('#designation').val(obj.designation);
                        var caption4 = obj.desc;
                        tinyMCE.get('desc').setContent(caption4);
                        
                        $('#recordOption').val('2');
                        $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Update');
                    }
                });
            }
        });
        $('#datatable tbody').on('click', '.btnImageView', function () {
            var id = $(this).attr('id'); //$(this) refers the clicked button element
            $.ajax({ 
                type: "POST",
                data: {recordID:id},
                url: 'getprocess/getprofessional_images.php',
                success: function(result) {//alert(result);
                    if(result!=''){
                        $('#viewimage').html('<img src="../'+result+'" class="img-fluid">');
                    }
                    else{
                        $('#viewimage').html('<div class="alert alert-warning" role="alert">No Preview Image.</div>')
                    }
                    $('#exampleModalCenter').modal('show');
                }
            });
        });

        $('.description-cell').hover(function(event) {
            var description = $(this).data('description');

            var popup = $('<div class="description-popup"></div>').text(description);

            $('body').append(popup);
            popup.css({
                top: event.pageY + 10,
                left: event.pageX + 10
            }).fadeIn('fast');
        }, function() {
            $('.description-popup').fadeOut('fast', function() {
                $(this).remove(); // Remove popup after fading out
            });
        });

        // Move popup with mouse
        $('.description-cell').mousemove(function(event) {
            $('.description-popup').css({
                top: event.pageY + 10,
                left: event.pageX + 10
            });
        });
    });

    function validateImageSize(input) {
        const file = input.files[0];
        
        if (file) {
            const img = new Image();
            const objectUrl = URL.createObjectURL(file);
            img.src = objectUrl;

            img.onload = function() {

                if (img.width === 438 && img.height === 479) {
                    document.getElementById('error-message').innerHTML = ''; 
                } else {
                    document.getElementById('error-message').innerHTML = 'Error: Image size must be 438x479 pixels.';
                    input.value = ''; 
                }
                URL.revokeObjectURL(objectUrl);
            };
        }
    }
</script>
<?php include "include/footer.php"; ?>
