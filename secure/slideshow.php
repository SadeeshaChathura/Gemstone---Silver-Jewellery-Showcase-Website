<?php
include "include/header.php";

$sql = "SELECT `tbl_slideshow`.* FROM `tbl_slideshow`  WHERE `tbl_slideshow`.`status` IN (1,2)";
$result = $conn->query($sql);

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
                            <div class="page-header-icon"><i class="fas fa-images"></i></div>
                            <span>Header Info</span>
                        </h1>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-2 p-0 p-2">
                <div class="card bg-body-background shadow-none">
                    <div class="card-body p-0 p-2">
                        <div class="row">
                            <div class="col-4">
                                <form action="process/slideshowprocess.php" method="post" autocomplete="off" enctype="multipart/form-data">
                                    <div class="form-group mb-1">
                                        <label for="fullname">Title * :</label>
                                        <input type="text" id="title" name="title" class="form-control form-control-sm" required />
                                    </div>
                                    <div class="form-group mb-1">
                                        <label for="fullname">Sub Title 1 * :</label>
                                        <input type="text" id="subtitle" name="subtitle" class="form-control form-control-sm" required />
                                    </div>
                                    <div class="form-group mb-1">
                                        <label for="fullname">Sub Title 2 * :</label>
                                        <input type="text" id="subtitle2" name="subtitle2" class="form-control form-control-sm" required />
                                    </div>
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Description :</label>
                                        <textarea id="description" name="description" class="form-control form-control-sm texteditor"></textarea>
                                    </div>
                                    <div class="form-group mt-3 text-right">
                                        <button type="submit" id="submitBtn" class="btn btn-primary btn-sm px-3" <?php if ($addcheck == 0) {
                                                                                                                        echo 'disabled';
                                                                                                                    } ?>><i class="far fa-save"></i>&nbsp;Add</button>
                                    </div>
                                    <input type="hidden" name="recordOption" id="recordOption" value="1">
                                    <input type="hidden" name="recordID" id="recordID" value="">
                                </form>
                            </div>
                            <div class="col-8">
                                <div class="scrollbar pb-3" id="style-2">
                                    <table id="datatable" class="table table-sm table-striped table-bordered nowrap table-dark">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Title</th>
                                                <th>Sub Title 1</th>
                                                <th>Sub Title 2</th>
                                                <th>Description</th>
                                                <th class="text-right">Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php if ($result->num_rows > 0) {
                                                while ($row = $result->fetch_assoc()) { ?>
                                                    <tr>
                                                        <td><?php echo $row['idtbl_slideshow']; ?></td>
                                                        <td><?php echo $row['title']; ?></td>
                                                        <td><?php echo $row['subtitle']; ?></td>
                                                        <td><?php echo $row['subtitle2']; ?></td>
                                                        <td><?php echo $row['description']; ?></td>
                                                        <td class="text-right nowrap">
                                                            <button type="button" class="btn btn-primary btn-sm btnEdit" data-toggle="tooltip" data-placement="bottom" title="Edit" id="<?php echo $row['idtbl_slideshow']; ?>"><i class="fa fa-pen"></i></button>
                                                            <?php if ($row['status'] == 1) { ?>
                                                                <a href="process/slideshowstatus.php?record=<?php echo $row['idtbl_slideshow']; ?>&type=2"><button type="button" class="btn btn-success btn-sm" onclick="return confirm('Are you sure you want to deactive this?');" data-toggle="tooltip" data-placement="bottom" title="Active"><i class="fa fa-check"></i></button></a>
                                                            <?php } else { ?>
                                                                <a href="process/slideshowstatus.php?record=<?php echo $row['idtbl_slideshow']; ?>&type=1"><button type="button" class="btn btn-warning btn-sm" onclick="return confirm('Are you sure you want to active this?');" target="_self" data-toggle="tooltip" data-placement="bottom" title="Deactive"><i class="fa fa-times"></i></button></a>
                                                            <?php } ?>
                                                            <a href="process/slideshowstatus.php?record=<?php echo $row['idtbl_slideshow']; ?>&type=3"><button type="button" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to remove this?');" target="_self" data-toggle="tooltip" data-placement="bottom" title="Delete"><i class="fa fa-trash-alt"></i></button></a>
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
            <div class="modal-body d-flex justify-content-center align-items-center">
                <div id="videobody"></div>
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
                    url: 'getprocess/getslideshow.php',
                    success: function(result) { //alert(result);
                        var obj = JSON.parse(result);
                        $('#recordID').val(obj.id);
                        $('#title').val(obj.title);
                        $('#subtitle').val(obj.subtitle);
                        $('#subtitle2').val(obj.subtitle2);
                        var caption4 = obj.description;
                        tinyMCE.get('description').setContent(caption4);

                        $('#recordOption').val('2');
                        $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Update');                    
                    }
                });
            }
        });
    });

    function action(data) {
        var obj = JSON.parse(data);
        $.notify({
            // options
            icon: obj.icon,
            title: obj.title,
            message: obj.message,
            url: obj.url,
            target: obj.target
        }, {
            // settings
            element: 'body',
            position: null,
            type: obj.type,
            allow_dismiss: true,
            newest_on_top: false,
            showProgressbar: false,
            placement: {
                from: "top",
                align: "center"
            },
            offset: 100,
            spacing: 10,
            z_index: 1031,
            delay: 5000,
            timer: 1000,
            url_target: '_blank',
            mouse_over: null,
            animate: {
                enter: 'animated fadeInDown',
                exit: 'animated fadeOutUp'
            },
            onShow: null,
            onShown: null,
            onClose: null,
            onClosed: null,
            icon_type: 'class',
            template: '<div data-notify="container" class="col-xs-11 col-sm-3 alert alert-{0}" role="alert">' +
                '<button type="button" aria-hidden="true" class="close" data-notify="dismiss">×</button>' +
                '<span data-notify="icon"></span> ' +
                '<span data-notify="title">{1}</span> ' +
                '<span data-notify="message">{2}</span>' +
                '<div class="progress" data-notify="progressbar">' +
                '<div class="progress-bar progress-bar-{0}" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%;"></div>' +
                '</div>' +
                '<a href="{3}" target="{4}" data-notify="url"></a>' +
                '</div>'
        });
    }
</script>
<?php include "include/footer.php"; ?>