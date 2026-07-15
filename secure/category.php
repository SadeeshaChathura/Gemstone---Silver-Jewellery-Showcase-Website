<?php 
include "include/header.php";  

$sql = "SELECT * FROM tbl_category WHERE status IN (1,2) ORDER BY idtbl_category DESC";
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
                            <div class="page-header-icon"><i class="fas fa-tags"></i></div>
                            <span>Category</span>
                        </h1>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-2 p-0 p-2">
                <div class="card bg-body-background shadow-none">
                    <div class="card-body p-0 p-2">
                        <div class="row">
                            <div class="col-5">
                                <form action="process/categoryprocess.php" method="post" autocomplete="off">
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Category Name*</label>
                                        <input type="text" id="category_name" name="category_name" class="form-control form-control-sm" required />
                                    </div>
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Description</label>
                                        <textarea id="description" name="description" class="form-control form-control-sm texteditor"></textarea>
                                    </div>
                                    <div class="form-group mt-3 text-right">
                                        <button type="submit" id="submitBtn" class="btn btn-primary btn-sm px-3" <?php if ($addcheck == 0) { echo 'disabled'; } ?>><i class="far fa-save"></i>&nbsp;Add</button>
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
                                                <th class="border-top-0 border-bottom-0">Category Name</th>
                                                <th class="border-top-0 border-bottom-0">Description</th>
                                                <th class="border-top-0 border-bottom-0">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if($result->num_rows>0){ while($row=$result->fetch_assoc()){ ?>
                                            <tr>
                                                <td><?php echo $row['idtbl_category']; ?></td>
                                                <td><?php echo $row['category_name']; ?></td>
                                                <td><?php echo substr($row['description'], 0, 100) . (strlen($row['description']) > 100 ? '...' : ''); ?></td>
                                                <td class="text-right">
                                                    <button type="button" class="btn btn-primary btn-sm btnEdit" data-toggle="tooltip" data-placement="bottom" title="Edit" id="<?php echo $row['idtbl_category']; ?>"><i class="fas fa-pen"></i></button>
                                                    <?php if($row['status']==1){ ?>
                                                    <a href="process/categorystatus.php?record=<?php echo $row['idtbl_category']; ?>&type=2"><button type="button" class="btn btn-success btn-sm" onclick="return confirm('Are you sure you want to deactivate this?');" data-toggle="tooltip" data-placement="bottom" title="Active"><i class="fa fa-check"></i></button></a>
                                                    <?php }else{ ?>
                                                    <a href="process/categorystatus.php?record=<?php echo $row['idtbl_category']; ?>&type=1"><button type="button" class="btn btn-warning btn-sm" onclick="return confirm('Are you sure you want to activate this?');" target="_self" data-toggle="tooltip" data-placement="bottom" title="Deactive"><i class="fa fa-times"></i></button></a>
                                                    <?php } ?>
                                                    <a href="process/categorystatus.php?record=<?php echo $row['idtbl_category']; ?>&type=3"><button type="button" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to remove this?');" target="_self" data-toggle="tooltip" data-placement="bottom" title="Delete"><i class="fa fa-trash-alt"></i></button></a>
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
<script>
    $(document).ready(function() {
        $('#datatable').DataTable();

        $('#datatable tbody').on('click', '.btnEdit', function () {
            var r = confirm("Are you sure you want to edit this?");
            if (r == true) {
                var id = $(this).attr('id');
                $.ajax({
                    type: "POST",
                    data: {
                        recordID: id
                    },
                    url: 'getprocess/getcategory.php',
                    success: function (result) {
                        try {
                            var obj = JSON.parse(result);
                            $('#recordID').val(obj.id);
                            $('#category_name').val(obj.category_name);
                            if (tinyMCE.get('description')) {
                                tinyMCE.get('description').setContent(obj.description || '');
                            }
                            $('#recordOption').val('2');
                            $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Update');
                        } catch(e) {
                            console.error(e);
                        }
                    }
                });
            }
        });
    });
</script>
<?php include "include/footer.php"; ?>
