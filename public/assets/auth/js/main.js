// sulg của danh mục sản phẩm///
// /////
function toSlug(str) {
    return str.toLowerCase()
        .normalize('NFD').replace(/[\u0300-\u036f]/g, '') // bỏ dấu tiếng Việt
        .replace(/[^a-z0-9\s-]/g, '')                     // bỏ ký tự đặc biệt
        .trim().replace(/\s+/g, '-');                     // thay khoảng trắng bằng dấu -
}

document.addEventListener('DOMContentLoaded', function () {
    const nameInputs = document.querySelectorAll('input[name="category_name"]');
    nameInputs.forEach(input => {
        input.addEventListener('input', function () {
            const slugInput = input.closest('.modal-body').querySelector('input[name="category_slug"]');
            if (slugInput) {
                slugInput.value = toSlug(this.value);
            }
        });
    });
});


//  js bài viết tổng quan và chi tiết
//




let quillEditor, quillEditEditor;
let currentEditor = null;
let currentEditorType = 'add';
let isResizing = false;
let currentResizeElement = null;

// JavaScript cho các chức năng tương tác
document.addEventListener('DOMContentLoaded', function() {
    // Khởi tạo Quill Editor cho form thêm bài viết
    quillEditor = new Quill('#post-content-editor', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'color': [] }, { 'background': [] }],
                [{ 'align': [] }],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                ['blockquote', 'code-block'],
                ['link'],
                ['clean']
            ]
        },
        placeholder: 'Nhập nội dung bài viết...'
    });
    
    // Khởi tạo Quill Editor cho form chỉnh sửa bài viết
    quillEditEditor = new Quill('#edit-post-content-editor', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'color': [] }, { 'background': [] }],
                [{ 'align': [] }],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                ['blockquote', 'code-block'],
                ['link'],
                ['clean']
            ]
        },
        placeholder: 'Nhập nội dung bài viết...'
    });
    
    // Thêm event listener cho xử lý ảnh
    setupImageHandlers(quillEditor);
    setupImageHandlers(quillEditEditor);
    
    // Thêm nội dung mặc định cho editor chỉnh sửa
    quillEditEditor.root.innerHTML = '<p>Nội dung chi tiết về cách chăm sóc sức khỏe mùa đông. Trong mùa đông, cơ thể chúng ta cần được chăm sóc đặc biệt để tránh các bệnh về đường hô hấp và duy trì sức khỏe tốt...</p>';
    
    // Thiết lập upload ảnh
    setupImageUpload();
    
    // ...existing code for form handling...
    
    // Đồng bộ nội dung từ Quill editor về textarea khi submit
    const addPostForm = document.getElementById('addPostForm');
    if (addPostForm) {
        addPostForm.addEventListener('submit', function(e) {
            document.getElementById('post-content').value = quillEditor.root.innerHTML;
        });
    }
    
    const editPostForm = document.getElementById('editPostForm');
    if (editPostForm) {
        editPostForm.addEventListener('submit', function(e) {
            document.getElementById('edit-post-content').value = quillEditEditor.root.innerHTML;
        });
    }
    
    // Xử lý checkbox chọn tất cả
    const selectAllCheckbox = document.getElementById('select-all');
    const postCheckboxes = document.querySelectorAll('input[type="checkbox"][id^="post-"]');
    
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            postCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
    }
    
    // Xử lý form thêm bài viết
    if (addPostForm) {
        addPostForm.addEventListener('submit', function(e) {
            e.preventDefault();
            document.getElementById('post-content').value = quillEditor.root.innerHTML;
            alert('Thêm bài viết thành công!');
            $('#addPostModal').modal('hide');
        });
    }
    
    // Xử lý form chỉnh sửa bài viết
    if (editPostForm) {
        editPostForm.addEventListener('submit', function(e) {
            e.preventDefault();
            document.getElementById('edit-post-content').value = quillEditEditor.root.innerHTML;
            alert('Cập nhật bài viết thành công!');
            $('#editPostModal').modal('hide');
        });
    }
    
    // Tự động tạo slug từ tiêu đề
    const postTitleInput = document.getElementById('post-title');
    if (postTitleInput) {
        postTitleInput.addEventListener('input', function() {
            const title = this.value;
            const slug = title.toLowerCase()
                .replace(/[àáạảãâầấậẩẫăằắặẳẵ]/g, 'a')
                .replace(/[èéẹẻẽêềếệểễ]/g, 'e')
                .replace(/[ìíịỉĩ]/g, 'i')
                .replace(/[òóọỏõôồốộổỗơờớợởỡ]/g, 'o')
                .replace(/[ùúụủũưừứựửữ]/g, 'u')
                .replace(/[ỳýỵỷỹ]/g, 'y')
                .replace(/đ/g, 'd')
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .trim('-');
            const slugInput = document.getElementById('post-slug');
            if (slugInput) {
                slugInput.value = slug;
            }
        });
    }
    
    // Xử lý sự kiện modal
    $('#imageUploadModal').on('hidden.bs.modal', function () {
        if ($('#addPostModal').hasClass('show') || $('#editPostModal').hasClass('show')) {
            $('body').addClass('modal-open');
        }
        resetImageUploadForm();
    });
    
    $('#addPostModal, #editPostModal').on('shown.bs.modal', function () {
        $('body').addClass('modal-open');
    });
});

// Thiết lập upload ảnh (FIX)
function setupImageUpload() {
    const uploadArea = document.querySelector('.upload-area');
    const imageFileInput = document.getElementById('image-file');
    
    if (!uploadArea || !imageFileInput) return;
    
    // Xóa tất cả event listeners cũ
    const newUploadArea = uploadArea.cloneNode(true);
    uploadArea.parentNode.replaceChild(newUploadArea, uploadArea);
    
    const newImageFileInput = newUploadArea.querySelector('#image-file');
    
    // Event listener cho file input
    newImageFileInput.addEventListener('change', function(e) {
        handleFileSelect(e.target.files);
    });
    
    // Drag & drop events
    newUploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        e.stopPropagation();
        this.style.backgroundColor = '#e7f3ff';
        this.style.borderColor = '#007bff';
        this.style.transform = 'scale(1.02)';
    });
    
    newUploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        e.stopPropagation();
        this.style.backgroundColor = '#f8f9fa';
        this.style.borderColor = '#ddd';
        this.style.transform = 'scale(1)';
    });
    
    newUploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        this.style.backgroundColor = '#f8f9fa';
        this.style.borderColor = '#ddd';
        this.style.transform = 'scale(1)';
        
        handleFileSelect(e.dataTransfer.files);
    });
    
    // Click to select file
    newUploadArea.addEventListener('click', function(e) {
        // Chỉ trigger khi click vào area, không phải các element con
        if (e.target === this || e.target.closest('.upload-area') === this) {
            newImageFileInput.click();
        }
    });
}

// Xử lý file được chọn
function handleFileSelect(files) {
    if (files.length === 0) return;
    
    const file = files[0];
    
    // Validate file type
    if (!file.type.startsWith('image/')) {
        alert('Vui lòng chọn file ảnh (JPG, PNG, GIF)');
        return;
    }
    
    // Validate file size (5MB)
    if (file.size > 5 * 1024 * 1024) {
        alert('Kích thước file quá lớn. Vui lòng chọn file nhỏ hơn 5MB.');
        return;
    }
    
    // Set file to input
    const imageFileInput = document.getElementById('image-file');
    if (imageFileInput) {
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        imageFileInput.files = dataTransfer.files;
    }
    
    // Preview image
    previewImage(file);
}

// Hàm thiết lập xử lý ảnh cho editor (IMPROVED)
function setupImageHandlers(editor) {
    // Click handler
    editor.root.addEventListener('click', function(e) {
        const target = e.target;
        
        if (target.tagName === 'IMG' || target.closest('.image-container')) {
            e.preventDefault();
            e.stopPropagation();
            
            const imageContainer = target.tagName === 'IMG' ? target.closest('.image-container') : target.closest('.image-container');
            if (imageContainer) {
                showImageControls(imageContainer, editor);
            }
        } else {
            hideAllImageControls();
        }
    });
    
    // Keyboard handler
    editor.root.addEventListener('keydown', function(e) {
        if (e.key === 'Delete' || e.key === 'Backspace') {
            const selectedImage = document.querySelector('.image-selected');
            if (selectedImage) {
                e.preventDefault();
                removeImageContainer(selectedImage, editor);
            }
        }
        
        if (e.key === 'Escape') {
            hideAllImageControls();
        }
    });
}

// Hiển thị controls cho ảnh (IMPROVED)
function showImageControls(imageContainer, editor) {
    hideAllImageControls();
    
    // Tạo wrapper để chứa tất cả controls
    const controlsWrapper = document.createElement('div');
    controlsWrapper.className = 'image-controls-wrapper';
    controlsWrapper.style.cssText = `
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        pointer-events: none;
        z-index: 1000;
    `;
    
    // Tạo action buttons
    const actionButtons = document.createElement('div');
    actionButtons.className = 'image-action-buttons';
    actionButtons.style.cssText = `
        position: absolute;
        top: -8px;
        right: -8px;
        background: rgba(0,0,0,0.8);
        border-radius: 6px;
        padding: 6px;
        display: flex;
        gap: 4px;
        pointer-events: all;
        box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        animation: fadeInScale 0.2s ease-out;
    `;
    
    // Nút chỉnh sửa
    const editBtn = document.createElement('button');
    editBtn.innerHTML = '<i class="anticon anticon-edit"></i>';
    editBtn.className = 'btn btn-sm btn-warning';
    editBtn.style.cssText = 'padding: 4px 8px; font-size: 12px; color: white; border: none; border-radius: 3px;';
    editBtn.title = 'Chỉnh sửa ảnh';
    editBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        editImageInPlace(imageContainer, editor);
    });
    
    // Nút xóa
    const deleteBtn = document.createElement('button');
    deleteBtn.innerHTML = '<i class="anticon anticon-delete"></i>';
    deleteBtn.className = 'btn btn-sm btn-danger';
    deleteBtn.style.cssText = 'padding: 4px 8px; font-size: 12px; color: white; border: none; border-radius: 3px;';
    deleteBtn.title = 'Xóa ảnh';
    deleteBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        if (confirm('Bạn có chắc chắn muốn xóa ảnh này?')) {
            removeImageContainer(imageContainer, editor);
        }
    });
    
    actionButtons.appendChild(editBtn);
    actionButtons.appendChild(deleteBtn);
    
    // Tạo resize handles
    const resizeHandles = ['nw', 'ne', 'sw', 'se'];
    resizeHandles.forEach(direction => {
        const handle = document.createElement('div');
        handle.className = `resize-handle resize-${direction}`;
        handle.style.cssText = `
            position: absolute;
            width: 10px;
            height: 10px;
            background: #007bff;
            border: 2px solid white;
            border-radius: 50%;
            cursor: ${direction}-resize;
            z-index: 1001;
            pointer-events: all;
            transition: all 0.2s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        `;
        
        // Vị trí handles
        switch(direction) {
            case 'nw':
                handle.style.top = '-5px';
                handle.style.left = '-5px';
                break;
            case 'ne':
                handle.style.top = '-5px';
                handle.style.right = '-5px';
                break;
            case 'sw':
                handle.style.bottom = '-5px';
                handle.style.left = '-5px';
                break;
            case 'se':
                handle.style.bottom = '-5px';
                handle.style.right = '-5px';
                break;
        }
        
        // Hover effect
        handle.addEventListener('mouseenter', function() {
            this.style.background = '#0056b3';
            this.style.transform = 'scale(1.2)';
        });
        
        handle.addEventListener('mouseleave', function() {
            this.style.background = '#007bff';
            this.style.transform = 'scale(1)';
        });
        
        // Resize functionality
        handle.addEventListener('mousedown', function(e) {
            e.preventDefault();
            e.stopPropagation();
            startResize(e, imageContainer, direction, editor);
        });
        
        controlsWrapper.appendChild(handle);
    });
    
    controlsWrapper.appendChild(actionButtons);
    
    // Setup container
    imageContainer.style.position = 'relative';
    imageContainer.style.display = 'inline-block';
    imageContainer.style.border = '2px solid #007bff';
    imageContainer.style.borderRadius = '8px';
    imageContainer.style.boxShadow = '0 0 0 2px rgba(0,123,255,0.25)';
    imageContainer.style.transition = 'all 0.3s ease';
    imageContainer.appendChild(controlsWrapper);
    
    // Add selected class
    imageContainer.classList.add('image-selected');
}

// Bắt đầu resize (IMPROVED)
function startResize(e, imageContainer, direction, editor) {
    isResizing = true;
    currentResizeElement = imageContainer;
    const img = imageContainer.querySelector('img');
    
    const startX = e.clientX;
    const startY = e.clientY;
    const startWidth = parseInt(window.getComputedStyle(img, null).getPropertyValue('width'));
    const startHeight = parseInt(window.getComputedStyle(img, null).getPropertyValue('height'));
    const aspectRatio = startWidth / startHeight;
    
    // Add resizing class
    document.body.classList.add('resizing');
    imageContainer.style.transition = 'none';
    
    function doResize(e) {
        if (!isResizing) return;
        
        const deltaX = e.clientX - startX;
        const deltaY = e.clientY - startY;
        let newWidth = startWidth;
        
        switch(direction) {
            case 'se':
                newWidth = startWidth + deltaX;
                break;
            case 'sw':
                newWidth = startWidth - deltaX;
                break;
            case 'ne':
                newWidth = startWidth + deltaX;
                break;
            case 'nw':
                newWidth = startWidth - deltaX;
                break;
        }
        
        // Maintain aspect ratio
        const newHeight = newWidth / aspectRatio;
        
        // Constraints
        newWidth = Math.max(50, Math.min(1000, newWidth));
        const constrainedHeight = Math.max(30, Math.min(800, newWidth / aspectRatio));
        
        // Apply new size
        img.style.width = newWidth + 'px';
        img.style.height = constrainedHeight + 'px';
        img.style.maxWidth = newWidth + 'px';
    }
    
    function stopResize() {
        isResizing = false;
        currentResizeElement = null;
        document.body.classList.remove('resizing');
        imageContainer.style.transition = 'all 0.3s ease';
        
        document.removeEventListener('mousemove', doResize);
        document.removeEventListener('mouseup', stopResize);
        
        // Update editor
        editor.update();
    }
    
    document.addEventListener('mousemove', doResize);
    document.addEventListener('mouseup', stopResize);
}

// Ẩn tất cả controls (IMPROVED)
function hideAllImageControls() {
    document.querySelectorAll('.image-controls-wrapper').forEach(wrapper => {
        wrapper.remove();
    });
    
    document.querySelectorAll('.image-selected').forEach(container => {
        container.classList.remove('image-selected');
        container.style.border = 'none';
        container.style.boxShadow = 'none';
    });
}

// Xóa container ảnh (IMPROVED)
function removeImageContainer(imageContainer, editor) {
    try {
        hideAllImageControls();
        
        // Animation before remove
        imageContainer.style.transition = 'all 0.3s ease';
        imageContainer.style.transform = 'scale(0.8)';
        imageContainer.style.opacity = '0';
        
        setTimeout(() => {
            if (imageContainer && imageContainer.parentNode) {
                imageContainer.remove();
            }
            editor.update();
            editor.focus();
        }, 300);
        
        console.log('Đã xóa ảnh thành công');
    } catch (error) {
        console.error('Lỗi khi xóa ảnh:', error);
    }
}

// Preview ảnh (IMPROVED)
function previewImage(file) {
    const reader = new FileReader();
    reader.onload = function(e) {
        const previewImg = document.getElementById('preview-img');
        const imagePreview = document.getElementById('image-preview');
        
        if (previewImg && imagePreview) {
            previewImg.src = e.target.result;
            imagePreview.style.display = 'block';
            
            // Animation
            previewImg.style.opacity = '0';
            previewImg.style.transform = 'scale(0.8)';
            
            setTimeout(() => {
                previewImg.style.transition = 'all 0.3s ease';
                previewImg.style.opacity = '1';
                previewImg.style.transform = 'scale(1)';
            }, 50);
            
            // Auto-fill alt text
            const altInput = document.getElementById('image-alt');
            if (altInput && !altInput.value.trim()) {
                const fileName = file.name.replace(/\.[^/.]+$/, "").replace(/[-_]/g, " ");
                altInput.value = fileName;
            }
            
            // Scroll to preview
            imagePreview.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    };
    
    reader.onerror = function() {
        alert('Có lỗi khi đọc file. Vui lòng thử lại.');
        document.getElementById('image-file').value = '';
    };
    
    reader.readAsDataURL(file);
}

// Reset form (IMPROVED)
function resetImageUploadForm() {
    const imageUploadForm = document.getElementById('imageUploadForm');
    const imagePreview = document.getElementById('image-preview');
    const uploadArea = document.querySelector('.upload-area');
    
    if (imageUploadForm) {
        imageUploadForm.reset();
    }
    
    if (imagePreview) {
        imagePreview.style.display = 'none';
    }
    
    if (uploadArea) {
        uploadArea.style.backgroundColor = '#f8f9fa';
        uploadArea.style.borderColor = '#ddd';
        uploadArea.style.transform = 'scale(1)';
    }
}

// Mở modal media
function openMediaModal(type) {
    currentEditorType = type;
    if (type === 'add') {
        currentEditor = quillEditor;
    } else {
        currentEditor = quillEditEditor;
    }
    
    $('body').addClass('modal-open');
    
    $('#imageUploadModal').modal({
        backdrop: 'static',
        keyboard: false
    });
    
    resetImageUploadForm();
    
    // Setup lại upload sau khi modal mở
    setTimeout(setupImageUpload, 300);
}

// Chèn ảnh vào editor (IMPROVED)
function insertImageToEditor() {
    const fileInput = document.getElementById('image-file');
    const altText = document.getElementById('image-alt').value;
    const titleText = document.getElementById('image-title').value;
    const caption = document.getElementById('image-caption').value;
    const size = document.getElementById('image-size').value;
    const align = document.getElementById('image-align').value;
    const imageLink = document.getElementById('image-link').value;
    const lightbox = document.getElementById('image-lightbox').checked;
    
    if (!fileInput.files[0]) {
        alert('Vui lòng chọn ảnh!');
        return;
    }
    
    const file = fileInput.files[0];
    const reader = new FileReader();
    
    reader.onload = function(e) {
        const imageUrl = e.target.result;
        const imageId = 'img-' + Date.now();
        
        // Size styles
        let sizeStyle = '';
        switch(size) {
            case 'thumbnail': sizeStyle = 'max-width: 150px;'; break;
            case 'small': sizeStyle = 'max-width: 300px;'; break;
            case 'medium': sizeStyle = 'max-width: 500px;'; break;
            case 'large': sizeStyle = 'max-width: 800px;'; break;
            case 'full': sizeStyle = 'max-width: 100%;'; break;
        }
        
        // Alignment
        let alignStyle = '';
        let containerClass = '';
        switch(align) {
            case 'left':
                alignStyle = 'float: left; margin: 0 20px 20px 0;';
                break;
            case 'right':
                alignStyle = 'float: right; margin: 0 0 20px 20px;';
                break;
            case 'center':
                containerClass = 'text-center';
                alignStyle = 'margin: 20px auto; display: block;';
                break;
            case 'none':
                alignStyle = 'margin: 20px 0;';
                break;
        }
        
        // Build HTML
        let imageHtml = `<div class="image-container ${containerClass}" id="${imageId}" style="margin: 20px 0; position: relative; display: inline-block; cursor: pointer; transition: all 0.3s ease;">`;
        
        if (imageLink || lightbox) {
            const linkUrl = lightbox ? imageUrl : imageLink;
            const linkAttributes = lightbox ? ' data-lightbox="gallery"' : ' target="_blank"';
            imageHtml += `<a href="${linkUrl}"${linkAttributes}>`;
        }
        
        imageHtml += `<img src="${imageUrl}" alt="${altText}"`;
        if (titleText) {
            imageHtml += ` title="${titleText}"`;
        }
        imageHtml += ` style="${sizeStyle} height: auto; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); ${alignStyle}" />`;
        
        if (imageLink || lightbox) {
            imageHtml += '</a>';
        }
        
        if (caption) {
            imageHtml += `<p style="font-style: italic; color: #666; margin-top: 10px; font-size: 14px; text-align: center;">${caption}</p>`;
        }
        
        imageHtml += '</div>';
        
        // Insert into editor
        if (currentEditor) {
            const range = currentEditor.getSelection();
            if (range) {
                currentEditor.clipboard.dangerouslyPasteHTML(range.index, imageHtml);
            } else {
                currentEditor.clipboard.dangerouslyPasteHTML(currentEditor.getLength(), imageHtml);
            }
            
            currentEditor.focus();
        }
        
        // Close modal
        resetImageUploadForm();
        $('#imageUploadModal').modal('hide');
        
        setTimeout(function() {
            if ($('.modal:visible').length > 0) {
                $('body').addClass('modal-open');
            }
        }, 300);
    };
    
    reader.readAsDataURL(file);
}

// Chỉnh sửa ảnh (giữ nguyên)
function editImageInPlace(imageContainer, editor) {
    const img = imageContainer.querySelector('img');
    if (!img) return;
    
    const currentAlt = img.getAttribute('alt') || '';
    const currentTitle = img.getAttribute('title') || '';
    const currentCaption = imageContainer.querySelector('p') ? imageContainer.querySelector('p').textContent : '';
    
    const editModal = document.createElement('div');
    editModal.className = 'image-edit-modal';
    editModal.style.cssText = `
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        z-index: 2000;
        min-width: 400px;
        animation: fadeInScale 0.3s ease-out;
    `;
    
    editModal.innerHTML = `
        <h6 style="margin-bottom: 15px;">Chỉnh sửa ảnh</h6>
        <div class="form-group">
            <label>Mô tả ảnh (Alt):</label>
            <input type="text" class="form-control form-control-sm" id="edit-alt" value="${currentAlt}">
        </div>
        <div class="form-group">
            <label>Tiêu đề ảnh:</label>
            <input type="text" class="form-control form-control-sm" id="edit-title" value="${currentTitle}">
        </div>
        <div class="form-group">
            <label>Chú thích:</label>
            <input type="text" class="form-control form-control-sm" id="edit-caption" value="${currentCaption}">
        </div>
        <div class="d-flex justify-content-end gap-2" style="margin-top: 15px;">
            <button type="button" class="btn btn-sm btn-secondary" id="cancel-edit">Hủy</button>
            <button type="button" class="btn btn-sm btn-primary" id="save-edit">Lưu</button>
        </div>
    `;
    
    const backdrop = document.createElement('div');
    backdrop.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 1999;
        animation: fadeIn 0.3s ease;
    `;
    
    document.body.appendChild(backdrop);
    document.body.appendChild(editModal);
    
    editModal.querySelector('#cancel-edit').addEventListener('click', function() {
        document.body.removeChild(backdrop);
        document.body.removeChild(editModal);
    });
    
    editModal.querySelector('#save-edit').addEventListener('click', function() {
        const newAlt = editModal.querySelector('#edit-alt').value;
        const newTitle = editModal.querySelector('#edit-title').value;
        const newCaption = editModal.querySelector('#edit-caption').value;
        
        img.setAttribute('alt', newAlt);
        if (newTitle) {
            img.setAttribute('title', newTitle);
        } else {
            img.removeAttribute('title');
        }
        
        let captionElement = imageContainer.querySelector('p');
        if (newCaption) {
            if (!captionElement) {
                captionElement = document.createElement('p');
                captionElement.style.cssText = 'font-style: italic; color: #666; margin-top: 10px; font-size: 14px; text-align: center;';
                imageContainer.appendChild(captionElement);
            }
            captionElement.textContent = newCaption;
        } else if (captionElement) {
            captionElement.remove();
        }
        
        editor.update();
        
        document.body.removeChild(backdrop);
        document.body.removeChild(editModal);
    });
    
    editModal.querySelector('#edit-alt').focus();
}

// Các hàm khác giữ nguyên
function deletePost(postId) {
    if (confirm('Bạn có chắc chắn muốn xóa bài viết này?')) {
        alert('Xóa bài viết thành công!');
        location.reload();
    }
}

function filterPosts() {
    const category = document.getElementById('filter-category')?.value;
    const status = document.getElementById('filter-status')?.value;
    const date = document.getElementById('filter-date')?.value;
    const search = document.getElementById('search-post')?.value;
    
    console.log('Lọc bài viết:', { category, status, date, search });
}

const filterCategory = document.getElementById('filter-category');
const filterStatus = document.getElementById('filter-status');
const filterDate = document.getElementById('filter-date');
const searchPost = document.getElementById('search-post');

if (filterCategory) filterCategory.addEventListener('change', filterPosts);
if (filterStatus) filterStatus.addEventListener('change', filterPosts);
if (filterDate) filterDate.addEventListener('change', filterPosts);
if (searchPost) searchPost.addEventListener('input', filterPosts);
// kết thúc tổng quan bài viết