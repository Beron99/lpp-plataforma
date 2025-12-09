@extends('layouts.app')

@section('content')
<div class="h-[calc(100vh-80px)] flex flex-col" x-data="ebookPlayer()">
    <!-- Toolbar -->
    <div class="bg-white border-b border-gray-200 px-4 py-3 flex items-center justify-between shadow-sm z-20">
        <div class="flex items-center gap-4">
            <a href="{{ route('member.ebooks.show', $ebook->id) }}" class="text-gray-500 hover:text-dark-900">
                <span class="material-icons-round">arrow_back</span>
            </a>
            <h1 class="font-display font-bold text-lg truncate max-w-xs sm:max-w-md">{{ $ebook->titulo }}</h1>
        </div>
        
        <div class="flex items-center gap-2">
            <button @click="prevPage" class="p-2 hover:bg-gray-100 rounded-full text-dark-600">
                <span class="material-icons-round">chevron_left</span>
            </button>
            <span class="text-sm font-medium w-16 text-center" x-text="currentPage"></span>
            <button @click="nextPage" class="p-2 hover:bg-gray-100 rounded-full text-dark-600">
                <span class="material-icons-round">chevron_right</span>
            </button>
            
            <div class="w-px h-6 bg-gray-200 mx-2"></div>
            
            <button class="p-2 hover:bg-gray-100 rounded-full text-dark-600 relative">
                <span class="material-icons-round">text_fields</span>
            </button>
        </div>
    </div>

    <!-- Reader Area -->
    <div class="flex-grow bg-[#f8f5f2] relative overflow-hidden">
        <div id="viewer" class="w-full h-full"></div>
        
        <!-- Loading State -->
        <div x-show="loading" class="absolute inset-0 flex items-center justify-center bg-white z-10">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-primary-600"></div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.5/jszip.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/epubjs/dist/epub.min.js"></script>
<script>
    function ebookPlayer() {
        return {
            book: null,
            rendition: null,
            loading: true,
            currentPage: '...',
            
            init() {
                // In a real scenario, this URL would point to a route serving the EPUB file
                // For demo, we are loading a public placeholder or handling it differently.
                // Since we don't have a real uploaded EPUB, this might fail to render actual content.
                // We'll simulate loading.
                
                // const url = "{{ asset('storage/' . $ebook->arquivo_epub) }}";
                const url = "https://s3.amazonaws.com/moby-dick/moby-dick.epub"; // Demo Public EPUB

                this.book = ePub(url);
                this.rendition = this.book.renderTo("viewer", {
                    width: "100%",
                    height: "100%",
                    flow: "paginated",
                    manager: "default"
                });

                this.rendition.display().then(() => {
                    this.loading = false;
                    this.updateLocation();
                });

                this.rendition.on("relocated", (location) => {
                    this.updateLocation(location);
                });
            },

            nextPage() {
                this.rendition.next();
            },

            prevPage() {
                this.rendition.prev();
            },

            updateLocation(location) {
                // Simple placeholder logic for page number
                if (location && location.start) {
                    this.currentPage = 'Loc: ' + location.start.displayed.page;
                } else {
                     this.currentPage = '1';
                }
            }
        }
    }
</script>
@endpush
@endsection
