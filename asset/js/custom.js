<script>
document.addEventListener('DOMContentLoaded', function () {
    const uploadFileRadio = document.getElementById('upload_file');
    const addLinkRadio = document.getElementById('add_link');
    const fileInputRow = document.getElementById('file_input_row');
    const linkInputRow = document.getElementById('link_input_row');

    uploadFileRadio.addEventListener('change', function () {
        if (uploadFileRadio.checked) {
            fileInputRow.style.display = '';
            linkInputRow.style.display = 'none';
        }
    });

    addLinkRadio.addEventListener('change', function () {
        if (addLinkRadio.checked) {
            fileInputRow.style.display = 'none';
            linkInputRow.style.display = '';
        }
    });
});
</script>

