# Image Compression Feature

The Layout Request application now includes automatic image compression for file uploads to handle large images efficiently. This feature was implemented to address issues with users uploading very large image files (10MB+) that could cause upload failures or performance issues.

## How It Works

### Automatic Processing

When users upload files through the request form, the system automatically:

1. **Checks file type**: Determines if the uploaded file is an image (JPEG, PNG, GIF, WebP)
2. **Evaluates file size**: If the image is larger than 2MB, compression is applied
3. **Resizes if needed**: Large images are resized to a maximum of 1920x1920 pixels while maintaining aspect ratio
4. **Compresses**: Applies optimal compression settings based on file type
5. **Falls back gracefully**: If compression fails, the original file is stored

### Compression Settings

- **Maximum file size before compression**: 2MB
- **Maximum image dimensions**: 1920x1920 pixels
- **JPEG quality**: 85% (good balance of quality vs file size)
- **PNG compression level**: 6 (moderate compression)
- **Validation limit**: 20MB (increased from 10MB to accommodate large files before compression)

### Supported Formats

- JPEG (.jpg, .jpeg)
- PNG (.png)
- GIF (.gif)
- WebP (.webp)

## Benefits

1. **Improved Upload Success**: Large images are automatically reduced in size
2. **Better Performance**: Smaller files load faster and use less storage
3. **Maintained Quality**: Compression settings preserve visual quality
4. **Backward Compatibility**: Non-image files are handled normally
5. **Graceful Degradation**: If compression fails, original files are still stored

## Technical Implementation

### Service Class

The compression logic is contained in `App\Services\ImageCompressionService`:

- **Location**: `app/Services/ImageCompressionService.php`
- **Key methods**:
  - `compressAndStore()`: Main method for compressing and storing files
  - `formatFileSize()`: Utility for human-readable file sizes

### Integration Points

The service is integrated into:

- `NewRequest::saveDraft()` - For draft file uploads
- `NewRequest::submitRequest()` - For final request submissions

### Logging

The system logs detailed information about:

- File upload attempts
- Original file sizes and types
- Compression results
- Success/failure status

### Example Log Output

```
[INFO] Processing file upload
Context: {
    "file_index": 0,
    "original_name": "IMG_9547.png",
    "original_size": 8606720,
    "original_size_formatted": "8.20 MB",
    "mime_type": "image/png"
}
```

## Testing

A test script is available at `test_compression.php` to verify compression functionality with actual image files.

### Running the Test

```bash
php test_compression.php
```

### Expected Results

For an 8.2MB PNG image (2778x1284 pixels):
- Compressed to: ~1.6MB
- Resized to: 1920x887 pixels
- Compression ratio: ~81%

## Troubleshooting

### Common Issues

1. **PHP Memory Limits**: Large images require sufficient memory
   - Recommended: `memory_limit = 256M` or higher

2. **Upload Timeouts**: Very large files may timeout
   - Recommended: `max_execution_time = 300` (5 minutes)

3. **File Size Limits**: Server must allow the initial upload
   - Recommended: `upload_max_filesize = 50M`
   - Recommended: `post_max_size = 50M`

### Error Handling

The system handles errors gracefully:
- Compression failures fall back to storing original files
- Detailed error logging for troubleshooting
- User-friendly error messages

## Configuration

### Adjusting Compression Settings

To modify compression settings, edit the constants in `ImageCompressionService.php`:

```php
const MAX_FILE_SIZE = 2 * 1024 * 1024;  // 2MB trigger threshold
const JPEG_QUALITY = 85;                // JPEG quality (0-100)
const PNG_COMPRESSION = 6;              // PNG compression (0-9)
const MAX_WIDTH = 1920;                 // Maximum width
const MAX_HEIGHT = 1920;                // Maximum height
```

### Validation Rules

File upload validation in `NewRequest.php`:

```php
'attachments.*' => 'nullable|file|max:20480', // 20MB max per file
```

## Performance Impact

- **Storage Savings**: Typical 70-85% reduction in file size
- **Upload Speed**: Faster uploads for end users after compression
- **Server Load**: Minimal - compression happens once during upload
- **Memory Usage**: Temporary increase during compression process