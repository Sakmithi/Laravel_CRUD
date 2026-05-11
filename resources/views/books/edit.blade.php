@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 border-b border-gray-200 sm:px-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Edit Book</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                @include('books._form', ['book' => $book])
            </form>
        </div>
    </div>
</div>
@endsection
