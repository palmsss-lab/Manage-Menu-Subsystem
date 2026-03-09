import './bootstrap';

//categories/index.blade js script
$(document).ready(function() {
    $('.delete-category').click(function() {
        const categoryId = $(this).data('id');
        const categoryName = $(this).data('name');
        const itemCount = $(this).data('item-count');
        
        let message = `Are you sure you want to delete "${categoryName}"?`;
        if (itemCount > 0) {
            message = `"${categoryName}" has ${itemCount} menu items. You cannot delete a category with existing items.`;
            alert(message);
            return;
        }
        
        if (confirm(message)) {
            $(`#delete-form-${categoryId}`).submit();
        }
    });
});

//create.blade js script
document.getElementById('imageInput').addEventListener('change', function(e) {
    const previewContainer = document.getElementById('imagePreviewContainer');
    const previewImg = document.getElementById('imagePreview');
    const file = e.target.files[0];
    
    if (file) {
        // Check file size (2MB limit)
        if (file.size > 2 * 1024 * 1024) {
            alert('File is too large. Maximum size is 2MB.');
            this.value = '';
            previewContainer.style.display = 'none';
            return;
        }
        
        // Check file type
        const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        if (!validTypes.includes(file.type)) {
            alert('Invalid file type. Please upload JPG, PNG, or GIF.');
            this.value = '';
            previewContainer.style.display = 'none';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewContainer.style.display = 'block';
        }
        reader.readAsDataURL(file);
    } else {
        previewContainer.style.display = 'none';
    }
});

function clearImage() {
    document.getElementById('imageInput').value = '';
    document.getElementById('imagePreviewContainer').style.display = 'none';
}

//edit.blade js script
document.getElementById('imageInput').addEventListener('change', function(e) {
    const previewContainer = document.getElementById('imagePreviewContainer');
    const previewImg = document.getElementById('imagePreview');
    const file = e.target.files[0];
    const removeCheckbox = document.getElementById('remove_image');
    
    if (file) {
        // Check file size (2MB limit)
        if (file.size > 2 * 1024 * 1024) {
            alert('File is too large. Maximum size is 2MB.');
            this.value = '';
            previewContainer.style.display = 'none';
            return;
        }
        
        // Check file type
        const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        if (!validTypes.includes(file.type)) {
            alert('Invalid file type. Please upload JPG, PNG, or GIF.');
            this.value = '';
            previewContainer.style.display = 'none';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewContainer.style.display = 'block';
            
            // Uncheck remove image if it was checked
            if (removeCheckbox) {
                removeCheckbox.checked = false;
            }
        }
        reader.readAsDataURL(file);
    } else {
        previewContainer.style.display = 'none';
    }
});

// Clear image function
function clearImage() {
    document.getElementById('imageInput').value = '';
    document.getElementById('imagePreviewContainer').style.display = 'none';
}

// Handle remove image checkbox
const removeCheckbox = document.getElementById('remove_image');
if (removeCheckbox) {
    removeCheckbox.addEventListener('change', function() {
        const imageInput = document.getElementById('imageInput');
        const previewContainer = document.getElementById('imagePreviewContainer');
        
        if (this.checked) {
            // Clear any selected file
            imageInput.value = '';
            previewContainer.style.display = 'none';
        }
    });
}
