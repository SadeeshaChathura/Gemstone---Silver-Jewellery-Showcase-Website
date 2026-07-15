<?php
include "include/header.php";

$sql = "SELECT * FROM `tbl_testimonial` WHERE `status` IN (1,2)";
$result = $conn->query($sql);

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
                            <div class="page-header-icon"><i class="fas fa-file-alt"></i></div>
                            <span>Testimonial</span>
                        </h1>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-2 p-0 p-2">
                <div class="card bg-body-background shadow-none">
                    <div class="card-body p-0 p-2">
                        <div class="row">
                            <div class="col-5">
                                <form action="process/testimonialprocess.php" method="post" autocomplete="off" enctype="multipart/form-data">
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Name * :</label>
                                        <input type="text" id="name" name="name" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Email :</label>
                                        <input type="text" id="email" name="email" class="form-control form-control-sm">
                                    </div>
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Rate :</label>
                                        <input type="number" id="rate" name="rate" class="form-control form-control-sm" min="1" max="5">
                                    </div>
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Testimonial * :</label>
                                        <textarea id="testimonial" name="testimonial" class="form-control form-control-sm texteditor"></textarea>
                                    </div>
                                    <div id="error-message" style="color: red;"></div>
                                    <div class="form-group mt-3 text-right">
                                        <button type="submit" id="submitBtn" class="btn btn-primary btn-sm px-3" <?php if ($addcheck == 0) {
                                                                                                                        echo 'disabled';
                                                                                                                    } ?>><i class="far fa-save"></i>&nbsp;Add</button>
                                    </div>
                                    <input type="hidden" name="recordOption" id="recordOption" value="1">
                                    <input type="hidden" name="recordID" id="recordID" value="">
                                </form>
                            </div>
                            <div class="col-7">
                                <div class="scrollbar pb-3" id="style-2">
                                    <table id="datatable" class="table table-sm table-striped table-bordered table-dark">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Testimonial</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php if ($result->num_rows > 0) {
                                                while ($row = $result->fetch_assoc()) { ?>
                                                    <tr>
                                                        <td><?php echo $row['idtbl_testimonial']; ?></td>
                                                        <td><?php echo $row['name']; ?></td>
                                                        <td><?php echo $row['email']; ?></td>
                                                        <td class="description-cell" data-description="<?php echo $row['review']; ?>">
                                                            <?php echo substr($row['review'], 0, 50) . '...'; ?>
                                                        </td>
                                                        <td class="text-right">
                                                            <button type="button" class="btn btn-primary btn-sm btnEdit <?php if($editcheck==0){echo 'd-none';} ?>" data-toggle="tooltip" data-placement="bottom" title="Edit" id="<?php echo $row['idtbl_testimonial']; ?>"><i class="fa fa-pen"></i></button>
                                                            <?php if ($row['status'] == 1) { ?>
                                                                <a href="process/testimonialstatus.php?record=<?php echo $row['idtbl_testimonial']; ?>&type=2"><button type="button" class="btn btn-success btn-sm <?php if($statuscheck==0){echo 'd-none';} ?>" onclick="return confirm('Are you sure you want to deactive this?');" data-toggle="tooltip" data-placement="bottom" title="Active"><i class="fa fa-check"></i></button></a>
                                                            <?php } else { ?>
                                                                <a href="process/testimonialstatus.php?record=<?php echo $row['idtbl_testimonial']; ?>&type=1"><button type="button" class="btn btn-warning btn-sm <?php if($statuscheck==0){echo 'd-none';} ?>" onclick="return confirm('Are you sure you want to active this?');" target="_self" data-toggle="tooltip" data-placement="bottom" title="Deactive"><i class="fa fa-times"></i></button></a>
                                                            <?php } ?>
                                                            <a href="process/testimonialstatus.php?record=<?php echo $row['idtbl_testimonial']; ?>&type=3"><button type="button" class="btn btn-danger btn-sm <?php if($deletecheck==0){echo 'd-none';} ?>" onclick="return confirm('Are you sure you want to remove this?');" target="_self" data-toggle="tooltip" data-placement="bottom" title="Delete"><i class="fa fa-trash-alt"></i></button></a>
                                                        </td>
                                                    </tr>
                                            <?php }
                                            } ?>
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
            <div class="modal-body text-center">
                <div id="viewimage"></div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('#datatable').DataTable();
        $('#datatable tbody').on('click', '.btnEdit', function() {
            var r = confirm("Are you sure, You want to Edit this ? ");
            if (r == true) {
                var id = $(this).attr('id');
                $.ajax({
                    type: "POST",
                    data: {
                        recordID: id
                    },
                    url: 'getprocess/gettestimonial.php',
                    success: function(result) { //alert(result);
                        var obj = JSON.parse(result);
                        $('#recordID').val(obj.id);
                        $('#name').val(obj.name);
                        $('#email').val(obj.email);
                        $('#rate').val(obj.rate);
                        var review = obj.review;
                        tinyMCE.get('testimonial').setContent(review);

                        $('#recordOption').val('2');
                        $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Update');                    
                    }
                });
            }
        });
    });
</script>
<?php include "include/footer.php"; ?>