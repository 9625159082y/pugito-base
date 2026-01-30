<!-- resources/views/pugitosign/upload.blade.php -->

<form method="POST" action="/pugitosign/document/create" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <input type="file" name="document" required>
    <button type="submit">Upload PDF</button>
</form><?php /**PATH C:\xampp\htdocs\pugito-base\application\resources\views/pugitosign/upload.blade.php ENDPATH**/ ?>