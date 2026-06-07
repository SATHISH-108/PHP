<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
    <h4>Show Category Details
    <a href="{{url('category')}}" class="btn btn-primary float-end">Back</a></h4><br/>
        <div class="mb-3">
            <label for="">Name</label>
            <p>{{ $category->name }}</p><br/>
</div>
        <div class="mb-3">
            <label for="">Description</label>
            <p>{{ $category->description }}</p><br/>
        </div>
        <div class="mb-3">
            <label for="">Status</label>
            <br/>
            <p>{{ $category->status == '1' ? 'checked' : '' }}</p><br/>
</div>
</form>
</div>
</body>
</html>