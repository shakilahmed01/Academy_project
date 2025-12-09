@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                @if(session('success'))
                <div class="alert alert-success">
                {{ session('success') }}
                </div>
                @endif
                @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                <div class="card-header bg-primary text-white">
                    <h3>Add Product</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('product.create') }}" method="post">
                        @csrf
                        <div class="form-group">
                            <div class="form-label">Product Name</div>
                            <input
                                type="text"
                                class="form-control"
                                name="product_name"
                                placeholder="Enter product name"
                            />
                        </div>
                        <div class="form-group">
                            <div class="form-label">Price</div>
                            <input
                                type="text"
                                class="form-control"
                                name="price"
                                placeholder="Enter price"
                            />
                        </div>
                        <div class="form-group">
                            <div class="form-label">Quantity</div>
                            <input
                                type="text"
                                class="form-control"
                                name="quantity"
                                placeholder="Enter quantity"
                            />
                        </div>
                        <div class="form-group">
                            <div class="form-label">Description</div>
                            <textarea
                                type="text"
                                class="form-control"
                                name="description"
                            ></textarea>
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
