<?php 
include "include/header.php";  

$sql = "SELECT * FROM `tbl_companyinfo` WHERE `status` IN (1,2)";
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
                            <div class="page-header-icon"><i class="fas fa-building"></i></div>
                            <span>Company</span>
                        </h1>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-2 p-0 p-2">
                <div class="card bg-body-background shadow-none">
                    <div class="card-body p-0 p-2">
                        <div class="row">
                            <div class="col-5">
                                <form action="process/companyprocess.php" method="post" enctype="multipart/form-data" autocomplete="off">
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Company*</label>
                                        <input type="text" id="company" name="company" class="form-control form-control-sm" required />
                                    </div>
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Company Logo</label>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="logo" name="logo" accept="image/*">
                                            <label class="custom-file-label" for="logo">Choose file</label>
                                        </div>
                                        <small class="form-text text-muted">Recommended size: 300x300 pixels</small>
                                        <div id="logoPreview" class="mt-2"></div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col">
                                            <label class="small font-weight-bold">Address 1*</label>
                                            <input type="text" id="address1" name="address1" class="form-control form-control-sm" required />
                                        </div>
                                        <div class="col">
                                            <label class="small font-weight-bold">Address 2</label>
                                            <input type="text" id="address2" name="address2" class="form-control form-control-sm" />
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col">
                                            <label class="small font-weight-bold">City*</label>
                                            <input type="text" id="city" name="city" class="form-control form-control-sm" required />
                                        </div>
                                        <div class="col">
                                            <label class="small font-weight-bold">Postal Code*</label>
                                            <input type="text" id="postalcode" name="postalcode" class="form-control form-control-sm" required />
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col">
                                            <label class="small font-weight-bold">Country*</label>
                                            <input type="text" id="country" name="country" class="form-control form-control-sm" required />
                                        </div>
                                        <div class="col">
                                            <label class="small font-weight-bold">Contact*</label>
                                            <input type="text" id="contact" name="contact" class="form-control form-control-sm" required />
                                        </div>
                                    </div>
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Facebook URL</label>
                                        <input type="text" id="facebookurl" name="facebookurl" class="form-control form-control-sm" />
                                    </div>
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Instagram URL</label>
                                        <input type="text" id="instagramurl" name="instagramurl" class="form-control form-control-sm" />
                                    </div>
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Tik Tok URL</label>
                                        <input type="text" id="twitterurl" name="twitterurl" class="form-control form-control-sm" />
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col">
                                        <label class="small font-weight-bold">Email</label>
                                        <input type="text" id="email" name="email" class="form-control form-control-sm" />
                                        </div>
                                        <div class="col">
                                        <label class="small font-weight-bold">WhatsApp Number</label>
                                        <input type="text" id="whatsapp" name="whatsapp" class="form-control form-control-sm" />
                                        </div>
                                    </div>
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">About us*</label>
                                        <textarea id="aboutus" name="aboutus" class="form-control form-control-sm texteditor"></textarea>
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
                                                <th class="border-top-0 border-bottom-0">Company</th>
                                                <th class="border-top-0 border-bottom-0">Address</th>
                                                <th class="border-top-0 border-bottom-0">Contact</th>
                                                <th class="border-top-0 border-bottom-0">Email</th>
                                                <th class="border-top-0 border-bottom-0">Logo</th>
                                                <th class="border-top-0 border-bottom-0">Action</th>
                                            </tr>
                                        </thead>
                                        
                                        <tbody>
                                            <?php if($result->num_rows>0){ while($row=$result->fetch_assoc()){ ?>
                                            <tr>
                                                <td><?php echo $row['idtbl_companyinfo']; ?></td>
                                                <td><?php echo $row['company_name']; ?></td>
                                                <td>
                                                    <?php 
                                                        echo $row['company_address1'] . ', ' . 
                                                            $row['company_address2'] . ', ' . 
                                                            $row['company_address3'] . ', ' . 
                                                            $row['country']; 
                                                    ?>
                                                </td>
                                                <td><?php echo $row['company_mobilenum']; ?></td>
                                                <td><?php echo $row['company_email']; ?></td>
                                                <td>
                                                    <?php 
                                                    if (!empty($row['logo'])) {
                                                        $logoPath = '../' . $row['logo'];
                                                        echo '<img src="' . $logoPath . '" style="max-height: 50px; max-width: 100px;" class="img-thumbnail">';
                                                    } else {
                                                        echo '<span class="text-muted">No logo</span>';
                                                    }
                                                    ?>
                                                </td>
                                                <td class="text-right">
                                                    <button type="button" class="btn btn-primary btn-sm btnEdit" data-toggle="tooltip" data-placement="bottom" title="Edit" id="<?php echo $row['idtbl_companyinfo']; ?>"><i class="fas fa-pen"></i></button>
                                                    <button type="button" class="btn btn-warning btn-sm btnAbout" data-toggle="tooltip" data-placement="bottom" title="About Us" id="<?php echo $row['idtbl_companyinfo']; ?>"><i class="fas fa-info-circle"></i></button>
                                                    <?php if($row['status']==1){ ?>
                                                    <a href="process/companytstatus.php?record=<?php echo $row['idtbl_companyinfo']; ?>&type=2"><button type="button" class="btn btn-success btn-sm" onclick="return confirm('Are you sure you want to deactive this?');" data-toggle="tooltip" data-placement="bottom" title="Active"><i class="fa fa-check"></i></button></a>
                                                    <?php }else{ ?>
                                                    <a href="process/companytstatus.php?record=<?php echo $row['idtbl_companyinfo']; ?>&type=1"><button type="button" class="btn btn-warning btn-sm" onclick="return confirm('Are you sure you want to active this?');" target="_self" data-toggle="tooltip" data-placement="bottom" title="Deactive"><i class="fa fa-times"></i></button></a>
                                                    <?php } ?>
                                                    <a href="process/companytstatus.php?record=<?php echo $row['idtbl_companyinfo']; ?>&type=3"><button type="button" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to remove this?');" target="_self" data-toggle="tooltip" data-placement="bottom" title="Delete"><i class="fa fa-trash-alt"></i></button></a>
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
<!-- About Us Modal -->
<div class="modal fade" id="aboutUsModal" tabindex="-1" role="dialog" aria-labelledby="aboutUsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-light font-weight-bold" id="aboutUsModalLabel">About Us</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="aboutUsContent"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<?php include "include/footerscripts.php"; ?>
<script>
    $(document).ready(function() {        
        $('#datatable').DataTable();
        $('#datatable tbody').on('click', '.btnAbout', function () {
            var id = $(this).attr('id');
            $.ajax({
                type: "POST",
                data: {
                    recordID: id
                },
                url: 'getprocess/getcompany.php',
                success: function (result) {
                    var obj = JSON.parse(result);
                    var aboutus = obj.aboutus || 'No information available';
                    $('#aboutUsContent').html(aboutus);
                    $('#aboutUsModal').modal('show');
                }
            });
        });
        $('#logo').on('change', function () {
            var file = this.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#logoPreview').html('<img src="' + e.target.result + '" class="img-thumbnail" style="max-height: 150px;">');
                }
                reader.readAsDataURL(file);
                $(this).next('.custom-file-label').html(file.name);
            }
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
                    url: 'getprocess/getcompany.php',
                    success: function (result) {
                        try {
                            var obj = JSON.parse(result);

                            // Set basic form fields
                            $('#recordID').val(obj.id);
                            $('#company').val(obj.company);
                            $('#address1').val(obj.address1);
                            $('#address2').val(obj.address2);
                            $('#city').val(obj.city);
                            $('#postalcode').val(obj.postalcode); // Fixed typo here (was postlcode)
                            $('#contact').val(obj.contact);
                            $('#facebookurl').val(obj.facebook);
                            $('#instagramurl').val(obj.instagram);
                            $('#twitterurl').val(obj.twitter); // Fixed (was using instagram for twitter)
                            $('#email').val(obj.email);
                            $('#country').val(obj.country);
                            $('#whatsapp').val(obj.whatsapp);

                            // Handle TinyMCE editors
                            var desc = obj.desc || '';
                            if (tinyMCE.get('desc')) {
                                tinyMCE.get('desc').setContent(desc);
                            }

                            var aboutus = obj.aboutus || '';
                            if (tinyMCE.get('aboutus')) {
                                tinyMCE.get('aboutus').setContent(aboutus);
                            }

                            var contactus = obj.contactus || '';
                            if (tinyMCE.get('contactus')) {
                                tinyMCE.get('contactus').setContent(contactus);
                            }

                            // Handle logo preview
                            if (obj.logo && obj.logo !== '') {
                                $('#logoPreview').html('<img src="../' + obj.logo + '" class="img-thumbnail" style="max-height: 150px;">');
                                $('.custom-file-label').html(obj.logo.split('/').pop());
                            } else {
                                $('#logoPreview').html('');
                                $('.custom-file-label').html('Choose file');
                            }

                            $('#recordOption').val('2');
                            $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Update');

                        } catch (e) {
                            console.error("Error parsing response:", e);
                            alert("Error loading company data. Please try again.");
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("AJAX error:", status, error);
                        alert("Error loading company data. Please try again.");
                    }
                });
            }
        });
    });
</script>
<?php include "include/footer.php"; ?>
