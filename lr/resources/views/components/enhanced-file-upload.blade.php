<div x-data="enhancedFileUpload()" class="space-y-4">
    <!-- File Input -->
    <div>
        <x-input-label for="attachments" :value="__('Attachments (Optional - select one or more files via selection dialogue, or click and drag to upload)')" />
        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-gray-400 transition-colors"
             x-bind:class="isDragOver ? 'border-blue-400 bg-blue-50' : ''"
             @dragover.prevent="isDragOver = true"
             @dragleave.prevent="isDragOver = false"
             @drop.prevent="handleDrop($event)">
            <div class="space-y-1 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <div class="flex text-sm text-gray-600">
                    <label for="attachments" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                        <span>Upload files</span>
                        <input id="attachments"
                               type="file"
                               multiple
                               class="sr-only"
                               wire:model="attachments"
                               @change="handleFileSelect($event)">
                    </label>
                    <p class="pl-1">or drag and drop</p>
                </div>
                <p class="text-xs text-gray-500">Images (PNG, JPG, GIF), PDFs, and text files up to 10MB each</p>
            </div>
        </div>
        <x-input-error :messages="$errors->get('attachments.*')" class="mt-2" />
    </div>

    <!-- Upload Progress -->
    <div x-show="uploadingFiles.length > 0" class="space-y-3">
        <h4 class="text-sm font-medium text-gray-900">Upload Progress</h4>
        <template x-for="file in uploadingFiles" :key="file.id">
            <div class="bg-gray-50 rounded-lg p-3 space-y-2">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <!-- File Icon -->
                        <div x-show="file.status === 'uploading'" class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-500 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div x-show="file.status === 'compressing'" class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-500 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                        </div>
                        <div x-show="file.status === 'complete'" class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div x-show="file.status === 'error'" class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </div>

                        <!-- File Info -->
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-900 truncate" x-text="file.name"></p>
                            <p class="text-xs text-gray-500">
                                <span x-text="formatFileSize(file.size)"></span>
                                <span x-show="file.compressedSize && file.compressedSize !== file.size">
                                    → <span x-text="formatFileSize(file.compressedSize)" class="text-green-600"></span>
                                    (<span x-text="Math.round((1 - file.compressedSize/file.size) * 100)" class="text-green-600"></span>% reduction)
                                </span>
                            </p>
                        </div>
                    </div>

                    <!-- Status Text -->
                    <div class="flex items-center space-x-2">
                        <span class="text-xs font-medium"
                              x-bind:class="{
                                  'text-blue-600': file.status === 'uploading',
                                  'text-yellow-600': file.status === 'compressing',
                                  'text-green-600': file.status === 'complete',
                                  'text-red-600': file.status === 'error'
                              }"
                              x-text="getStatusText(file.status)">
                        </span>

                        <!-- Remove Button -->
                        <button x-show="file.status === 'complete'"
                                @click="removeFile(file.id)"
                                class="text-red-500 hover:text-red-700 text-xs font-medium">
                            Remove
                        </button>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div x-show="file.status === 'uploading' || file.status === 'compressing'"
                     class="w-full bg-gray-200 rounded-full h-1.5">
                    <div class="h-1.5 rounded-full transition-all duration-300 ease-out"
                         x-bind:class="{
                             'bg-blue-500': file.status === 'uploading',
                             'bg-yellow-500': file.status === 'compressing'
                         }"
                         x-bind:style="`width: ${file.progress || 0}%`">
                    </div>
                </div>

                <!-- Error Message -->
                <div x-show="file.status === 'error'" class="text-xs text-red-600" x-text="file.error"></div>
            </div>
        </template>
    </div>

    <!-- Completed Attachments -->
    <div x-show="completedFiles.length > 0" class="space-y-3">
        <h4 class="text-sm font-medium text-gray-900">Attached Files</h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            <template x-for="file in completedFiles" :key="file.id">
                <div class="bg-white border border-gray-200 rounded-lg p-3 hover:shadow-md transition-shadow">
                    <div class="flex items-center space-x-3">
                        <!-- File Icon -->
                        <div class="flex-shrink-0">
                            <template x-if="isImage(file.name)">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </template>
                            <template x-if="!isImage(file.name)">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </template>
                        </div>

                        <!-- File Info -->
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-900 truncate" x-text="file.name"></p>
                            <p class="text-xs text-gray-500" x-text="formatFileSize(file.compressedSize || file.size)"></p>
                        </div>

                        <!-- Actions -->
                        <div class="flex-shrink-0">
                            <button @click="removeFile(file.id)"
                                    class="text-gray-400 hover:text-red-500 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>

<script>
function enhancedFileUpload() {
    return {
        isDragOver: false,
        uploadingFiles: [],
        completedFiles: [],
        fileCounter: 0,

        init() {
            // Listen for Livewire upload events
            this.$wire.on('fileUploadStarted', (data) => {
                this.handleUploadStarted(data);
            });

            this.$wire.on('fileUploadProgress', (data) => {
                this.updateProgress(data);
            });

            this.$wire.on('fileUploadCompleted', (data) => {
                this.handleUploadCompleted(data);
            });

            this.$wire.on('fileUploadError', (data) => {
                this.handleUploadError(data);
            });

            // Listen for compression events via Echo/WebSockets
            if (window.Echo) {
                window.Echo.channel('file-compression')
                    .listen('.compression.started', (e) => {
                        this.updateFileStatus(e.fileId, 'compressing', { progress: 0 });
                    })
                    .listen('.compression.progress', (e) => {
                        this.updateFileStatus(e.fileId, 'compressing', { progress: e.progress });
                    })
                    .listen('.compression.completed', (e) => {
                        this.updateFileStatus(e.fileId, 'complete', {
                            compressedSize: e.compressedSize,
                            path: e.path
                        });
                        this.moveToCompleted(e.fileId);
                    });
            }
        },

        handleDrop(event) {
            this.isDragOver = false;
            const files = Array.from(event.dataTransfer.files);
            this.processFiles(files);
        },

        handleFileSelect(event) {
            const files = Array.from(event.target.files);
            this.processFiles(files);
        },

        processFiles(files) {
            files.forEach(file => {
                // Validate file type and size before processing
                const validation = this.validateFile(file);
                if (!validation.valid) {
                    // Show error for invalid file
                    this.showFileError(file.name, validation.error);
                    return;
                }

                const fileId = ++this.fileCounter;
                const fileData = {
                    id: fileId,
                    name: file.name,
                    size: file.size,
                    status: 'uploading',
                    progress: 0,
                    error: null
                };

                this.uploadingFiles.push(fileData);

                // Simulate upload progress (in real implementation, this would come from Livewire)
                this.simulateUploadProgress(fileId);
            });
        },

        validateFile(file) {
            const maxSize = 10 * 1024 * 1024; // 10MB
            const allowedTypes = [
                // Images
                'image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/bmp', 'image/webp',
                // Documents
                'application/pdf',
                'text/plain', 'text/csv',
                // Office documents (if needed)
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/vnd.ms-excel',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            ];

            const allowedExtensions = [
                // Images
                'jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp',
                // Documents
                'pdf', 'txt', 'csv',
                // Office documents
                'doc', 'docx', 'xls', 'xlsx'
            ];

            const dangerousExtensions = [
                // Executable files
                'exe', 'bat', 'cmd', 'com', 'pif', 'scr', 'vbs', 'js', 'jar',
                // Script files
                'php', 'asp', 'aspx', 'jsp', 'py', 'rb', 'pl', 'sh', 'bash',
                // System files
                'dll', 'sys', 'ini', 'reg',
                // Archives that could contain executables
                'zip', 'rar', '7z', 'tar', 'gz'
            ];

            // Check file size
            if (file.size > maxSize) {
                return {
                    valid: false,
                    error: `File size exceeds 10MB limit (${this.formatFileSize(file.size)})`
                };
            }

            // Get file extension
            const extension = file.name.split('.').pop().toLowerCase();

            // Check for dangerous extensions
            if (dangerousExtensions.includes(extension)) {
                return {
                    valid: false,
                    error: `File type .${extension} is not allowed for security reasons`
                };
            }

            // Check allowed extensions
            if (!allowedExtensions.includes(extension)) {
                return {
                    valid: false,
                    error: `File type .${extension} is not supported. Allowed types: ${allowedExtensions.join(', ')}`
                };
            }

            // Check MIME type if available
            if (file.type && !allowedTypes.includes(file.type)) {
                return {
                    valid: false,
                    error: `File type ${file.type} is not allowed`
                };
            }

            // Additional security check for double extensions
            const nameParts = file.name.split('.');
            if (nameParts.length > 2) {
                for (let i = 0; i < nameParts.length - 1; i++) {
                    if (dangerousExtensions.includes(nameParts[i].toLowerCase())) {
                        return {
                            valid: false,
                            error: `File contains suspicious extension pattern`
                        };
                    }
                }
            }

            return { valid: true };
        },

        showFileError(fileName, error) {
            // Add error to a temporary display
            const errorId = ++this.fileCounter;
            const errorData = {
                id: errorId,
                name: fileName,
                status: 'error',
                error: error,
                progress: 0
            };

            this.uploadingFiles.push(errorData);

            // Remove error after 5 seconds
            setTimeout(() => {
                this.uploadingFiles = this.uploadingFiles.filter(f => f.id !== errorId);
            }, 5000);
        },

        simulateUploadProgress(fileId) {
            let progress = 0;
            const interval = setInterval(() => {
                progress += Math.random() * 30;
                if (progress >= 100) {
                    progress = 100;
                    clearInterval(interval);

                    // Start compression phase
                    setTimeout(() => {
                        this.updateFileStatus(fileId, 'compressing', { progress: 0 });
                        this.simulateCompressionProgress(fileId);
                    }, 500);
                }

                this.updateFileStatus(fileId, 'uploading', { progress });
            }, 200);
        },

        simulateCompressionProgress(fileId) {
            let progress = 0;
            const interval = setInterval(() => {
                progress += Math.random() * 25;
                if (progress >= 100) {
                    progress = 100;
                    clearInterval(interval);

                    // Complete the process
                    setTimeout(() => {
                        const file = this.uploadingFiles.find(f => f.id === fileId);
                        if (file) {
                            file.compressedSize = Math.floor(file.size * (0.3 + Math.random() * 0.4)); // 30-70% of original
                        }
                        this.updateFileStatus(fileId, 'complete');
                        this.moveToCompleted(fileId);
                    }, 500);
                }

                this.updateFileStatus(fileId, 'compressing', { progress });
            }, 300);
        },

        updateFileStatus(fileId, status, data = {}) {
            const file = this.uploadingFiles.find(f => f.id === fileId);
            if (file) {
                file.status = status;
                Object.assign(file, data);
            }
        },

        moveToCompleted(fileId) {
            const fileIndex = this.uploadingFiles.findIndex(f => f.id === fileId);
            if (fileIndex !== -1) {
                const file = this.uploadingFiles.splice(fileIndex, 1)[0];
                this.completedFiles.push(file);
            }
        },

        removeFile(fileId) {
            // Remove from uploading files
            const uploadingIndex = this.uploadingFiles.findIndex(f => f.id === fileId);
            if (uploadingIndex !== -1) {
                this.uploadingFiles.splice(uploadingIndex, 1);
            }

            // Remove from completed files
            const completedIndex = this.completedFiles.findIndex(f => f.id === fileId);
            if (completedIndex !== -1) {
                this.completedFiles.splice(completedIndex, 1);
            }

            // Notify Livewire component to remove the file
            this.$wire.call('removeAttachment', fileId);
        },

        getStatusText(status) {
            const statusMap = {
                'uploading': 'Uploading...',
                'compressing': 'Compressing...',
                'complete': 'Complete',
                'error': 'Error'
            };
            return statusMap[status] || status;
        },

        formatFileSize(bytes) {
            if (!bytes) return '0 B';
            const k = 1024;
            const sizes = ['B', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
        },

        isImage(filename) {
            const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
            const extension = filename.split('.').pop().toLowerCase();
            return imageExtensions.includes(extension);
        }
    }
}
</script>
