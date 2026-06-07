<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
    <h4>Categories List</h4>
    <a href="{{url('category/create')}}">Add Category</a>
    <table border="1" class="table table-striped table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
</thead>
<tbody>
    @foreach($categories as $category)
    <tr>
        <td>{{ $category->id }}</td>
        <td>{{ $category->name }}</td>
        <td>{{ $category->description }}</td>
        <td>{{ $category->status == '1' ? 'Visible' : 'Hidden' }}</td>
        <td>
            <a href="{{ route('category.edit', $category->id) }}" class="btn btn-success">Edit</a>
             <a href="{{ route('category.show', $category->id) }}" class="btn btn-info">Show</a>
            <form action="{{ route('category.destroy', $category->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</tbody>
</table>

{{ $categories->links() }} <!-- This will render pagination links if you are using Laravel's pagination -->
</div>
</body>
</html>