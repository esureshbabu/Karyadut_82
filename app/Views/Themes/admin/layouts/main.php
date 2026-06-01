<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Karyadut') ?> | Karyadut</title>

    <link href="<?= base_url('assets/admin') ?>/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/admin') ?>/font-awesome/css/font-awesome.css" rel="stylesheet">

    <?php if (isset($select2)): ?>
        <link href="<?= base_url('assets/admin') ?>/css/plugins/select2/select2.min.css" rel="stylesheet">
    <?php endif ?>

    <?php if (isset($chosen)): ?>
        <link href="<?= base_url('assets/admin') ?>/css/plugins/chosen/chosen.css" rel="stylesheet">
    <?php endif ?>

    <?php if (isset($daterange)): ?>
        <link href="<?= base_url('assets/admin') ?>/css/plugins/daterangepicker/daterangepicker-bs3.css" rel="stylesheet">
    <?php endif ?>

    <!-- Toastr -->
    <link href="<?= base_url('assets/admin') ?>/css/plugins/toastr/toastr.min.css" rel="stylesheet">
    <!-- Sweetalert2 -->
    <link href="<?= base_url('assets/admin/plugins/sweetalert2/dist/sweetalert2.min.css') ?>" rel="stylesheet">
    <!-- Gritter -->
    <link href="<?= base_url('assets/admin') ?>/js/plugins/gritter/jquery.gritter.css" rel="stylesheet">
    <!-- Color picker -->
    <link href="<?= base_url('assets/admin') ?>/css/plugins/colorpicker/bootstrap-colorpicker.min.css" rel="stylesheet">
    <!-- DataTable -->
    <link href="<?= base_url('assets/admin') ?>/css/plugins/dataTables/datatables.min.css" rel="stylesheet">
    <!-- FooTable -->
    <link href="<?= base_url('assets/admin') ?>/css/plugins/footable/footable.core.css" rel="stylesheet">
    <!-- Datepicker -->
    <link href="<?= base_url('assets/admin') ?>/css/plugins/datapicker/datepicker3.css" rel="stylesheet">
    <!-- Summernote -->
    <link href="<?= base_url('assets/admin') ?>/plugins/summernote/dist/summernote.css" rel="stylesheet">

    <link href="<?= base_url('assets/admin') ?>/css/animate.css" rel="stylesheet">
    <link href="<?= base_url('assets/admin/css/style.css?v=4') ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/admin/') ?>validations/cmxform.css">
    <link rel="stylesheet" href="<?= base_url('assets/admin/') ?>tel/css/intlTelInput.css">
    <link rel="stylesheet" href="<?= base_url('assets/admin') ?>/main.css">

    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">

    <!-- jQuery -->
    <script src="<?= base_url('assets/admin/') ?>js/jquery-2.1.1.js"></script>
    <!-- jQuery Validations -->
    <script src="<?= base_url('assets/admin/') ?>validations/jquery.validate.min.js"></script>
    <script src="<?= base_url('assets/admin/') ?>tel/js/intlTelInput.js"></script>
</head>
<body>
<div id="wrapper">

    <?= view('Themes/admin/partials/sidebar') ?>

    <div id="page-wrapper" class="gray-bg dashbard-1">

        <?= view('Themes/admin/partials/navbar') ?>
        <?= view('Themes/admin/partials/breadcrumb') ?>
        <?php //= view('Themes/admin/partials/alert_messages') ?>

        <div class="row">
            <div class="col-lg-12">
                <div class="wrapper wrapper-content" style="min-height: 450px;">
                    <div class="row">

                        <?= $content ?>

                    </div>
                </div>
            </div>
        </div>

        <div class="footer">
            <div class="pull-right">
                Powered By <strong>Karyadut Techno Solutions Pvt Ltd</strong>
            </div>
            <div>
                <strong>Copyright</strong> Karyadut &copy; 2021-<?= date('Y') ?>
            </div>
        </div>

    </div>
</div>

<!-- Footer JS -->
<script src="<?= base_url('assets/admin/') ?>js/bootstrap.min.js"></script>
<script src="<?= base_url('assets/admin/') ?>js/plugins/metisMenu/jquery.metisMenu.js"></script>
<script src="<?= base_url('assets/admin/') ?>js/plugins/slimscroll/jquery.slimscroll.min.js"></script>
<script src="<?= base_url('assets/admin/plugins/sweetalert2/dist/sweetalert2.min.js') ?>"></script>

<?php if (isset($select2)): ?>
    <script src="<?= base_url('assets/admin/') ?>js/plugins/select2/select2.full.min.js"></script>
<?php endif ?>

<?php if (isset($chosen)): ?>
    <script src="<?= base_url('assets/admin/') ?>js/plugins/chosen/chosen.jquery.js"></script>
    <script>
        var config = {
            '.chosen-select'           : {},
            '.chosen-select-deselect'  : {allow_single_deselect: true},
            '.chosen-select-no-single' : {disable_search_threshold: 10},
            '.chosen-select-no-results': {no_results_text: 'Oops, nothing found!'},
            '.chosen-select-width'     : {width: "95%"}
        };
        for (var selector in config) {
            $(selector).chosen(config[selector]);
        }
    </script>
<?php endif ?>

<?php if (isset($daterange)): ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/2.1.24/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/2.1.24/daterangepicker.min.js"></script>
    <script>
        $(document).ready(function () {
            $('.date_range').daterangepicker({
                ranges: {
                    "Today": [new Date, new Date],
                    "Yesterday": [moment().subtract(1, "days"), moment().subtract(1, "days")],
                    "Last 7 Days": [moment().subtract(6, "days"), new Date],
                    "Last 30 Days": [moment().subtract(29, "days"), new Date],
                    "This Month": [moment().startOf("month"), moment().endOf("month")],
                    "Last Month": [moment().subtract(1, "month").startOf("month"), moment().subtract(1, "month").endOf("month")]
                },
                startDate: moment().subtract(29, "days"),
                endDate: new Date,
                opens: "left",
                autoApply: true
            });
            $('.clear-date-range').on('click', function (e) {
                e.preventDefault();
                $('.date_range').val('').trigger('change');
            });
        });
    </script>
<?php endif ?>

<script src="<?= base_url('assets/admin/') ?>js/inspinia.js"></script>
<script src="<?= base_url('assets/admin/') ?>js/plugins/pace/pace.min.js"></script>
<script src="<?= base_url('assets/admin/') ?>js/plugins/jquery-ui/jquery-ui.min.js"></script>
<script src="<?= base_url('assets/admin/') ?>js/plugins/gritter/jquery.gritter.min.js"></script>
<script src="<?= base_url('assets/admin/') ?>js/plugins/chartJs/Chart.min.js"></script>
<script src="<?= base_url('assets/admin/') ?>js/plugins/morris/raphael-2.1.0.min.js"></script>
<script src="<?= base_url('assets/admin/') ?>js/plugins/morris/morris.js"></script>
<script src="<?= base_url('assets/admin/') ?>js/plugins/toastr/toastr.min.js"></script>
<script src="<?= base_url('assets/admin/') ?>js/plugins/dataTables/datatables.min.js"></script>
<script src="<?= base_url('assets/admin/') ?>js/plugins/footable/footable.all.min.js"></script>
<script src="<?= base_url('assets/admin/') ?>js/plugins/colorpicker/bootstrap-colorpicker.min.js"></script>
<script src="<?= base_url('assets/admin/') ?>js/plugins/datapicker/bootstrap-datepicker.js"></script>
<script src="<?= base_url('assets/admin/') ?>plugins/summernote/dist/summernote.min.js"></script>
<script src="<?= base_url('assets/admin/') ?>js/plugins/bootbox/bootbox.min.js"></script>

<!-- Flash messages via Toastr -->
<?php if (session()->getFlashdata('success')): ?>
    <script>
        $(window).on("load", function () {
            setTimeout(function () {
                toastr.options = {
                    closeButton: true,
                    positionClass: "toast-top-center",
                    showMethod: 'slideDown',
                    timeOut: 12000
                };
                toastr.success('<?= preg_replace("/\r|\n/", "", session()->getFlashdata("success")) ?>', 'Information');
            }, 50);
        });
    </script>
<?php endif ?>

<?php if (session()->getFlashdata('error')): ?>
    <script>
        $(window).on("load", function () {
            setTimeout(function () {
                toastr.options = {
                    closeButton: true,
                    positionClass: "toast-top-center",
                    showMethod: 'slideDown',
                    timeOut: 12000
                };
                toastr.error('<?= preg_replace("/\r|\n/", "", session()->getFlashdata("error")) ?>', 'Error Messages');
            }, 50);
        });
    </script>
<?php endif ?>

<?php if (isset($select2)): ?>
    <script>
        $(function () {
            $(".select2").select2();
        });
        $(document).ready(function () {
            $(".select2").on('change', function () {
                var count = $(this).find(":selected").length;
                var checkbox_id = $(this).attr('data-page');
                if (count > 0) {
                    $("[data-module=" + checkbox_id + "]").prop('checked', true);
                } else {
                    $("[data-module=" + checkbox_id + "]").prop('checked', false);
                }
            });
            $("[data-module]").on('change', function () {
                var is_checked = $(this).prop("checked");
                var select_id = $(this).attr('data-module');
                if (is_checked) {
                    $("[data-page=" + select_id + "]").find('option').prop("selected", true);
                    $("[data-page=" + select_id + "]").select2();
                } else {
                    $("[data-page=" + select_id + "]").find('option').prop("selected", false);
                    $("[data-page=" + select_id + "]").select2();
                }
            });
        });
    </script>
<?php endif ?>

<?php if (isset($datatables)): ?>
    <script>
        $(document).ready(function () {
            $('.dataTables-example').DataTable({
                search: false,
                dom: '<"html5buttons"B>lTfgitp',
                buttons: [
                    {extend: 'excel', title: 'data-export'},
                    {extend: 'pdf', title: 'data-export'},
                    {
                        extend: 'print',
                        customize: function (win) {
                            $(win.document.body).addClass('white-bg');
                            $(win.document.body).css('font-size', '10px');
                            $(win.document.body).find('table').addClass('compact').css('font-size', 'inherit');
                        }
                    }
                ]
            });
        });
    </script>
<?php endif ?>
<?php if (isset($changeStatus)): ?>
    <script type="text/javascript">
        function changeStatus(val, id, table) {
            $.ajax({
                type: "POST",
                url: "<?= base_url('admin/ajax/change_status') ?>",
                data: { val: val, id: id, table: table },
                success: function(response) {
                    setTimeout(function() {
                        toastr.options = {
                            closeButton: true,
                            showMethod: 'slideDown',
                            positionClass: "toast-top-center",
                            timeOut: 4000
                        };
                        if (response.status) {
                            toastr.success('Updated successfully', 'Status');
                        } else {
                            toastr.error('Failed to update', 'Status');
                        }
                    }, 300);
                },
                error: function(xhr) {
                    toastr.error('Error: ' + xhr.status, 'Status');
                }
            });
        }
      function changeUploadImage(val, id, table) {
        $.ajax({
          type:"post",
          url:"<?= base_url('admin/services/change_upload_image') ?>",
          data:"val="+val+"&id="+id+"&table="+table,
          success:function(response) {
            setTimeout(function() {
                toastr.options = {
                    closeButton: true,
                    showMethod: 'slideDown',
                    positionClass: "toast-top-center",
                    timeOut: 4000
                };
                if (response == 'true') {
                  toastr.success('Updated successfully', 'Status');
                } else {
                  toastr.error('failed to update', 'Status');
                }

            }, 1300);
          }
        });
      }
    </script>
<?php endif ?>
<!-- Global Helpers -->
<script>
    function showModalContent(title, content, enc = '') {
        bootbox.dialog({
            title: title,
            message: enc ? decode_str(content) : content,
        });
    }

    function decode_str(encodedString) {
        const binaryString = atob(encodedString);
        const uint8Array = new Uint8Array(binaryString.length);
        for (let i = 0; i < binaryString.length; i++) {
            uint8Array[i] = binaryString.charCodeAt(i);
        }
        return new TextDecoder('utf-8').decode(uint8Array);
    }

    function showToast(type, message, title = 'Status') {
        toastr.options = {
            closeButton: true,
            progressBar: true,
            showMethod: 'slideDown',
            positionClass: "toast-top-center",
            timeOut: 4000
        };
        switch (type) {
            case 'success': toastr.success(message, title); break;
            case 'error':   toastr.error(message, title);   break;
            case 'warning': toastr.warning(message, title); break;
            case 'info':    toastr.info(message, title);    break;
            default:        toastr.info(message, title);    break;
        }
    }

    function confirmAndDelete(options) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This will permanently delete the item.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: options.url,
                    type: "POST",
                    data: options.data,
                    dataType: "json",
                    success: function (res) {
                        if (res.status) {
                            if (options.rowElement) {
                                options.rowElement.fadeOut(500, function () { $(this).remove(); });
                            }
                            showToast('success', res.message || options.successMsg);
                            if (typeof options.success === 'function') { options.success(res); }
                        } else {
                            showToast('error', res.message || options.errorMsg);
                        }
                    },
                    error: function (xhr) {
                        showToast('error', 'Error: ' + xhr.status + ' ' + xhr.statusText);
                    }
                });
            }
        });
    }

    $(document).on('click', '.truncate-text', function (e) {
        const fullText = $(this).text();
        Swal.fire({text: fullText});
    });
</script>

</body>
</html>