<div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="title" class="block text-sm font-medium text-gray-700">Title <span class="text-red-500">*</span></label>
        <div class="mt-1">
            <input type="text" name="title" id="title" value="{{ old('title', $book->title ?? '') }}" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md border px-3 py-2 outline-none">
        </div>
        @error('title')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="author" class="block text-sm font-medium text-gray-700">Author <span class="text-red-500">*</span></label>
        <div class="mt-1">
            <input type="text" name="author" id="author" value="{{ old('author', $book->author ?? '') }}" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md border px-3 py-2 outline-none">
        </div>
        @error('author')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="isbn" class="block text-sm font-medium text-gray-700">ISBN (13 digits) <span class="text-red-500">*</span></label>
        <div class="mt-1">
            <input type="text" name="isbn" id="isbn" value="{{ old('isbn', $book->isbn ?? '') }}" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md border px-3 py-2 outline-none">
        </div>
        @error('isbn')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="published_at" class="block text-sm font-medium text-gray-700">Publication Date <span class="text-red-500">*</span></label>
        <div class="mt-1">
            <!-- Format the Carbon instance correctly for the HTML date input if it exists -->
            <input type="date" name="published_at" id="published_at" value="{{ old('published_at', isset($book) ? $book->published_at->format('Y-m-d') : '') }}" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md border px-3 py-2 outline-none">
        </div>
        @error('published_at')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
        <div class="mt-1">
            <textarea name="description" id="description" rows="4" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md border px-3 py-2 outline-none">{{ old('description', $book->description ?? '') }}</textarea>
        </div>
        @error('description')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="cover_image" class="block text-sm font-medium text-gray-700">Cover Image</label>
        
        @if(isset($book) && $book->cover_image)
            <div class="mt-2 mb-4">
                <p class="text-sm text-gray-500 mb-2">Current Cover:</p>
                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="Current Cover" class="h-32 object-contain rounded border shadow-sm">
            </div>
        @endif
        
        <div class="mt-1">
            <input type="file" name="cover_image" id="cover_image" accept="image/jpeg,image/png,image/jpg" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md border py-2 px-3 bg-white outline-none">
        </div>
        @error('cover_image')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <div class="flex items-start">
            <div class="flex items-center h-5">
                <!-- Hidden input ensures "0" is sent if checkbox is unchecked -->
                <input type="hidden" name="is_available" value="0">
                <input type="checkbox" name="is_available" id="is_available" value="1" {{ old('is_available', $book->is_available ?? true) ? 'checked' : '' }} class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
            </div>
            <div class="ml-3 text-sm">
                <label for="is_available" class="font-medium text-gray-700">Is Available?</label>
                <p class="text-gray-500">Check if the book is currently available in the library.</p>
            </div>
        </div>
        @error('is_available')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="pt-5 border-t border-gray-200 mt-6">
    <div class="flex justify-end">
        <a href="{{ route('books.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            Cancel
        </a>
        <button type="submit" class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            {{ isset($book) ? 'Update Book' : 'Save Book' }}
        </button>
    </div>
</div>
