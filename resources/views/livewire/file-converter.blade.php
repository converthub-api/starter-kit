<div class="w-full max-w-4xl mx-auto" x-data="fileConverter()" x-init="init()">
    <!-- Steps Indicator -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <!-- Step 1: Select File -->
            <div class="flex items-center flex-1">
                <div class="relative">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-semibold
                        {{ $currentStep >= 1 ? 'bg-emerald-600' : 'bg-gray-400' }}">
                        @if($currentStep > 1)
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        @else
                            1
                        @endif
                    </div>
                    <div class="absolute -bottom-6 left-1/2 transform -translate-x-1/2 whitespace-nowrap text-xs text-gray-600">
                        Select File
                    </div>
                </div>
                <div class="flex-1 h-0.5 mx-2 {{ $currentStep > 1 ? 'bg-emerald-600' : 'bg-gray-300' }}"></div>
            </div>

            <!-- Step 2: Choose Format -->
            <div class="flex items-center flex-1">
                <div class="relative">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-semibold
                        {{ $currentStep >= 2 ? 'bg-emerald-600' : 'bg-gray-400' }}">
                        @if($currentStep > 2)
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        @else
                            2
                        @endif
                    </div>
                    <div class="absolute -bottom-6 left-1/2 transform -translate-x-1/2 whitespace-nowrap text-xs text-gray-600">
                        Choose Format
                    </div>
                </div>
                <div class="flex-1 h-0.5 mx-2 {{ $currentStep > 2 ? 'bg-emerald-600' : 'bg-gray-300' }}"></div>
            </div>

            <!-- Step 3: Convert -->
            <div class="flex items-center">
                <div class="relative">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-semibold
                        {{ $currentStep >= 3 ? 'bg-emerald-600' : 'bg-gray-400' }}">
                        @if($conversionCompleted)
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        @else
                            3
                        @endif
                    </div>
                    <div class="absolute -bottom-6 left-1/2 transform -translate-x-1/2 whitespace-nowrap text-xs text-gray-600">
                        Convert
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="bg-white rounded-2xl shadow-xl border border-gray-200 p-8 mt-12">

        <!-- Step 1: File Upload -->
        @if($currentStep === 1)
            <div
                x-on:drop="dropHandler($event)"
                x-on:dragover.prevent="isDragging = true"
                x-on:dragleave.prevent="isDragging = false"
                x-on:drop.prevent="isDragging = false"
                class="border-2 border-dashed rounded-xl p-8 text-center transition-all duration-200"
                :class="isDragging ? 'border-emerald-500 bg-emerald-50' : 'border-gray-300 hover:border-gray-400'"
            >
                <input
                    type="file"
                    x-ref="fileInput"
                    @change="fileSelected($event)"
                    class="hidden"
                    accept="*"
                    wire:model="file"
                >

                <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                </svg>

                <h3 class="mt-4 text-xl font-medium text-gray-900">
                    Click to upload or drag and drop
                </h3>
                <p class="mt-2 text-sm text-gray-500">
                    Max file size: <span class="font-semibold">{{ $maxFileSizeFormatted }}</span>
                </p>

                <button
                    @click="$refs.fileInput.click()"
                    type="button"
                    class="mt-6 inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500"
                >
                    Select File
                </button>

                @if($validationError)
                    <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-sm text-red-600">{{ $validationError }}</p>
                    </div>
                @endif
            </div>
        @endif

        <!-- Step 2: Format Selection -->
        @if($currentStep === 2)
            <div>
                <div class="mb-6">
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <svg class="w-8 h-8 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $fileName }}</p>
                                <p class="text-xs text-gray-500">{{ $fileSizeFormatted }} • {{ strtoupper($sourceFormat) }}</p>
                            </div>
                        </div>
                        <button
                            wire:click="resetState"
                            type="button"
                            class="text-sm text-gray-500 hover:text-gray-700"
                        >
                            Change file
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                        Convert to:
                    </label>

                    <div class="relative" x-data="{
                        open: @entangle('showFormatDropdown').live,
                        search: @entangle('formatSearch').live,
                        selectedFormat: @entangle('targetFormat').live
                    }">
                        <!-- Dropdown Toggle -->
                        <button
                            @click="open = !open"
                            type="button"
                            class="w-full px-4 py-3 text-left bg-white border-2 border-gray-300 rounded-lg hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-150"
                        >
                            <span x-show="!selectedFormat" class="text-gray-500">Choose output format...</span>
                            <span x-show="selectedFormat" class="text-gray-900 font-medium">
                                <span x-text="selectedFormat.toUpperCase()"></span>
                            </span>
                            <svg class="absolute right-4 top-4 w-5 h-5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div
                            x-show="open"
                            @click.away="open = false"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="transform opacity-0 scale-95"
                            x-transition:enter-end="transform opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="transform opacity-100 scale-100"
                            x-transition:leave-end="transform opacity-0 scale-95"
                            class="absolute z-10 mt-2 w-full bg-white border border-gray-200 rounded-lg shadow-lg max-h-96 overflow-hidden"
                        >
                            <!-- Search Input -->
                            <div class="sticky top-0 bg-white border-b border-gray-200 p-2">
                                <div class="relative">
                                    <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    <input
                                        wire:model.live="formatSearch"
                                        type="text"
                                        placeholder="Search formats..."
                                        class="w-full pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500"
                                        @click.stop
                                    >
                                </div>
                            </div>

                            <!-- Formats List -->
                            <div class="overflow-y-auto max-h-80">
                                @php
                                    $filteredFormats = $this->getFilteredFormats();
                                    $hasResults = !empty(array_filter($filteredFormats));
                                @endphp

                                @if($hasResults)
                                    @foreach($filteredFormats as $category => $formats)
                                        @if(!empty($formats))
                                            <div>
                                                <!-- Category Header -->
                                                <div class="px-3 py-2 bg-gray-50 sticky top-0">
                                                    <h4 class="text-xs font-semibold text-gray-600 uppercase tracking-wider flex items-center">
                                                        @if($category === 'image')
                                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                            </svg>
                                                            Images
                                                        @elseif($category === 'document')
                                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                            </svg>
                                                            Documents
                                                        @elseif($category === 'video')
                                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                                            </svg>
                                                            Videos
                                                        @elseif($category === 'audio')
                                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                                                            </svg>
                                                            Audio
                                                        @else
                                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                                            </svg>
                                                            Other
                                                        @endif
                                                    </h4>
                                                </div>

                                                <!-- Format Options -->
                                                <div class="px-2 py-1">
                                                    @foreach($formats as $format)
                                                        <button
                                                            wire:click="selectTargetFormat('{{ $format }}')"
                                                            type="button"
                                                            class="w-full px-3 py-2 text-left hover:bg-emerald-50 rounded-md transition-colors duration-150 flex items-center justify-between group"
                                                            @click="open = false"
                                                        >
                                                            <div class="flex items-center">
                                                                <span class="inline-flex items-center justify-center w-12 h-8 rounded bg-gray-100 text-xs font-semibold text-gray-700 group-hover:bg-emerald-100 group-hover:text-emerald-700 transition-colors">
                                                                    {{ strtoupper($format) }}
                                                                </span>
                                                                <span class="ml-3 text-xs text-gray-500">.{{ $format }}</span>
                                                            </div>
                                                            @if($targetFormat === $format)
                                                                <svg class="w-5 h-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                                </svg>
                                                            @endif
                                                        </button>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                @else
                                    <div class="p-4 text-center text-gray-500">
                                        <svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <p class="text-sm">No formats found for "{{ $formatSearch }}"</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($error)
                        <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                            <p class="text-sm text-red-600">{{ $error }}</p>
                        </div>
                    @endif

                    <div class="mt-8 flex items-center justify-between">
                        <button
                            wire:click="resetState"
                            type="button"
                            class="px-6 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50"
                        >
                            Back
                        </button>

                        <button
                            wire:click="startConversion"
                            type="button"
                            :disabled="!@js($targetFormat)"
                            class="px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white
                                bg-emerald-600 hover:bg-emerald-700 disabled:bg-gray-400 disabled:cursor-not-allowed
                                focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-all duration-150"
                            onclick="this.disabled=true; this.innerHTML='<svg class=\'animate-spin -ml-1 mr-3 h-5 w-5 text-white inline\' fill=\'none\' viewBox=\'0 0 24 24\'><circle class=\'opacity-25\' cx=\'12\' cy=\'12\' r=\'10\' stroke=\'currentColor\' stroke-width=\'4\'></circle><path class=\'opacity-75\' fill=\'currentColor\' d=\'M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z\'></path></svg> Uploading...';"
                        >
                            Convert to {{ $targetFormat ? strtoupper($targetFormat) : '...' }}
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- Step 3: Processing/Download -->
        @if($currentStep === 3)
            <div>
                @if($isProcessing)
                    <!-- Processing View -->
                    <div class="text-center py-8">
                        <div class="inline-flex items-center justify-center w-20 h-20 mb-6">
                            <svg class="animate-spin h-20 w-20 text-emerald-600" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>

                        <h3 class="text-xl font-medium text-gray-900 mb-2">{{ $progressMessage }}</h3>

                        <div class="w-full max-w-md mx-auto mt-6">
                            <div class="bg-gray-200 rounded-full h-3">
                                <div class="bg-emerald-600 h-3 rounded-full transition-all duration-500"
                                    style="width: {{ $progress }}%"></div>
                            </div>
                            <p class="mt-2 text-sm text-gray-500">{{ $progress }}% complete</p>
                        </div>

                        <p class="mt-6 text-xs text-gray-500">
                            This may take a few moments depending on file size and format
                        </p>
                    </div>

                @elseif($conversionCompleted)
                    <!-- Success/Download View -->
                    <div class="text-center py-8">
                        <div class="inline-flex items-center justify-center w-20 h-20 bg-green-100 rounded-full mb-6">
                            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>

                        <h3 class="text-2xl font-medium text-gray-900 mb-2">Conversion Complete!</h3>
                        <p class="text-gray-600 mb-8">Your file has been successfully converted to {{ strtoupper($targetFormat) }}</p>

                        <button
                            wire:click="downloadFile"
                            type="button"
                            class="inline-flex items-center px-8 py-4 border border-transparent text-lg font-medium rounded-md shadow-lg text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500"
                        >
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path>
                            </svg>
                            Download Converted File
                        </button>

                        <div class="mt-8">
                            <button
                                wire:click="startNewConversion"
                                type="button"
                                class="text-sm text-gray-600 hover:text-gray-900 underline"
                            >
                                Convert another file
                            </button>
                        </div>
                    </div>

                @elseif($conversionFailed)
                    <!-- Error View -->
                    <div class="text-center py-8">
                        <div class="inline-flex items-center justify-center w-20 h-20 bg-red-100 rounded-full mb-6">
                            <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </div>

                        <h3 class="text-2xl font-medium text-gray-900 mb-2">Conversion Failed</h3>
                        <p class="text-red-600 mb-8">{{ $error }}</p>

                        <button
                            wire:click="startNewConversion"
                            type="button"
                            class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500"
                        >
                            Try Again
                        </button>
                    </div>
                @endif
            </div>
        @endif
    </div>

    <!-- Alpine.js Component -->
    <script>
        function fileConverter() {
            return {
                isDragging: false,

                init() {
                    // Listen for Livewire events
                    Livewire.on('poll-conversion-status', () => {
                        setTimeout(() => {
                            @this.pollConversionStatus();
                        }, 2000);
                    });

                    Livewire.on('reset-file-input', () => {
                        if (this.$refs.fileInput) {
                            this.$refs.fileInput.value = '';
                        }
                    });
                },

                fileSelected(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.processFile(file);
                    }
                },

                dropHandler(event) {
                    const files = event.dataTransfer.files;
                    if (files.length > 0) {
                        const file = files[0];
                        this.processFile(file);

                        // Set the file input
                        const dataTransfer = new DataTransfer();
                        dataTransfer.items.add(file);
                        this.$refs.fileInput.files = dataTransfer.files;

                        // Trigger Livewire file upload
                        this.$refs.fileInput.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                },

                processFile(file) {
                    // Validate and send file info to Livewire
                    @this.validateFile(file.name, file.size, file.type);
                }
            }
        }
    </script>
</div>
