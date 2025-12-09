@extends('layouts.app')

@section('content')
<div class="container">
    @if(session('success'))
    <div class="alert alert-success">
       {{ session('sucess') }}
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        <ul style="margin: 0;">
            @foreach($errors->all() as $error)
                <li>{{$errror}}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3>Edit Product</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('product.update') }}" method="post">
                        @csrf
                        <input type="hidden" name="id" value="{{$edit->id}}">
                        <div class="form-group">
                            <div class="form-label">Product Name</div>
                            <input
                                type="text"
                                class="form-control"
                                name="product_name"
                                value="{{$edit->product_name}}"
                            />
                        </div>
                        <div class="form-group">
                            <div class="form-label">Price</div>
                            <input
                                type="text"
                                class="form-control"
                                name="price"
                                value="{{$edit->price}}"
                            />
                        </div>
                        <div class="form-group">
                            <div class="form-label">Quantity</div>
                            <input
                                type="text"
                                class="form-control"
                                name="quantity"
                                value="{{$edit->quantity}}"
                            />
                        </div>
                        <div class="form-group">
                            <div class="form-label">Description</div>
                            <textarea
                                type="text"
                                class="form-control"
                                name="description"
                            >{{$edit->description}}</textarea>
                        </div>
                        <button
                            type="submit"
                            class="btn btn-primary w-100 mt-3"
                        >
                            Submit
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
