<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Edit Post!</h1>
    <form method="POST" action="{{route('posts.update', $post->id)}}">
        @csrf
        @method('PUT') <!-- Tells Laravel to treat this as a PUT request, which is the HTTP verb for updating resources -->
        <div>
            <label>Title:</label>
            <input type="text" name="title" value="{{old('title', $post->title)}}"/>
        </div>
        <div>
            <label>Body:</label>
            <textarea name="body">{{old('body', $post->body)}}</textarea>
        </div>
        <button type="submit">Update</button>
    </form>
    @if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
    @endif
</body>
</html>