function toggleMenu(element) {
    const submenu = element.nextElementSibling;
    submenu.classList.toggle('open');

    const arrow = element.querySelector('.arrow');
    arrow.classList.toggle('rotate');
  }


  document.querySelector('input[type="file"]').addEventListener('change', function(e) {
    const fileName = e.target.files.length ? e.target.files[0].name : 'Файл не выбран';
    e.target.closest('.file-upload').querySelector('.file-name').textContent = fileName;
});


function autoResize(textarea) {
    textarea.style.height = 'auto'; // Сначала сбрасываем высоту
    textarea.style.height = (textarea.scrollHeight) + 'px'; // Устанавливаем новую высоту
}

