<?php 
include "include/header.php";  

$sql = "SELECT p.*, c.category_name FROM tbl_product p LEFT JOIN tbl_category c ON p.tbl_category_idtbl_category = c.idtbl_category WHERE p.status IN (1,2) ORDER BY p.idtbl_product DESC";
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
                            <div class="page-header-icon"><i class="fas fa-box-open"></i></div>
                            <span>Product</span>
                        </h1>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-2 p-0 p-2">
                <div class="card bg-body-background shadow-none">
                    <div class="card-body p-0 p-2">
                        <div class="row">
                            <div class="col-4">
                                <form action="process/productprocess.php" method="post" enctype="multipart/form-data" autocomplete="off">
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Category</label>
                                        <select id="category" name="category" class="form-control form-control-sm">
                                            <option value="">Select Category</option>
                                            <?php
                                            $catsql = "SELECT idtbl_category, category_name FROM tbl_category WHERE status=1";
                                            $catresult = $conn->query($catsql);
                                            while($catrow = $catresult->fetch_assoc()){
                                                echo '<option value="'.$catrow['idtbl_category'].'">'.$catrow['category_name'].'</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="form-row mb-1">
                                        <div class="col">
                                            <label class="small font-weight-bold">Product Name*</label>
                                            <input type="text" id="name" name="name" class="form-control form-control-sm" required />
                                        </div>
                                        <div class="col">
                                            <label class="small font-weight-bold">Price*</label>
                                            <input type="number" id="price" name="price" class="form-control form-control-sm" step="0.01" required />
                                        </div>
                                    </div>
                                    <div class="form-row mb-1">
                                        <div class="col">
                                            <label class="small font-weight-bold">Discount %</label>
                                            <input type="number" id="discount" name="discount" class="form-control form-control-sm" step="0.01" />
                                        </div>
                                        <div class="col">
                                            <label class="small font-weight-bold">Color</label>
                                            <input type="text" id="color" name="color" class="form-control form-control-sm" />
                                        </div>
                                    </div>
                                    <div class="form-row mb-1">
                                        <div class="col">
                                            <label class="small font-weight-bold">Weight</label>
                                            <input type="text" id="weight" name="weight" class="form-control form-control-sm" />
                                        </div>
                                        <div class="col">
                                            <label class="small font-weight-bold">Shape</label>
                                            <input type="text" id="shape" name="shape" class="form-control form-control-sm" />
                                        </div>
                                    </div>
                                    <div class="form-row mb-1">
                                        <div class="col">
                                            <label class="small font-weight-bold">Cut</label>
                                            <input type="text" id="cut" name="cut" class="form-control form-control-sm" />
                                        </div>
                                        <div class="col">
                                            <label class="small font-weight-bold">Measurements</label>
                                            <input type="text" id="measurements" name="measurements" class="form-control form-control-sm" />
                                        </div>
                                    </div>
                                    <div class="form-row mb-1">
                                        <div class="col">
                                            <label class="small font-weight-bold">Species</label>
                                            <input type="text" id="species" name="species" class="form-control form-control-sm" />
                                        </div>
                                        <div class="col">
                                            <label class="small font-weight-bold">Variety</label>
                                            <input type="text" id="variety" name="variety" class="form-control form-control-sm" />
                                        </div>
                                    </div>
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Comment</label>
                                        <textarea id="comment" name="comment" class="form-control form-control-sm" rows="2"></textarea>
                                    </div>
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Description</label>
                                        <textarea id="description" name="description" class="form-control form-control-sm texteditor"></textarea>
                                    </div>
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Product Images</label>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="images" name="images[]" accept="image/*" multiple>
                                            <label class="custom-file-label" for="images">Choose files</label>
                                        </div>
                                        <small class="form-text text-danger">You may upload multiple images.</small>
                                        <div id="imagesPreview" class="mt-2 d-flex flex-wrap gap-2"></div>
                                    </div>
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Certificate (Optional)</label>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="certificate" name="certificate" accept=".pdf,image/*">
                                            <label class="custom-file-label" for="certificate">Choose file</label>
                                        </div>
                                        <small class="form-text text-danger">Upload product certificate (Image Only).</small>
                                        <div id="certificatePreview" class="mt-2"></div>
                                    </div>
                                    <div class="form-group mt-3 text-right">
                                        <button type="submit" id="submitBtn" class="btn btn-primary btn-sm px-3" <?php if ($addcheck == 0) { echo 'disabled'; } ?>><i class="far fa-save"></i>&nbsp;Add</button>
                                    </div>
                                    <input type="hidden" id="recordOption" name="recordOption" value="1">
                                    <input type="hidden" id="recordID" name="recordID" value="">
                                </form>
                            </div>
                            <div class="col-8">
                                <div class="scrollbar pb-3" id="style-2">
                                    <table id="datatable" class="table table-sm table-striped table-bordered nowrap table-dark">
                                        <thead>
                                            <tr>
                                                <th class="border-top-0 border-bottom-0">#</th>
                                                <th class="border-top-0 border-bottom-0">Name</th>
                                                <th class="border-top-0 border-bottom-0">Category</th>
                                                <th class="border-top-0 border-bottom-0">Price</th>
                                                <th class="border-top-0 border-bottom-0">Discount</th>
                                                <th class="border-top-0 border-bottom-0">Species</th>
                                                <th class="border-top-0 border-bottom-0">Variety</th>                                                
                                                <th class="border-top-0 border-bottom-0">Color</th>
                                                <th class="border-top-0 border-bottom-0">Weight</th>
                                                <th class="border-top-0 border-bottom-0">Shape</th>
                                                <th class="border-top-0 border-bottom-0">Cut</th>
                                                <th class="border-top-0 border-bottom-0">Measurements</th>                                                
                                                <th class="border-top-0 border-bottom-0 text-right">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if($result->num_rows>0){ while($row=$result->fetch_assoc()){ ?>
                                            <tr>
                                                <td><?php echo $row['idtbl_product']; ?></td>
                                                <td><?php echo $row['name']; ?></td>
                                                <td><?php echo $row['category_name'] ?: 'N/A'; ?></td>
                                                <td><?php echo $row['price']; ?></td>
                                                <td><?php echo $row['discount']; ?></td>
                                                <td><?php echo $row['species']; ?></td>
                                                <td><?php echo $row['variety']; ?></td>
                                                <td><?php echo $row['color']; ?></td>
                                                <td><?php echo $row['weight']; ?></td>
                                                <td><?php echo $row['shape']; ?></td>
                                                <td><?php echo $row['cut']; ?></td>
                                                <td><?php echo $row['measurements']; ?></td>
                                                <td class="text-right">
                                                    <button type="button" class="btn btn-info btn-sm btnImages" data-toggle="tooltip" data-placement="bottom" title="View Images" id="<?php echo $row['idtbl_product']; ?>"><i class="fas fa-images"></i></button>
                                                    <button type="button" class="btn btn-info btn-sm btnCertificate" data-toggle="tooltip" data-placement="bottom" title="View Certificate" id="<?php echo $row['idtbl_product']; ?>"><i class="fas fa-file-alt"></i></button>
                                                    <button type="button" class="btn btn-warning btn-sm btnDiscount" data-toggle="tooltip" data-placement="bottom" title="Add Discount" id="<?php echo $row['idtbl_product']; ?>"><i class="fas fa-percent"></i></button>
                                                    <?php if($row['stock_status'] == 1){ ?>
                                                        <a href="process/stockstatus.php?record=<?php echo $row['idtbl_product']; ?>&type=10">
                                                            <button type="button"
                                                                class="btn btn-secondary btn-sm"
                                                                onclick="return confirm('Mark as OUT OF STOCK?');"
                                                                data-toggle="tooltip"
                                                                title="In Stock">
                                                                <i class="fas fa-box-open"></i>
                                                            </button>
                                                        </a>
                                                    <?php } else { ?>
                                                        <a href="process/stockstatus.php?record=<?php echo $row['idtbl_product']; ?>&type=10">
                                                            <button type="button"
                                                                class="btn btn-dark btn-sm"
                                                                onclick="return confirm('Mark as IN STOCK?');"
                                                                data-toggle="tooltip"
                                                                title="Out of Stock">
                                                                <i class="fas fa-box"></i>
                                                            </button>
                                                        </a>
                                                    <?php } ?>
                                                    <button type="button" class="btn btn-primary btn-sm btnEdit" data-toggle="tooltip" data-placement="bottom" title="Edit" id="<?php echo $row['idtbl_product']; ?>"><i class="fas fa-pen"></i></button>
                                                    <?php if($row['status']==1){ ?>
                                                    <a href="process/productstatus.php?record=<?php echo $row['idtbl_product']; ?>&type="><button type="button" class="btn btn-success btn-sm" onclick="return confirm('Are you sure you want to deactivate this?');" data-toggle="tooltip" data-placement="bottom" title="Active"><i class="fa fa-check"></i></button></a>
                                                    <?php }else{ ?>
                                                    <a href="process/productstatus.php?record=<?php echo $row['idtbl_product']; ?>&type=1"><button type="button" class="btn btn-warning btn-sm" onclick="return confirm('Are you sure you want to activate this?');" target="_self" data-toggle="tooltip" data-placement="bottom" title="Deactive"><i class="fa fa-times"></i></button></a>
                                                    <?php } ?>
                                                    <a href="process/productstatus.php?record=<?php echo $row['idtbl_product']; ?>&type=3"><button type="button" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to remove this?');" target="_self" data-toggle="tooltip" data-placement="bottom" title="Delete"><i class="fa fa-trash-alt"></i></button></a>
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
<!-- Product Images Modal -->
<div class="modal fade" id="imagesModal" tabindex="-1" role="dialog" aria-labelledby="imagesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-secondary text-white">
                <h5 class="modal-title text-light font-weight-bold" id="imagesModalLabel">Product Images</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row" id="imagesContainer">
                    <!-- Images will be loaded here -->
                </div>
                <hr>
                <form id="addImageForm" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="newImages">Add New Images</label>
                        <div class="row">
                            <div class="col">
                                <input type="file" class="form-control-file" id="newImages" name="images[]" multiple accept="image/*">
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-sm btn-primary"><i class="fa fa-upload mr-2"></i>Upload Images</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Certificate Images Modal -->
<div class="modal fade" id="certificateModal" tabindex="-1" role="dialog" aria-labelledby="certificateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-secondary text-white">
                <h5 class="modal-title text-light font-weight-bold" id="certificateModalLabel">Certificate</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row" id="certificateContainer">
                    <!-- Images will be loaded here -->
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Discount Modal -->
<div class="modal fade" id="discountModal" tabindex="-1" role="dialog" aria-labelledby="discountModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header bg-secondary text-white">
                <h5 class="modal-title text-light font-weight-bold" id="discountModalLabel">Add Discount</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="discountForm">
                    <div class="form-group">
                        <label class="small font-weight-bold">Discount(%)*</label>
                        <input type="number" class="form-control form-control-sm" id="discountValue" name="discountValue" min="0" max="100" step="0.01" required>
                    </div>
                    <input type="hidden" id="hiddenproductid" name="productID" value="">
                    <button type="submit" class="btn btn-sm btn-primary float-right"><i class="fa fa-save mr-2"></i>Save Discount</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include "include/footerscripts.php"; ?>
<script>
    $(document).ready(function() {
        $('#datatable').DataTable();

        $('#images').on('change', function () {
            var files = this.files;
            var preview = $('#imagesPreview');
            preview.html('');
            var labels = [];
            $.each(files, function(index, file) {
                labels.push(file.name);
                var reader = new FileReader();
                reader.onload = function (e) {
                    var image = $('<img>').attr('src', e.target.result).addClass('img-thumbnail').css({'max-height':'80px','margin-right':'8px','margin-bottom':'8px'});
                    preview.append(image);
                }
                reader.readAsDataURL(file);
            });
            $(this).next('.custom-file-label').html(labels.join(', '));
        });

        $('#certificate').on('change', function () {
            var files = this.files;
            var preview = $('#certificatePreview');
            preview.html('');
            var labels = [];
            $.each(files, function(index, file) {
                labels.push(file.name);
                var reader = new FileReader();
                reader.onload = function (e) {
                    var image = $('<img>').attr('src', e.target.result).addClass('img-thumbnail').css({'max-height':'80px','margin-right':'8px','margin-bottom':'8px'});
                    preview.append(image);
                }
                reader.readAsDataURL(file);
            });
            $(this).next('.custom-file-label').html(labels.join(', '));
        });

        $('#datatable tbody').on('click', '.btnEdit', function () {
            var r = confirm("Are you sure you want to edit this?");
            if (r == true) {
                var id = $(this).attr('id');
                $.ajax({
                    type: "POST",
                    data: {
                        recordID: id
                    },
                    url: 'getprocess/getproduct.php',
                    success: function (result) {
                        try {
                            var obj = JSON.parse(result);

                            $('#recordID').val(obj.id);
                            $('#name').val(obj.name);
                            $('#price').val(obj.price);
                            $('#discount').val(obj.discount);
                            $('#color').val(obj.color);
                            $('#weight').val(obj.weight);
                            $('#shape').val(obj.shape);
                            $('#cut').val(obj.cut);
                            $('#measurements').val(obj.measurements);
                            $('#species').val(obj.species);
                            $('#variety').val(obj.variety);
                            $('#comment').val(obj.comment);
                            $('#category').val(obj.category);

                            if (tinyMCE.get('description')) {
                                tinyMCE.get('description').setContent(obj.description || '');
                            }

                            $('#recordOption').val('2');
                            $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Update');

                            var cert = obj.certificate;
                            var preview = $('#certificatePreview');
                            preview.html('');

                            if (cert && cert !== '') {

                                var ext = cert.split('.').pop().toLowerCase();

                                var html = `<div class="d-inline-block position-relative mr-2">`;

                                if (ext === 'pdf') {
                                    html += `
                                        <a href="../${cert}" target="_blank" class="btn btn-danger btn-sm">
                                            View PDF
                                        </a>
                                    `;
                                } else {
                                    html += `
                                        <img src="../${cert}" class="img-thumbnail" style="height:80px;">
                                    `;
                                }

                                html += `
                                    <button type="button"
                                        class="btn btn-sm btn-danger remove-cert"
                                        data-cert="${cert}"
                                        style="position:absolute; top:-8px; right:-8px;">
                                        ×
                                    </button>
                                </div>`;

                                preview.html(html);
                            }

                        } catch (e) {
                            console.error(e);
                        }
                    }
                });
            }
        });

        $(document).on('click', '.remove-cert', function () {
            $('#certificatePreview').html('');
            $('<input>').attr({
                type: 'hidden',
                name: 'remove_certificate',
                value: 1
            }).appendTo('form');
        });

        $('#datatable tbody').on('click', '.btnImages', function () {
            var productId = $(this).attr('id');
            $('#imagesModal').data('productId', productId);
            loadProductImages(productId);
            $('#imagesModal').modal('show');
        });

        $('#datatable tbody').on('click', '.btnCertificate', function () {
            var productId = $(this).attr('id');
            $('#certificateModal').data('productId', productId);
            loadCertificates(productId);
            $('#certificateModal').modal('show');
        });

        $('#datatable tbody').on('click', '.btnDiscount', function () {
            var productId = $(this).attr('id');
            $('#hiddenproductid').val(productId);
            $('#discountModal').modal('show');
        });

        function loadProductImages(productId) {
            $.ajax({
                type: "POST",
                data: { productID: productId },
                url: 'getprocess/getproductimages.php',
                success: function (result) {
                    var images = JSON.parse(result);
                    var container = $('#imagesContainer');
                    container.html('');
                    if (images.length > 0) {
                        images.forEach(function(image) {
                            var imgDiv = $('<div class="col-md-3 mb-3">');
                            var img = $('<img>').attr('src', '../' + image.image_path).addClass('img-fluid img-thumbnail');
                            var deleteBtn = $('<button>').addClass('btn btn-danger btn-sm mt-2').html('<i class="fa fa-trash"></i>').data('imageId', image.idtbl_product_images);
                            imgDiv.append(img).append(deleteBtn);
                            container.append(imgDiv);
                        });
                    } else {
                        container.html('<p>No images found.</p>');
                    }
                }
            });
        }

        $('#imagesContainer').on('click', '.btn-danger', function () {
            var imageId = $(this).data('imageId');
            if (confirm('Are you sure you want to delete this image?')) {
                $.ajax({
                    type: "POST",
                    data: { imageID: imageId },
                    url: 'process/productimagestatus.php',
                    success: function (result) {
                        if (result == 'success') {
                            var productId = $('#imagesModal').data('productId');
                            loadProductImages(productId);
                        } else {
                            alert('Error deleting image.');
                        }
                    }
                });
            }
        });

        function loadCertificates(productId) {
            $.ajax({
                type: "POST",
                data: { productID: productId },
                url: 'getprocess/getproductcertificates.php',
                success: function (result) {

                    var data = JSON.parse(result);
                    var container = $('#certificateContainer');
                    container.html('');

                    if (data.length > 0 && data[0].certificate) {

                        var file = data[0].certificate;
                        var ext = file.split('.').pop().toLowerCase();

                        var html = $('<div class="col-md-12 text-center">');

                        if (ext === 'pdf') {
                            html.html(`
                                <a href="../${file}" target="_blank" class="btn btn-danger">
                                    View Certificate PDF
                                </a>
                            `);
                        } else {
                            var img = $('<img>')
                                .attr('src', '../' + file)
                                .addClass('img-fluid img-thumbnail')
                                .css('max-height', '400px');

                            html.append(img);
                        }

                        container.append(html);

                    } else {
                        container.html('<p>No certificate found.</p>');
                    }
                }
            });
        }

        $('#certificateContainer').on('click', '.btn-danger', function () {
            var imageId = $(this).data('imageId');
            if (confirm('Are you sure you want to delete this certificate?')) {
                $.ajax({
                    type: "POST",
                    data: { imageID: imageId },
                    url: 'process/productimagestatus.php',
                    success: function (result) {
                        if (result == 'success') {
                            var productId = $('#imageModal').data('productId');
                            loadCertificates(productId);
                        } else {
                            alert('Error deleting image.');
                        }
                    }
                });
            }
        });

        $('#addImageForm').on('submit', function (e) {
            e.preventDefault();
            var formData = new FormData(this);
            formData.append('productID', $('#imagesModal').data('productId'));
            $.ajax({
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                url: 'process/productimageprocess.php',
                success: function (result) {
                    if (result == 'success') {
                        var productId = $('#imagesModal').data('productId');
                        loadProductImages(productId);
                        $('#newImages').val('');
                    } else {
                        alert('Error uploading images.');
                    }
                }
            });
        });

        $('#discountForm').on('submit', function (e) {
            e.preventDefault();

            $.ajax({
                type: "POST",
                url: 'process/discountprocess.php',
                data: $(this).serialize(),
                success: function (result) {
                    if (result.trim() === 'success') {
                        alert('Discount saved successfully.');
                        $('#discountModal').modal('hide');

                        // Optional: refresh table or UI
                        location.reload();
                    } else {
                        alert('Error saving discount.');
                    }
                },
                error: function () {
                    alert('AJAX request failed.');
                }
            });
        });
    });
</script>
<?php include "include/footer.php"; ?>
