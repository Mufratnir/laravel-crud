<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<h1>Product</h1>
<div>
    @if(session()->has('success'))
        <div>
            {{session('success')}}
        </div>
    @endif
</div>
<div>
    <div>
        <a href="{{route('product.create')}}">Create a Product</a>
    </div>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Description</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
        @foreach($product as $products )
            <tr>
                <td>{{$products->id}}</td>
                <td>{{$products->name}}</td>
                <td>{{$products->qty}}</td>
                <td>{{$products->price}}</td>
                <td>{{$products->description}}</td>
                <td>
                    <a href="{{ route('product.edit', $products->id) }}">Edit</a>
                </td>
                <td>
                    <form method="post" action="{{ route('product.destroy', $products->id) }}">
                        @csrf
                        @method('delete')
                        <input type="submit" value="Delete" />
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</div>
</body>
</html>
