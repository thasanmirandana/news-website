    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.alert-dismissible').forEach(function(el) {
    setTimeout(function() {
        var a = bootstrap.Alert.getOrCreateInstance(el);
        if (a) a.close();
    }, 4000);
});

var imgInput = document.getElementById('imageInput');
if (imgInput) {
    imgInput.addEventListener('change', function() {
        var preview = document.getElementById('imagePreview');
        if (this.files && this.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(this.files[0]);
        }
    });
}
</script>
</body>
</html>
