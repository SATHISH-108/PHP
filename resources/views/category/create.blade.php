<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
    <h4>Create Category
    <a href="{{url('category')}}" class="btn btn-primary float-end">Back</a></h4><br/>
    <form action="{{ route('category.store') }}" method="POST"> 
        @csrf
        <div class="mb-3">
            <label for="">Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter Name"/><br/>
            @error('name')<span class="text-danger">{{ $message }}</span> @enderror
</div>
        <div class="mb-3">
            <label for="">Description</label>
            <textarea name="description" class="form-control" placeholder="Enter Description"></textarea><br/>
            @error('description')<span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <div class="mb-3">
            <label for="">Status</label>
            <input type="checkbox" name="status" checked style="width:30px; height:30px;" /> checked=visible, unchecked=hidden <br/>
            @error('status')<span class="text-danger">{{ $message }}</span> @enderror
</div><br/>
<div class="mb-3">
<button type="submit" class="btn btn-primary">Save</button>
</div>
</form>
</div>
</body>
</html>