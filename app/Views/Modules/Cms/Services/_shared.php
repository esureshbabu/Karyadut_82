<script>
function getPicture(input, previewId) {
    previewId = previewId || 'preview';
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) { $('#' + previewId).attr('src', e.target.result); };
        reader.readAsDataURL(input.files[0]);
    }
}

function CheckName(sname, table, id) {
    $.ajax({
        type: "POST",
        url: "<?= base_url('admin/services/is_name_exists') ?>",
        data: {
            name: sname,
            table: table || 'services',
            id: id || 0
        },
        success: function(res) {
            if (res == 1) {
                $("#name_error").html("<span class='error' style='color:red;'>This name already exists</span>");
                $(':button[type="submit"]').prop('disabled', true);
            } else {
                $("#name_error").html('');
                $(':button[type="submit"]').prop('disabled', false);
            }
        }
    });
}
</script>
