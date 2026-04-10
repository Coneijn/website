<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/models/Property.php';
require_once __DIR__ . '/models/User.php';

session_start();

// Check if user is logged in and property ID is provided
if (!isset($_SESSION['user']) || !isset($_GET['property_id'])) {
    header('Location: login.php');
    exit();
}

$propertyId = (int)$_GET['property_id'];

// Verify the property belongs to the current user
$property = Property::getById($propertyId);
if (!$property || $property['user_id'] != $_SESSION['user']->id) {
    header('Location: properties.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validate and process image URLs
        $imageUrls = [];
        
        if (!empty($_POST['image_urls'])) {
            foreach ($_POST['image_urls'] as $url) {
                $url = trim($url);
                if (!empty($url)) {
                    if (!filter_var($url, FILTER_VALIDATE_URL)) {
                        throw new Exception("Invalid image URL: " . htmlspecialchars($url));
                    }
                    $imageUrls[] = $url;
                }
            }
        }

        if (empty($imageUrls)) {
            throw new Exception("Please enter at least one valid image URL");
        }

        // Save new images
        Property::saveImages($propertyId, $imageUrls);
        
        $_SESSION['success'] = "Photos added successfully!";
        header("Location: property.php?id=$propertyId");
        exit();

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Photos | Real Estate Platform</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .image-preview-container {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 20px;
        }
        .image-preview {
            position: relative;
            width: 150px;
            height: 150px;
            border: 1px solid #ddd;
            border-radius: 4px;
            overflow: hidden;
        }
        .image-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .url-input-group {
            margin-bottom: 15px;
        }
        .url-input-wrapper {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }
        .url-input-wrapper input {
            flex: 1;
            padding: 8px 12px;
        }
        .add-url-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 8px 12px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .add-url-btn:hover {
            background-color: #2980b9;
        }
        .remove-url-btn {
            background: none;
            border: none;
            color: #e74c3c;
            cursor: pointer;
            padding: 8px;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <main class="container">
        <div class="form-wrapper">
            <h1>Add Photos to Property</h1>
            <p>Adding photos to: <strong><?= htmlspecialchars($property['title']) ?></strong></p>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>
            
            <form method="POST">
                <div class="url-input-group">
                    <label>Image URLs</label>
                    <div id="url-inputs-container">
                        <div class="url-input-wrapper">
                            <input type="url" name="image_urls[]" placeholder="https://example.com/image1.jpg" class="image-url">
                            <button type="button" class="remove-url-btn" style="display:none;">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <button type="button" id="add-url-btn" class="add-url-btn">
                        <i class="fas fa-plus"></i> Add Another URL
                    </button>
                    <small class="form-hint">Enter full image URLs (must start with http:// or https://)</small>
                </div>
                
                <div class="image-preview-container" id="image-previews">
                    <!-- Preview images will appear here -->
                </div>
                
                <div class="form-actions">
                    <a href="property.php?id=<?= $propertyId ?>" class="action-button secondary">Cancel</a>
                    <button type="submit" class="action-button">Add Photos</button>
                </div>
            </form>
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('url-inputs-container');
            const addBtn = document.getElementById('add-url-btn');
            const previewContainer = document.getElementById('image-previews');
            
            // Add new URL input
            addBtn.addEventListener('click', function() {
                const wrapper = document.createElement('div');
                wrapper.className = 'url-input-wrapper';
                wrapper.innerHTML = `
                    <input type="url" name="image_urls[]" placeholder="https://example.com/image.jpg" class="image-url">
                    <button type="button" class="remove-url-btn">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                container.appendChild(wrapper);
                
                // Add event listener to update preview
                const input = wrapper.querySelector('input');
                input.addEventListener('input', updatePreview);
                
                // Show remove button on all inputs except first
                updateRemoveButtons();
            });
            
            // Update image previews
            function updatePreview() {
                previewContainer.innerHTML = '';
                
                const inputs = document.querySelectorAll('.image-url');
                inputs.forEach(input => {
                    if (input.value) {
                        const preview = document.createElement('div');
                        preview.className = 'image-preview';
                        preview.innerHTML = `<img src="${input.value}" alt="Preview" onerror="this.style.display='none'">`;
                        previewContainer.appendChild(preview);
                    }
                });
            }
            
            // Remove URL input
            container.addEventListener('click', function(e) {
                if (e.target.closest('.remove-url-btn')) {
                    e.target.closest('.url-input-wrapper').remove();
                    updatePreview();
                    updateRemoveButtons();
                }
            });
            
            // Show/hide remove buttons
            function updateRemoveButtons() {
                const wrappers = document.querySelectorAll('.url-input-wrapper');
                wrappers.forEach((wrapper, index) => {
                    const removeBtn = wrapper.querySelector('.remove-url-btn');
                    removeBtn.style.display = wrappers.length > 1 ? 'block' : 'none';
                });
            }
            
            // Initial event listeners
            document.querySelector('.image-url').addEventListener('input', updatePreview);
        });
    </script>
</body>
</html>