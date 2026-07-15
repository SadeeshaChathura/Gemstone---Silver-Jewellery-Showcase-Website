<?php
include "include/header.php";

$sql = "SELECT * FROM tbl_banner WHERE status IN (1,2)";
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
                            <span>SlideShow Info</span>
                        </h1>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-2 p-0 p-2">
                <div class="card bg-body-background shadow-none">
                    <div class="card-body p-0 p-2">
                        <div class="row">
                            <div class="col-4">
                                <form action="process/bannerprocess.php" method="post" enctype="multipart/form-data" autocomplete="off">
                                    <div class="form-group">
                                        <label>Web Banners (Landscape)</label>
                                        <input type="file" name="web_images[]" class="form-control" multiple>
                                    </div>

                                    <div class="form-group">
                                        <label>Mobile Banners (Portrait)</label>
                                        <input type="file" name="mobile_images[]" class="form-control" multiple>
                                    </div>

                                    <button type="submit" name="submit" class="btn btn-primary">Save</button>
                                </form>
                            </div>
                            <div class="col-8">
                                <div class="scrollbar pb-3" id="style-2">
                                    <table id="bannerTable" class="table table-sm table-striped table-bordered nowrap table-dark">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Web Images</th>
                                                <th>Mobile Images</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if ($result->num_rows > 0) {
                                                while ($row = $result->fetch_assoc()) {
                                                    $web = json_decode($row['web_images'], true) ?? [];
                                                    $mobile = json_decode($row['mobile_images'], true) ?? [];
                                            ?>
                                                <tr>
                                                    <td><?= $row['idtbl_banner'] ?></td>
                                                    <td>
                                                        <?php if (!empty($web)) { ?>
                                                            <a href="#" class="viewImages text-light" data-type="web" data-images='<?= json_encode($web) ?>'>View Web Images <i class="fas fa-images mr-2"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td>
                                                        <?php if (!empty($mobile)) { ?>
                                                            <a href="#" class="viewImages text-light" data-type="mobile" data-images='<?= json_encode($mobile) ?>'>View Mobile Images <i class="fas fa-images mr-2"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                            <?php } } ?>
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
<div class="modal fade" id="imageModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Banner Images</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body text-center" id="imageContainer">
        <!-- Images will be loaded here dynamically -->
      </div>
    </div>
  </div>
</div>


<script>
    $(document).ready(function () {
        $('#bannerTable').DataTable();

        $(document).on('click', '.viewImages', function (e) {
            e.preventDefault();
            var images = $(this).data('images'); // JSON array
            var type = $(this).data('type'); // web or mobile
            var bannerId = $(this).closest('tr').find('td:first').text(); // Banner ID
            var container = $("#imageContainer");
            container.empty();

            if (images.length > 0) {
                // Start a row
                var row = $('<div class="row"></div>');

                images.forEach(function (img, index) {
                    // Create a column for each image
                    var col = $(`
                <div class="col-md-4 mb-3 text-center">
                    <img src="/asian_island/${img}" class="img-fluid img-thumbnail" style="max-width:100%; height:auto;">
                    <form action="process/updatebanner.php" method="post" enctype="multipart/form-data" class="mt-2">
                        <input type="hidden" name="banner_id" value="${bannerId}">
                        <input type="hidden" name="old_image" value="${img}">
                        <input type="hidden" name="image_type" value="${type}">
                        <input type="file" name="new_image" required>
                        <button type="submit" class="btn btn-sm btn-primary mt-1">Update</button>
                    </form>
                </div>
            `);

                    row.append(col);
                });

                container.append(row);
            } else {
                container.html("<p>No images found</p>");
            }

            $("#imageModal").modal("show");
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