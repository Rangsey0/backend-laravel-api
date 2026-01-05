@extends('admin.layout')


@section('content')
<h3>Edit Novel</h3>


<form method="POST" action="{{ route('admin.novels.update',$novel->id) }}">
    @csrf
    @method('PUT')


    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" value="{{ $novel->title }}" class="form-control">
    </div>


    <div class="mb-3">
        <label>Author</label>
        <input type="text" name="author" value="{{ $novel->author }}" class="form-control">
    </div>


    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control">{{ $novel->description }}</textarea>
    </div>


    <button class="btn btn-primary">Update</button>
</form>
@endsection