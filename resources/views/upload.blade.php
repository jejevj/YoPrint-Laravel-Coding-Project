@extends('layouts.app')

@section('title', 'Upload CSV File')
@section('content')
    <div class="py-8 px-4">
        <!-- Page Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-foreground mb-2">YoPrint Laravel Coding Project</h1>
            <h2 class="text-xl font-semibold text-foreground mb-2">File Management</h2>
            <p class="text-muted-foreground mb-2">View and manage your uploaded csv files</p>
        </div>

        <!-- Success/Error Messages -->
        <div id="messageContainer" class="mb-4 hidden">
            <div id="messageAlert" class="p-4 rounded-lg"></div>
        </div>

        <!-- File Upload Drop Zone -->
        <div class="mb-6">
            <div id="dropZone"
                class="relative border-2 border-dashed border-input rounded-lg p-8 text-center cursor-pointer transition-all hover:border-primary hover:bg-muted/30"
                data-kt-dropzone="true">
                <!-- Hidden File Input -->
                <input type="file" id="fileInput" class="hidden" accept=".csv" />

                <!-- Drop Zone Content -->
                <div id="dropZoneContent" class="pointer-events-none">
                    <div class="flex flex-col items-center justify-center space-y-4">
                        <!-- Icon -->
                        <div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center">
                            <i class="ki-filled ki-cloud-upload text-3xl text-primary"></i>
                        </div>
                        <!-- Text -->
                        <div>
                            <p class="text-base font-medium text-foreground mb-1">
                                Drop files here or click to upload
                            </p>
                            <p class="text-sm text-muted-foreground mb-4">
                                Supports CSV files
                            </p>
                        </div>
                        <!-- Upload Button -->
                        <button type="button" id="selectFilesBtn" class="kt-btn kt-btn-primary pointer-events-auto">
                            <i class="ki-filled ki-file-up me-2"></i>
                            Select Files
                        </button>
                    </div>
                </div>

                <!-- Selected Files Display -->
                <div id="selectedFiles" class="hidden mt-4 space-y-2">
                    <p class="text-sm font-medium text-foreground mb-2">Selected Files:</p>
                    <div id="fileList" class="space-y-2 mb-4"></div>
                    <!-- Upload Button -->
                    <div class="flex gap-2 justify-center">
                        <button type="button" id="uploadBtn" class="kt-btn kt-btn-primary" disabled>
                            <i class="ki-filled ki-file-up me-2"></i>
                            <span id="uploadBtnText">Upload Files</span>
                        </button>
                        <button type="button" id="clearFilesBtn" class="kt-btn kt-btn-secondary">
                            <i class="ki-filled ki-cross me-2"></i>
                            Clear All
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Container -->
        <div class="bg-background border border-border rounded-lg shadow-sm overflow-hidden mt-5">
            <div class="overflow-x-auto">
                <div class="grid w-full space-y-5">
                    <div class="kt-card">
                        <div class="kt-card-table" data-kt-datatable="true" data-kt-datatable-page-size="10"
                            data-kt-datatable-state-save="true">
                            <div class="kt-table-wrapper kt-scrollable">
                                <table class="kt-table" data-kt-datatable-table="true" id="uploadsTable">
                                    <thead>
                                        <tr>
                                            <th scope="col" data-kt-datatable-column="created_at">
                                                <span class="kt-table-col">
                                                    <span class="kt-table-col-label">Time</span>
                                                    <span class="kt-table-col-sort"></span>
                                                </span>
                                            </th>
                                            <th scope="col" data-kt-datatable-column="file_name">
                                                <span class="kt-table-col">
                                                    <span class="kt-table-col-label">File Name</span>
                                                    <span class="kt-table-col-sort"></span>
                                                </span>
                                            </th>
                                            <th scope="col" data-kt-datatable-column="status">
                                                <span class="kt-table-col">
                                                    <span class="kt-table-col-label">Status</span>
                                                    <span class="kt-table-col-sort"></span>
                                                </span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($uploads as $upload)
                                            <tr class="upload-id-{{ $upload->id }}"> <!-- Make sure this line is correct -->

                                                <td>{{ \Carbon\Carbon::parse($upload->created_at)->format('y-m-d h:i a') }}
                                                    ({{ \Carbon\Carbon::parse($upload->created_at)->diffForHumans() }}) </td>
                                                <td>{{ $upload->file_name }}</td>
                                                <td id="upload-status-{{ $upload->id }}">
                                                    <span id="status-badge-{{ $upload->id }}">
                                                        @if($upload->status === 'completed')
                                                            <span class="kt-badge kt-badge-success">Completed</span>
                                                        @elseif($upload->status === 'processing')
                                                            <span class="kt-badge kt-badge-primary">Processing</span>
                                                        @elseif($upload->status === 'failed')
                                                            <span class="kt-badge kt-badge-destructive">Failed</span>
                                                        @else
                                                            <span class="kt-badge kt-badge-warning">Pending</span>
                                                        @endif
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach


                                    </tbody>
                                </table>
                            </div>
                            <!--begin:pagination-->
                            <div class="kt-datatable-toolbar">
                                <div class="kt-datatable-length">
                                    Show<select class="kt-select kt-select-sm w-16" name="perpage"
                                        data-kt-datatable-size="true"></select>per page
                                </div>
                                <div class="kt-datatable-info">
                                    <span data-kt-datatable-info="true"></span>
                                    <div class="kt-datatable-pagination" data-kt-datatable-pagination="true"></div>
                                </div>
                            </div>
                            <!--end:pagination-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dropZone = document.getElementById('dropZone');
            const fileInput = document.getElementById('fileInput');
            const dropZoneContent = document.getElementById('dropZoneContent');
            const selectedFiles = document.getElementById('selectedFiles');
            const fileList = document.getElementById('fileList');
            const selectFilesBtn = document.getElementById('selectFilesBtn');
            const uploadBtn = document.getElementById('uploadBtn');
            const clearFilesBtn = document.getElementById('clearFilesBtn');
            const messageContainer = document.getElementById('messageContainer');
            const messageAlert = document.getElementById('messageAlert');
            const uploadBtnText = document.getElementById('uploadBtnText');
            let selectedFilesArray = [];

            // Get CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

            if (!csrfToken) {
                console.error('CSRF token not found');
            }

            // Select Files Button - opens file explorer
            selectFilesBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                fileInput.click();
            });

            // Click to open file explorer (on drop zone)
            dropZone.addEventListener('click', function (e) {
                if (!e.target.closest('.remove-file') &&
                    !e.target.closest('button') &&
                    !e.target.closest('#fileList')) {
                    fileInput.click();
                }
            });

            // Handle file selection from input
            fileInput.addEventListener('change', function (e) {
                handleFiles(e.target.files);
            });

            // Drag and drop events
            dropZone.addEventListener('dragover', function (e) {
                e.preventDefault();
                e.stopPropagation();
                dropZone.classList.add('border-primary', 'bg-primary/5');
            });

            dropZone.addEventListener('dragleave', function (e) {
                e.preventDefault();
                e.stopPropagation();
                dropZone.classList.remove('border-primary', 'bg-primary/5');
            });

            dropZone.addEventListener('drop', function (e) {
                e.preventDefault();
                e.stopPropagation();
                dropZone.classList.remove('border-primary', 'bg-primary/5');

                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    handleFiles(files);
                }
            });

            // Handle files
            function handleFiles(files) {
                // Only allow one file to be selected
                if (files.length > 1) {
                    showMessage('You can only upload one file at a time.', 'error');
                    return;
                }

                // Clear the selectedFilesArray to store only the current file
                selectedFilesArray = [];

                Array.from(files).forEach(file => {
                    // Only allow CSV files
                    if (!file.name.toLowerCase().endsWith('.csv')) {
                        showMessage('Please select only CSV files.', 'error');
                        return;
                    }

                    selectedFilesArray.push(file);
                });

                updateFileDisplay();
            }

            // Update file display
            function updateFileDisplay() {
                if (selectedFilesArray.length === 0) {
                    selectedFiles.classList.add('hidden');
                    dropZoneContent.classList.remove('hidden');
                    uploadBtn.disabled = true;
                    return;
                }

                selectedFiles.classList.remove('hidden');
                dropZoneContent.classList.add('hidden');
                uploadBtn.disabled = false;

                fileList.innerHTML = '';

                selectedFilesArray.forEach((file, index) => {
                    const fileItem = document.createElement('div');
                    fileItem.className = 'flex items-center justify-between p-3 bg-muted rounded-lg';

                    const fileInfo = document.createElement('div');
                    fileInfo.className = 'flex items-center space-x-3 flex-1 min-w-0';

                    const fileIcon = document.createElement('div');
                    fileIcon.className = 'flex-shrink-0 w-10 h-10 rounded bg-primary/10 flex items-center justify-center';
                    fileIcon.innerHTML = '<i class="ki-filled ki-document text-success"></i>';

                    const fileDetails = document.createElement('div');
                    fileDetails.className = 'flex-1 min-w-0';

                    const fileName = document.createElement('p');
                    fileName.className = 'text-sm font-medium text-foreground truncate';
                    fileName.textContent = file.name;

                    const fileSize = document.createElement('p');
                    fileSize.className = 'text-xs text-muted-foreground';
                    fileSize.textContent = formatFileSize(file.size);

                    fileDetails.appendChild(fileName);
                    fileDetails.appendChild(fileSize);

                    fileInfo.appendChild(fileIcon);
                    fileInfo.appendChild(fileDetails);

                    const removeBtn = document.createElement('button');
                    removeBtn.className = 'remove-file flex-shrink-0 ml-3 p-1.5 rounded hover:bg-background transition-colors';
                    removeBtn.innerHTML = '<i class="ki-filled ki-cross text-muted-foreground hover:text-foreground"></i>';
                    removeBtn.addEventListener('click', function (e) {
                        e.stopPropagation();
                        selectedFilesArray = [];
                        updateFileDisplay();
                    });

                    fileItem.appendChild(fileInfo);
                    fileItem.appendChild(removeBtn);
                    fileList.appendChild(fileItem);
                });
            }

            // Format file size
            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 102400; // 100 KB in bytes
                const sizes = ['Bytes', '100KB', '100MB', '100GB'];
                let i = 0;
                let size = bytes;

                while (size >= k && i < sizes.length - 1) {
                    size = size / k;
                    i++;
                }

                return Math.round(size * 100) / 100 + ' ' + sizes[i];
            }

            // Show message
            function showMessage(message, type = 'success') {
                messageContainer.classList.remove('hidden');
                messageAlert.className = `p-4 rounded-lg ${type === 'success'
                    ? 'bg-success/10 text-success border border-success/20'
                    : 'bg-danger/10 text-danger border border-danger/20'
                    }`;
                messageAlert.textContent = message;

                setTimeout(() => {
                    messageContainer.classList.add('hidden');
                }, 5000);
            }

            // Clear All Files Button
            clearFilesBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                selectedFilesArray = [];
                fileInput.value = '';
                updateFileDisplay();
            });

            // Upload Files Button
            uploadBtn.addEventListener('click', function (e) {
                e.stopPropagation();

                if (selectedFilesArray.length === 0) {
                    showMessage('Please select a file to upload', 'error');
                    return;
                }

                uploadFiles();
            });

            // Upload files function
            function uploadFiles() {
                if (selectedFilesArray.length === 0) return;

                const file = selectedFilesArray[0]; // Only upload one file at a time
                const formData = new FormData();
                formData.append('csv_file', file);
                formData.append('_token', csrfToken);

                // Disable upload button and show loading
                uploadBtn.disabled = true;
                uploadBtnText.innerHTML = '<i class="ki-filled ki-loading me-2"></i>Uploading...';

                fetch('{{ route("upload.handle") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken,
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showMessage(data.message, 'success');
                            selectedFilesArray = [];
                            fileInput.value = '';
                            updateFileDisplay();

                            // Reload page after 1 second to show new upload
                            setTimeout(() => {
                                window.location.reload();
                            }, 1000);
                        } else {
                            showMessage(data.message || 'Upload failed', 'error');
                            uploadBtn.disabled = false;
                            uploadBtnText.innerHTML = '<i class="ki-filled ki-cloud-upload me-2"></i>Upload Files';
                        }
                    })
                    .catch(error => {
                        console.error('Upload error:', error);
                        showMessage('Upload failed. Please try again.', 'error');
                        uploadBtn.disabled = false;
                        uploadBtnText.innerHTML = '<i class="ki-filled ki-cloud-upload me-2"></i>Upload Files';
                    });
            }
        });

    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function fetchUploadStatus(uploadId) {
                fetch(`/upload/status/${uploadId}`)
                    .then(response => response.json())
                    .then(data => {
                        const badgeElement = document.getElementById(`status-badge-${uploadId}`);
                        const status = data.status;

                        // Update the badge based on the status
                        if (status === 'completed') {
                            badgeElement.innerHTML = '<span class="kt-badge kt-badge-success">Completed</span>';
                        } else if (status === 'processing') {
                            badgeElement.innerHTML = '<span class="kt-badge kt-badge-primary">Processing</span>';
                        } else if (status === 'failed') {
                            badgeElement.innerHTML = '<span class="kt-badge kt-badge-destructive">Failed</span>';
                        } else {
                            badgeElement.innerHTML = '<span class="kt-badge kt-badge-warning">Pending</span>';
                        }
                    })
                    .catch(error => console.error('Error fetching upload status:', error));
            }

            // Poll every 3 seconds for all uploads
            setInterval(function () {
                document.querySelectorAll('[class^="upload-id-"]').forEach(row => {
                    // Extract the upload ID from the class name
                    const classList = row.classList;
                    const uploadIdClass = Array.from(classList).find(className => className.startsWith('upload-id-'));
                    const uploadId = uploadIdClass ? uploadIdClass.split('-')[2] : null; // Get the ID after 'upload-id-'
                    // Call your function to fetch the status for the given uploadId
                    if (uploadId) {
                        fetchUploadStatus(uploadId);
                    }
                });
            }, 2000); // Adjust the interval to suit your needs
        });
    </script>

@endsection