@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-success">
                    <h3>Product List</h3>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                            <th scope="col">#</th>
                            <th scope="col">Product Name</th>
                            <th scope="col">Price</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">Description</th>
                            <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                            <tr>
                                <th scope="row">{{$product->id}}</th>
                                <td>{{$product->product_name}}</td>
                                <td>{{$product->price}}</td>
                                <td>{{$product->quantity}}</td>
                                <td>{{$product->description}}</td>
                                <td><a class="btn btn-primary" href="{{route('product.edit',$product->id)}}">Edit</a>
                                    <a class="btn btn-danger mx-2" href="{{route('product.delete',$product->id)}}">Delete</a></td>
                            </tr>
                            @endforeach
                        </tbody>
                        </table>
                        {{$products->links()}}
                </div>
            </div>
        </div>
    </div>
</div>

@endsection