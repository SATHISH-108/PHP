<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>All posts!</h2>
    <a href="{{route('posts.create')}}">Create New Post</a>
    @foreach($posts as $post)
    <div>
    <h2>{{$post->title}}</h2>
    <!-- <h2>{{$post->name}}</h2>
    <h2>{{$post->email}}</h2>
    <h2>{{$post->password}}</h2> -->
    <!-- <p>{{$post->image}}</p>
    <p>{{$post->status}}</p> -->
    <p>{{$post->body}}</p>
    <a href="{{route('posts.edit', $post->id)}}">Edit</a>
    <form method="POST" action="{{route('posts.destroy', $post->id)}}" style="display:inline">
        @csrf
        @method('DELETE') <!-- Spoofs a DELETE request because HTML forms only support GET and POST -->
        <button type="submit" onClick="return confirm('Are you sure you want to delete this post?')">Delete</button>
    </form>
    @endforeach
</body>
</html>