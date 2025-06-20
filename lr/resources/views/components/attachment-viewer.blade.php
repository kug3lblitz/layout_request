@props(['attachments' => []])

<div class="mt-4">
    @if (!empty($attachments))
        <div class="space-y-4">
            <h4 class="text-lg font-medium text-gray-900 flex items-center">
                <svg class="w-5 h-5 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                </svg>
                Attachments ({{ count($attachments) }})
            </h4>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($attachments as $index => $attachment)
                    @php
                        $extension = strtolower(pathinfo($attachment, PATHINFO_EXTENSION));
                        $filename = basename($attachment);
                        $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']);
                        $isPdf = $extension === 'pdf';
                        $isDocument = in_array($extension, ['doc', 'docx', 'xls', 'xlsx', 'txt', 'csv']);
                        
                        // Get file size if possible - handle different path formats
                        $filePath = public_path('storage/' . $attachment);
                        $fileSize = file_exists($filePath) ? filesize($filePath) : null;
                        $fileSizeFormatted = $fileSize ? \App\Services\ImageCompressionService::formatFileSize($fileSize) : 'Unknown size';
                        
                        // Check if file actually exists for display purposes
                        $fileExists = Storage::disk('public')->exists($attachment);
                        $imageUrl = $fileExists ? Storage::url($attachment) : null;
                    @endphp
                    
                    <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition-shadow overflow-hidden">
                        <!-- File Preview/Icon -->
                        <div class="aspect-square bg-gray-50 flex items-center justify-center relative group">
                            @if ($isImage && $fileExists)
                                <!-- Image Preview -->
                                <img src="{{ $imageUrl }}" 
                                     alt="{{ $filename }}" 
                                     class="w-full h-full object-cover cursor-pointer"
                                     onclick="openImageModal('{{ $imageUrl }}', '{{ $filename }}')"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <!-- Fallback when image fails to load -->
                                <div class="w-16 h-16 bg-red-100 rounded-lg flex items-center justify-center" style="display:none;">
                                    <svg class="w-10 h-10 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-200 flex items-center justify-center">
                                    <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                    </svg>
                                </div>
                            @elseif ($isImage && !$fileExists)
                                <!-- Missing Image Icon -->
                                <div class="w-16 h-16 bg-red-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-10 h-10 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="absolute bottom-2 left-2 right-2 text-center">
                                    <span class="bg-red-100 text-red-700 text-xs px-2 py-1 rounded">Missing</span>
                                </div>
                            @elseif ($isPdf)
                                <!-- PDF Icon -->
                                <div class="w-16 h-16 bg-red-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-10 h-10 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            @elseif ($isDocument)
                                <!-- Document Icon -->
                                <div class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-10 h-10 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm6 10a1 1 0 01-1 1H7a1 1 0 110-2h2a1 1 0 011 1zm3-3a1 1 0 01-1 1H7a1 1 0 110-2h5a1 1 0 011 1zm0-3a1 1 0 01-1 1H7a1 1 0 110-2h5a1 1 0 011 1z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            @else
                                <!-- Generic File Icon -->
                                <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-10 h-10 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            @endif
                            
                            <!-- File Type Badge -->
                            <div class="absolute top-2 right-2 bg-black bg-opacity-75 text-white text-xs px-2 py-1 rounded">
                                {{ strtoupper($extension) }}
                            </div>
                        </div>
                        
                        <!-- File Info -->
                        <div class="p-3">
                            <h5 class="text-sm font-medium text-gray-900 truncate mb-1" title="{{ $filename }}">
                                {{ $filename }}
                            </h5>
                            <p class="text-xs text-gray-500 mb-3">{{ $fileSizeFormatted }}</p>
                            
                            <!-- Action Buttons -->
                            <div class="flex space-x-2">
                                @if ($fileExists)
                                    @if ($isImage)
                                        <button onclick="openImageModal('{{ $imageUrl }}', '{{ $filename }}')" 
                                                class="flex-1 bg-blue-500 hover:bg-blue-600 text-white text-xs py-2 px-3 rounded transition-colors">
                                            <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            View
                                        </button>
                                    @else
                                        <a href="{{ $imageUrl }}" 
                                           target="_blank" 
                                           class="flex-1 bg-blue-500 hover:bg-blue-600 text-white text-xs py-2 px-3 rounded transition-colors text-center">
                                            <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                            </svg>
                                            Open
                                        </a>
                                    @endif
                                    
                                    <a href="{{ $imageUrl }}" 
                                       download 
                                       class="flex-1 bg-gray-500 hover:bg-gray-600 text-white text-xs py-2 px-3 rounded transition-colors text-center">
                                        <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        Download
                                    </a>
                                @else
                                    <span class="flex-1 bg-gray-300 text-gray-500 text-xs py-2 px-3 rounded text-center cursor-not-allowed">
                                        File Missing
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="text-center py-8 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
            </svg>
            <p class="mt-2 text-sm text-gray-500">No attachments uploaded</p>
        </div>
    @endif
</div>

<!-- Image Modal -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 hidden z-50 flex items-center justify-center p-4">
    <div class="relative max-w-4xl max-h-full">
        <button onclick="closeImageModal()" class="absolute top-4 right-4 text-white hover:text-gray-300 z-10">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
        <img id="modalImage" src="" alt="" class="max-w-full max-h-full object-contain">
        <div class="absolute bottom-4 left-4 bg-black bg-opacity-75 text-white p-2 rounded">
            <p id="modalImageName" class="text-sm"></p>
        </div>
    </div>
</div>

<script>
function openImageModal(imageSrc, imageName) {
    const modal = document.getElementById('imageModal');
    const modalImage = document.getElementById('modalImage');
    const modalImageName = document.getElementById('modalImageName');
    
    modalImage.src = imageSrc;
    modalImage.alt = imageName;
    modalImageName.textContent = imageName;
    modal.classList.remove('hidden');
    
    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeImageModal();
        }
    });
    
    // Close modal on background click
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeImageModal();
        }
    });
}

function closeImageModal() {
    const modal = document.getElementById('imageModal');
    modal.classList.add('hidden');
    
    // Remove event listeners
    document.removeEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeImageModal();
        }
    });
}
</script>