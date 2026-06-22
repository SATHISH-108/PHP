<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Home</h1>
    <form action="{{route('formsubmitted')}}" method="post">
        @csrf
        <div>
        <label for="fullname">Full name:</label>
    <input type="text" id="fullname" name="fullname" placeholder="Type your full name!" required>
</div>
<div>
    <label for="email">Email:</label>
    <input type="text" id="email" name="email" placeholder="Type your e-mail" required/>
</div>
<input type="submit" value="Submit"/>
</form>
</body>
</html>