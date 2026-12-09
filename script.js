const pictureInput = document.getElementById('picture');
const previewImg = document.getElementById('preview');
const resetBtn = document.getElementById('resetBtn');

pictureInput.addEventListener('change', () => {
    const file = pictureInput.files[0];
    if (file) {
        previewImg.src = URL.createObjectURL(file);
        previewImg.classList.add('show');
    } else {
        previewImg.classList.remove('show');
    }
});

resetBtn.addEventListener('click', () => {
    previewImg.classList.remove('show');
});
