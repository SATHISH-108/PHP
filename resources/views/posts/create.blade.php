<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<div>
    <h1>Create New Post</h1>
    <form method="POST" action="{{route('posts.store')}}">
        @csrf <!-- this is for security, it will generate a token and check if the token is valid when the form is submitted -->
       <div>
        <label>Title</label>
        <input type="text" name="title" value="{{old('title')}}" placeholder="Enter post title"/>
</div><br/>
        <!-- <label>Name</label>
        <input type="text" name="name" value="{{old('name')}}"/>  
        <label>Email</label>
        <input type="email" name="email" value="{{old('email')}}"/>
        <label>Password</label>
        <input type="password" name="password" value="{{old('password')}}"/>
        <!-- <label>Image</label>
        <input type="text" name="image" value="{{old('image')}}"/> -->
        <!-- <label>Status</label>
        <input type="text" name="status" value="{{old('status')}}"/>  -->
        <div>
        <label>Body</label>
        <textarea name="body" placeholder="Enter post body">{{old('body')}}</textarea>
</div><br/>
        <button type= "submit">Save</button>
</form>
@if ($errors->any())
<ul>
    @foreach ($errors->all() as $error)
    <li>{{ $error}}</li>
    @endforeach
</ul>
@endif
</div>
</body>
</html>