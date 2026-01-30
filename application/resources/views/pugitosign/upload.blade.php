<!-- resources/views/pugitosign/upload.blade.php -->

<form method="POST" action="/pugitosign/document/create" enctype="multipart/form-data">
    @csrf
    <input type="file" name="document" required>
    <button type="submit">Upload PDF</button>
</form>