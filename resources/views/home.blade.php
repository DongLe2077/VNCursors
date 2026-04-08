@extends('layouts.app')

@section('content')
    <!-- Header Section -->
    <div class="text-center mb-12">
        <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight mb-4 text-white">Khám phá <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-500">Con Trỏ Chuột</span> Độc Lạ</h1>
        <p class="text-gray-400 max-w-2xl mx-auto text-lg">Tải xuống miễn phí hàng ngàn con trỏ chuột độc đáo cho máy tính của bạn. Dễ dàng đổi mới phong cách mỗi ngày.</p>
    </div>

    <!-- Categories Filter -->
    <div class="flex flex-nowrap overflow-x-auto no-scrollbar gap-3 mb-10 justify-start md:justify-center pb-2">
        <a href="{{ route('home') }}" class="flex-shrink-0 px-6 py-2.5 rounded-full text-sm font-semibold transition-all duration-300 {{ !request('category') ? 'bg-gradient-to-r from-pink-500 to-purple-600 text-white shadow-[0_0_15px_rgba(236,72,153,0.5)]' : 'glass-card text-gray-300 hover:text-white hover:bg-slate-700/50' }}">
            🌟 Tất cả
        </a>
        @foreach($categories as $category)
            <a href="{{ route('home', ['category' => $category->id]) }}" class="flex-shrink-0 px-6 py-2.5 rounded-full text-sm font-semibold transition-all duration-300 {{ request('category') == $category->id ? 'bg-gradient-to-r from-pink-500 to-purple-600 text-white shadow-[0_0_15px_rgba(236,72,153,0.5)]' : 'glass-card text-gray-300 hover:text-white hover:bg-slate-700/50' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    <!-- Cursor Grid -->
    @if($cursors->count() > 0)
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
            @foreach($cursors as $cursor)
                <div class="glass-card rounded-2xl p-5 flex flex-col items-center justify-between group hover:-translate-y-2 hover:shadow-[0_10px_30px_rgba(236,72,153,0.15)] hover:border-pink-500/30 transition-all duration-300 cursor-pointer">
                    <!-- Image Preview -->
                    <div class="w-full aspect-square flex items-center justify-center mb-5 bg-slate-800/40 rounded-xl overflow-hidden group-hover:scale-105 transition-transform duration-500 relative">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <img src="{{ Storage::url($cursor->image) }}" alt="{{ $cursor->name }}" class="object-contain w-16 h-16 sm:w-20 sm:h-20 drop-shadow-[0_0_12px_rgba(255,255,255,0.4)] group-hover:drop-shadow-[0_0_15px_rgba(236,72,153,0.6)] transition-all">
                    </div>
                    
                    <!-- Info -->
                    <div class="text-center w-full">
                        <h3 class="text-md font-bold text-gray-200 truncate group-hover:text-transparent group-hover:bg-clip-text group-hover:bg-gradient-to-r group-hover:from-pink-400 group-hover:to-purple-400 transition-all">{{ $cursor->name }}</h3>
                        <p class="text-xs text-gray-500 mt-1 font-medium bg-slate-800/80 rounded-full px-2 py-0.5 inline-block">{{ $cursor->category->name }}</p>
                    </div>
                    
                    <!-- Download Action -->
                    <div class="w-full h-0 opacity-0 group-hover:h-10 group-hover:opacity-100 group-hover:mt-4 transition-all duration-300 ease-in-out overflow-hidden flex transform translate-y-2 group-hover:translate-y-0">
                        <a href="{{ Storage::url($cursor->file_download) }}" download class="w-full h-10 bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-400 hover:to-purple-500 text-white text-sm font-semibold rounded-xl flex items-center justify-center gap-2 shadow-lg shadow-pink-500/25">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            Tải về
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="mt-12 flex justify-center">
            {{ $cursors->links() }}
        </div>
    @else
        <div class="text-center py-24 glass-card rounded-3xl mt-8">
            <div class="bg-slate-800/50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="h-10 w-10 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-300 mb-2">Không tìm thấy con trỏ nào!</h3>
            <p class="text-gray-500">Thử tìm kiếm với từ khóa khác hoặc xóa bộ lọc để xem toàn bộ danh sách.</p>
            <a href="{{ route('home') }}" class="mt-6 inline-block bg-slate-700 hover:bg-slate-600 text-white px-6 py-2.5 rounded-full font-medium transition-colors">
                Xóa tìm kiếm
            </a>
        </div>
    @endif
@endsection
