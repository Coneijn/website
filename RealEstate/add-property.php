<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/models/Property.php';
require_once __DIR__ . '/models/PropertyType.php';
require_once __DIR__ . '/models/Feature.php';
require_once __DIR__ . '/models/User.php';

session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$propertyTypes = PropertyType::getAll();
$features = Feature::getAll(); // Get all available features

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $required = ['title', 'property_type_id', 'address', 'city', 'state', 'zip_code', 
                    'price', 'size', 'latitude', 'longitude'];
        
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                throw new Exception("Please fill in all required fields");
            }
        }

        // Handle file uploads
        $imageUrls = [];
        if (!empty($_FILES['images']['name'][0])) {
            foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
                if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                    $uploadDir = __DIR__ . '/../uploads/properties/';
                    if (!file_exists($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }
                    
                    $fileName = uniqid() . '_' . basename($_FILES['images']['name'][$key]);
                    $targetPath = $uploadDir . $fileName;
                    
                    if (move_uploaded_file($tmpName, $targetPath)) {
                        $imageUrls[] = 'uploads/properties/' . $fileName;
                    }
                }
            }
        }

        // Use first image as main image if no main image URL provided
        $mainImage = $_POST['main_image'] ?? ($imageUrls[0] ?? '');

        $propertyData = [
            'user_id' => $_SESSION['user']->id,
            'title' => trim($_POST['title']),
            'property_type_id' => (int)$_POST['property_type_id'],
            'address' => trim($_POST['address']),
            'city' => trim($_POST['city']),
            'state' => trim($_POST['state']),
            'zip_code' => trim($_POST['zip_code']),
            'latitude' => (float)$_POST['latitude'],
            'longitude' => (float)$_POST['longitude'],
            'price' => (float)$_POST['price'],
            'size' => (float)$_POST['size'],
            'bedrooms' => isset($_POST['bedrooms']) ? (int)$_POST['bedrooms'] : 0,
            'bathrooms' => isset($_POST['bathrooms']) ? (float)$_POST['bathrooms'] : 0,
            'description' => trim($_POST['description'] ?? ''),
            'image_url' => $mainImage,
            'features' => $_POST['features'] ?? [] // Array of feature IDs
        ];

        $propertyId = Property::create($propertyData);
        
        if ($propertyId) {
            // Save additional images
            if (!empty($imageUrls)) {
                Property::saveImages($propertyId, $imageUrls);
            }
            
            // Save selected features
            if (!empty($_POST['features'])) {
                Property::saveFeatures($propertyId, $_POST['features']);
            }
            
            $_SESSION['success'] = "Property added successfully!";
            header("Location: property.php?id=$propertyId");
            exit();
        } else {
            throw new Exception("Failed to create property");
        }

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
    <title>Add New Property | Real Estate Platform</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <style>
        #map-container {
            height: 400px;
            margin-bottom: 20px;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #ddd;
        }
        #map {
            height: 100%;
            width: 100%;
        }
        .address-warning {
            background-color: #fff3cd;
            color: #856404;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            border-left: 4px solid #ffeeba;
        }
        body{
            padding-left:20px;
            padding-right:20px;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <main class="container">
        <div class="form-wrapper">
            <h1>Add New Property</h1>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <div class="address-warning">
                <strong><i class="fas fa-exclamation-triangle"></i> Important:</strong> 
                The property address cannot be changed after submission. Please verify the 
                address and location marker are correct before submitting.
            </div>
            
            <form id="property-form" method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <!-- Basic Info Column -->
                    <div class="form-column">
                        <div class="form-group">
                            <label for="property-title">Title*</label>
                            <input type="text" id="property-title" name="title" required 
                                   value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="property-type">Property Type*</label>
                            <select id="property-type" name="property_type_id" required>
                                <option value="">Select...</option>
                                <?php foreach ($propertyTypes as $type): ?>
                                    <option value="<?= $type['id'] ?>" 
                                        <?= (isset($_POST['property_type_id']) && $_POST['property_type_id'] == $type['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($type['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="property-price">Price (USD)*</label>
                            <input type="number" id="property-price" name="price" min="0" step="0.01" required
                                   value="<?= htmlspecialchars($_POST['price'] ?? '') ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="property-size">Size (sqft)*</label>
                            <input type="number" id="property-size" name="size" min="1" required
                                   value="<?= htmlspecialchars($_POST['size'] ?? '') ?>">
                        </div>
                    </div>
                    
                    <!-- Location Column -->
                    <div class="form-column">
                        <div class="form-group">
                            <label for="property-address">Address*</label>
                            <input type="text" id="property-address" name="address" required
                                   value="<?= htmlspecialchars($_POST['address'] ?? '') ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="property-city">City*</label>
                            <input type="text" id="property-city" name="city" required
                                   value="<?= htmlspecialchars($_POST['city'] ?? '') ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="property-state">State*</label>
                            <input type="text" id="property-state" name="state" required
                                   value="<?= htmlspecialchars($_POST['state'] ?? '') ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="property-zip_code">Zip Code*</label>
                            <input type="text" id="property-zip_code" name="zip_code" required
                                   value="<?= htmlspecialchars($_POST['zip_code'] ?? '') ?>">
                        </div>
                        <!-- Features Section -->
                <div class="form-group">
                    <label>Property Features</label>
                    <div class="features-container">
                        <?php foreach ($features as $feature): ?>
                            <div class="feature-option">
                                <input type="checkbox" id="feature-<?= $feature['id'] ?>" 
                                       name="features[]" value="<?= $feature['id'] ?>">
                                <label for="feature-<?= $feature['id'] ?>">
                                    <?php if ($feature['icon']): ?>
                                        <i class="fas <?= $feature['icon'] ?>"></i>
                                    <?php endif; ?>
                                    <?= htmlspecialchars($feature['name']) ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                        <!-- Hidden fields for coordinates -->
                        <input type="hidden" id="property-latitude" name="latitude" 
                               value="<?= htmlspecialchars($_POST['latitude'] ?? '') ?>">
                        <input type="hidden" id="property-longitude" name="longitude" 
                               value="<?= htmlspecialchars($_POST['longitude'] ?? '') ?>">
                    </div>
                    
                       <!-- Main Image URL -->
                <div class="form-group">
                    <label for="main_image">Main Image URL*</label>
                    <input type="url" id="main_image" name="main_image" required
                           value="<?= htmlspecialchars($_POST['main_image'] ?? '') ?>"
                           placeholder="https://example.com/main-image.jpg">
                </div>
                
                <!-- Additional Images -->
                <div class="form-group">
                    <label>Additional Image URLs</label>
                    <button type="button" class="add-image-btn" id="add-image-btn">
                        <i class="fas fa-plus"></i> Add Image URL
                    </button>
                    
                    <div class="image-url-container" id="image-url-container">
                        <!-- Dynamic inputs will be added here -->
                    </div>
                    
                    <div class="image-preview-container" id="image-previews">
                        <!-- Preview images will appear here -->
                    </div>
                </div>
                        
                        <div class="form-group">
                            <label for="property-description">Description</label>
                            <textarea id="property-description" name="description" rows="6"><?= 
                                htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
                
                <!-- Map Container -->
                <div class="form-group">
                    <label>Property Location*</label>
                    <div id="map-container">
                        <div id="map"></div>
                    </div>
                    <small class="form-hint">Click on the map to set the exact property location</small>
                </div>
                
                <div class="form-actions">
                    <a href="user.php" class="action-button secondary">Cancel</a>
                    <button type="submit" class="action-button">Save Property</button>
                </div>
            </form>
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize map
            const map = L.map('map').setView([39.8283, -98.5795], 4); // Default to US center
            
            // Add tile layer
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            
            // Add marker
            let marker = null;
            const latitudeInput = document.getElementById('property-latitude');
            const longitudeInput = document.getElementById('property-longitude');
            const zipCodeInput = document.getElementById('property-zip_code');
            
            // Set initial marker if coordinates exist
            if (latitudeInput.value && longitudeInput.value) {
                marker = L.marker([latitudeInput.value, longitudeInput.value]).addTo(map);
                map.setView([latitudeInput.value, longitudeInput.value], 15);
            }
            
            // Handle map clicks
            map.on('click', function(e) {
                const { lat, lng } = e.latlng;
                
                // Update or create marker
                if (marker) {
                    marker.setLatLng([lat, lng]);
                } else {
                    marker = L.marker([lat, lng]).addTo(map);
                }
                
                // Update hidden inputs
                latitudeInput.value = lat;
                longitudeInput.value = lng;
                
                // Zoom to the location
                map.setView([lat, lng], 15);
            });
            
            // Geocode when zip code changes
            zipCodeInput.addEventListener('change', function() {
                const zipCode = this.value.trim();
                if (zipCode.length === 5 && /^\d+$/.test(zipCode)) {
                    fetch(`https://nominatim.openstreetmap.org/search?postalcode=${zipCode}&country=US&format=json`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.length > 0) {
                                const { lat, lon } = data[0];
                                map.setView([lat, lon], 12);
                                
                                if (marker) {
                                    marker.setLatLng([lat, lon]);
                                } else {
                                    marker = L.marker([lat, lon]).addTo(map);
                                }
                                
                                latitudeInput.value = lat;
                                longitudeInput.value = lon;
                            }
                        })
                        .catch(error => console.error('Geocoding error:', error));
                }
            });
            
            // Form validation
            document.getElementById('property-form').addEventListener('submit', function(e) {
                if (!latitudeInput.value || !longitudeInput.value) {
                    e.preventDefault();
                    alert('Please select a location on the map by clicking on it');
                }
            });
        });
         document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('image-url-container');
            const addBtn = document.getElementById('add-image-btn');
            const previewContainer = document.getElementById('image-previews');
            let imageCount = 0;
            
            // Add new image URL input
            addBtn.addEventListener('click', function() {
                const div = document.createElement('div');
                div.className = 'image-url-input';
                div.innerHTML = `
                    <input type="url" name="additional_images[]" 
                           placeholder="https://example.com/image-${imageCount + 1}.jpg"
                           class="image-url">
                    <button type="button" class="remove-btn">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                container.appendChild(div);
                
                // Add event listener to update preview
                const input = div.querySelector('input');
                input.addEventListener('input', updatePreview);
                
                imageCount++;
            });
            
            // Update image previews
            function updatePreview() {
                previewContainer.innerHTML = '';
                
                // Main image preview
                const mainImage = document.getElementById('main_image').value;
                if (mainImage) {
                    addPreview(mainImage, true);
                }
                
                // Additional images preview
                const inputs = document.querySelectorAll('.image-url-input input');
                inputs.forEach(input => {
                    if (input.value) {
                        addPreview(input.value);
                    }
                });
            }
            
            function addPreview(url, isMain = false) {
                const preview = document.createElement('div');
                preview.className = 'image-preview';
                preview.innerHTML = `
                    <img src="${url}" style="width:auto; height:300px; " alt="Preview" onerror="this.style.display='none'">
                    ${isMain ? '<span class="main-badge">Main</span>' : ''}
                `;
                previewContainer.appendChild(preview);
            }
            
            // Remove image URL input
            container.addEventListener('click', function(e) {
                if (e.target.closest('.remove-btn')) {
                    e.target.closest('.image-url-input').remove();
                    updatePreview();
                }
            });
            
            // Initial preview update
            document.getElementById('main_image').addEventListener('input', updatePreview);
        });
    </script>
</body>
</html>